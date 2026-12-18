@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="row">
        
        {{-- LEFT COLUMN: SIDEBAR FILTERS --}}
        <div class="col-md-3 mb-4">
            <h5 class="fw-bold mb-3">My Notifications</h5>
            
            <div class="list-group shadow-sm">
                @php
                    function activeClass($current, $target) {
                        return $current === $target ? 'active bg-primary border-primary' : 'text-dark';
                    }
                @endphp

                <a href="{{ route('notifications.index', ['type' => 'all']) }}" 
                   class="list-group-item list-group-item-action d-flex justify-content-between align-items-center {{ activeClass($type, 'all') }}">
                    <span><i class="bi bi-bell me-2"></i> All Notifications</span>
                    <span class="badge {{ $type === 'all' ? 'bg-white text-primary' : 'bg-secondary' }} rounded-pill">{{ $counts['all'] }}</span>
                </a>

                <a href="{{ route('notifications.index', ['type' => 'unread']) }}" 
                   class="list-group-item list-group-item-action d-flex justify-content-between align-items-center {{ activeClass($type, 'unread') }}">
                    <span><i class="bi bi-envelope-fill me-2"></i> Unread</span>
                    <span class="badge {{ $type === 'unread' ? 'bg-white text-primary' : 'bg-secondary' }} rounded-pill">{{ $counts['unread'] }}</span>
                </a>

                {{-- Seeker Specific Filters --}}
                @if(Auth::user()->role === 'JobSeeker')
                    <a href="{{ route('notifications.index', ['type' => 'status']) }}" 
                       class="list-group-item list-group-item-action d-flex justify-content-between align-items-center {{ activeClass($type, 'status') }}">
                        <span><i class="bi bi-info-circle me-2"></i> Applications Updates</span>
                        <span class="badge {{ $type === 'status' ? 'bg-white text-primary' : 'bg-secondary' }} rounded-pill">{{ $counts['status'] }}</span>
                    </a>
                    <a href="{{ route('notifications.index', ['type' => 'jobs']) }}" 
                       class="list-group-item list-group-item-action d-flex justify-content-between align-items-center {{ activeClass($type, 'jobs') }}">
                        <span><i class="bi bi-stars me-2"></i> Job Matches</span>
                        <span class="badge {{ $type === 'jobs' ? 'bg-white text-primary' : 'bg-secondary' }} rounded-pill">{{ $counts['jobs'] }}</span>
                    </a>
                @endif

                {{-- Employer Specific Filters --}}
                @if(Auth::user()->role === 'Employer')
                    <a href="{{ route('notifications.index', ['type' => 'applicants']) }}" 
                       class="list-group-item list-group-item-action d-flex justify-content-between align-items-center {{ activeClass($type, 'applicants') }}">
                        <span><i class="bi bi-person-plus me-2"></i> New Applicants</span>
                        <span class="badge {{ $type === 'applicants' ? 'bg-white text-primary' : 'bg-secondary' }} rounded-pill">{{ $counts['applicants'] }}</span>
                    </a>
                    <a href="{{ route('notifications.index', ['type' => 'expiring']) }}" 
                       class="list-group-item list-group-item-action d-flex justify-content-between align-items-center {{ activeClass($type, 'expiring') }}">
                        <span><i class="bi bi-clock-history me-2"></i> Expiring Jobs</span>
                        <span class="badge {{ $type === 'expiring' ? 'bg-white text-primary' : 'bg-secondary' }} rounded-pill">{{ $counts['expiring'] }}</span>
                    </a>
                @endif
            </div>
        </div>

        {{-- RIGHT COLUMN: NOTIFICATION LIST --}}
        <div class="col-md-9">
            
            {{-- Header Area --}}
            <div class="card shadow-sm border-0 mb-3">
                <div class="card-body py-2 d-flex justify-content-between align-items-center bg-white rounded">
                    <h6 class="mb-0 fw-bold text-uppercase text-muted small">
                        @if($type == 'all') All Notifications
                        @elseif($type == 'unread') Unread Only
                        @elseif($type == 'status') Application Status Updates
                        @elseif($type == 'applicants') New Applicants
                        @elseif($type == 'jobs') Job Recommendations
                        @endif
                    </h6>
                    
                    <div class="d-flex align-items-center gap-2">
                        
                        {{-- 1. DELETE ALL (Left) --}}
                        {{-- Only show if there are read items to delete --}}
                        @if($counts['all'] - $counts['unread'] > 0)
                            <form action="{{ route('notifications.clear') }}" method="POST" 
                                  onsubmit="return confirm('This will delete all read notifications. Continue?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-link text-decoration-none text-danger fw-bold small">
                                    <i class="bi bi-trash"></i> Clear History
                                </button>
                            </form>
                            
                            {{-- Vertical Divider --}}
                            <span class="text-muted opacity-25">|</span>
                        @endif

                        {{-- 2. MARK ALL READ (Toggle State) --}}
                        @if($counts['unread'] > 0)
                            {{-- State A: There are unread items (Show Action Button) --}}
                            <form action="{{ route('notifications.readAll') }}" method="POST">
                                @csrf
                                <button type="submit" class="btn btn-link text-decoration-none text-primary fw-bold small">
                                    <i class="bi bi-check-all"></i> Mark All as Read
                                </button>
                            </form>
                        @else
                            {{-- State B: All caught up (Show Grey "Read" Status) --}}
                            <span class="text-muted small">
                                <i class="bi bi-check2-all"></i> All Read
                            </span>
                        @endif
                    </div>
                </div>
            </div>

            {{-- List --}}
            <div class="list-group shadow-sm">
                @forelse($notifications as $n)
                    @php
                        $isRead = !is_null($n->viewed_at);
                        $bgClass = $isRead ? 'bg-white' : 'bg-body-secondary'; 
                        $borderClass = $isRead ? '' : 'border-start border-primary border-4';
                    @endphp

                    <div class="list-group-item list-group-item-action p-3 {{ $bgClass }} {{ $borderClass }}">
                        <div class="d-flex w-100 justify-content-between align-items-start">
                            
                            {{-- Icon --}}
                            <div class="me-3 mt-1">
                                @if($n->applicationStatus)
                                    <div class="rounded-circle bg-info-subtle text-info p-2"><i class="bi bi-info-circle"></i></div>
                                @elseif($n->applicationReceived)
                                    <div class="rounded-circle bg-primary-subtle text-primary p-2"><i class="bi bi-person-plus"></i></div>
                                @elseif($n->jobExpiring)
                                    <div class="rounded-circle bg-warning-subtle text-warning p-2"><i class="bi bi-exclamation-triangle"></i></div>
                                @elseif($n->jobMatch)
                                    <div class="rounded-circle bg-success-subtle text-success p-2"><i class="bi bi-stars"></i></div>
                                @endif
                            </div>

                            {{-- Content --}}
                            <div class="flex-grow-1">
                                <div class="d-flex justify-content-between align-items-center">
                                    <small class="fw-bold text-muted mb-1">
                                        @if($n->applicationStatus) STATUS UPDATE
                                        @elseif($n->applicationReceived) NEW APPLICANT
                                        @elseif($n->jobExpiring) JOB EXPIRING
                                        @elseif($n->jobMatch) JOB RECOMMENDATION
                                        @endif
                                    </small>
                                    
                                    {{-- TIME --}}
                                    <small class="text-muted">{{ $n->created_at->diffForHumans() }}</small>
                                </div>

                                <div class="mb-2 text-dark pe-4"> 
                                    @if($n->applicationStatus)
                                        Your application for <strong>{{ $n->applicationStatus->application->job->title ?? 'Unknown Job' }}</strong> 
                                        is now <span class="badge bg-secondary">{{ $n->applicationStatus->new_status }}</span>.
                                    @elseif($n->applicationReceived)
                                        You received a new application for <strong>{{ $n->applicationReceived->application->job->title ?? 'Unknown Job' }}</strong>.
                                    @elseif($n->jobExpiring)
                                        Job <strong>{{ $n->jobExpiring->posting->title ?? 'Job' }}</strong> expires soon.
                                    @elseif($n->jobMatch)
                                        New job match: <strong>{{ $n->jobMatch->posting->title ?? 'Job' }}</strong>.
                                    @endif
                                </div>
                                
                                {{-- ACTION ROW --}}
                                <div class="d-flex align-items-center mt-2">
                                    {{-- 1. View Details --}}
                                    <a href="{{ route('notifications.read', $n->notification_id) }}" class="small text-primary fw-bold text-decoration-none me-3">
                                        View Details <i class="bi bi-arrow-right"></i>
                                    </a>

                                    {{-- 2. Mark Read --}}
                                    @if(!$isRead)
                                        <a href="{{ route('notifications.mark_read', $n->notification_id) }}" 
                                        class="btn btn-sm btn-outline-secondary rounded-pill py-0 px-2 small position-relative z-2"
                                        style="font-size: 0.75rem;"
                                        title="Mark as read">
                                            <i class="bi bi-check2"></i> Mark Read
                                        </a>
                                    @else
                                        <span class="text-muted small"><i class="bi bi-check2-all"></i> Read</span>
                                    @endif

                                    {{-- 3. DELETE (Trash Can) - Pushed to Bottom Right --}}
                                    <div class="ms-auto">
                                        <form action="{{ route('notifications.destroy', $n->notification_id) }}" method="POST" 
                                              onsubmit="return confirm('Delete this notification?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-link text-danger p-0" title="Delete">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="text-center py-5 bg-white border rounded">
                        <i class="bi bi-inbox fs-1 text-muted opacity-50"></i>
                        <p class="mt-3 text-muted">No notifications found.</p>
                    </div>
                @endforelse
            </div>

            <div class="mt-4">
                {{-- Append current filter to pagination links --}}
                {{ $notifications->appends(['type' => $type])->links() }}
            </div>
        </div>
    </div>
</div>
@endsection