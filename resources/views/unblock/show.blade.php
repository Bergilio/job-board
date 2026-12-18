@extends('layouts.app')

@section('content')
  <h2>Unblock Request #{{ $request->request_id }}</h2>

  <p>
    <strong>User:</strong> {{ $request->user->name ?? 'Unknown' }}
    ({{ $request->user->email ?? '' }})
  </p>

  <p><strong>Status:</strong> {{ $request->status }}</p>
  <p><strong>Submitted at:</strong> {{ $request->created_at }}</p>

  <h4>Reason</h4>
  <p>{{ $request->reason }}</p>

  @if ($request->status === 'Pending')
    <form method="POST" action="{{ route('admin.unblock.approve', $request->request_id) }}" style="display:inline;">
      @csrf
      <button type="submit">Approve</button>
    </form>

    <form method="POST" action="{{ route('admin.unblock.reject', $request->request_id) }}" style="display:inline;">
      @csrf
      <button type="submit">Reject</button>
    </form>
  @else
    <p>
      Reviewed at: <strong>{{ $request->reviewed_at }}</strong><br>
      Reviewed by: <strong>{{ $request->reviewer->name ?? 'Unknown' }}</strong>
    </p>
  @endif

  <p><a href="{{ route('admin.unblock.index') }}">← Back to list</a></p>
@endsection
