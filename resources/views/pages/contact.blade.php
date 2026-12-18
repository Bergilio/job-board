@extends('layouts.app')

@section('title', 'Contact Us')

@section('content')
<div class="container mt-5 mb-5">
    <section class="mb-5">
        <h1 class="display-4 fw-bold mb-3">Contact Us</h1>
        <p class="lead text-muted">Have a question? We'd love to hear from you. Send us a message and we'll respond as soon as possible.</p>
    </section>

    <div class="row">
        <!-- Contact Form -->
        <div class="col-lg-7 mb-5">
            @if($errors->any())
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <strong>Oops! There were some errors:</strong>
                    <ul class="mb-0">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <strong>Success!</strong> Your message has been sent. We'll get back to you soon.
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <form action="{{ route('contact.store') }}" method="POST" novalidate>
                @csrf
                
                <div class="mb-3">
                    <label for="name" class="form-label">Full Name *</label>
                    <input 
                        type="text" 
                        id="name" 
                        name="name" 
                        class="form-control @error('name') is-invalid @enderror" 
                        placeholder="Your name"
                        value="{{ old('name') }}"
                        required
                    >
                    @error('name') 
                        <div class="invalid-feedback d-block">{{ $message }}</div> 
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="email" class="form-label">Email Address *</label>
                    <input 
                        type="email" 
                        id="email" 
                        name="email" 
                        class="form-control @error('email') is-invalid @enderror" 
                        placeholder="your@email.com"
                        value="{{ old('email') }}"
                        required
                    >
                    @error('email') 
                        <div class="invalid-feedback d-block">{{ $message }}</div> 
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="subject" class="form-label">Subject</label>
                    <input 
                        type="text" 
                        id="subject" 
                        name="subject" 
                        class="form-control" 
                        placeholder="What's this about?"
                        value="{{ old('subject') }}"
                    >
                </div>

                <div class="mb-3">
                    <label for="message" class="form-label">Message *</label>
                    <textarea 
                        id="message" 
                        name="message" 
                        class="form-control @error('message') is-invalid @enderror" 
                        rows="6" 
                        placeholder="Tell us what you think..."
                        required
                    >{{ old('message') }}</textarea>
                    <small class="form-text text-muted d-block mt-1">Minimum 10 characters</small>
                    @error('message') 
                        <div class="invalid-feedback d-block">{{ $message }}</div> 
                    @enderror
                </div>

                <button type="submit" class="btn btn-primary btn-lg w-100">
                    <i class="bi bi-send me-2"></i>Send Message
                </button>
            </form>
        </div>

        <!-- Contact Info -->
        <div class="col-lg-5">
            <div class="card mb-4">
                <div class="card-body">
                    <h5 class="card-title mb-3">
                        <i class="bi bi-envelope text-primary me-2"></i>Email
                    </h5>
                    <p class="card-text">
                        <a href="mailto:support@unicareers.pt" class="text-decoration-none">
                            support@unicareers.pt
                        </a>
                    </p>
                </div>
            </div>

            <div class="card mb-4">
                <div class="card-body">
                    <h5 class="card-title mb-3">
                        <i class="bi bi-geo-alt text-primary me-2"></i>Location
                    </h5>
                    <p class="card-text">
                        FEUP - Faculty of Engineering<br>
                        University of Porto<br>
                        Porto, Portugal
                    </p>
                </div>
            </div>

            <div class="card">
                <div class="card-body">
                    <h5 class="card-title mb-3">
                        <i class="bi bi-clock text-primary me-2"></i>Response Time
                    </h5>
                    <p class="card-text">
                        We typically respond to inquiries within 24-48 hours during business days.
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
