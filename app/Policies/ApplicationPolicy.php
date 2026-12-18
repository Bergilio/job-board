<?php
namespace App\Policies;
use App\Models\User;
use App\Models\Application;

class ApplicationPolicy
{
    // Only job seekers can apply to jobs
    public function create(User $user)
    {
        return $user->role === 'JobSeeker';
    }
    
    // Only the applicant can view their own application
    public function view(User $user, Application $application)
    {
        return $user->user_id === $application->job_seeker_id;
    }
    
    // Only the applicant can withdraw their application
    public function withdraw(User $user, Application $application)
    {
        return $user->user_id === $application->job_seeker_id;
    }
    
    // Only the applicant can delete their application
    public function delete(User $user, Application $application)
    {
        return $user->user_id === $application->job_seeker_id;
    }
}
