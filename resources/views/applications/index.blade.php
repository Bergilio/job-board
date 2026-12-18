@extends('layouts.app')

@section('content')
<div class="applications-container">
    <h1>My Applications</h1>
    
    <!-- Status Filter -->
    <div class="filter-group">
        <a href="{{ route('applications.index') }}" class="filter-btn {{ $statusFilter === 'all' ? 'active' : '' }}">
            All
        </a>
        <a href="{{ route('applications.index', ['status' => 'Pending']) }}" class="filter-btn {{ $statusFilter === 'Pending' ? 'active' : '' }}">
            Pending
        </a>
        <a href="{{ route('applications.index', ['status' => 'Accepted']) }}" class="filter-btn {{ $statusFilter === 'Accepted' ? 'active' : '' }}">
            Accepted
        </a>
        <a href="{{ route('applications.index', ['status' => 'Rejected']) }}" class="filter-btn {{ $statusFilter === 'Rejected' ? 'active' : '' }}">
            Rejected
        </a>
        <a href="{{ route('applications.index', ['status' => 'Withdrawn']) }}" class="filter-btn {{ $statusFilter === 'Withdrawn' ? 'active' : '' }}">
            Withdrawn
        </a>
    </div>
    
    @if ($applications->count() > 0)
        <div class="applications-list">
            @foreach ($applications as $application)
                <div class="application-card">
                    <div class="card-header">
                        <h3>
                            <a href="{{ route('applications.show', $application->application_id) }}">
                                {{ $application->job->title }}
                            </a>
                        </h3>
                        <span class="status status-{{ strtolower($application->status) }}">
                            {{ $application->status }}
                        </span>
                    </div>
                    
                    <p class="company">{{ $application->job->employer->company_name }}</p>
                    
                    <p class="meta">
                        <span class="location">📍 {{ $application->job->location }}</span>
                        <span class="date">📅 {{ \Carbon\Carbon::parse($application->applied_at)->format('d/m/Y') }}</span>
                    </p>
                    
                    <div class="card-actions">
                        <a href="{{ route('applications.show', $application->application_id) }}" class="btn-view">
                            View Details
                        </a>
                        
                        @if ($application->status === 'Pending')
                            <a href="{{ route('applications.withdraw-form', $application->application_id) }}" class="btn-withdraw">
                                Withdraw
                            </a>
                        @else
                            <form method="POST" action="{{ route('applications.destroy', $application->application_id) }}" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-delete" onclick="return confirm('Delete this application?')">
                                    Delete
                                </button>
                            </form>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
        
        <!-- Pagination -->
        <div class="pagination">
            {{ $applications->links() }}
        </div>
    @else
        <div class="no-applications">
            <p>You haven't applied to any jobs yet.</p>
            <a href="{{ route('jobs.index') }}" class="btn-primary">Browse Jobs</a>
        </div>
    @endif
</div>

<style>
.applications-container {
    max-width: 900px;
    margin: 0 auto;
    padding: 20px;
}

.filter-group {
    display: flex;
    gap: 10px;
    margin-bottom: 30px;
    flex-wrap: wrap;
}

.filter-btn {
    padding: 8px 16px;
    border: 2px solid #ddd;
    border-radius: 4px;
    text-decoration: none;
    color: #666;
    background: white;
    transition: all 0.3s;
}

.filter-btn:hover,
.filter-btn.active {
    border-color: #0066cc;
    background: #0066cc;
    color: white;
}

.applications-list {
    display: flex;
    flex-direction: column;
    gap: 15px;
}

.application-card {
    background: white;
    border: 1px solid #e0e0e0;
    border-radius: 8px;
    padding: 20px;
    transition: box-shadow 0.3s;
}

.application-card:hover {
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
}

.card-header {
    display: flex;
    justify-content: space-between;
    align-items: start;
    margin-bottom: 15px;
}

.card-header h3 {
    margin: 0;
}

.card-header h3 a {
    color: #0066cc;
    text-decoration: none;
}

.card-header h3 a:hover {
    text-decoration: underline;
}

.status {
    display: inline-block;
    padding: 6px 12px;
    border-radius: 20px;
    font-size: 0.85em;
    font-weight: bold;
}

.status-pending {
    background: #fff3cd;
    color: #856404;
}

.status-accepted {
    background: #d4edda;
    color: #155724;
}

.status-rejected {
    background: #f8d7da;
    color: #721c24;
}

.status-withdrawn {
    background: #e2e3e5;
    color: #383d41;
}

.company {
    color: #666;
    margin: 5px 0;
}

.meta {
    display: flex;
    gap: 15px;
    font-size: 0.9em;
    color: #999;
    margin: 10px 0;
}

.card-actions {
    display: flex;
    gap: 10px;
    margin-top: 15px;
    padding-top: 15px;
    border-top: 1px solid #eee;
}

.btn-view,
.btn-withdraw,
.btn-delete {
    padding: 8px 16px;
    border-radius: 4px;
    text-decoration: none;
    border: none;
    cursor: pointer;
    font-size: 0.9em;
}

.btn-view {
    background: #0066cc;
    color: white;
}

.btn-view:hover {
    background: #0052a3;
}

.btn-withdraw {
    background: #f39c12;
    color: white;
}

.btn-withdraw:hover {
    background: #e67e22;
}

.btn-delete {
    background: #e74c3c;
    color: white;
}

.btn-delete:hover {
    background: #c0392b;
}

.no-applications {
    text-align: center;
    padding: 40px 20px;
    color: #666;
}

.btn-primary {
    display: inline-block;
    background: #27ae60;
    color: white;
    padding: 12px 24px;
    border-radius: 4px;
    text-decoration: none;
    margin-top: 15px;
}

.btn-primary:hover {
    background: #229954;
}
</style>
@endsection
