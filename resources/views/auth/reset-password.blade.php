@extends('layouts.guest')

@section('title', 'Reset Password - UniCareers')

@section('content')
<div class="d-flex align_items-center justify-content-center h-100 pt-5">
    <div class="col-11 col-sm-8 col-md-7 col-lg-5 col-xl-4">
        <div class="card shadow-lg border-0 rounded-4 p-4 p-md-5">
            <h1 class="display-5 fw-bold text-center text-primary mb-2">UniCareers</h1>
            <p class="text-center text-muted mb-4">Reset Password</p>
            @if (session('status'))
                <div class="alert alert-success text-center mb-4" role="alert">
                    {{ session('status') }}
                </div>
            @endif

            <form method="POST" action="{{ route('password.update') }}">
                @csrf
                <input type="hidden" name="token" value="{{ request()->route('token') }}">
                <div class="mb-3">
                    <label for="email" class="form-label fw-semibold">Email Address</label>
                    <input type="email" name="email" id="email" class="form-control form-control @error('email') is-invalid @enderror" value="{{ old('email', request()->email) }}" required autocomplete="email" autofocus>

                    @error('email')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>
                <div class="mb-3">
                    <label for="password" class="form-label fw-semibold">New Password</label>
                    <input type="password" name="password" id="password" class="form-control form-control-lg @error('password') is-invalid @enderror" required autocomplete="new-password">

                    @error('password')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>
                <div class="mb-4">
                    <label for="password_confirmation" class="form-label fw-semibold">Confirm New Password</label>
                    <input type="password" name="password_confirmation" id="password_confirmation" class="form-control form-control-lg" autocomplete="new-password" required>
                </div>
                <div class="d-grid">
                    <button type="submit" class="btn btn-primary btn-lg shadow-sm">
                        {{__('Reset Password') }}
                    </button>
                </div>
                <div class="text-center mt-4">
                    <a href="{{ route('login') }}" class="fw-semibold text-decoration-none" text-muted>
                        &larr; Go back to Login
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
