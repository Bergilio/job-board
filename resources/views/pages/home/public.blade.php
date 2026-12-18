@extends('layouts.app')

@section('content')
<!-- Hero Section -->
<div class="container">
    <div class="py-5 text-center">
        <h1 class="display-4 fw-bold text-primary mb-3">Find Your Next Opportunity</h1>
        <p class="lead text-muted mb-4">
            Internships, part-time jobs, and early-career roles designed for students and graduates.
        </p>

        <!-- Search bar -->
        <form action="/jobs" class="d-flex justify-content-center mt-4">
            <div class="input-group input-group-lg w-50">
                <input type="text" name="query" class="form-control" placeholder="Search jobs, skills, company...">
                <button class="btn btn-primary px-4">Search</button>
            </div>
        </form>

        <div class="mt-4">
            <a href="/jobs" class="btn btn-outline-primary btn-lg me-2">Browse Jobs</a>

            @guest
                <a href="{{ route('register') }}" class="btn btn-primary btn-lg">Create Account</a>
            @endguest
        </div>
    </div>

    <!-- Stats Section -->
    <div class="bg-light py-4 mb-4">
        <div class="row text-center">
            <div class="col-md-4">
                <h3 class="fw-bold">{{ $activeJobs }}</h3>
                <p class="text-muted mb-0">Active Job Postings</p>
            </div>
            <div class="col-md-4">
                <h3 class="fw-bold">{{ $studentsPlaced }}</h3>
                <p class="text-muted mb-0">Students Placed</p>
            </div>
            <div class="col-md-4">
                <h3 class="fw-bold">{{ $jobSeekers }}</h3>
                <p class="text-muted mb-0">Job Seekers</p>
            </div>
        </div>
    </div>

    <!-- Popular Categories -->
    <div class="mt-4">
        <h2 class="fw-bold text-center mb-4">Popular Categories</h2>

        <div class="row g-4 justify-content-center">

            <div class="col-md-3">
                <div class="card shadow-sm border-0 text-center p-4">
                    <i class="bi bi-laptop fs-1 text-primary mb-3"></i>
                    <h5>IT & Software</h5>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card shadow-sm border-0 text-center p-4">
                    <i class="bi bi-megaphone fs-1 text-primary mb-3"></i>
                    <h5>Marketing</h5>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card shadow-sm border-0 text-center p-4">
                    <i class="bi bi-people fs-1 text-primary mb-3"></i>
                    <h5>Customer Support</h5>
                </div>
            </div>

        </div>
    </div>

    <!-- How It Works Section -->
    <div class="mt-5 mb-5">
        <h2 class="fw-bold text-center mb-5">How It Works</h2>

        <div class="row text-center g-4">

            <div class="col-md-4">
                <div class="p-4">
                    <div class="rounded-circle bg-primary text-white d-inline-flex justify-content-center align-items-center mb-3" style="width:70px; height:70px;">
                        1
                    </div>
                    <h5>Create your profile</h5>
                    <p class="text-muted">Set up your student or graduate profile and upload your résumé.</p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="p-4">
                    <div class="rounded-circle bg-primary text-white d-inline-flex justify-content-center align-items-center mb-3" style="width:70px; height:70px;">
                        2
                    </div>
                    <h5>Browse job opportunities</h5>
                    <p class="text-muted">Explore early-career roles tailored to your skills and interests.</p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="p-4">
                    <div class="rounded-circle bg-primary text-white d-inline-flex justify-content-center align-items-center mb-3" style="width:70px; height:70px;">
                        3
                    </div>
                    <h5>Apply with one click</h5>
                    <p class="text-muted">Submit applications smoothly and track your progress in one place.</p>
                </div>
            </div>

        </div>
    </div>
</div>
@endsection
