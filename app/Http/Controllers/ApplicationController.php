<?php

namespace App\Http\Controllers;

use App\Models\Job;
use App\Models\Application;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ApplicationController extends Controller
{
    /**
     * EMPLOYER LOGIC: Show all applicants for a specific job
     */
    public function applicants(Request $request, $id)
    {
        $job = Job::findOrFail($id);

        // Security: Only the owner of the job can see the list
        if (Auth::user()->user_id !== $job->employer_id) {
            abort(403, 'Unauthorized access.');
        }

        $currentStatus = $request->get('status', 'all');

        // Calculate counts for the sidebar badges
        $counts = [
            'all'          => Application::where('posting_id', $id)->count(),
            'Pending'      => Application::where('posting_id', $id)->where('status', 'Pending')->count(),
            'Under Review' => Application::where('posting_id', $id)->where('status', 'Under Review')->count(),
            'Accepted'     => Application::where('posting_id', $id)->where('status', 'Accepted')->count(),
            'Rejected'     => Application::where('posting_id', $id)->where('status', 'Rejected')->count(),
        ];

        // Query applicants with status filter
        $query = Application::where('posting_id', $id)->with(['user']);

        if ($currentStatus !== 'all') {
            $query->where('status', $currentStatus);
        }

        $applications = $query->orderBy('applied_at', 'desc')->paginate(10);

        return view('applications.applicants', compact('job', 'applications', 'counts', 'currentStatus'));
    }

    /**
     * EMPLOYER LOGIC: Update the status of an application
     */
    public function updateStatus(Request $request, $id)
    {
        $application = Application::findOrFail($id);
        
        // Security: Check if current user owns the job this application belongs to
        if (Auth::user()->user_id !== $application->job->employer_id) {
            abort(403);
        }

        $validated = $request->validate([
            'status' => 'required|in:Pending,Under Review,Accepted,Rejected'
        ]);

        $application->update(['status' => $validated['status']]);

        // PostgreSQL Trigger 9 automatically handles the notification to the seeker
        return back()->with('success', "Status updated to {$validated['status']}.");
    }

    public function create($jobId)
    {
        $this->authorize('create', Application::class);
        $job = Job::findOrFail($jobId);

        $existingApplication = Application::where('job_seeker_id', auth()->user()->user_id)
                                         ->where('posting_id', $jobId)
                                         ->first();

        if ($existingApplication) {
            return redirect()->route('jobs.show', $jobId)
                             ->with('error', 'You have already applied to this job.');
        }

        return view('applications.create', ['job' => $job]);
    }

    public function store(Request $request, $jobId)
    {
        $this->authorize('create', Application::class);
        $job = Job::findOrFail($jobId);

        $existingApplication = Application::where('job_seeker_id', auth()->user()->user_id)
                                         ->where('posting_id', $jobId)
                                         ->first();

        if ($existingApplication) {
            return redirect()->route('jobs.show', $jobId)
                             ->with('error', 'You have already applied to this job.');
        }

        $validated = $request->validate([
            'cover_letter' => 'required|string|min:50|max:2000',
        ]);

        Application::create([
            'job_seeker_id' => auth()->user()->user_id,
            'posting_id'    => $jobId,
            'cover_text'    => $validated['cover_letter'],
            'applied_at'    => now(),
            'status'        => 'Pending',
        ]);

        return redirect()->route('applications.index')
                         ->with('success', 'Application submitted successfully!');
    }

    public function index(Request $request)
    {
        $query = Application::where('job_seeker_id', auth()->user()->user_id);

        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        $applications = $query->with('job', 'job.employer')
                              ->orderBy('applied_at', 'desc')
                              ->orderBy('application_id', 'desc')
                              ->paginate(10);

        return view('applications.index', [
            'applications' => $applications,
            'statusFilter' => $request->input('status', 'all'),
        ]);
    }

    public function show($id)
    {
        $application = Application::with('job', 'job.employer', 'user')->findOrFail($id);
        $this->authorize('view', $application);

        return view('applications.show', ['application' => $application]);
    }

    public function confirmWithdraw($id)
    {
        $application = Application::findOrFail($id);
        $this->authorize('withdraw', $application);
        return view('applications.withdraw', ['application' => $application]);
    }

    public function withdraw(Request $request, $id)
    {
        $application = Application::findOrFail($id);
        $this->authorize('withdraw', $application);
        $application->update(['status' => 'Withdrawn']);
        return redirect()->route('applications.index')->with('success', 'Withdrawn successfully.');
    }

    public function destroy($id)
    {
        $application = Application::findOrFail($id);
        $this->authorize('delete', $application);
        if ($application->status === 'Pending') {
            return redirect()->route('applications.index')->with('error', 'Cannot delete a pending application.');
        }
        $application->delete();
        return redirect()->route('applications.index')->with('success', 'Deleted successfully.');
    }
}