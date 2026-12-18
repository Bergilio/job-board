@extends('layouts.app')

@section('content')
<div class="jobs-container">
    <h1>Job Opportunities</h1>

    @auth
        @if (auth()->user()->user_role === 'employer')
            <div style="margin-bottom: 20px;">
                <a href="{{ route('jobs.create') }}" class="btn-create">+ Create New Job</a>
            </div>
        @endif
    @endauth
    
    <!-- Search & Filter Form -->
    <form method="GET" action="{{ route('jobs.index') }}" class="search-form">
        <div class="search-group">
            <input 
                type="text" 
                name="q" 
                placeholder="Search by title, description or employer" 
                value="{{ $searchQuery }}"
                class="search-input"
            >
            
            <input 
                type="text" 
                name="location" 
                placeholder="Location" 
                value="{{ request('location') }}"
                class="filter-input"
            >
            
        
            
            <select name="sort" class="filter-input">
                <option value="newest" {{ request('sort') === 'newest' ? 'selected' : '' }}>Newest First</option>
                <option value="salary_high" {{ request('sort') === 'salary_high' ? 'selected' : '' }}>Highest Salary</option>
                <option value="salary_low" {{ request('sort') === 'salary_low' ? 'selected' : '' }}>Lowest Salary</option>
            </select>
            
            <button type="submit" class="btn-search">Search</button>
        </div>
    </form>
    
    <!-- Jobs Grid -->
    @if ($jobs->count() > 0)
        <div class="jobs-grid">
            @foreach ($jobs as $job)
                <div class="job-card">
    <div style="display: flex; justify-content: space-between; align-items: start;">
        <h3><a href="{{ route('jobs.show', $job->posting_id) }}">{{ $job->title }}</a></h3>
        
        {{-- Status Badge --}}
        @if($job->status === 'Open')
            <span class="badge bg-success">Open</span>
        @elseif($job->status === 'Closed')
            <span class="badge bg-danger">Closed</span>
        @endif
    </div>
    
    <p class="job-company">
        <strong>{{ $job->employer->company_name ?? '-' }}</strong>
    </p>
                    
                    <p class="job-meta">
                        <span class="location">📍 {{ $job->location }}</span>
                        <span class="type">{{ ucfirst($job->job_type) }}</span>
                    </p>
                    
                    @if (!is_null($job->salary_min) && !is_null($job->salary_max))
                        <p class="salary">
                        💰 €{{ number_format($job->salary_min, 2) }} - €{{ number_format($job->salary_max, 2) }}
                        </p>
                    @elseif (!is_null($job->salary_min))
                        <p class="salary">
                        💰 €{{ number_format($job->salary_min, 2) }}+
                        </p>
                    @endif
                        <p class="description">{{ Str::limit($job->description, 100) }}</p>
                    
                    <div class="job-footer">
                        <small class="deadline">Deadline: {{ Carbon\Carbon::parse($job->application_deadline)->format('d/m/Y') }}</small>
                        <a href="{{ route('jobs.show', $job->posting_id) }}" class="btn-view">View Details</a>
                    </div>
                </div>
            @endforeach
        </div>
        
        <!-- Pagination -->
        <div class="pagination">
            {{ $jobs->links() }}
        </div>
    @else
        <div class="no-results">
            <p>No jobs found matching your criteria.</p>
            <a href="{{ route('jobs.index') }}" class="btn-reset">Clear Filters</a>
        </div>
    @endif
</div>

<style>
.search-form {
    background: #f5f5f5;
    padding: 20px;
    border-radius: 8px;
    margin-bottom: 30px;
}

.search-group {
    display: flex;
    gap: 10px;
    flex-wrap: wrap;
}

.search-input,
.filter-input {
    padding: 10px;
    border: 1px solid #ddd;
    border-radius: 4px;
    min-width: 320px;
}

.jobs-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
    gap: 20px;
    margin-bottom: 30px;
}

.job-card {
    background: white;
    border: 1px solid #e0e0e0;
    border-radius: 8px;
    padding: 20px;
    transition: box-shadow 0.3s;
}

.job-card:hover {
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
}

.job-card h3 {
    margin: 0 0 10px 0;
}

.job-card h3 a {
    color: #0066cc;
    text-decoration: none;
}

.job-card h3 a:hover {
    text-decoration: underline;
}

.job-company {
    color: #666;
    margin: 5px 0;
}

.job-meta {
    display: flex;
    gap: 10px;
    font-size: 0.9em;
    color: #999;
    margin: 10px 0;
}

.salary {
    color: #27ae60;
    font-weight: bold;
}

.description {
    color: #555;
    line-height: 1.5;
    margin: 10px 0;
}

.job-footer {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-top: 15px;
    padding-top: 15px;
    border-top: 1px solid #eee;
}

.deadline {
    color: #999;
}

.btn-view {
    background: #0066cc;
    color: white;
    padding: 8px 15px;
    border-radius: 4px;
    text-decoration: none;
}

.btn-view:hover {
    background: #0052a3;
}

.no-results {
    text-align: center;
    padding: 40px 20px;
    color: #666;
}

.btn-reset {
    display: inline-block;
    background: #0066cc;
    color: white;
    padding: 10px 20px;
    border-radius: 4px;
    text-decoration: none;
    margin-top: 15px;
}
.btn-create {
    display: inline-block;
    background: #27ae60;
    color: white;
    padding: 12px 24px;
    border-radius: 4px;
    text-decoration: none;
    font-weight: bold;
}

.btn-create:hover {
    background: #229954;
}

</style>
@endsection