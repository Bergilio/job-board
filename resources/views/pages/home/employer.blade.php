@extends('layouts.app')

@section('content')
<div class="container py-4">

    {{-- Hero / header --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body d-flex align-items-center flex-wrap gap-3">
            <div class="rounded-circle bg-primary text-white d-flex justify-content-center align-items-center"
                 style="width:56px;height:56px;">
                {{ strtoupper(substr($user->employer->company_name ?? $user->name, 0, 1)) }}
            </div>

            <div>
                <h4 class="mb-0">{{ $user->employer->company_name ?? $user->name }}</h4>
                <small class="text-muted">
                    Employer dashboard – manage your job postings and applications.
                </small>
            </div>

            <div class="ms-auto">
                <a href="/jobs/create" class="btn btn-primary btn-sm">
                    + Create job
                </a>
            </div>
        </div>
    </div>

    {{-- Job postings stats --}}
    @php
        $totalJobs   = $jobPostings->count();
        $openJobs    = $jobPostings->where('status', 'Open')->count();
        $closedJobs  = $jobPostings->where('status', 'Closed')->count();
    @endphp

    <div class="row g-3 mb-4">
        <div class="col-6 col-md-4">
            <div class="card h-100 border-0 shadow-sm">
                <div class="card-body">
                    <div class="text-uppercase small text-muted fw-semibold mb-1">Total postings</div>
                    <div class="h4 mb-0 fw-bold">{{ $totalJobs }}</div>
                </div>
            </div>
        </div>

        <div class="col-6 col-md-4">
            <div class="card h-100 border-0 shadow-sm">
                <div class="card-body">
                    <div class="text-uppercase small text-muted fw-semibold mb-1">Open</div>
                    <div class="h4 mb-0 fw-bold text-success">{{ $openJobs }}</div>
                </div>
            </div>
        </div>

        <div class="col-6 col-md-4">
            <div class="card h-100 border-0 shadow-sm">
                <div class="card-body">
                    <div class="text-uppercase small text-muted fw-semibold mb-1">Closed</div>
                    <div class="h4 mb-0 fw-bold text-muted">{{ $closedJobs }}</div>
                </div>
            </div>
        </div>
    </div>

    {{-- Recent job postings --}}
    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="mb-0">Your recent job postings</h5>
                @if($totalJobs > 0)
                    <small class="text-muted">{{ $totalJobs }} total</small>
                @endif
            </div>

            @if($jobPostings->isEmpty())
                <p class="text-muted mb-0">
                    You haven't created any job postings yet. Start by creating a new job offer.
                </p>
            @else
                <div class="list-group list-group-flush">
                    @foreach($jobPostings as $job)
                        <div class="list-group-item px-0 d-flex justify-content-between align-items-center">
                            <div>
                                <div class="fw-semibold">
                                    {{ $job->title }}
                                </div>
                                <small class="text-muted d-block">
                                    {{ $job->location ?? 'Location not set' }}
                                    &middot;
                                    Deadline:
                                    {{ \Carbon\Carbon::parse($job->application_deadline)->format('Y-m-d') }}
                                </small>
                            </div>

                            <div class="d-flex align-items-center gap-2">
                                <span class="badge rounded-pill text-bg-secondary">
                                    {{ $job->status }}
                                </span>
                                <a href="/jobs/{{ $job->posting_id }}/edit"
                                   class="btn btn-outline-secondary btn-sm">
                                    Edit
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>

</div>
@endsection
