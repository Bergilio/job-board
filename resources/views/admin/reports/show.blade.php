@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Report #{{ $report->report_id }}</h1>
        <a href="{{ route('admin.reports.index') }}" class="btn btn-secondary">← Back to Reports</a>
    </div>

    

    <div class="row">
    
        <div class="col-md-6">
            <div class="card mb-4">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">Report Details</h5>
                </div>
                <div class="card-body">
                    <p><strong>Reason:</strong> {{ $report->reason }}</p>
                    <p><strong>Details:</strong> {{ $report->details ?? 'No additional details provided' }}</p>
                    <p><strong>Status:</strong> 
                        <span class="badge bg-{{ $report->status === 'Pending' ? 'warning' : ($report->status === 'Resolved' ? 'success' : 'secondary') }}">
                            {{ $report->status }}
                        </span>
                    </p>
                    <p><strong>Submitted:</strong> {{ $report->created_at }}</p>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card mb-4">
                <div class="card-header bg-info text-white">
                    <h5 class="mb-0">Users Involved</h5>
                </div>
                <div class="card-body">
                    <p><strong>Submitted By:</strong><br>
                        {{ $report->submitter_name }}<br>
                        <small class="text-muted">{{ $report->submitter_email }}</small>
                    </p>
                    <hr>
                    <p><strong>Target User:</strong><br>
                        {{ $report->target_name ?? 'N/A' }}<br>
                        <small class="text-muted">{{ $report->target_email ?? '' }}</small>
                    </p>
                </div>
            </div>
        </div>
    </div>


    <div class="card mb-4">
        <div class="card-header bg-warning">
            <h5 class="mb-0">Administrative Actions</h5>
        </div>
        <div class="card-body">
            <div class="row">

                <div class="col-md-6">
                    <h6>Update Report Status</h6>
                    <form action="{{ route('admin.reports.updateStatus', $report->report_id) }}" method="POST" id="statusForm">
                        @csrf
                        <div class="mb-3">
                            <select name="status" class="form-select" required>
                                <option value="Reviewed" {{ $report->status === 'Reviewed' ? 'selected' : '' }}>Reviewed</option>
                                <option value="Resolved" {{ $report->status === 'Resolved' ? 'selected' : '' }}>Resolved</option>
                                <option value="Dismissed" {{ $report->status === 'Dismissed' ? 'selected' : '' }}>Dismissed</option>
                            </select>
                        </div>
                        <button type="submit" class="btn btn-primary">Update Status</button>
                    </form>
                </div>

                <div class="col-md-6">
                    <h6>Remove Inappropriate Content</h6>
                    <form action="{{ route('admin.reports.deleteContent', $report->report_id) }}" method="POST" onsubmit="return confirm('Are you sure? This action cannot be undone!');">
                        @csrf
                        @method('DELETE')
                        <div class="mb-3">
                            <select name="action" class="form-select" required>
                                <option value="">Select action...</option>
                                <option value="delete_job">Delete Job Posting</option>
                                <option value="delete_user">Delete User Account</option>
                            </select>
                        </div>
                        <button type="submit" class="btn btn-danger">Delete Content</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    @if($jobPosting)
    <div class="card">
        <div class="card-header bg-secondary text-white">
            <h5 class="mb-0">Related Job Posting</h5>
        </div>
        <div class="card-body">
            <h6>{{ $jobPosting->title }}</h6>
            <p><small class="text-muted">Posted: {{ $jobPosting->posted_at }}</small></p>
            <p>{{ Str::limit($jobPosting->description, 200) }}</p>
            <a href="{{ route('jobs.show', $jobPosting->posting_id) }}" class="btn btn-sm btn-outline-primary" target="_blank">
                View Full Job Posting
            </a>
        </div>
    </div>
    @endif
</div>

<script>
document.getElementById('statusForm').addEventListener('submit', function(e) {
    const button = this.querySelector('button[type="submit"]');
    
    if (button.disabled) {
        e.preventDefault();
        return false;
    }
    
    button.disabled = true;
    button.textContent = 'Updating...';
});
</script>

@endsection