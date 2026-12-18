@extends('layouts.app')

@section('content')
<div class="application-detail-container">
    <div class="app-header">
        <div>
            <h1>{{ $application->job->title }}</h1>
            <p class="company">{{ $application->job->employer->company_name }}</p>
        </div>
        <span class="status status-{{ strtolower($application->status) }}">
            {{ $application->status }}
        </span>
    </div>
    
    <div class="app-details">
        <div class="section">
            <h2>Job Details</h2>
            <p><strong>Location:</strong> {{ $application->job->location }}</p>
            <p><strong>Job Type:</strong> {{ $application->job->job_type }}</p>
            @if ($application->job->salary_min)
                <p>
                    <strong>Salary:</strong>
                    €{{ number_format($application->job->salary_min, 2) }} 
                    @if ($application->job->salary_max)
                        - €{{ number_format($application->job->salary_max, 2) }}
                    @endif
                </p>
            @endif
        </div>
        
        <div class="section">
            <h2>Application Details</h2>
            <p>
                <strong>Applied on:</strong>
                {{ \Carbon\Carbon::parse($application->applied_at)->format('d/m/Y H:i') }}
            </p>
        </div>
        
        <div class="section">
            <h2>Your Cover Letter</h2>
            <div class="cover-letter">
                {{ $application->cover_text }}
            </div>
        </div>
    </div>
    
    <div class="app-actions">
        <a href="{{ route('applications.index') }}" class="btn-secondary">Back to My Applications</a>
        
        @if ($application->status === 'Pending')
            <a href="{{ route('applications.withdraw-form', $application->application_id) }}" class="btn-warning">
                Withdraw Application
            </a>
        @else
            <form method="POST" action="{{ route('applications.destroy', $application->application_id) }}" style="display:inline;">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn-danger" onclick="return confirm('Delete this application?')">
                    Delete Application
                </button>
            </form>
        @endif
    </div>
</div>

<style>
.application-detail-container {
    max-width: 800px;
    margin: 0 auto;
    padding: 20px;
}

.app-header {
    background: #f9f9f9;
    padding: 30px;
    border-radius: 8px;
    margin-bottom: 30px;
    display: flex;
    justify-content: space-between;
    align-items: start;
}

.app-header h1 {
    margin: 0 0 10px 0;
}

.company {
    color: #666;
    margin: 0;
}

.status {
    display: inline-block;
    padding: 8px 16px;
    border-radius: 20px;
    font-size: 0.9em;
    font-weight: bold;
    white-space: nowrap;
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

.app-details {
    margin-bottom: 30px;
}

.section {
    background: white;
    border: 1px solid #e0e0e0;
    border-radius: 8px;
    padding: 20px;
    margin-bottom: 20px;
}

.section h2 {
    margin-top: 0;
    color: #333;
}

.section p {
    margin: 10px 0;
    line-height: 1.6;
}

.cover-letter {
    background: #f9f9f9;
    padding: 15px;
    border-radius: 4px;
    line-height: 1.7;
    white-space: pre-wrap;
    word-wrap: break-word;
}

.app-actions {
    display: flex;
    gap: 10px;
    flex-wrap: wrap;
}

.btn-secondary,
.btn-warning,
.btn-danger {
    padding: 12px 24px;
    border-radius: 4px;
    text-decoration: none;
    border: none;
    cursor: pointer;
    font-size: 1em;
    display: inline-block;
}

.btn-secondary {
    background: #95a5a6;
    color: white;
}

.btn-secondary:hover {
    background: #7f8c8d;
}

.btn-warning {
    background: #f39c12;
    color: white;
}

.btn-warning:hover {
    background: #e67e22;
}

.btn-danger {
    background: #e74c3c;
    color: white;
}

.btn-danger:hover {
    background: #c0392b;
}
</style>
@endsection
