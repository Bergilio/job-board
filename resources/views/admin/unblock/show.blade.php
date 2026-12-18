@extends('layouts.app')

@section('content')
<div class="container py-5" style="max-width: 800px">

    <h3 class="fw-bold mb-4">Unblock Request</h3>

    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <p><strong>User:</strong> {{ $request->user->username }}</p>
            <p><strong>Reason:</strong></p>
            <p class="text-muted">{{ $request->reason }}</p>
        </div>
    </div>

    @if($request->status === 'Pending')
        <div class="d-flex gap-2">
            <form method="POST" action="{{ route('admin.unblock.approve', $request->request_id) }}">
                @csrf
                @method('PUT')
                <button class="btn btn-success">Approve</button>
            </form>

            <form method="POST" action="{{ route('admin.unblock.reject', $request->request_id) }}">
                @csrf
                @method('PUT')
                <button class="btn btn-danger">Reject</button>
            </form>
        </div>
    @else
        <div class="alert alert-info">
            This request has already been reviewed.
        </div>
    @endif

</div>
@endsection
