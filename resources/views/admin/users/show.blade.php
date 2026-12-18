@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h1 class="h3 fw-bold mb-3">View User</h1>

    <div class="card shadow-sm">
        <div class="card-body">
            <div class="mb-3">
                <strong>ID:</strong> {{ $user->user_id }}
            </div>
            <div class="mb-3">
                <strong>Name:</strong> {{ $user->name }}
            </div>
            <div class="mb-3">
                <strong>Email:</strong> {{ $user->email }}
            </div>
            <div class="mb-3">
                <strong>Role:</strong> {{ ucfirst(str_replace('_', ' ', $user->role)) }}
            </div>
            <div class="mb-3">
                <strong>Member Since:</strong> {{ \Carbon\Carbon::parse($user->created_at)->format('F j, Y') }}
            </div>
        </div>
        <div class="card-footer">
            <a href="{{ route('admin.users.index') }}" class="btn btn-secondary">Back to Users</a>
            <a href="{{ route('admin.users.edit', $user->user_id) }}" class="btn btn-warning">Edit User</a>
        </div>
    </div>
</div>
@endsection