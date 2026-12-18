@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="row">
        
        {{-- LEFT COLUMN: SIDEBAR FILTERS --}}
        <div class="col-md-3 mb-4">
            <h5 class="fw-bold mb-3">Filter Applicants</h5>
            <div class="list-group shadow-sm">
                @php
                    function activeStatus($curr, $target) {
                        return $curr === $target ? 'active bg-primary border-primary' : 'text-dark';
                    }
                @endphp

                <a href="{{ route('jobs.applicants', [$job->posting_id, 'status' => 'all']) }}" 
                   class="list-group-item list-group-item-action d-flex justify-content-between align-items-center {{ activeStatus($currentStatus, 'all') }}">
                    <span><i class="bi bi-people-fill me-2"></i> All Candidates</span>
                    <span class="badge {{ $currentStatus === 'all' ? 'bg-white text-primary' : 'bg-secondary' }} rounded-pill">{{ $counts['all'] }}</span>
                </a>

                <a href="{{ route('jobs.applicants', [$job->posting_id, 'status' => 'Pending']) }}" 
                   class="list-group-item list-group-item-action d-flex justify-content-between align-items-center {{ activeStatus($currentStatus, 'Pending') }}">
                    <span><i class="bi bi-hourglass-split me-2"></i> Pending</span>
                    <span class="badge {{ $currentStatus === 'Pending' ? 'bg-white text-primary' : 'bg-secondary' }} rounded-pill">{{ $counts['Pending'] }}</span>
                </a>

                <a href="{{ route('jobs.applicants', [$job->posting_id, 'status' => 'Under Review']) }}" 
                   class="list-group-item list-group-item-action d-flex justify-content-between align-items-center {{ activeStatus($currentStatus, 'Under Review') }}">
                    <span><i class="bi bi-search me-2"></i> Under Review</span>
                    <span class="badge {{ $currentStatus === 'Under Review' ? 'bg-white text-primary' : 'bg-secondary' }} rounded-pill">{{ $counts['Under Review'] }}</span>
                </a>

                <a href="{{ route('jobs.applicants', [$job->posting_id, 'status' => 'Accepted']) }}" 
                   class="list-group-item list-group-item-action d-flex justify-content-between align-items-center {{ activeStatus($currentStatus, 'Accepted') }}">
                    <span><i class="bi bi-check-circle-fill me-2"></i> Accepted</span>
                    <span class="badge {{ $currentStatus === 'Accepted' ? 'bg-white text-primary' : 'bg-secondary' }} rounded-pill">{{ $counts['Accepted'] }}</span>
                </a>

                <a href="{{ route('jobs.applicants', [$job->posting_id, 'status' => 'Rejected']) }}" 
                   class="list-group-item list-group-item-action d-flex justify-content-between align-items-center {{ activeStatus($currentStatus, 'Rejected') }}">
                    <span><i class="bi bi-x-circle-fill me-2"></i> Rejected</span>
                    <span class="badge {{ $currentStatus === 'Rejected' ? 'bg-white text-primary' : 'bg-secondary' }} rounded-pill">{{ $counts['Rejected'] }}</span>
                </a>
            </div>
        </div>

        {{-- RIGHT COLUMN: APPLICANT LIST --}}
        <div class="col-md-9">
            
            <div class="card shadow-sm border-0 mb-3">
                <div class="card-body py-2 d-flex justify-content-between align-items-center bg-white rounded">
                    <h6 class="mb-0 fw-bold text-uppercase text-muted small">
                        Job: {{ $job->title }} — 
                        <span class="text-primary">{{ $currentStatus == 'all' ? 'All Applicants' : $currentStatus }}</span>
                    </h6>
                    <a href="{{ route('jobs.show', $job->posting_id) }}" class="btn btn-link text-decoration-none small fw-bold">
                        <i class="bi bi-arrow-left"></i> View Job Posting
                    </a>
                </div>
            </div>

            <div class="list-group shadow-sm">
                @forelse($applications as $app)
                    @php
                        $statusColors = [
                            'Pending' => ['bg' => 'bg-warning-subtle', 'text' => 'text-warning', 'icon' => 'bi-hourglass-split', 'border' => 'border-warning'],
                            'Under Review' => ['bg' => 'bg-info-subtle', 'text' => 'text-info', 'icon' => 'bi-search', 'border' => 'border-info'],
                            'Accepted' => ['bg' => 'bg-success-subtle', 'text' => 'text-success', 'icon' => 'bi-check-circle', 'border' => 'border-success'],
                            'Rejected' => ['bg' => 'bg-danger-subtle', 'text' => 'text-danger', 'icon' => 'bi-x-circle', 'border' => 'border-danger'],
                        ];
                        $style = $statusColors[$app->status] ?? $statusColors['Pending'];
                    @endphp

                    <div class="list-group-item p-3 bg-white border-start border-4 {{ $style['border'] }}">
                        <div class="d-flex w-100 justify-content-between align-items-start">
                            
                            <div class="me-3 mt-1">
                                <div class="rounded-circle {{ $style['bg'] }} {{ $style['text'] }} p-2">
                                    <i class="bi {{ $style['icon'] }}"></i>
                                </div>
                            </div>

                            <div class="flex-grow-1">
                                <div class="d-flex justify-content-between align-items-center">
                                    <small class="fw-bold text-muted mb-1">{{ strtoupper($app->status) }}</small>
                                    <small class="text-muted">{{ $app->applied_at->diffForHumans() }}</small>
                                </div>

                                <div class="mb-2">
                                    <h6 class="mb-1 fw-bold">{{ $app->user->name }}</h6>
                                    <div class="text-dark small pe-4" style="font-style: italic;">
                                        "{{ Str::limit($app->cover_text, 160) }}"
                                    </div>
                                </div>
                                
                                <div class="d-flex flex-wrap align-items-center mt-3 pt-2 border-top gap-3">
                                    {{-- 1. Profile Link --}}
                                    <a href="{{ route('profile.show', $app->job_seeker_id) }}" class="small text-primary fw-bold text-decoration-none">
                                        View Profile <i class="bi bi-person-bounding-box"></i>
                                    </a>

                                    {{-- 2. Resume Download (If Available) --}}
                                    @if($app->user->jobSeeker->resume)
                                        <a href="{{ asset('storage/' . $app->user->jobSeeker->resume) }}" class="small text-primary fw-bold text-decoration-none" download>
                                            Download Resume <i class="bi bi-file-earmark-pdf"></i>
                                        </a>
                                    @endif

                                    {{-- 3. Read Letter Trigger --}}
                                    <button type="button" class="btn btn-link btn-sm text-decoration-none fw-bold p-0 text-primary small" 
                                            data-bs-toggle="modal" data-bs-target="#coverLetterModal{{ $app->application_id }}">
                                        Read Letter <i class="bi bi-chat-left-text"></i>
                                    </button>

                                    {{-- 4. Contact Link (Visible only if Accepted) --}}
                                    @if($app->status === 'Accepted')
                                        <a href="mailto:{{ $app->user->email }}?subject=Next Steps: Your application for {{ $job->title }}" 
                                           class="btn btn-link btn-sm text-decoration-none fw-bold p-0 text-primary small">
                                            Contact <i class="bi bi-envelope-at"></i>
                                        </a>
                                    @endif

                                    {{-- 5. Status Selector (Right Aligned) --}}
                                    <form action="{{ route('applications.updateStatus', $app->application_id) }}" method="POST" class="ms-auto d-flex align-items-center gap-2">
                                        @csrf
                                        @method('PATCH')
                                        <label class="small text-muted mb-0">Status:</label>
                                        <select name="status" class="form-select form-select-sm py-0 px-2" style="font-size: 0.75rem; width: auto;" onchange="this.form.submit()">
                                            @foreach(['Pending', 'Under Review', 'Accepted', 'Rejected'] as $st)
                                                <option value="{{ $st }}" {{ $app->status == $st ? 'selected' : '' }}>{{ $st }}</option>
                                            @endforeach
                                        </select>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- MODAL COMPONENT --}}
                    <div class="modal fade" id="coverLetterModal{{ $app->application_id }}" tabindex="-1" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered modal-lg">
                            <div class="modal-content border-0 shadow">
                                <div class="modal-header bg-light">
                                    <h5 class="modal-title fw-bold">Cover Letter: {{ $app->user->name }}</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <div class="modal-body p-4">
                                    <div class="mb-3">
                                        <small class="text-muted text-uppercase fw-bold">Message from Candidate:</small>
                                    </div>
                                    <p class="text-dark lh-base" style="white-space: pre-wrap;">{{ $app->cover_text }}</p>
                                </div>
                                <div class="modal-footer border-top-0 d-flex justify-content-between">
                                    <button type="button" class="btn btn-secondary px-4" data-bs-dismiss="modal">Close</button>
                                    
                                    <div class="d-flex gap-2">
                                        @if($app->user->cv_path)
                                            <a href="{{ asset('storage/' . $app->user->cv_path) }}" class="btn btn-outline-primary px-4" download>
                                                Download Resume
                                            </a>
                                        @endif

                                        @if($app->status === 'Accepted')
                                            <a href="mailto:{{ $app->user->email }}?subject=Next Steps: Your application for {{ $job->title }}" 
                                               class="btn btn-primary px-4">
                                                Email Candidate
                                            </a>
                                        @else
                                            <form action="{{ route('applications.updateStatus', $app->application_id) }}" method="POST">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" name="status" value="Accepted" class="btn btn-success px-4">Accept & Notify</button>
                                            </form>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                @empty
                    <div class="text-center py-5 bg-white border rounded shadow-sm">
                        <i class="bi bi-people fs-1 text-muted opacity-50"></i>
                        <p class="mt-3 text-muted">No candidates found.</p>
                    </div>
                @endforelse
            </div>

            <div class="mt-4">
                {{ $applications->appends(['status' => $currentStatus])->links() }}
            </div>
        </div>
    </div>
</div>
@endsection