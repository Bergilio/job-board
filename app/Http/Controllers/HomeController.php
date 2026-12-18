<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;

use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Models\Job;
use App\Models\Application;

class HomeController extends Controller
{
    public function index()
    {
        // // Visitor / Public Home
        if (!Auth::check()) {

            $activeJobs = Job::where('status', 'Open')->count();
            $studentsPlaced = Application::where('status', 'Accepted')->count();
            $jobSeekers = User::where('role', 'JobSeeker')->count();

            return view('pages.home.public')->with([
                'activeJobs' => $activeJobs,
                'studentsPlaced' => $studentsPlaced,
                'jobSeekers' => $jobSeekers,
            ]);
        }

        $user = Auth::user();

        switch($user->role) {

            // Job_Seeker Home
            case 'JobSeeker':
                $applications = Application::where('job_seeker_id', $user->user_id)
                    ->orderBy('applied_at', 'desc')
                    ->take(5)
                    ->get();

                return view('pages.home.job_seeker')->with([
                    'user' => $user,
                    'applications' => $applications,
                ]);

            // Employer Home
            case 'Employer':
                $jobPostings = Job::where('employer_id', $user->user_id)
                    ->orderBy('posted_at', 'desc')
                    ->take(5)
                    ->get();
                    
                return view('pages.home.employer')->with([
                    'user' => $user,
                    'jobPostings' => $jobPostings,
                ]);

            // Administrator Home
            case 'Administrator':

                $totalUsers = User::count();
                $draftJobs = Job::where('status', 'Draft')->count();
                $openJobs = Job::where('status', 'Open')->count();
                
                return view('pages.home.admin')->with([
                    'user' => $user,
                    'totalUsers' => $totalUsers,
                    'pendingJobs' => $draftJobs,
                    'openJobs' => $openJobs,
                ]);

            default:
                return redirect()->route('home');
        }
    }
}

