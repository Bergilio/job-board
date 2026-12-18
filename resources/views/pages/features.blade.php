@extends('layouts.app')

@section('title', 'Features')

@section('content')
<div class="container mt-5 mb-5">
    <section class="mb-5">
        <h1 class="display-4 fw-bold mb-3">Main Features</h1>
        <p class="lead text-muted">Everything you need to find your next opportunity or hire top talent.</p>
    </section>

    <!-- For Job Seekers -->
    <section class="mb-5">
        <h2 class="mb-4">
            <i class="bi bi-search text-primary me-2"></i>For Job Seekers
        </h2>
        <div class="row">
            <div class="col-md-6 mb-3">
                <div class="card h-100">
                    <div class="card-body">
                        <h5 class="card-title">
                            <i class="bi bi-funnel text-primary me-2"></i>Advanced Search & Filters
                        </h5>
                        <p class="card-text">
                            Find jobs by type (part-time, internship, one-off), location, salary range, and more.
                        </p>
                    </div>
                </div>
            </div>
            <div class="col-md-6 mb-3">
                <div class="card h-100">
                    <div class="card-body">
                        <h5 class="card-title">
                            <i class="bi bi-file-earmark-pdf text-primary me-2"></i>Professional Profile
                        </h5>
                        <p class="card-text">
                            Build your profile with education, skills, experience, and upload your resume.
                        </p>
                    </div>
                </div>
            </div>
            <div class="col-md-6 mb-3">
                <div class="card h-100">
                    <div class="card-body">
                        <h5 class="card-title">
                            <i class="bi bi-lightning-fill text-primary me-2"></i>One-Click Apply
                        </h5>
                        <p class="card-text">
                            Apply to jobs instantly with your stored resume and profile information.
                        </p>
                    </div>
                </div>
            </div>
            <div class="col-md-6 mb-3">
                <div class="card h-100">
                    <div class="card-body">
                        <h5 class="card-title">
                            <i class="bi bi-bookmark-star text-primary me-2"></i>Save Favorites for Later
                        </h5>
                        <p class="card-text">
                            Bookmark interesting jobs and review them whenever you're ready.
                        </p>
                    </div>
                </div>
            </div>
            <div class="col-md-6 mb-3">
                <div class="card h-100">
                    <div class="card-body">
                        <h5 class="card-title">
                            <i class="bi bi-bell text-primary me-2"></i>Real-Time Notifications
                        </h5>
                        <p class="card-text">
                            Get notified when your application status changes or new jobs match your profile.
                        </p>
                    </div>
                </div>
            </div>
            <div class="col-md-6 mb-3">
                <div class="card h-100">
                    <div class="card-body">
                        <h5 class="card-title">
                            <i class="bi bi-graph-up text-primary me-2"></i>Track Progress
                        </h5>
                        <p class="card-text">
                            Monitor all your applications in one dashboard with detailed status updates.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- For Employers -->
    <section class="mb-5">
        <h2 class="mb-4">
            <i class="bi bi-briefcase text-success me-2"></i>For Employers
        </h2>
        <div class="row">
            <div class="col-md-6 mb-3">
                <div class="card h-100">
                    <div class="card-body">
                        <h5 class="card-title">
                            <i class="bi bi-pencil-square text-success me-2"></i>Easy Job Posting
                        </h5>
                        <p class="card-text">
                            Create and manage job postings for part-time, internship, and entry-level roles.
                        </p>
                    </div>
                </div>
            </div>
            <div class="col-md-6 mb-3">
                <div class="card h-100">
                    <div class="card-body">
                        <h5 class="card-title">
                            <i class="bi bi-people-fill text-success me-2"></i>Qualified Candidates
                        </h5>
                        <p class="card-text">
                            Access a pool of motivated students and graduates with detailed profiles.
                        </p>
                    </div>
                </div>
            </div>
            <div class="col-md-6 mb-3">
                <div class="card h-100">
                    <div class="card-body">
                        <h5 class="card-title">
                            <i class="bi bi-inbox text-success me-2"></i>Application Management
                        </h5>
                        <p class="card-text">
                            Review applications, manage applicants, and update their status in real-time.
                        </p>
                    </div>
                </div>
            </div>
            <div class="col-md-6 mb-3">
                <div class="card h-100">
                    <div class="card-body">
                        <h5 class="card-title">
                            <i class="bi bi-shield-check text-success me-2"></i>Moderated Platform
                        </h5>
                        <p class="card-text">
                            Post with confidence on a safe, well-regulated platform dedicated to your needs.
                        </p>
                    </div>
                </div>
            </div>
            <div class="col-md-6 mb-3">
                <div class="card h-100">
                    <div class="card-body">
                        <h5 class="card-title">
                            <i class="bi bi-bell text-success me-2"></i>Instant Notifications
                        </h5>
                        <p class="card-text">
                            Get alerts when new applications arrive or your postings are about to expire.
                        </p>
                    </div>
                </div>
            </div>
            <div class="col-md-6 mb-3">
                <div class="card h-100">
                    <div class="card-body">
                        <h5 class="card-title">
                            <i class="bi bi-bar-chart text-success me-2"></i>Analytics
                        </h5>
                        <p class="card-text">
                            Track posting performance and application metrics to optimize your hiring.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>


</div>
@endsection
