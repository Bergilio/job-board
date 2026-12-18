<?php

namespace App\Http\Controllers;
use App\Http\Controllers\Controller;
use App\Models\Job;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class JobController extends Controller
{

    public function index(Request $request)
    {
        $query = Job::with('employer')->where('job_posting.status', 'Open');

        // Full-Text Search (com pesquisa por employer)
        if ($request->filled('q')) {
            $searchTerm = $request->input('q');

            $query->join('employer', 'job_posting.employer_id', '=', 'employer.user_id')
                  ->selectRaw('job_posting.*, ts_rank(job_posting.tsvectors, plainto_tsquery(?)) AS rank', [$searchTerm])
                  ->where(function($q) use ($searchTerm) {
                      $q->whereRaw("job_posting.tsvectors @@ plainto_tsquery('english', ?)", [$searchTerm])
                        ->orWhere('employer.company_name', 'ilike', '%' . $searchTerm . '%');
                  })
                  ->orderByDesc('rank');
        }

        // Filter by location
        if ($request->filled('location')) {
            $query->where('job_posting.location', 'ilike', '%' . $request->input('location') . '%');
        }

        $sort = $request->input('sort', 'newest');
        if ($sort === 'salary_high') {
            $query->orderByRaw('salary_max DESC NULLS LAST');
        } elseif ($sort === 'salary_low') {
            $query->orderByRaw('salary_min ASC NULLS LAST');
        } elseif (!$request->filled('q')) {
            $query->orderBy('application_deadline', 'desc');
        }

        $jobs = $query->paginate(12);

        return view('jobs.index', [
            'jobs' => $jobs,
            'searchQuery' => $request->input('q'),
            'filters' => $request->all()
        ]);
    }

    // Display a specific job
    public function show($id){
        $job = Job::with('employer')->findOrFail($id);
        return view('jobs.show', ['job' => $job]);
    }

    /**
     * Show form to create a new job
     */
    public function create()
    {
        $this->authorize('create', Job::class);
        return view('jobs.create');
    }

    /**
     * Store a newly created job
     */
    public function store(Request $request) {
        $this->authorize('create', Job::class);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string|min:50',
            'location' => 'required|string|max:255',
            'job_type' => 'required|in:Full-time,Part-time,Internship,One-off,Contract',
            'level' => 'nullable|string',
            'work_mode' => 'nullable|string',
            'salary_min' => 'nullable|numeric|min:0',
            'salary_max' => 'nullable|numeric|min:0|gte:salary_min',
            'application_deadline' => 'required|date|after:today',
            'skills' => 'required|string',
        ]);

        DB::beginTransaction();
        try {
            DB::statement('SELECT set_config(\'app.current_user_id\', ?, false)', [auth()->user()->user_id]);

            $job = Job::create([
                ...$validated, // Now includes salary_min, salary_max, etc.
                'employer_id' => auth()->user()->user_id,
                'posted_at' => now(),
                'status' => 'Draft',
            ]);

            $this->syncSkills($job, $request->input('skills'));
            DB::commit();

            $this->notifyMatchingSeekers($job);

            return redirect()->route('jobs.show', $job->posting_id)
                        ->with('success', 'Job posting submitted and awaiting admin approval.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Error: ' . $e->getMessage());
        }
    }

    /**
     * Show form to edit a job
     */
    public function edit($id)
    {
        $job = Job::findOrFail($id);
        $this->authorize('update', $job);
        return view('jobs.edit', ['job' => $job]);
    }

    /**
     * Update the specified job
     */
    public function update(Request $request, $id)
    {
        $job = Job::findOrFail($id);
        $this->authorize('update', $job);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string|min:50',
            'location' => 'required|string|max:255',
            'job_type' => 'required|in:Full-time,Part-time,Internship,One-off,Contract',
            'level' => 'nullable|string',
            'work_mode' => 'nullable|string',
            'salary_min' => 'nullable|numeric|min:0',
            'salary_max' => 'nullable|numeric|min:0|gte:salary_min',
            'application_deadline' => 'required|date',
            'skills' => 'required|string', // Ensure skills are included in validation
        ]);

        DB::beginTransaction();
        try {
            \DB::statement('SELECT set_config(\'app.current_user_id\', ?, false)', [auth()->user()->user_id]);

            $job->update($validated);

            // 1. Sync the skills so the database is updated
            $this->syncSkills($job, $request->input('skills'));

            DB::commit();

            // 2. Trigger the notification for any matches found after the edit
            $this->notifyMatchingSeekers($job);

            return redirect()->route('jobs.show', $job->posting_id)
                        ->with('success', 'Job posting updated and candidates notified!');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Update failed: ' . $e->getMessage());
        }
    }

    /**
     * Delete the specified job
     */
    public function destroy($id) {
        $job = Job::findOrFail($id);
        if (Auth::user()->user_id !== $job->employer_id) abort(403);

        DB::statement("SELECT set_config('app.current_user_id', ?, false)", [Auth::user()->user_id]);

        try {
            $job->delete();
            return redirect()->route('profile.show', Auth::user()->user_id)
                           ->with('success', 'Job posting deleted successfully!');
        } catch (\Exception $e) {
            return back()->with('error', 'Error deleting job: ' . $e->getMessage());
        }
    }

    public function close($id) {
        $job = Job::findOrFail($id);

        $this->authorize('update', $job);

        DB::statement("SELECT set_config('app.current_user_id', ?, false)", [Auth::user()->user_id]);

        $job->update(['status' => 'Closed']);

        return redirect()->back()->with('success', 'Job posting closed successfully.');
    }

    /**
     * Helper to turn a string "Java, PHP" into database records and link them to the job.
     */
    private function syncSkills(Job $job, string $skillsString) {
        $skillNames = array_map('trim', explode(',', $skillsString));
        $skillIds = [];

        foreach ($skillNames as $name) {
            if (empty($name)) continue;

            // Use firstOrCreate like your SkillController did
            $skill = \App\Models\Skill::firstOrCreate(['name' => $name], ['level' => 'Intermediate']);
            $skillIds[] = $skill->skill_id;
        }

        $job->skills()->sync($skillIds);
    }

    private function notifyMatchingSeekers(Job $job) {
        // 1. Find the matches (Logic remains similar)
        $matches = DB::table('job_seeker_skill as jss')
            ->join('job_posting_skill as jps', 'jss.skill_id', '=', 'jps.skill_id')
            ->select('jss.job_seeker_id', DB::raw('count(*) as overlap'))
            ->where('jps.posting_id', $job->posting_id)
            ->groupBy('jss.job_seeker_id')
            ->havingRaw('count(*) >= 3')
            ->get();

        foreach ($matches as $match) {
            // 2. Check if already notified using the sub-table
            $exists = DB::table('notification_job_match')
                ->where('posting_id', $job->posting_id)
                ->whereExists(function ($query) use ($match) {
                    $query->select(DB::raw(1))
                        ->from('notification')
                        ->whereColumn('notification.notification_id', 'notification_job_match.notification_id')
                        ->where('notification.user_id', $match->job_seeker_id);
                })->exists();

            if (!$exists) {
                DB::beginTransaction();
                try {
                    // 3. Insert into base table 'notification' first
                    $notifId = DB::table('notification')->insertGetId([
                        'user_id' => $match->job_seeker_id,
                        'created_at' => now(),
                    ], 'notification_id');

                    // 4. Insert into specialized table 'notification_job_match'
                    // Your schema requires 'match_score' (TEXT)
                    DB::table('notification_job_match')->insert([
                        'notification_id' => $notifId,
                        'posting_id' => $job->posting_id,
                        'match_score' => "Overlap: {$match->overlap} skills"
                    ]);
                    DB::commit();
                } catch (\Exception $e) {
                    DB::rollBack();
                    \Log::error("Notification failed: " . $e->getMessage());
                }
            }
        }
    }

}
