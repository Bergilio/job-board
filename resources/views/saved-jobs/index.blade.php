@extends('layouts.app')

@section('title', 'My Saved Jobs')

@section('content')
<div class="container mt-5">
    <h1>My Saved Jobs</h1>
    
    @if ($savedJobs->count() > 0)
        <div class="jobs-grid" style="margin-top: 30px;">
            @foreach ($savedJobs as $savedJob)
                <div class="job-card">
                    <h3><a href="{{ route('jobs.show', $savedJob->posting_id) }}">{{ $savedJob->title }}</a></h3>
                <p class="job-company">
                    <strong>{{ $savedJob->company_name ?? '-' }}</strong>
                </p>
                <p class="job-meta">
                    <span class="location">📍 {{ $savedJob->location }}</span>
                    <span class="type">{{ ucfirst($savedJob->job_type) }}</span>
                </p>
                    
                    @if (!is_null($savedJob->salary_min) && !is_null($savedJob->salary_max))
                        <p class="salary">
                            💰 €{{ number_format($savedJob->salary_min, 2) }} - €{{ number_format($savedJob->salary_max, 2) }}
                        </p>
                    @elseif (!is_null($savedJob->salary_min))
                        <p class="salary">
                            💰 €{{ number_format($savedJob->salary_min, 2) }}+
                        </p>
                    @endif
                    
                    <p class="description">{{ Str::limit($savedJob->description, 100) }}</p>
                    
                    <div class="job-footer">
                        <small class="deadline">Deadline: {{ \Carbon\Carbon::parse($savedJob->application_deadline)->format('d/m/Y') }}</small>
                        <a href="{{ route('jobs.show', $savedJob->posting_id) }}" class="btn-view">View Details</a>
                    </div>
                </div>
            @endforeach
        </div>
        
        <!-- Pagination -->
        <div class="pagination" style="margin-top: 30px;">
            {{ $savedJobs->links() }}
        </div>
    @else
        <div class="no-results" style="margin-top: 30px;">
            <p>You haven't saved any jobs yet.</p>
            <a href="{{ route('jobs.index') }}" class="btn-primary">Browse Jobs</a>
        </div>
    @endif
</div>
@endsection