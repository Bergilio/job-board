<?php

namespace App\Http\Controllers;

use App\Models\SavedJob;
use App\Models\Job;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class SavedJobController extends Controller
{
    /**
     * Save a job to favorites
     */
    public function store($id)
    {
        $job = Job::findOrFail($id);
        
        $exists = DB::table('saved_job')
                    ->where('user_id', Auth::id())
                    ->where('posting_id', $job->posting_id)
                    ->exists();
        
        if (!$exists) {
            DB::table('saved_job')->insert([
                'user_id' => Auth::id(),
                'posting_id' => $job->posting_id,
                'saved_at' => now()
            ]);
        }
        
        return redirect()->back()->with('success', 'Job saved to favorites!');
    }
    
    /**
     * Remove a job from favorites
     */
    public function destroy($id)
    {
        $job = Job::findOrFail($id);
        
        DB::table('saved_job')
            ->where('user_id', Auth::id())
            ->where('posting_id', $job->posting_id)
            ->delete();
        
        return redirect()->back()->with('success', 'Job removed from favorites.');
    }
    
    /**
     * View all saved jobs
     */
    public function index()
    {
        $savedJobs = DB::table('saved_job')
            ->join('job_posting', 'saved_job.posting_id', '=', 'job_posting.posting_id')
            ->join('employer', 'job_posting.employer_id', '=', 'employer.user_id')
            ->join('users', 'employer.user_id', '=', 'users.user_id')
            ->where('saved_job.user_id', Auth::id())
            ->select(
                'job_posting.*',
                'users.name as employer_name',
                'employer.company_name',
                'saved_job.saved_at'
            )
            ->orderBy('saved_job.saved_at', 'desc')
            ->paginate(12);
        
        return view('saved-jobs.index', ['savedJobs' => $savedJobs]);
    }
}