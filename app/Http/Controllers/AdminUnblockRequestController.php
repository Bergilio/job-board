<?php

namespace App\Http\Controllers;

use App\Models\UnblockRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class AdminUnblockRequestController extends Controller
{
    public function __construct()
    {
        // ONLY ADMIN ACCESS
        $this->middleware('admin');
    }
    public function index()
    {
        // LISTS: PENDING REQUESTS FIRST
        $requests = UnblockRequest::with('user')
            ->orderByRaw("CASE WHEN status = 'Pending' THEN 0 ELSE 1 END")
            ->orderByDesc('created_at')
            ->paginate(20);

        return view('admin.unblock.index', compact('requests'));
    }

    public function show($id)
    {
        $request = UnblockRequest::with(['user', 'reviewer'])->findOrFail($id);

        return view('admin.unblock.show', compact('request'));
    }

    public function approve($id)
    {
        $req = UnblockRequest::with('user')->findOrFail($id);

        if ($req->status !== 'Pending') {
            return back()->with('error', 'This request was already reviewed.');
        }

        DB::transaction(function () use ($req) {
            //UPADTE REQUEST STATUS
            $req->status = 'Approved';
            $req->reviewed_at = now();
            $req->reviewed_by = Auth::user()->user_id;
            $req->save();

            //UNBLOCK USER
            DB::table('blocked_users')
                ->where('user_id', $req->user_id)
                ->delete();
        });

        return redirect()->route('admin.unblock.index')
            ->with('success', 'User unblocked successfully.');
    }

    public function reject($id)
    {
        $req = UnblockRequest::findOrFail($id);

        if ($req->status !== 'Pending') {
            return back()->with('error', 'This request was already reviewed.');
        }

        //UPDATE REQUEST STATUS
        $req->status = 'Denied';
        $req->reviewed_at = now();
        $req->reviewed_by = Auth::user()->user_id;
        $req->save();

        return redirect()->route('admin.unblock.index')
            ->with('success', 'Unblock request rejected.');
    }
}