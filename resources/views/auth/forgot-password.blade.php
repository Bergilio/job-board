@extends('layouts.guest')

@section('title', 'Forgot Password - UniCareers')

@section('content')
<div class="d-flex align-items-center justify-content-center h-100 pt-5">
    <div class="col-11 col-sm-8 col-md-6 col-lg-5 col-xl-4">
        <div class="card shadow-lg border-0 rounded-4 p-4 p-md-5">
            <h1 class="display-5 fw-bold text-center text-primary mb-2">UniCareers</h1>
            <p class="text-center text-muted mb-4">Reset Your Password</p>

            @if (session('status'))
                <div class="alert alert-success text-center mb-4" role="alert">{{ session('status') }}</div>
            @endif

            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('password.email') }}">
                @csrf
                    <div class="mb-4">
                        <label for="email" class="form-label fw-semibold">Email Address</label>
                        <input type="email" name="email" id="email" class="form-control form-control-lg @error('email') is-invalid @enderror" value="{{ old('email') }}" required autocomplete="email" autofocus>

                        @error('email')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                            @enderror
                        </div>

                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary btn-lg">{{ __('Send Password Reset Link') }}</button>
                        </div>

                        <div class="text-center mt-4">
                            <a href="{{ route('login') }}" class="fw-semibold text-decoration-none text-muted">
                                &larr; Back to Login
                            </a>
                        </div>
            </form>
        </div>
    </div>
</div>
@endsection
