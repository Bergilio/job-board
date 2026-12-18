@extends('layouts.app')

@section('content')
<div class="container py-4">

    <h1 class="h3 fw-bold mb-3">Admin Dashboard</h1>
    <p class="text-muted mb-4">Platform overview and quick actions.</p>

    <div class="row g-4 mb-4">
        <div class="col-md-4">
            <div class="card shadow-sm p-3">
                <h5 class="fw-bold mb-1">Total users</h5>
                <span class="display-6">{{ $totalUsers }}</span>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card shadow-sm p-3">
                <h5 class="fw-bold mb-1">Open job postings</h5>
                <span class="display-6">{{ $openJobs }}</span>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card shadow-sm p-3">
                <h5 class="fw-bold mb-1">Pending job postings</h5>
                <span class="display-6">{{ $pendingJobs }}</span>
            </div>
        </div>
        
    </div>

    <div class="row g-4">
        <div class="col-md-4">
            <div class="card shadow-sm p-3">
                <h5 class="fw-bold">Manage Users</h5>
                <p class="text-muted small">Search, view and edit user accounts.</p>
                <a href="/admin/users" class="btn btn-outline-primary btn-sm">Go to users</a>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card shadow-sm p-3">
                <h5 class="fw-bold">Review Job Postings</h5>
                <p class="text-muted small">Approve or remove job postings.</p>
                <a href="/admin/postings" class="btn btn-outline-primary btn-sm">Go to postings</a>
            </div>
        </div>
        <div class="col-md-4">
        <div class="card shadow-sm p-3">
            <h5 class="fw-bold">Review Reports</h5>
            <p class="text-muted small">Review and manage reported content.</p>
            <a href="{{ route('admin.reports.index') }}" class="btn btn-outline-primary btn-sm">Go to reports</a>
        </div>
        </div>
    </div>

</div>
@endsection
