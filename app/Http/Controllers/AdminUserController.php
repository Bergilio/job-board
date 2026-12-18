<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\JobSeeker;
use App\Models\Employer;
use App\Models\BlockedUser;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Auth\Access\AuthorizationException;

class AdminUserController extends Controller
{
    public function index(Request $request){
        $search = $request->input('search');
        $role = $request->input('role');

        $dbRole = null;
        if($role){
            switch($role){
                case 'admin':
                    $dbRole = 'Administrator';
                    break;
                case 'employer':
                    $dbRole = 'Employer';
                    break;
                case 'job_seeker':
                    $dbRole = 'JobSeeker';
                    break;
            }
        }

        $users = User::query()
            ->when($search, function ($query, $search){
                $query->where('name', 'LIKE', "%$search%")->orWhere('email', 'LIKE', "%$search%");
            })
            ->when($dbRole, function ($query, $dbRole) {
                $query->where('role', $dbRole);
            })
            ->paginate(10)->withQueryString();

        return view('admin.users.index', compact('users', 'search', 'role'));
    }

    public function create(){
        return view('admin.users.create');
    }

    public function store(Request $request){
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'username' => 'required|string|max:255|unique:users',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'role' => 'required|in:admin,employer,job_seeker',
        ]);

        $roleMap = [
            'admin' => 'Administrator',
            'employer' => 'Employer',
            'job_seeker' => 'JobSeeker'
        ];
        $dbRole = $roleMap[$validated['role']];

        DB::transaction(function () use ($validated, $dbRole) {
            $user = User::create([
                'name' => $validated['name'],
                'username' => $validated['username'],
                'email' => $validated['email'],
                'password' => Hash::make($validated['password']),
                'role' => $dbRole,
            ]);

            if($dbRole === 'Employer'){
                Employer::create([
                    'user_id' => $user->user_id,
                    'company_name' => $user->name,
                ]);
            }
            elseif($dbRole === 'JobSeeker'){
                JobSeeker::create([
                    'user_id' => $user->user_id,
                    'open_to_work' => false,
                ]);
            }
        });
        return redirect()->route('admin.users.index')->with('admin_success', 'User created successfully.');
    }

    public function show($id){
        $user = User::findOrFail($id);
        return view('admin.users.show', compact('user'));
    }

    public function edit($id){
        $user = User::findOrFail($id);
        return view('admin.users.edit', compact('user'));
    }

    public function update(Request $request, $id){
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email',
            'role' => 'required|in:admin,employer,job_seeker',
        ]);

        $user = User::findOrFail($id);
        $originalRole = $user->role;

        $roleMap = [
            'admin' => 'Administrator',
            'employer' => 'Employer',
            'job_seeker' => 'JobSeeker'
        ];

        $newRole = $roleMap[$validated['role']];

        DB::transaction(function () use ($user, $validated, $newRole, $originalRole) {
            $user->update([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'role' => $newRole,
            ]);

            if($newRole !== $originalRole){
                if($originalRole === 'Employer'){
                    DB::statement("SET SESSION \"app.current_user_id\" = {$user->user_id}");

                    DB::table('job_posting')
                        ->where('employer_id', $user->user_id)
                        ->whereIn('status', ['Open', 'Draft'])
                        ->update(['status' => 'Removed']);
                }
                elseif($originalRole === 'JobSeeker'){
                    JobSeeker::where('user_id', $user->user_id)->delete();
                }
            }

            if($newRole === 'Employer'){
                Employer::firstOrCreate([
                    'user_id' => $user->user_id,
                ], ['company_name' => $user->name]);
            }
            elseif($newRole === 'JobSeeker'){
                JobSeeker::firstOrCreate([
                    'user_id' => $user->user_id,
                ], ['open_to_work' => false]);
            }
        });

        return redirect()->route('admin.users.index')->with('success', 'User updated with success.');
    }

    public function destroy($id){
        $user = User::findOrFail($id);
        $this->authorize('delete', $user);

        if($user->role === 'Employer'){
            DB::statement("SET SESSION \"app.current_user_id\" = {$user->user_id}");
        }
        else{
            DB::statement("SET SESSION \"app.current_user_id\" = " . Auth::user()->user_id);
        }

        DB::transaction(function () use ($user) {
            if($user->role === 'Employer'){
                Employer::where('user_id', $user->user_id)->delete();
            }
            elseif($user->role === 'JobSeeker'){
                JobSeeker::where('user_id', $user->user_id)->delete();
            }
            $user->delete();
        });

        return redirect()->route('admin.users.index')->with('success', 'User deleted successfully.');
    }

    public function block($id){
        $user = User::findOrFail($id);
        $this->authorize('update', $user);

        BlockedUser::firstOrCreate(['user_id' => $user->user_id], ['reason' => "Blocked by administrator"]);

        return redirect()->route('admin.users.index')->with('success', 'User blocked successfully.');
    }

    public function unblock($id){
        $user = User::findOrFail($id);
        $this->authorize('update', $user);

        BlockedUser::where('user_id', $user->user_id)->delete();

        return redirect()->route('admin.users.index')->with('success', 'User unblocked successfully.');
    }
}
