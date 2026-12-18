@extends('layouts.app')

@section('content')
<div class="container py-5" style="max-width: 720px">

    <h3 class="fw-bold mb-4">Unblock Request</h3>

    <div class="card shadow-sm">
        <div class="card-body">

            <p><strong>Status:</strong>
                <span class="badge 
                    @if($request->status === 'Pending') bg-warning
                    @elseif($request->status === 'Approved') bg-success
                    @else bg-danger @endif">
                    {{ $request->status }}
                </span>
            </p>

            <p><strong>Submitted at:</strong> {{ $request->created_at }}</p>

            <hr>

            <p class="fw-semibold">Your reason:</p>
            <p class="text-muted">{{ $request->reason }}</p>

            @if($request->reviewed_at)
                <hr>
                <p class="text-muted mb-0">
                    Reviewed at {{ $request->reviewed_at }}
                </p>
            @endif

        </div>
    </div>

</div>
@endsection
