@extends('layouts.app')

@section('content')
<div class="job-detail-container">
    <div class="job-header">
        <h1>{{ $job->title }}</h1>
        <p class="company-name">{{ $job->employer->company_name }}</p>
    </div>
    
    <div class="job-details">
        <div class="job-info">
            <div class="info-item">
                <span class="label">Location:</span>
                <span>{{ $job->location }}</span>
            </div>
            
            <div class="info-item">
                <span class="label">Job Type:</span>
                <span>{{ ucfirst($job->job_type) }}</span>
            </div>
            
            @if (!is_null($job->salary_min) && !is_null($job->salary_max))
                <div class="info-item">
                    <span class="label">Salary:</span>
                    <span>€{{ number_format($job->salary_min, 2) }} - €{{ number_format($job->salary_max, 2) }}</span>
                </div>
            @elseif (!is_null($job->salary_min))
                <div class="info-item">
                    <span class="label">Salary:</span>
                    <span>€{{ number_format($job->salary_min, 2) }}+</span>
                </div>
            @endif
            
            <div class="info-item">
                <span class="label">Deadline:</span>
                <span>{{ Carbon\Carbon::parse($job->application_deadline)->format('d/m/Y') }}</span>
            </div>

            {{-- Required Skills Section --}}
            <div class="info-item">
                <span class="label">Required Skills:</span>
                <div class="skills-tags">
                    @forelse($job->skills as $skill)
                        <span class="skill-tag">{{ $skill->name }}</span>
                    @empty
                        <span class="no-skills">No specific skills listed.</span>
                    @endforelse
                </div>
            </div>
        </div>
        
        <div class="job-description">
            <h2>Job Description</h2>
            <p>{{ $job->description }}</p>
        </div>
        
        <div class="job-actions">
            <a href="{{ route('jobs.index') }}" class="btn-secondary">Back to Jobs</a>

            @auth
                @if (auth()->user()->role === 'JobSeeker')
                    {{-- Save Job Button --}}
                    @php
                        $isSaved = \App\Models\SavedJob::where('user_id', auth()->user()->user_id)
                                                      ->where('posting_id', $job->posting_id)
                                                      ->exists();
                    @endphp
                    
                    @if($isSaved)
                        <form method="POST" action="{{ route('saved-jobs.destroy', $job->posting_id) }}" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn-warning">
                                <i class="bi bi-bookmark-fill"></i> Unsave
                            </button>
                        </form>
                    @else
                        <form method="POST" action="{{ route('saved-jobs.store', $job->posting_id) }}" style="display:inline;">
                            @csrf
                            <button type="submit" class="btn-primary">
                                <i class="bi bi-bookmark"></i> Save Job
                            </button>
                        </form>
                    @endif
                    
                    <a href="{{ route('applications.create', $job->posting_id) }}" class="btn-primary">Apply Now</a>
                
                @elseif (auth()->user()->user_id === $job->employer_id)
                    {{-- EMPLOYER ACTIONS --}}
                    
                    {{-- Manage Applicants Button --}}
                    <a href="{{ route('jobs.applicants', $job->posting_id) }}" class="btn-applicants">
                        <i class="bi bi-people-fill"></i> Manage Applicants 
                        <span class="applicant-badge">{{ $job->applications->count() }}</span>
                    </a>

                    <a href="{{ route('jobs.edit', $job->posting_id) }}" class="btn-warning">Edit</a>
                    
                    @if($job->status === 'Open')
                        <form method="POST" action="{{ route('jobs.close', $job->posting_id) }}" style="display:inline;">
                            @csrf
                            <button type="submit" class="btn-danger" 
                                    onclick="return confirm('Are you sure you want to close this job posting?')">
                                Close Job
                            </button>
                        </form>
                    @else
                        <button type="button" class="btn-secondary" disabled>
                            ✓ Closed
                        </button>
                    @endif
                    
                    <form method="POST" action="{{ route('jobs.destroy', $job->posting_id) }}" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn-danger" onclick="return confirm('Are you sure?')">Delete</button>
                     </form>
                @endif

                <button class="btn-report" data-job-id="{{ $job->posting_id }}" data-bs-toggle="modal" data-bs-target="#reportModal">
                    <i class="bi bi-flag"></i> Report
                </button>
            @else
                <p><a href="{{ route('login') }}">Login to apply</a></p>
            @endauth
        </div>
    </div>
</div>

@auth
<div class="modal fade" id="reportModal" tabindex="-1" aria-labelledby="reportModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="reportModalLabel">Report Job Posting</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('reports.store') }}" method="POST" id="reportForm">
                @csrf
                <div class="modal-body">
                    <input type="hidden" name="posting_id" id="posting_id" value="{{ $job->posting_id }}">
                    
                    <div class="mb-3">
                        <label for="reason" class="form-label">Reason for Report</label>
                        <select class="form-select" name="reason" id="reason" required>
                            <option value="">Select a reason...</option>
                            <option value="Offensive Language">Offensive Language</option>
                            <option value="Discrimination">Discrimination</option>
                            <option value="Illegal Requirements">Illegal Requirements</option>
                            <option value="Spam">Spam</option>
                            <option value="False Information">False Information</option>
                            <option value="Other">Other</option>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label for="details" class="form-label">Additional Details (Optional)</label>
                        <textarea class="form-control" name="details" id="details" rows="3" placeholder="Provide more details about why you're reporting this..."></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-danger">Submit Report</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
// Logic to ensure the posting_id is correctly set when the modal opens
document.querySelectorAll('.btn-report').forEach(btn => {
    btn.addEventListener('click', function() {
        const input = document.getElementById('posting_id');
        if (input) input.value = this.dataset.jobId;
    });
});
</script>
@endauth

<style>
/* Layout Containers */
.job-detail-container {
    max-width: 800px;
    margin: 0 auto;
    padding: 20px;
}

.job-header {
    background: #f9f9f9;
    padding: 30px;
    border-radius: 8px;
    margin-bottom: 30px;
}

.job-header h1 {
    margin: 0 0 10px 0;
}

.company-name {
    color: #666;
    margin: 0;
}

/* Info Section */
.job-info {
    background: white;
    border: 1px solid #eee;
    border-radius: 8px;
    padding: 20px;
    margin-bottom: 30px;
}

.info-item {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    padding: 12px 0;
    border-bottom: 1px solid #f0f0f0;
}

.info-item:last-child {
    border-bottom: none;
}

.info-item .label {
    font-weight: bold;
    color: #333;
    min-width: 140px;
}

/* Skills Tags */
.skills-tags {
    display: flex;
    flex-wrap: wrap;
    gap: 8px;
    justify-content: flex-end;
    max-width: 70%;
}

.skill-tag {
    background: #e8f4fd;
    color: #2b6cb0;
    padding: 4px 12px;
    border-radius: 15px;
    font-size: 0.85em;
    font-weight: 600;
    border: 1px solid #bee3f8;
    white-space: nowrap;
}

.no-skills {
    color: #999;
    font-style: italic;
}

/* Description and Actions */
.job-description {
    margin-bottom: 30px;
    line-height: 1.6;
}

.job-actions {
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
}

/* Button Styles */
.btn-primary, .btn-secondary, .btn-warning, .btn-danger, .btn-applicants, .btn-report {
    padding: 12px 24px;
    border-radius: 4px;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    border: none;
    font-size: 1em;
    cursor: pointer;
    transition: opacity 0.2s, background 0.2s;
}

.btn-primary { background: #27ae60; color: white; }
.btn-primary:hover { background: #229954; }

.btn-secondary { background: #95a5a6; color: white; }
.btn-secondary:hover { background: #7f8c8d; }

.btn-warning { background: #f39c12; color: white; }
.btn-warning:hover { background: #e67e22; }

.btn-danger { background: #e74c3c; color: white; }
.btn-danger:hover { background: #c0392b; }

/* Applicants Button Style */
.btn-applicants { 
    background: #3498db; 
    color: white; 
}
.btn-applicants:hover { 
    background: #2980b9; 
}

.applicant-badge {
    background: rgba(255, 255, 255, 0.2);
    padding: 2px 8px;
    border-radius: 10px;
    font-size: 0.85em;
    font-weight: bold;
}

/* Report Button Style */
.btn-report {
    background-color: #dc3545;
    color: white;
}

.btn-report:hover {
    background-color: #c82333;
}
</style>
@endsection