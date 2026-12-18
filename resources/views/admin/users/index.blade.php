@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h1 class="h3 fw-bold mb-3">Manage Users</h1>
    <p class="text-muted mb-4">Search, view, and edit user accounts.</p>

    <div class="mb-3 text-end">
        <a href="{{ route('admin.users.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle-fill me-1"></i> Create New User
        </a>
    </div>

    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('admin.users.index') }}">
                <div class="row g-3">
                    <div class="col-md-6">
                        <input type="text" name="search" class="form-control" placeholder="Search by name or email" value="{{ $search ?? '' }}">
                    </div>
                    <div class="col-md-4">
                        <select name="role" class="form-select">
                            <option value="">All Roles</option>
                            <option value="admin" {{ ($role ?? '') =='admin' ? 'selected' : ''}}>Admin</option>
                            <option value="employer" {{ ($role ?? '') =='employer' ? 'selected' : ''}}>Employer</option>
                            <option value="job_seeker" {{ ($role ?? '') =='job_seeker' ? 'selected' : ''}}>Job Seeker</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <button type="submit" class="btn btn-primary w-100">Filter</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <style>
        .icon-btn {
            cursor: pointer;
            text-decoration: none;
            transition: all 0.2s ease;
            display: inline-block;
        }
        .icon-view{color: #0dcaf0;}
        .icon-view:hover{opacity: 0.7; transform: scale(1.2);}
        .icon-edit{color: #ffc107;}
        .icon-edit:hover{opacity: 0.7; transform: scale(1.2);}
        .icon-delete{color: #dc3545;}
        .icon-delete:hover{opacity: 0.7; transform: scale(1.2);}
        .icon-block{color: #dc3545;}
        .icon-block:hover{opacity: 0.7; transform: scale(1.2);}
        .icon-unblock{color: #198754;}
        .icon-unblock:hover{opacity: 0.7; transform: scale(1.2);}
    </style>

    <div class="card shadow-sm">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($users as $user)
                            <tr>
                                <td>{{ $user->user_id }}</td>
                                <td>{{ $user->name }}</td>
                                <td>{{ $user->email }}</td>
                                <td>{{ ucfirst(str_replace('_', ' ', $user->role)) }}</td>
                                <td>
                                    <a href="{{ route('admin.users.show', $user->user_id) }}" class="icon-btn icon-view me-2" title="View">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <a href="{{ route('admin.users.edit', $user->user_id) }}" class="icon-btn icon-edit me-2" title="Edit">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <form action="{{ route('admin.users.destroy', $user->user_id) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this user?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="border-0 bg-transparent icon-btn icon-delete me-2" title="Delete">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                    </form>
                                    @if(!$user->isBlocked())
                                        <form action="{{ route('admin.users.block', $user->user_id) }}" method="POST" class="d-inline" onsubmit="return confirm('Block this user?')">
                                            @csrf
                                            <button type="submit" class="border-0 bg-transparent icon-btn icon-block me-2" title="Block">
                                                <i class="bi bi-slash-circle"></i>
                                            </button>
                                        </form>
                                    @else
                                        <form action="{{ route('admin.users.unblock', $user->user_id) }}" method="POST" class="d-inline" onsubmit="return confirm('Unblock this user?')">
                                            @csrf
                                            <button type="submit" class="border-0 bg-transparent icon-btn icon-unblock" title="Unblock">
                                                <i class="bi bi-check-circle"></i>
                                            </button>
                                        </form>
                                    @endif
                                </td>
                                <td>
                                    @if($user->isBlocked())
                                        <span class="badge bg-danger">Blocked</span>
                                    @else
                                        <span class="badge bg-success">Active</span>
                                    @endif
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center">No users found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        <div class="card-footer">
            {{ $users->links() }}
        </div>
    </div>
</div>
@endsection
