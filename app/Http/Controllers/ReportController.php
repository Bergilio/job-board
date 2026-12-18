<?php

namespace App\Http\Controllers;

use App\Models\Report;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReportController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'posting_id' => 'required|exists:job_posting,posting_id',
            'reason' => 'required|string',
            'details' => 'nullable|string'
        ]);

        $posting = \DB::table('job_posting')->where('posting_id', $request->posting_id)->first();

        Report::create([
            'submitter_id' => Auth::id(),
            'target_user_id' => $posting->employer_id,
            'reason' => $request->reason,
            'details' => $request->details,
            'status' => 'Pending'
        ]);

        return redirect()->back()->with('success', 'Report submitted successfully!');
    }
}