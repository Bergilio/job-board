<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\JobSeeker;
use App\Models\Employer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class RegisterController extends Controller
{
    public function showRegistrationForm()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        // 1. Base Validation (Common Fields from Step 2 of your drawing)
        $rules = [
            'name' => 'required|string|max:255',
            'username' => 'required|string|max:255|unique:users',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8',
            'confirm_password' => 'required|same:password', 
            'user_role' => 'required|in:seeker,employer',
            'contact' => 'nullable|string|max:50', // NEW: Added Contact field
        ];

        // 2. Conditional Validation (Step 3 of your drawing - Employers Only)
        if ($request->user_role === 'employer') {
            $rules['company_name'] = 'required|string|max:255'; // Required for DB
            $rules['industry'] = 'nullable|string|max:255';
            $rules['website'] = 'nullable|url|max:255';
            $rules['founded_date'] = 'nullable|date';
        }

        $validated = $request->validate($rules);

        // 3. Map OpenAPI Role to DB Enum
        $dbRole = match ($validated['user_role']) {
            'seeker' => 'JobSeeker',
            'employer' => 'Employer',
        };

        try {
            // 4. Transaction
            DB::transaction(function () use ($request, $validated, $dbRole) {
                
                // A. Create Base User (Includes the new Contact field)
                $user = User::create([
                    'name' => $validated['name'],
                    'username' => $validated['username'],
                    'email' => $validated['email'],
                    'password' => Hash::make($validated['password']),
                    'role' => $dbRole,
                    'contact' => $validated['contact'] ?? null,
                    'created_at' => now(),
                ]);

                // B. Create Subtype
                if ($dbRole === 'JobSeeker') {
                    JobSeeker::create([
                        'user_id' => $user->user_id,
                        'open_to_work' => false, 
                        'resume' => null
                    ]);
                } else {
                    // Employer: Save specific fields from Step 3
                    Employer::create([
                        'user_id' => $user->user_id,
                        'company_name' => $validated['company_name'], // Distinct from user name
                        'industry' => $validated['industry'] ?? null,
                        'website' => $validated['website'] ?? null,
                        'founded_date' => $validated['founded_date'] ?? null,
                    ]);
                }

                // C. Login
                Auth::login($user);
            });

            // 5. Redirect to Homepage/Dashboard
            return redirect('/')->with('success', 'Account created successfully!');

        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Database Error: ' . $e->getMessage()])->withInput();
        }
    }
}