<?php

namespace App\Http\Controllers;

use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NotificationController extends Controller
{
    public function index(Request $request)
    {
        $userId = Auth::id();
        $type = $request->query('type', 'all'); // Default to 'all'

        // 1. Base Query
        $query = Notification::where('user_id', $userId)
            ->with([
                'applicationStatus.application.job', 
                'applicationReceived.application.job',
                'jobExpiring.posting',
                'jobMatch.posting'
            ]);

        // 2. Apply Filters based on sidebar selection
        switch ($type) {
            case 'status':
                $query->has('applicationStatus');
                break;
            case 'applicants':
                $query->has('applicationReceived');
                break;
            case 'jobs':
                $query->has('jobMatch');
                break;
            case 'expiring':
                $query->has('jobExpiring');
                break;
            case 'unread':
                $query->whereNull('viewed_at');
                break;
        }

        $notifications = $query->orderBy('created_at', 'desc')->orderBy('notification_id', 'desc')->paginate(15);

        // 3. Calculate Counts for Sidebar (Optional but looks great)
        // We run separate counts to show the numbers in the sidebar even when filtering
        $base = Notification::where('user_id', $userId);
        
        $counts = [
            'all'        => (clone $base)->count(),
            'unread'     => (clone $base)->whereNull('viewed_at')->count(),
            'status'     => (clone $base)->has('applicationStatus')->count(),
            'applicants' => (clone $base)->has('applicationReceived')->count(),
            'jobs'       => (clone $base)->has('jobMatch')->count(),
            'expiring'   => (clone $base)->has('jobExpiring')->count(),
        ];

        return view('notifications.index', compact('notifications', 'counts', 'type'));
    }

    
    public function markAsRead($id)
    {
        $notification = Notification::where('user_id', Auth::id())->findOrFail($id);
        
        if (is_null($notification->viewed_at)) {
            $notification->viewed_at = now();
            $notification->save();
        }

        if ($notification->applicationStatus) {
            return redirect()->route('applications.show', $notification->applicationStatus->application_id);
        }
        if ($notification->applicationReceived) {
            $jobId = $notification->applicationReceived->application->posting_id;
            return redirect()->route('jobs.applicants', $jobId); 
        }
        if ($notification->jobExpiring) {
            return redirect()->route('jobs.show', $notification->jobExpiring->posting_id);
        }
        if ($notification->jobMatch) {
            return redirect()->route('jobs.show', $notification->jobMatch->posting_id);
        }

        return back();
    }

    public function markReadAndStay($id)
    {
        $notification = Notification::where('user_id', Auth::id())->findOrFail($id);
        
        if (is_null($notification->viewed_at)) {
            $notification->viewed_at = now();
            $notification->save();
        }

        return back()->with('success', 'Notification marked as read.');
    }

    public function markAllRead()
    {
        Notification::where('user_id', Auth::id())
            ->whereNull('viewed_at')
            ->update(['viewed_at' => now()]);
            
        return back()->with('success', 'All notifications marked as read.');
    }

    public function getUnreadCount()
    {
        $count = Notification::where('user_id', Auth::id())
            ->whereNull('viewed_at')
            ->count();
        return response()->json(['count' => $count]);
    }

    // Delete a single notification
    public function destroy($id)
    {
        // 1. Find the notification (Ensure it belongs to the logged-in user!)
        $notification = Notification::where('user_id', Auth::id())->findOrFail($id);

        // 2. Delete it
        $notification->delete();

        return back()->with('success', 'Notification removed.');
    }

    // Delete all read notifications
    public function clearAllRead()
    {
        Notification::where('user_id', Auth::id())
            ->whereNotNull('viewed_at') // Only delete ones we've seen
            ->delete();

        return back()->with('success', 'Read notifications cleared.');
    }
}