@extends('layouts.app')

@section('content')
<div class="container py-5">

    <h3 class="fw-bold mb-4">Unblock Requests</h3>

    <div class="card shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>User</th>
                        <th>Status</th>
                        <th>Submitted</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($requests as $req)
                        <tr>
                            <td>{{ $req->user->username }}</td>
                            <td>
                                <span class="badge 
                                    @if($req->status === 'Pending') bg-warning
                                    @elseif($req->status === 'Approved') bg-success
                                    @else bg-danger @endif">
                                    {{ $req->status }}
                                </span>
                            </td>
                            <td>{{ $req->created_at }}</td>
                            <td class="text-end">
                                <a href="{{ route('admin.unblock.show', $req->request_id) }}"
                                   class="btn btn-sm btn-outline-primary">
                                    View
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection
