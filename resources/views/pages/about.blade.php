
@extends('layouts.app')

@section('title', 'About UniCareers')

@section('content')
<div class="container mt-5 mb-5">
    <!-- Hero Section -->
    <section class="mb-5">
        <h1 class="display-4 fw-bold mb-3">About UniCareers</h1>
        <p class="lead text-muted">
            Empowering students and graduates to find flexible work opportunities that support financial independence and career growth.
        </p>
    </section>

    <!-- Mission Section -->
    <section class="mb-5 p-4 bg-light rounded">
        <h2 class="mb-3">Our Mission</h2>
        <p>
            UniCareers is a dedicated job board connecting students and recent graduates with part-time, one-off, and entry-level opportunities. We understand the unique needs of academic calendars and the importance of first career steps.
        </p>
        <p class="mb-0">
            Our platform provides a safe, fair, and well-moderated environment where students can discover relevant opportunities, manage applications, and build professional profiles while employers can efficiently reach qualified young talent.
        </p>
    </section>

    <!-- Values Section -->
    <section class="mb-5">
        <h2 class="mb-4">Our Values</h2>
        <div class="row">
            <div class="col-md-4 mb-3">
                <div class="card h-100">
                    <div class="card-body">
                        <h5 class="card-title">
                            <i class="bi bi-shield-check text-primary me-2"></i>Safety & Trust
                        </h5>
                        <p class="card-text">We maintain a secure, moderated platform where users can apply with confidence.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-3">
                <div class="card h-100">
                    <div class="card-body">
                        <h5 class="card-title">
                            <i class="bi bi-accessible text-primary me-2"></i>Accessibility
                        </h5>
                        <p class="card-text">Inclusive design for all students, regardless of background or ability.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-3">
                <div class="card h-100">
                    <div class="card-body">
                        <h5 class="card-title">
                            <i class="bi bi-star text-primary me-2"></i>Excellence
                        </h5>
                        <p class="card-text">High-quality opportunities from trusted employers and universities.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Team Section -->
    <section class="mb-5">
        <h2 class="mb-4">Our Team</h2>
        <p class="mb-4 text-muted">
            Built by a dedicated team of developers, designers, and engineers passionate about bridging the gap between students and employers.
        </p>
        <div class="row">
            <div class="col-md-6 col-lg-3 mb-3">
                <div class="card text-center">
                    <div class="card-body">
                        <div class="mb-3">
                            <div class="bg-primary rounded-circle d-inline-flex align-items-center justify-content-center" style="width: 80px; height: 80px;">
                                <span class="text-white fs-4 fw-bold">AM</span>
                            </div>
                        </div>
                        <h5 class="card-title">António Miller</h5>
                        <p class="card-text text-muted small">Full Stack Developer</p>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-3 mb-3">
                <div class="card text-center">
                    <div class="card-body">
                        <div class="mb-3">
                            <div class="bg-success rounded-circle d-inline-flex align-items-center justify-content-center" style="width: 80px; height: 80px;">
                                <span class="text-white fs-4 fw-bold">MR</span>
                            </div>
                        </div>
                        <h5 class="card-title">Margarida Ribeiro</h5>
                        <p class="card-text text-muted small">Full Stack Developer</p>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-3 mb-3">
                <div class="card text-center">
                    <div class="card-body">
                        <div class="mb-3">
                            <div class="bg-info rounded-circle d-inline-flex align-items-center justify-content-center" style="width: 80px; height: 80px;">
                                <span class="text-white fs-4 fw-bold">PS</span>
                            </div>
                        </div>
                        <h5 class="card-title">Pedro Salgado</h5>
                        <p class="card-text text-muted small">Full Stack Developer</p>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-3 mb-3">
                <div class="card text-center">
                    <div class="card-body">
                        <div class="mb-3">
                            <div class="bg-warning rounded-circle d-inline-flex align-items-center justify-content-center" style="width: 80px; height: 80px;">
                                <span class="text-white fs-4 fw-bold">SC</span>
                            </div>
                        </div>
                        <h5 class="card-title">Sofia Cruz</h5>
                        <p class="card-text text-muted small">Full Stack Developer</p>
                    </div>
                </div>
            </div>
        </div>
    </section>


</div>
@endsection
