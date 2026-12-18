<?php

namespace App\Http\Controllers;

use App\Models\Report;
use App\Models\Job;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class AdminReportController extends Controller
{

    public function index()
    {
        $reports = DB::table('report')
            ->join('users as submitter', 'report.submitter_id', '=', 'submitter.user_id')
            ->leftJoin('users as target', 'report.target_user_id', '=', 'target.user_id')
            ->select(
                'report.*',
                'submitter.username as submitter_name',
                'target.username as target_name'
            )
            ->orderBy('report.created_at', 'desc')
            ->paginate(15);

        return view('admin.reports.index', compact('reports'));
    }


    public function show($id)
    {
        $report = DB::table('report')
            ->join('users as submitter', 'report.submitter_id', '=', 'submitter.user_id')
            ->leftJoin('users as target', 'report.target_user_id', '=', 'target.user_id')
            ->where('report.report_id', $id)
            ->select(
                'report.*',
                'submitter.username as submitter_name',
                'submitter.email as submitter_email',
                'target.username as target_name',
                'target.email as target_email'
            )
            ->first();

        if (!$report) {
            return redirect()->route('admin.reports.index')
                ->with('error', 'Report not found.');
        }

        $jobPosting = null;
        if ($report->target_user_id) {
            $jobPosting = DB::table('job_posting')
                ->where('employer_id', $report->target_user_id)
                ->orderBy('posted_at', 'desc')
                ->first();
        }

        return view('admin.reports.show', compact('report', 'jobPosting'));
    }

    public function updateStatus(Request $request, $id)
    {
    $request->validate([
        'status' => 'required|in:Reviewed,Resolved,Dismissed'
    ]);

    DB::table('report')
        ->where('report_id', $id)
        ->update(['status' => $request->status]);

    return redirect()->route('admin.reports.index')
        ->with('success', 'Report status updated to ' . $request->status);
    }

    public function deleteContent(Request $request, $id)
{
    $report = DB::table('report')->where('report_id', $id)->first();

    if (!$report) {
        return redirect()->route('admin.reports.index')
            ->with('error', 'Report not found.');
    }

    $request->validate([
        'action' => 'required|in:delete_job,delete_user'
    ]);

    try {
        DB::beginTransaction();

        if ($request->action === 'delete_job') {
           
            $jobPosting = DB::table('job_posting')
                ->where('employer_id', $report->target_user_id)
                ->first();

            if ($jobPosting) {
                DB::statement("SET LOCAL app.current_user_id = " . $report->target_user_id);
                
                DB::table('job_posting')
                    ->where('posting_id', $jobPosting->posting_id)
                    ->update(['status' => 'Removed']);
                
                $message = 'Job posting removed successfully.';
            } else {
                $message = 'No job posting found to remove.';
            }
        } elseif ($request->action === 'delete_user') {
            DB::statement("SET LOCAL app.current_user_id = " . $report->target_user_id);
            
            DB::table('users')
                ->where('user_id', $report->target_user_id)
                ->delete();
            
            $message = 'User account deleted successfully.';
        }

        DB::table('report')
            ->where('report_id', $id)
            ->update(['status' => 'Resolved']);

        DB::commit();

        return redirect()->route('admin.reports.index')
            ->with('success', $message);

    } catch (\Exception $e) {
        DB::rollBack();
        return redirect()->back()
            ->with('error', 'Failed to delete content: ' . $e->getMessage());
    }
}
}