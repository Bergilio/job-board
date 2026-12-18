
@extends('layouts.app')

@section('title', 'FAQ')

@section('content')
<div class="container mt-5 mb-5">
    <section class="mb-5">
        <h1 class="display-4 fw-bold mb-3">Frequently Asked Questions</h1>
        <p class="lead text-muted">Find answers to common questions about UniCareers.</p>
    </section>

    <!-- For Job Seekers -->
    <section class="mb-5">
        <h2 class="mb-4">For Job Seekers</h2>
        <div class="accordion" id="seekerAccordion">
            <div class="accordion-item">
                <h2 class="accordion-header">
                    <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#seeker1">
                        How do I create an account?
                    </button>
                </h2>
                <div id="seeker1" class="accordion-collapse collapse show" data-bs-parent="#seekerAccordion">
                    <div class="accordion-body">
                        Click "Sign Up" at the top of the page, select "Job Seeker" as your account type, fill in your details, and you're ready to go! You can complete your profile later.
                    </div>
                </div>
            </div>
            <div class="accordion-item">
                <h2 class="accordion-header">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#seeker2">
                        How do I apply for a job?
                    </button>
                </h2>
                <div id="seeker2" class="accordion-collapse collapse" data-bs-parent="#seekerAccordion">
                    <div class="accordion-body">
                        Browse or search for jobs, click on a job posting, and click "Apply". Select your resume, add a cover letter, and submit. Employers will review your application.
                    </div>
                </div>
            </div>
            <div class="accordion-item">
                <h2 class="accordion-header">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#seeker3">
                        Can I upload multiple resumes?
                    </button>
                </h2>
                <div id="seeker3" class="accordion-collapse collapse" data-bs-parent="#seekerAccordion">
                    <div class="accordion-body">
                        Yes! You can upload and manage multiple resumes in your profile. When applying, you can choose which one to submit for each application.
                    </div>
                </div>
            </div>
            <div class="accordion-item">
                <h2 class="accordion-header">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#seeker4">
                        How do I track my applications?
                    </button>
                </h2>
                <div id="seeker4" class="accordion-collapse collapse" data-bs-parent="#seekerAccordion">
                    <div class="accordion-body">
                        Visit "My Applications" to see all your submitted applications with their current status. You'll also get notifications when employers update your application status.
                    </div>
                </div>
            </div>
            <div class="accordion-item">
                <h2 class="accordion-header">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#seeker5">
                        Can I withdraw my application?
                    </button>
                </h2>
                <div id="seeker5" class="accordion-collapse collapse" data-bs-parent="#seekerAccordion">
                    <div class="accordion-body">
                        Yes, you can withdraw your application at any time from the "My Applications" page, as long as it hasn't been finalized by the employer.
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- For Employers -->
    <section class="mb-5">
        <h2 class="mb-4">For Employers</h2>
        <div class="accordion" id="employerAccordion">
            <div class="accordion-item">
                <h2 class="accordion-header">
                    <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#employer1">
                        What types of jobs can I post?
                    </button>
                </h2>
                <div id="employer1" class="accordion-collapse collapse show" data-bs-parent="#employerAccordion">
                    <div class="accordion-body">
                        UniCareers supports part-time, internship, one-off projects, and entry-level positions. We focus on opportunities suitable for students and recent graduates.
                    </div>
                </div>
            </div>
            <div class="accordion-item">
                <h2 class="accordion-header">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#employer2">
                        How do I create a job posting?
                    </button>
                </h2>
                <div id="employer2" class="accordion-collapse collapse" data-bs-parent="#employerAccordion">
                    <div class="accordion-body">
                        Sign up as an employer, complete your company profile, click "Post a Job", fill in the details (title, description, type, location, salary), and submit for review. Your posting will be live once approved.
                    </div>
                </div>
            </div>
            <div class="accordion-item">
                <h2 class="accordion-header">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#employer3">
                        How long are job postings active?
                    </button>
                </h2>
                <div id="employer3" class="accordion-collapse collapse" data-bs-parent="#employerAccordion">
                    <div class="accordion-body">
                        Job postings are active for 30 days by default. You can extend, edit, or close a posting at any time from your dashboard.
                    </div>
                </div>
            </div>
            <div class="accordion-item">
                <h2 class="accordion-header">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#employer4">
                        How do I review applications?
                    </button>
                </h2>
                <div id="employer4" class="accordion-collapse collapse" data-bs-parent="#employerAccordion">
                    <div class="accordion-body">
                        Go to your job posting and click "View Applicants". You can review resumes, cover letters, and candidate profiles. Update application status to shortlist, accept, or reject candidates.
                    </div>
                </div>
            </div>
            <div class="accordion-item">
                <h2 class="accordion-header">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#employer5">
                        Is posting on UniCareers free?
                    </button>
                </h2>
                <div id="employer5" class="accordion-collapse collapse" data-bs-parent="#employerAccordion">
                    <div class="accordion-body">
                        Yes! Posting jobs on UniCareers is completely free. We're committed to making recruitment accessible for all employers hiring student talent.
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- General -->
    <section class="mb-5">
        <h2 class="mb-4">General</h2>
        <div class="accordion" id="generalAccordion">
            <div class="accordion-item">
                <h2 class="accordion-header">
                    <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#general1">
                        Is UniCareers free to use?
                    </button>
                </h2>
                <div id="general1" class="accordion-collapse collapse show" data-bs-parent="#generalAccordion">
                    <div class="accordion-body">
                        Yes, UniCareers is completely free for both job seekers and employers. We're dedicated to removing barriers to opportunity.
                    </div>
                </div>
            </div>
            <div class="accordion-item">
                <h2 class="accordion-header">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#general2">
                        How do you protect my privacy?
                    </button>
                </h2>
                <div id="general2" class="accordion-collapse collapse" data-bs-parent="#generalAccordion">
                    <div class="accordion-body">
                        We take privacy seriously and comply with GDPR. Your personal data is protected with encryption, secure authentication, and role-based access control. Read our Privacy Policy for details.
                    </div>
                </div>
            </div>
            <div class="accordion-item">
                <h2 class="accordion-header">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#general3">
                        What should I do if I find inappropriate content?
                    </button>
                </h2>
                <div id="general3" class="accordion-collapse collapse" data-bs-parent="#generalAccordion">
                    <div class="accordion-body">
                        Please report it immediately using the report button on the job posting or content. Our moderation team reviews all reports and takes action to ensure platform safety.
                    </div>
                </div>
            </div>
            <div class="accordion-item">
                <h2 class="accordion-header">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#general4">
                        Can I delete my account?
                    </button>
                </h2>
                <div id="general4" class="accordion-collapse collapse" data-bs-parent="#generalAccordion">
                    <div class="accordion-body">
                        Yes. Go to your account settings and select "Delete Account". Your personal data will be permanently removed in compliance with GDPR.
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Still have questions? -->
    <section class="p-5 bg-light rounded text-center">
        <h3 class="mb-3">Still have questions?</h3>
        <p class="text-muted mb-4">Can't find what you're looking for? Get in touch with our support team.</p>
        <a href="{{ route('contact') }}" class="btn btn-primary btn-lg">Contact Us</a>
    </section>
</div>
@endsection