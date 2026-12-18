<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Job;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{

    public function show($id)
    {

        $user = User::with([
            'jobSeeker',
            'jobSeeker.experience',
            'jobSeeker.education',
            'jobSeeker.skills',
            'employer'
        ])->findOrFail($id);

        $jobs = [];
        if ($user->role === 'Employer') {
            $jobs = Job::where('employer_id', $id)
                        ->where('status', 'Open')
                        ->orderBy('posted_at', 'desc')
                        ->get();
        }

        return view('profile.show', compact('user', 'jobs'));
    }


    public function edit()
    {
        $user = Auth::user()->load(['jobSeeker', 'employer']);

        return view('profile.edit', compact('user'));
    }

    public function updateCv(Request $request)
    {
        $request->validate([
            'cv_file' => 'required|file|mimes:pdf|max:5120', 
        ]);

        $user = Auth::user();

        if ($request->hasFile('cv_file')) {
            // Delete old file if exists
            if ($user->jobSeeker && $user->jobSeeker->resume) {
                Storage::disk('public')->delete($user->jobSeeker->resume);
            }

            $path = $request->file('cv_file')->store('cvs', 'public');

            $user->jobSeeker()->updateOrCreate(
                ['user_id' => $user->user_id],
                ['resume' => $path]
            );

            return back()->with('success', 'Resume uploaded successfully!');
        }

        return back()->with('error', 'No file detected.');
    }


    public function update(Request $request)
    {
        $user = Auth::user();

        $rules = [
            'name' => 'required|string|max:255',
            'bio' => 'nullable|string|max:1000',
            'contact' => 'nullable|string|max:50',
            'picture' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ];

        // 2. Role-Specific Validation
        if ($user->role === 'JobSeeker') {
            $rules['open_to_work'] = 'boolean';
        } elseif ($user->role === 'Employer') {
            $rules['company_name'] = 'required|string|max:255';
            $rules['website'] = 'nullable|url|max:255';
            $rules['industry'] = 'nullable|string|max:255';
        }

        $validated = $request->validate($rules);

        try {
            DB::transaction(function () use ($user, $validated, $request) {
                
                $user->name = $validated['name'];
                $user->bio = $validated['bio'] ?? null;
                $user->contact = $validated['contact'] ?? null;

                // Profile Picture Upload
                if ($request->hasFile('picture')) {
                    // Delete old picture if exists
                    if ($user->picture) {
                        Storage::disk('public')->delete($user->picture);
                    }
                    // Save new picture
                    $path = $request->file('picture')->store('profile_pictures', 'public');
                    $user->picture = $path;
                }

                $user->save();

                if ($user->role === 'JobSeeker') {
                    $user->jobSeeker->update([
                        'open_to_work' => $request->has('open_to_work')
                    ]);
                } 
                elseif ($user->role === 'Employer') {
                    $user->employer->update([
                        'company_name' => $validated['company_name'],
                        'website' => $validated['website'],
                        'industry' => $validated['industry'],
                    ]);
                }
            });

            return redirect()->route('profile.show', $user->user_id)
                             ->with('success', 'Profile updated successfully!');

        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Update failed: ' . $e->getMessage()]);
        }
    }

    public function confirmDelete()
    {
        return view('profile.delete');
    }

    public function deleteAccount(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'password' => ['required', 'current_password'],
        ]); // Validate current password

        $picturePath = $user->picture; // Store picture path before deletion
        $resumePath = ($user->role === 'JobSeeker' && $user->jobSeeker) ? $user->jobSeeker->resume : null; // If JobSeeker, get resume path

        DB::transaction(function () use ($user) {
            $user->delete();
        }); // Cascade deletes related models

        if($picturePath) {
            Storage::disk('public')->delete($picturePath);
        } // Delete profile picture
        if($resumePath) {
            Storage::disk('public')->delete($resumePath);
        } // Delete resume if JobSeeker

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home')->with('success', 'Your account has been deleted.');
    }

}