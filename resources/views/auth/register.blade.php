@extends('layouts.guest')

@section('title', 'Register - UniCareers')

@section('content')
<div class="d-flex align-items-center justify-content-center min-vh-100 py-5">
    {{-- "In-Between" Size: col-lg-7 (Login is typically col-lg-4 or 5) --}}
    <div class="col-11 col-md-9 col-lg-7 col-xl-6">

        {{-- Main Card --}}
        <div class="card shadow-lg border-0 rounded-4 p-4">
            
            <div class="text-center mb-5">
                <h1 class="display-6 fw-bold text-primary mb-1">UniCareers</h1>
                <p class="text-muted small">Create your account</p>
            </div>

            @if ($errors->any())
                <div class="alert alert-danger rounded-3 mb-4 small">
                    <ul class="mb-0 ps-3">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('register') }}">
                @csrf
                <input type="hidden" id="role_input" name="user_role" required>

                {{-- STEP 1: Role Selection --}}
                <div class="mb-5">
                    <label class="form-label fw-bold text-secondary small text-uppercase ls-1 d-block mb-3">1. What is your role in the job market</label>
                    
                    <div class="row g-3">
                        {{-- Seeker Button --}}
                        <div class="col-6">
                            <div id="btn-seeker" onclick="selectRole('seeker')" 
                                 class="card h-100 text-center p-4 border-2 cursor-pointer transition-all" 
                                 style="cursor: pointer;">
                                <i class="bi bi-person-badge fs-2 text-secondary mb-2"></i>
                                <div class="fw-bold text-dark">Job Seeker</div>
                            </div>
                        </div>

                        {{-- Employer Button --}}
                        <div class="col-6">
                            <div id="btn-employer" onclick="selectRole('employer')" 
                                 class="card h-100 text-center p-4 border-2 cursor-pointer transition-all" 
                                 style="cursor: pointer;">
                                <i class="bi bi-briefcase fs-2 text-secondary mb-2"></i>
                                <div class="fw-bold text-dark">Employer</div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- STEP 2 & 3: Dynamic Form --}}
                <div id="main-form" class="d-none">
                    
                    {{-- Personal Details --}}
                    <div class="mb-4">
                        <label class="form-label fw-bold text-secondary small text-uppercase ls-1 border-bottom w-100 pb-2 mb-3">
                            2. Personal Details
                        </label>
                        
                        <div class="row g-3">
                            <div class="col-12">
                                <input type="text" name="name" class="form-control form-control-lg" placeholder="Full Name" value="{{ old('name') }}" required>
                            </div>
                            <div class="col-12">
                                <input type="text" name="username" class="form-control form-control-lg" placeholder="Username" value="{{ old('username') }}" required>
                            </div>
                            <div class="col-12">
                                <input type="email" name="email" class="form-control form-control-lg" placeholder="Email Address" value="{{ old('email') }}" required>
                            </div>
                            <div class="col-12">
                                <input type="text" name="contact" class="form-control form-control-lg" placeholder="Contact Phone (Optional)" value="{{ old('contact') }}">
                            </div>
                            <div class="col-md-6">
                                <input type="password" name="password" class="form-control form-control-lg" placeholder="Password" required>
                            </div>
                            <div class="col-md-6">
                                <input type="password" name="confirm_password" class="form-control form-control-lg" placeholder="Confirm Password" required>
                            </div>
                        </div>
                    </div>

                    {{-- Company Details (Employer Only) --}}
                    <div id="company-section" class="d-none mb-4">
                        <label class="form-label fw-bold text-secondary small text-uppercase ls-1 border-bottom w-100 pb-2 mb-3 mt-2">
                            3. Company Details
                        </label>
                        
                        <div class="row g-3">
                            <div class="col-12">
                                <input type="text" name="company_name" class="form-control form-control-lg" placeholder="Company Name" value="{{ old('company_name') }}">
                            </div>
                            <div class="col-md-6">
                                <input type="text" onfocus="(this.type='date')" name="founded_date" class="form-control form-control-lg" placeholder="Date of Foundation" value="{{ old('founded_date') }}">
                            </div>
                            <div class="col-md-6">
                                <input type="text" name="industry" class="form-control form-control-lg" placeholder="Industry (e.g. Tech)" value="{{ old('industry') }}">
                            </div>
                            <div class="col-12">
                                <input type="url" name="website" class="form-control form-control-lg" placeholder="Website (https://...)" value="{{ old('website') }}">
                            </div>
                        </div>
                    </div>

                    {{-- Submit Button --}}
                    <div class="d-grid mt-5">
                        <button type="submit" class="btn btn-primary btn-lg fw-bold py-3">Create Account</button>
                    </div>

                </div>

                {{-- Login Link --}}
                <p class="text-center text-muted mt-4 mb-0 small">
                    Already have an account? <a href="{{ route('login') }}" class="fw-bold text-decoration-none">Login here</a>
                </p>
            </form>
        </div>
    </div>
</div>

<script>
    function selectRole(role) {
        // 1. Set hidden input
        document.getElementById('role_input').value = role;

        const btnSeeker = document.getElementById('btn-seeker');
        const btnEmployer = document.getElementById('btn-employer');
        const companySection = document.getElementById('company-section');

        // 2. Reset Classes
        const activeClasses = ['border-primary', 'bg-primary-subtle', 'text-primary'];
        const inactiveClasses = ['border-2']; 
        
        btnSeeker.classList.remove(...activeClasses);
        btnEmployer.classList.remove(...activeClasses);

        // 3. Apply Active Styles
        if(role === 'seeker') {
            btnSeeker.classList.add(...activeClasses);
            companySection.classList.add('d-none'); // Hide company section
        } else {
            btnEmployer.classList.add(...activeClasses);
            companySection.classList.remove('d-none'); // Show company section
        }

        // 4. Show Main Form
        document.getElementById('main-form').classList.remove('d-none');
        
        // 5. Scroll smoothly
        setTimeout(() => {
            document.getElementById('main-form').scrollIntoView({behavior: 'smooth', block: 'center'});
        }, 100);
    }
</script>

@endsection