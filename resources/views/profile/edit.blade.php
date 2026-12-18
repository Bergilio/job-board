@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white border-bottom p-4">
                    <h4 class="fw-bold mb-0">Edit Profile</h4>
                </div>

                <div class="card-body p-4">
                    <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data">
                        @csrf

                        {{-- PROFILE PICTURE --}}
                        <h5 class="text-primary mb-3">Profile Picture</h5>

                        <div class="d-flex align-items-center gap-3 mb-4">
                            @if($user->picture)
                                <img
                                    src="{{ asset('storage/' . $user->picture) }}"
                                    alt="Profile picture"
                                    class="rounded-circle border"
                                    style="width: 72px; height: 72px; object-fit: cover;"
                                >
                            @else
                                <div class="rounded-circle bg-secondary-subtle border d-flex align-items-center justify-content-center"
                                    style="width: 72px; height: 72px;">
                                    <span class="text-secondary fw-bold">
                                        {{ strtoupper(substr($user->name ?? 'U', 0, 1)) }}
                                    </span>
                                </div>
                            @endif

                            <div class="flex-grow-1">
                                <input class="form-control" type="file" name="picture" accept="image/png,image/jpeg,image/jpg">
                                @error('picture')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                                <div class="form-text">PNG/JPG até 2MB.</div>
                            </div>
                        </div>

                        {{-- 1. SHARED BASIC INFO --}}
                        <h5 class="text-primary mb-3">Basic Information</h5>
                        
                        <div class="mb-3">
                            <label class="form-label fw-bold">Display Name</label>
                            <input type="text" name="name" value="{{ old('name', $user->name) }}" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Bio / Summary</label>
                            <textarea name="bio" class="form-control" rows="4">{{ old('bio', $user->bio) }}</textarea>
                            <div class="form-text">Tell us a little about yourself.</div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-bold">Contact Info (Phone)</label>
                            <input type="text" name="contact" value="{{ old('contact', $user->contact) }}" class="form-control">
                        </div>

                        {{-- 2. JOB SEEKER SPECIFIC --}}
                        @if($user->role === 'JobSeeker')
                            <hr class="my-4">
                            <h5 class="text-success mb-3">Job Preferences</h5>
                            
                            <div class="form-check form-switch mb-3">
                                <input class="form-check-input" type="checkbox" name="open_to_work" value="1" id="openToWork" 
                                    {{ $user->jobSeeker->open_to_work ? 'checked' : '' }}>
                                <label class="form-check-label fw-bold" for="openToWork">I am Open to Work</label>
                                <div class="form-text">When on, recruiters can find you in search results.</div>
                            </div>
                        @endif

                        {{-- 3. EMPLOYER SPECIFIC --}}
                        @if($user->role === 'Employer')
                            <hr class="my-4">
                            <h5 class="text-primary mb-3">Company Details</h5>

                            <div class="mb-3">
                                <label class="form-label fw-bold">Company Name</label>
                                <input type="text" name="company_name" value="{{ old('company_name', $user->employer->company_name) }}" class="form-control">
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-bold">Industry</label>
                                    <input type="text" name="industry" value="{{ old('industry', $user->employer->industry) }}" class="form-control">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-bold">Website</label>
                                    <input type="url" name="website" value="{{ old('website', $user->employer->website) }}" class="form-control" placeholder="https://...">
                                </div>
                            </div>
                        @endif

                        <h5 class="text-primary mb-3">Delete Account</h5>

                        <div class="card border-danger">
                            <div class="card-body">
                                <h5 class="text-danger fw-bold mb-2">Danger Zone</h5>
                                <p class="text-muted mb-3">Permanently delete your account and all associated data.</p>
                                <a href="{{ route('profile.delete.confirm') }}" class="btn btn-danger">
                                    Delete account
                                </a>
                            </div>
                        </div>

                        <div class="d-grid gap-2 mt-4">
                            <button type="submit" class="btn btn-primary btn-lg">Save Changes</button>
                            <a href="{{ route('profile.show', $user->user_id) }}" class="btn btn-outline-secondary">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection