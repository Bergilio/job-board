@extends('layouts.app')

@section('content')
<div class="container py-4">

    {{-- Hero / header --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body d-flex align-items-center flex-wrap gap-3">
            <div class="rounded-circle bg-primary text-white d-flex justify-content-center align-items-center"
                 style="width:56px;height:56px;">
                {{ strtoupper(substr($user->name, 0, 1)) }}
            </div>

            <div>
                <h4 class="mb-0">Welcome back, {{ $user->name }}</h4>
                <small class="text-muted">
                    Here’s an overview of your job search activity.
                </small>
            </div>

            <div class="ms-auto">
                <a href="/jobs" class="btn btn-primary btn-sm">
                    Browse jobs
                </a>
            </div>
        </div>
    </div>

    {{-- Application stats --}}
    @php
        $total     = $applications->count();
        $pending   = $applications->where('status', 'Pending')->count();
        $accepted  = $applications->where('status', 'Accepted')->count();
        $interview = $applications->where('status', 'Interview Scheduled')->count();
    @endphp

    <div class="row g-3 mb-4">
        <div class="col-6 col-md-3">
            <div class="card h-100 border-0 shadow-sm">
                <div class="card-body">
                    <div class="text-uppercase small text-muted fw-semibold mb-1">Applications</div>
                    <div class="h4 mb-0 fw-bold">{{ $total }}</div>
                </div>
            </div>
        </div>

        <div class="col-6 col-md-3">
            <div class="card h-100 border-0 shadow-sm">
                <div class="card-body">
                    <div class="text-uppercase small text-muted fw-semibold mb-1">Pending</div>
                    <div class="h4 mb-0 fw-bold">{{ $pending }}</div>
                </div>
            </div>
        </div>

        <div class="col-6 col-md-3">
            <div class="card h-100 border-0 shadow-sm">
                <div class="card-body">
                    <div class="text-uppercase small text-muted fw-semibold mb-1">Interviews</div>
                    <div class="h4 mb-0 fw-bold">{{ $interview }}</div>
                </div>
            </div>
        </div>

        <div class="col-6 col-md-3">
            <div class="card h-100 border-0 shadow-sm">
                <div class="card-body">
                    <div class="text-uppercase small text-muted fw-semibold mb-1">Accepted</div>
                    <div class="h4 mb-0 fw-bold text-success">{{ $accepted }}</div>
                </div>
            </div>
        </div>
    </div>

    {{-- Recent applications --}}
    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="mb-0">Your recent applications</h5>
                @if($total > 0)
                    <small class="text-muted">{{ $total }} total</small>
                @endif
            </div>

            @if($applications->isEmpty())
                <p class="text-muted mb-0">
                    You haven't applied to any jobs yet. Start by browsing the latest postings.
                </p>
            @else
                <div class="list-group list-group-flush">
                    @foreach($applications as $app)
                        <div class="list-group-item px-0 d-flex justify-content-between align-items-center">
                            <div>
                                <div class="fw-semibold">
                                    {{ $app->job->title ?? ('Job #' . $app->posting_id) }}
                                </div>
                                <small class="text-muted d-block">
                                    {{ $app->job->employer->company_name ?? 'Unknown employer' }}
                                </small>
                                <small class="text-muted">
                                    Applied on {{ \Carbon\Carbon::parse($app->applied_at)->format('Y-m-d') }}
                                </small>
                            </div>
                            <span class="badge rounded-pill text-bg-secondary">
                                {{ $app->status }}
                            </span>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>

</div>
@endsection
