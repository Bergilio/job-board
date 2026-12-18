<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Job;
use App\Models\Notification;
use App\Models\NotificationJobExpiring;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class CheckJobExpiring extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'jobs:check-expiry';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Check for jobs expiring in 3 days and notify employers';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        // 1. Define "Soon" (3 days from today)
        $daysNotice = 3;
        $targetDate = Carbon::now()->addDays($daysNotice)->toDateString();
        
        $this->info("Checking for jobs expiring on: {$targetDate}");

        // 2. Find OPEN jobs expiring exactly on that date
        $jobs = Job::whereDate('application_deadline', $targetDate)
                   ->where('status', 'Open') // Only notify if it's still open
                   ->get();

        $count = 0;

        foreach ($jobs as $job) {
            // 3. DUPLICATE CHECK
            // Ensure we haven't already created a notification for this specific job
            // This prevents spam if the command runs twice in one day
            $alreadyNotified = NotificationJobExpiring::where('posting_id', $job->posting_id)->exists();

            if (!$alreadyNotified) {
                
                DB::transaction(function () use ($job) {
                    // A. Create Parent Notification
                    $notification = new Notification();
                    $notification->user_id = $job->employer_id;
                    $notification->created_at = now();
                    $notification->save();

                    // B. Create Child Notification
                    $expiry = new NotificationJobExpiring();
                    $expiry->notification_id = $notification->notification_id; // Link to parent
                    $expiry->posting_id = $job->posting_id;
                    $expiry->save();
                });

                $this->info("Sent notification for Job ID: {$job->posting_id}");
                $count++;
            }
        }

        if ($count === 0) {
            $this->info("No expiring jobs found.");
        } else {
            $this->info("Success! Sent {$count} notifications.");
        }
    }
}