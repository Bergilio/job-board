@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h1 class="h4 mb-3">Manage Job Postings</h1>

    <style>
        .details-toggle { list-style: none; }
        .details-toggle::-webkit-details-marker { display: none; }
        .details-toggle::marker { content: ''; }
    </style>

    {{-- Tabs --}}
    <ul class="nav nav-tabs mb-3" id="jobTabs" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link active" id="pending-tab" data-bs-toggle="tab" data-bs-target="#pending" type="button" role="tab">
                Pending Approval <span class="badge bg-warning text-dark">{{ $pendingJobs->total() }}</span>
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="approved-tab" data-bs-toggle="tab" data-bs-target="#approved" type="button" role="tab">
                Approved <span class="badge bg-success">{{ $approvedJobs->total() }}</span>
            </button>
        </li>
    </ul>

    <div class="tab-content" id="jobTabsContent">
        {{-- Tab 1: Pending Jobs --}}
        <div class="tab-pane fade show active" id="pending" role="tabpanel">
            @forelse($pendingJobs as $job)
                <div class="card mb-3 shadow-sm">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start">
                            <div style="flex: 1; margin-right: 1rem;">
                                <h5 class="mb-1">{{ $job->title }}</h5>

                                <div class="small text-muted d-flex flex-wrap align-items-center gap-2 mb-3">
                                    <span>Employer: {{ $job->company_name ?? $job->employer_name }}</span>
                                    <span class="vr mx-1"></span>
                                    <span>
                                        @php
                                            $badge = match($job->status) {
                                                'Open' => 'bg-success',
                                                'Draft' => 'bg-warning text-dark',
                                                'Closed' => 'bg-secondary',
                                                'Removed' => 'bg-danger',
                                                default => 'bg-secondary'
                                            };
                                        @endphp
                                        <span class="badge {{ $badge }}">{{ $job->status }}</span>
                                    </span>
                                    <span class="vr mx-1"></span>
                                    <span>{{ \Carbon\Carbon::parse($job->posted_at)->format('Y-m-d') }}</span>
                                </div>

                                <p class="mb-2">{{ \Illuminate\Support\Str::limit($job->description, 160) }}</p>

                                <details class="details-toggle">
                                    <summary class="text-primary" style="cursor: pointer; text-decoration: underline;">Ver detalhes</summary>

                                    <div class="mt-3 pt-3 border-top small">
                                        <div class="row g-2">
                                            <div class="col-md-6">
                                                <div><strong>Local:</strong> {{ $job->location ?? '—' }}</div>
                                                <div><strong>Work mode:</strong> {{ $job->work_mode ?? '—' }}</div>
                                                <div><strong>Job type:</strong> {{ $job->job_type ?? '—' }}</div>
                                                <div><strong>Nível:</strong> {{ $job->level ?? '—' }}</div>
                                            </div>
                                            <div class="col-md-6">
                                                <div>
                                                    <strong>Salário:</strong>
                                                    @if(!is_null($job->salary_min) || !is_null($job->salary_max))
                                                        {{ $job->salary_min ?? '—' }} – {{ $job->salary_max ?? '—' }}
                                                    @else
                                                        —
                                                    @endif
                                                </div>
                                                <div><strong>Deadline:</strong> {{ \Carbon\Carbon::parse($job->application_deadline)->format('Y-m-d') }}</div>
                                            </div>
                                        </div>

                                        <div class="mt-3">
                                            <pre class="mb-0 small" style="white-space: pre-wrap">{{ $job->description }}</pre>
                                        </div>
                                    </div>
                                </details>
                            </div>

                            <div class="d-flex gap-2" style="flex-shrink: 0;">
                                <form method="POST" action="{{ route('admin.postings.approve', $job->posting_id) }}">
                                    @csrf
                                    <button type="submit" class="btn btn-success btn-sm">Approve</button>
                                </form>
                                <form method="POST" action="{{ route('admin.postings.reject', $job->posting_id) }}">
                                    @csrf
                                    <button type="submit" class="btn btn-danger btn-sm">Reject</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="card shadow-sm">
                    <div class="card-body text-center text-muted py-4">
                        <div class="fw-semibold">No pending postings</div>
                        <div class="small">Approved jobs are in the tab above.</div>
                    </div>
                </div>
            @endforelse

            <div class="mt-3">
                {{ $pendingJobs->links() }}
            </div>
        </div>

        {{-- Tab 2: Approved Jobs --}}
        <div class="tab-pane fade" id="approved" role="tabpanel">
            @forelse($approvedJobs as $job)
                @include('admin.postings.partials.job-card', ['job' => $job, 'type' => 'approved'])
            @empty
                <div class="card shadow-sm">
                    <div class="card-body text-center text-muted py-4">
                        <div class="fw-semibold">No approved postings</div>
                        <div class="small">Quando aprovar jobs, eles surgem aqui.</div>
                    </div>
                </div>
            @endforelse

            <div class="mt-3">
                {{ $approvedJobs->links() }}
            </div>
        </div>
    </div>
</div>
@endsection
