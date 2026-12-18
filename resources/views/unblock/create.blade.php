@extends('layouts.app')

@section('content')
<div class="container py-5" style="max-width: 720px">

    <div class="alert alert-danger">
        <h5 class="fw-bold mb-1">Your account is blocked</h5>
        <p class="mb-0">
            You can submit an appeal explaining why your account should be unblocked.
        </p>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <h4 class="fw-bold mb-3">Appeal for Unblock</h4>

            <form method="POST" action="{{ route('unblock.store') }}">
                @csrf

                <div class="mb-3">
                    <label class="form-label fw-semibold">Reason</label>
                    <textarea
                        name="reason"
                        class="form-control @error('reason') is-invalid @enderror"
                        rows="5"
                        placeholder="Explain your situation..."
                        required
                    >{{ old('reason') }}</textarea>

                    @error('reason')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="d-flex justify-content-end">
                    <button class="btn btn-primary">
                        Submit Appeal
                    </button>
                </div>
            </form>
        </div>
    </div>

</div>
@endsection
