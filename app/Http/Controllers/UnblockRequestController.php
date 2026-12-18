<?php

namespace App\Http\Controllers;

use App\Models\UnblockRequest;
use App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UnblockRequestController extends Controller
{
    public function create()
    {
        $userId = Auth::user()->user_id;

        $pending = UnblockRequest::where('user_id', $userId)
            ->where('status', 'Pending')
            ->latest('created_at')
            ->first();

        return view('unblock.create', compact('pending'));
    }

    public function store(Request $request)
    {
        $userId = Auth::user()->user_id;

        $request->validate([
            'reason' => 'required|string|max:2000',
        ]);

        $exists = UnblockRequest::where('user_id', $userId)
            ->where('status', 'Pending')
            ->exists();

        if ($exists) {
            return back()->with('error', 'You already have a pending unblock request.');
        }

        UnblockRequest::create([
            'user_id' => $userId,
            'reason' => $request->reason,
            'status' => 'Pending',
            'created_at' => now(),
        ]);

        return redirect()->route('unblock.create')->with('success', 'Unblock request submitted successfully!');
    }
}