<?php

namespace App\Http\Controllers;

use App\Models\Job;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class AdminJobController extends Controller
{
    public function index()
    {
        $pendingJobs = Job::query()
            ->join('employer', 'job_posting.employer_id', '=', 'employer.user_id')
            ->join('users', 'users.user_id', '=', 'employer.user_id')
            ->where('job_posting.status', 'Draft')
            ->select('job_posting.*', 'users.name as employer_name', 'employer.company_name')
            ->orderBy('job_posting.posted_at', 'desc')
            ->paginate(15, ['*'], 'pending');

        $approvedJobs = Job::query()
            ->join('employer', 'job_posting.employer_id', '=', 'employer.user_id')
            ->join('users', 'users.user_id', '=', 'employer.user_id')
            ->where('job_posting.status', 'Open')
            ->select('job_posting.*', 'users.name as employer_name', 'employer.company_name')
            ->orderBy('job_posting.posted_at', 'desc')
            ->paginate(15, ['*'], 'approved');

        return view('admin.postings.index', compact('pendingJobs', 'approvedJobs'));
    }

    public function approve($id)
    {
        $job = Job::findOrFail($id);

        // Usa o employer_id da vaga, não o admin
        DB::statement("SELECT set_config('app.current_user_id', ?, false)", [$job->employer_id]);
        $job->update(['status' => 'Open']);

        return back()->with('success', 'Job approved and now visible.');
    }

    public function reject($id)
    {
        $job = Job::findOrFail($id);

        // Usa o employer_id da vaga, não o admin
        DB::statement("SELECT set_config('app.current_user_id', ?, false)", [$job->employer_id]);
        $job->update(['status' => 'Removed']);

        return back()->with('success', 'Job rejected/removed.');
    }
    public function destroy($id)
    {
        $job = Job::findOrFail($id);

        // Usa o employer_id para satisfazer o trigger que exige o dono
        DB::statement("SELECT set_config('app.current_user_id', ?, false)", [$job->employer_id]);

        $job->delete(); // remoção definitiva (cascatas entram em ação, se houver)

        return back()->with('success', 'Job deleted permanently.');
    }
}
