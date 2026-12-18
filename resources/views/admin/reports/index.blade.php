@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h1>Content Reports Management</h1>
    <p class="text-muted">Review and manage reported content</p>

    <div class="card">
        <div class="card-body">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Reason</th>
                        <th>Submitted By</th>
                        <th>Target User</th>
                        <th>Status</th>
                        <th>Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($reports as $report)
                    <tr>
                        <td>{{ $report->report_id }}</td>
                        <td>{{ $report->reason }}</td>
                        <td>{{ $report->submitter_name }}</td>
                        <td>{{ $report->target_name ?? 'N/A' }}</td>
                        <td>
                            <span class="badge bg-{{ $report->status === 'Pending' ? 'warning' : ($report->status === 'Resolved' ? 'success' : 'secondary') }}">
                                {{ $report->status }}
                            </span>
                        </td>
                        <td>{{ $report->created_at }}</td>
                        <td>
                            <a href="{{ route('admin.reports.show', $report->report_id) }}" class="btn btn-sm btn-primary">
                                Review
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted">No reports found</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>

            {{ $reports->links() }}
        </div>
    </div>
</div>
@endsection