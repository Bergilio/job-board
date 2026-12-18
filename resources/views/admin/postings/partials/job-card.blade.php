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
                @if($type === 'pending')
                    <form method="POST" action="{{ route('admin.postings.approve', $job->posting_id) }}">
                        @csrf
                        <button type="submit" class="btn btn-success btn-sm">Approve</button>
                    </form>
                    <form method="POST" action="{{ route('admin.postings.reject', $job->posting_id) }}">
                        @csrf
                        <button type="submit" class="btn btn-danger btn-sm">Reject</button>
                    </form>
                @else
                    {{-- Approved: Unpublish --}}
                    <form method="POST" action="{{ route('admin.postings.reject', $job->posting_id) }}"
                          onsubmit="return confirm('Unpublish this job? It will be hidden but kept in the system.');">
                        @csrf
                        <button type="submit" class="btn btn-outline-dark btn-sm">Unpublish</button>
                    </form>

                    {{-- Delete permanently --}}
                    <form method="POST" action="{{ route('admin.postings.destroy', $job->posting_id) }}"
                          onsubmit="return confirm('Delete permanently? This cannot be undone.');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm">Delete permanently</button>
                    </form>
                @endif
            </div>
        </div>
    </div>
</div>
