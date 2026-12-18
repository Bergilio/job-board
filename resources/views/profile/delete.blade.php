@extends('layouts.app')

@section('content')
<div class="container py-4" style="max-width: 720px;">
    <div class="card border-danger">
        <div class="card-body">
            <h4 class="text-danger fw-bold mb-2">Delete account</h4>
            <p class="text-muted mb-4">
                This will permanently delete your account and associated data. This action cannot be undone.
            </p>

            <form method="POST" action="{{ route('profile.delete') }}">
                @csrf
                @method('DELETE')

                <div class="mb-3">
                    <label class="form-label fw-bold">Confirm your password</label>
                    <input type="password" name="password" class="form-control" required>
                    @error('password')
                        <div class="text-danger small mt-2">{{ $message }}</div>
                    @enderror
                </div>

                <div class="d-flex gap-2">
                    <button class="btn btn-danger">Yes, delete my account</button>
                    <a href="{{ route('profile.edit') }}" class="btn btn-outline-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
