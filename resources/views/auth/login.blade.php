@extends('layouts.guest')

@section('title', 'Login - UniCareers')

@section('content')
<div class="d-flex align-items-center justify-content-center h-100 pt-5">
    <div class="col-11 col-sm-8 col-md-6 col-lg-5 col-xl-4">

        {{-- Card Principal --}}
        <div class="card shadow-lg border-0 rounded-4 p-4 p-md-5">

            <h1 class="display-5 fw-bold text-center text-primary mb-2">UniCareers</h1>
            <p class="text-center text-muted mb-4">Login to your account</p>

            <form method="POST" action="{{ route('login') }}">
                @csrf

                {{-- Email --}}
                <div class="mb-3">
                    <label for="email" class="form-label fw-semibold">Email</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus class="form-control form-control-lg @error('email') is-invalid @enderror">

                    @error('email')
                        <div class="invalid-feedback"> {{ $message }} </div>
                    @enderror

                </div>

                {{-- Password --}}
                <div class="mb-3">
                    <label for="password" class="form-label fw-semibold">Password</label>
                    <input id="password" type="password" name="password" required class="form-control form-control-lg @error('password') is-invalid @enderror">

                    @error('password')
                        <div class="invalid-feedback"> {{ $message }} </div>
                    @enderror

                </div>

                {{-- Remember Me --}}
                <div class="form-check mb-3">
                    <input type="checkbox" name="remember" id="remember" class="form-check-input">
                    <label for="remember" class="form-check-label">Remember Me</label>
                </div>

                <div class="text-end mb-3">
                    <a href="{{ route('password.request') }}" class="text-decoration-none">Forgot Password?</a>
                </div>

                {{-- Submit --}}
                <div class="d-grid">
                    <button type="submit" class="btn btn-primary btn-lg fw-bold">Login</button>
                </div>

                {{-- Register Link --}}
                <p class="text-center text-muted mt-4">
                    Don't have an account? <a href="{{ route('register') }}" class="fw-semibold text-decoration-none">Register</a>
                </p>

                @if (session('error'))
                    <div class="alert alert-danger text-center" role="alert">
                        {{ session('error') }}
                    </div>
                @endif
                @if (session('status'))
                    <p class="text-success text-center mt-2">{{ session('status') }}</p>
                @endif
            </form>
        </div>
    </div>
</div>
@endsection
