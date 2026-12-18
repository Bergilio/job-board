@extends('layouts.app')

@section('content')
<div class="container py-5">

    {{-- 1. HEADER PROFILE CARD --}}
    <div class="card shadow-sm border-0 overflow-hidden mb-4">
        <div class="bg-primary" style="height: 120px;"></div>
        
        <div class="card-body px-4 px-md-5 position-relative">
            <div class="row align-items-end">
                {{-- Avatar / Logo --}}
                <div class="col-auto position-relative" style="margin-top: -60px;">
                    @if($user->picture)
                        <img src="{{ asset('storage/' . $user->picture) }}" 
                             class="rounded-circle border border-4 border-white shadow-sm" 
                             style="width: 120px; height: 120px; object-fit: cover;">
                    @else
                        <div class="rounded-circle border border-4 border-white shadow-sm bg-light d-flex align-items-center justify-content-center fw-bold text-secondary display-4" 
                             style="width: 120px; height: 120px;">
                            {{ strtoupper(substr($user->name, 0, 1)) }}
                        </div>
                    @endif
                </div>

                {{-- Name & Headline --}}
                <div class="col pt-3 pt-md-0">
                    <h2 class="fw-bold mb-0">
                        {{ $user->role === 'Employer' ? $user->employer->company_name : $user->name }}
                    </h2>
                    <p class="text-muted mb-0">
                        {{ '@' . $user->username }}
                        @if($user->role === 'Employer' && $user->employer->industry)
                            &bull; {{ $user->employer->industry }}
                        @endif
                    </p>
                    
                    @if($user->role === 'JobSeeker' && $user->jobSeeker->open_to_work)
                        <span class="badge bg-success-subtle text-success mt-2">
                            <i class="bi bi-check-circle-fill me-1"></i> Open to Work
                        </span>
                    @endif
                </div>

                {{-- Action Buttons --}}
                <div class="col-12 col-md-auto mt-3 mt-md-0">
                    @if(Auth::id() === $user->user_id)
                        @if($user->role === 'JobSeeker')
                            <a href="{{ route('applications.index') }}" class="btn btn-primary">
                                <i class="bi bi-list-task"></i> My Applications
                            </a>
                        @endif
                        <a href="{{ route('profile.edit') }}" class="btn btn-outline-secondary">
                            <i class="bi bi-pencil me-1"></i> Edit Profile
                        </a>
                    @else
                        <a href="mailto:{{ $user->email }}" class="btn btn-primary">
                            <i class="bi bi-envelope me-1"></i> Contact
                        </a>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        
        {{-- 2. LEFT COLUMN: CONTACT & INFO --}}
        <div class="col-lg-4">
            <div class="card shadow-sm border-0 mb-4">
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-3">About</h5>
                    <p class="text-muted mb-4">
                        {{ $user->bio ?? 'No biography provided yet.' }}
                    </p>

                    <div class="d-flex align-items-center mb-2 text-muted">
                        <i class="bi bi-envelope fs-5 me-3 text-primary"></i>
                        <span>{{ $user->email }}</span>
                    </div>

                    @if($user->contact)
                    <div class="d-flex align-items-center mb-2 text-muted">
                        <i class="bi bi-telephone fs-5 me-3 text-primary"></i>
                        <span>{{ $user->contact }}</span>
                    </div>
                    @endif

                    {{-- Employer Specific Details --}}
                    @if($user->role === 'Employer')
                        @if($user->employer->website)
                        <div class="d-flex align-items-center mb-2">
                            <i class="bi bi-globe fs-5 me-3 text-primary"></i>
                            <a href="{{ $user->employer->website }}" target="_blank" class="text-decoration-none">Website</a>
                        </div>
                        @endif
                        @if($user->employer->founded_date)
                        <div class="d-flex align-items-center text-muted">
                            <i class="bi bi-calendar fs-5 me-3 text-primary"></i>
                            <span>Founded: {{ \Carbon\Carbon::parse($user->employer->founded_date)->format('Y') }}</span>
                        </div>
                        @endif
                    @endif
                </div>
            </div>

            {{-- Seeker Specific: CV Management --}}
            @if($user->role === 'JobSeeker')
            <div class="card shadow-sm border-0">
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-3">Resume</h5>
                    
                    @if(Auth::id() === $user->user_id)
                        {{-- Owner View: Upload/Update Button --}}
                        <button type="button" class="btn btn-outline-primary w-100 py-2 mb-2" data-bs-toggle="modal" data-bs-target="#uploadCvModal">
                            <i class="bi bi-cloud-upload me-2"></i> {{ $user->jobSeeker->resume ? 'Update CV' : 'Upload CV' }}
                        </button>
                        
                        @if($user->jobSeeker->resume)
                            <a href="{{ asset('storage/' . $user->jobSeeker->resume) }}" target="_blank" class="d-block text-center small text-muted text-decoration-none">
                                <i class="bi bi-file-earmark-pdf"></i> View Current File
                            </a>
                        @endif
                    @else
                        {{-- Public View: Download Only --}}
                        @if($user->jobSeeker->resume)
                            <a href="{{ asset('storage/' . $user->jobSeeker->resume) }}" target="_blank" class="btn btn-outline-primary w-100 py-2">
                                <i class="bi bi-file-earmark-pdf me-2"></i> Download CV
                            </a>
                        @else
                            <div class="alert alert-light text-center mb-0 small text-muted">
                                No resume uploaded.
                            </div>
                        @endif
                    @endif
                </div>
            </div>
            @endif
        </div>

        {{-- 3. RIGHT COLUMN: CONTENT AREA --}}
        <div class="col-lg-8">

            {{-- CASE A: EMPLOYER (Show Jobs) --}}
            @if($user->role === 'Employer')
                <div class="d-flex justify-content-between align-items-center mb-3">
                <h4 class="fw-bold">Active Job Openings</h4>
            @if(Auth::id() === $user->user_id)
                <a href="{{ route('jobs.create') }}" class="btn btn-sm btn-primary">+ Post Job</a>
            @endif
        </div>

        @forelse($jobs as $job)
            <div class="card shadow-sm border-0 mb-3 hover-shadow transition">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h5 class="fw-bold text-primary mb-1">
                                <a href="{{ route('jobs.show', $job->posting_id) }}" class="text-decoration-none text-primary">
                                    {{ $job->title }}
                                </a>
                            </h5>
                            <p class="text-muted mb-2 small">
                                <i class="bi bi-geo-alt me-1"></i> {{ $job->location }} &bull; 
                                <i class="bi bi-clock me-1"></i> {{ $job->job_type }}
                            </p>
                        </div>
                    <div class="text-end">
                        <span class="d-block fw-bold text-dark">
                            €{{ number_format($job->salary_min, 0) }} – €{{ number_format($job->salary_max, 0) }}
                        </span>
                        <small class="text-muted">
                            Ends {{ $job->application_deadline->diffForHumans() }}
                        </small>
                    </div>
                </div>
            </div>
        </div>
    @empty
        <div class="text-center py-5 text-muted">
            <i class="bi bi-briefcase fs-1 d-block mb-2 opacity-50"></i>
            No active job listings at the moment.
        </div>
    @endforelse
@endif

            {{-- CASE B: JOB SEEKER (Show Resume) --}}
            @if($user->role === 'JobSeeker')
                
                {{-- Experience --}}
                <div class="card shadow-sm border-0 mb-4">
                    <div class="card-body p-4">
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <h5 class="fw-bold mb-0">Experience</h5>
                            @if(Auth::id() === $user->user_id)
                                <a href="#" class="small text-decoration-none" data-bs-toggle="modal" data-bs-target="#addExperienceModal">
                                    <i class="bi bi-plus-circle me-1"></i> Add
                                </a>
                            @endif
                        </div>

                        <div class="timeline">
                            @forelse($user->jobSeeker->experience as $exp)
                                {{-- ADICIONAR O data-item-row para o JS saber qual linha remover --}}
                                <div class="d-flex mb-4 position-relative" data-item-row> 
                                    <div class="me-3 pt-1">
                                        <div class="bg-primary rounded-circle" style="width: 10px; height: 10px;"></div>
                                    </div>
                                    <div class="flex-grow-1">
                                        <div class="d-flex justify-content-between align-items-start">
                                            <div>
                                                <h6 class="fw-bold mb-0">{{ $exp->position }}</h6>
                                                <div class="text-primary small mb-1">{{ $exp->company }}</div>
                                            </div>
                                            
                                            {{-- EDIT & DELETE BUTTONS (Owner Only) --}}
                                            @if(Auth::id() === $user->user_id)
                                                <div class="d-flex align-items-center gap-2">
                                                    
                                                    {{-- Edit Button --}}
                                                    <button class="btn btn-link text-secondary p-0 text-decoration-none" 
                                                            data-bs-toggle="modal" 
                                                            data-bs-target="#editExperienceModal{{ $exp->exp_id }}" 
                                                            title="Edit">
                                                        <i class="bi bi-pencil"></i>
                                                    </button>

                                                    {{-- DELETE BUTTON --}}
                                                    <button type="button" 
                                                            class="btn btn-link text-danger p-0 text-decoration-none delete-item-btn" 
                                                            data-item-id="{{ $exp->exp_id }}"
                                                            data-delete-url="{{ route('experience.destroy', $exp->exp_id) }}"
                                                            title="Remove">
                                                        <i class="bi bi-trash"></i>
                                                    </button>
                                                </div>

                                                {{-- UNIQUE EDIT MODAL FOR THIS EXPERIENCE ITEM --}}
                                                <div class="modal fade" id="editExperienceModal{{ $exp->exp_id }}" tabindex="-1">
                                                    <div class="modal-dialog modal-dialog-centered">
                                                        <form class="modal-content" action="{{ route('experience.update', $exp->exp_id) }}" method="POST">
                                                            @csrf
                                                            <input type="hidden" name="_method" value="PUT"> 
                                                            
                                                            <div class="modal-header">
                                                                <h5 class="modal-title">Edit Experience</h5>
                                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                            </div>
                                                            <div class="modal-body text-start">
                                                                <div class="mb-3">
                                                                    <label class="form-label fw-bold">Position</label>
                                                                    <input type="text" name="position" value="{{ $exp->position }}" class="form-control" required>
                                                                </div>
                                                                <div class="mb-3">
                                                                    <label class="form-label fw-bold">Company</label>
                                                                    <input type="text" name="company" value="{{ $exp->company }}" class="form-control" required>
                                                                </div>
                                                                <div class="row">
                                                                    <div class="col-6 mb-3">
                                                                        <label class="form-label fw-bold">Start Date</label>
                                                                        <input type="date" name="start_date" value="{{ $exp->start_date->format('Y-m-d') }}" class="form-control" required>
                                                                    </div>
                                                                    <div class="col-6 mb-3">
                                                                        <label class="form-label fw-bold">End Date</label>
                                                                        <input type="date" name="end_date" value="{{ $exp->end_date ? $exp->end_date->format('Y-m-d') : '' }}" class="form-control">
                                                                    </div>
                                                                </div>
                                                                <div class="mb-3">
                                                                    <label class="form-label fw-bold">Description</label>
                                                                    <textarea name="summary" class="form-control" rows="3">{{ $exp->summary }}</textarea>
                                                                </div>
                                                            </div>
                                                            <div class="modal-footer">
                                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                                                <button type="submit" class="btn btn-primary">Update</button>
                                                            </div>
                                                        </form>
                                                    </div>
                                                </div>
                                            @endif
                                        </div>
                                        
                                        <div class="text-muted small mb-2">
                                            {{ $exp->start_date->format('M Y') }} – 
                                            {{ $exp->end_date ? $exp->end_date->format('M Y') : 'Present' }}
                                        </div>
                                        <p class="text-muted small mb-0">{{ $exp->summary }}</p>
                                    </div>
                                </div>
                            @empty
                                <em class="text-muted small">No work experience listed.</em>
                            @endforelse
                        </div>
                    </div>
                </div>

                {{-- Education --}}
                <div class="card shadow-sm border-0 mb-4">
                    <div class="card-body p-4">
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <h5 class="fw-bold mb-0">Education</h5>
                            @if(Auth::id() === $user->user_id)
                                <a href="#" class="small text-decoration-none" data-bs-toggle="modal" data-bs-target="#addEducationModal">
                                    <i class="bi bi-plus-circle me-1"></i> Add
                                </a>
                            @endif
                        </div>

                        @forelse($user->jobSeeker->education as $edu)
                            <div class="d-flex align-items-start mb-3" data-item-row id="education-row-{{ $edu->edu_id }}">
                                <div class="bg-light rounded p-2 me-3 text-primary">
                                    <i class="bi bi-mortarboard fs-4"></i>
                                </div>
                                <div class="flex-grow-1">
                                    <div class="d-flex justify-content-between align-items-start">
                                        <div>
                                            <h6 class="fw-bold mb-0">{{ $edu->institution }}</h6>
                                            <div class="text-muted small">{{ $edu->degree }}</div>
                                            <small class="text-muted">Graduation year: {{ $edu->graduation_year }}</small>
                                        </div>

                                        @if(Auth::id() === $user->user_id)
                                            <div class="d-flex align-items-center gap-2">
                                                
                                                {{-- Edit Button --}}
                                                <button class="btn btn-link text-secondary p-0 text-decoration-none" 
                                                        data-bs-toggle="modal" 
                                                        data-bs-target="#editEducationModal{{ $edu->edu_id }}">
                                                    <i class="bi bi-pencil"></i>
                                                </button>

                                                {{-- Delete Button --}}
                                                <button type="button" class="btn btn-link text-danger p-0 text-decoration-none delete-item-btn" 
                                                        data-item-id="{{ $edu->edu_id }}"
                                                        data-delete-url="{{ route('education.destroy', $edu->edu_id) }}"
                                                        title="Remove">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </div>

                                            {{-- MODAL DE EDIÇÃO (Preenchido) --}}
                                            <div class="modal fade" id="editEducationModal{{ $edu->edu_id }}" tabindex="-1">
                                                <div class="modal-dialog modal-dialog-centered">
                                                    <form class="modal-content" action="{{ route('education.update', $edu->edu_id) }}" method="POST">
                                                        @csrf
                                                        <input type="hidden" name="_method" value="PUT">
                                                        
                                                        <div class="modal-header">
                                                            <h5 class="modal-title">Edit Education</h5>
                                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                        </div>
                                                        <div class="modal-body text-start">
                                                            <div class="mb-3">
                                                                <label class="form-label fw-bold">Institution</label>
                                                                <input type="text" name="institution" value="{{ $edu->institution }}" class="form-control" required>
                                                            </div>
                                                            <div class="mb-3">
                                                                <label class="form-label fw-bold">Degree</label>
                                                                <input type="text" name="degree" value="{{ $edu->degree }}" class="form-control" required>
                                                            </div>
                                                            <div class="mb-3">
                                                                <label class="form-label fw-bold">Graduation Year</label>
                                                                <input type="number" name="graduation_year" value="{{ $edu->graduation_year }}" class="form-control" required min="1900" max="2030">
                                                            </div>
                                                        </div>
                                                        <div class="modal-footer">
                                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                                            <button type="submit" class="btn btn-primary">Update</button>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @empty
                            <em class="text-muted small">No education listed.</em>
                        @endforelse
                    </div>
                </div>

                {{-- Skills --}}
                <div class="card shadow-sm border-0">
                    <div class="card-body p-4">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h5 class="fw-bold mb-0">Skills</h5>
                            @if(Auth::id() === $user->user_id)
                                <a href="#" class="small text-decoration-none" data-bs-toggle="modal" data-bs-target="#addSkillModal">
                                    <i class="bi bi-plus-circle me-1"></i> Add
                                </a>
                            @endif
                        </div>
                        <div>
                            @forelse($user->jobSeeker->skills as $skill)
                                @if(Auth::id() === $user->user_id)
                                    <div class="d-inline-block bg-light border rounded me-2 mb-2 px-2 py-1" data-item-row>
                                        <span class="fw-normal text-dark me-1">{{ $skill->name }}</span>
                                        
                                        <button type="button" 
                                                class="btn-close delete-item-btn" 
                                                style="font-size: 0.6em;" 
                                                aria-label="Remove"
                                                data-delete-url="{{ route('skills.destroy', $skill->skill_id) }}">
                                        </button>
                                    </div>
                                @else
                                    <span class="badge bg-light text-dark border me-1 mb-1 px-3 py-2 fw-normal">
                                        {{ $skill->name }}
                                    </span>
                                @endif
                            @empty
                                <em class="text-muted small">No skills added yet.</em>
                            @endforelse
                        </div>
                    </div>
                </div>

            @endif

        </div>
    </div>
</div>
@endsection

@push('scripts')
    <script src="{{ asset('js/profile.js') }}"></script>
@endpush

{{-- MODALS SECTION --}}

@if(Auth::id() === $user->user_id && $user->role === 'JobSeeker')

    {{-- 1. Add Experience Modal --}}
    <div class="modal fade" id="addExperienceModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <form class="modal-content" action="{{ route('experience.store') }}" method="POST">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">Add Experience</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-bold">Position / Job Title</label>
                        <input type="text" name="position" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Company Name</label>
                        <input type="text" name="company" class="form-control" required>
                    </div>
                    <div class="row">
                        <div class="col-6 mb-3">
                            <label class="form-label fw-bold">Start Date</label>
                            <input type="date" name="start_date" class="form-control" required>
                        </div>
                        <div class="col-6 mb-3">
                            <label class="form-label fw-bold">End Date</label>
                            <input type="date" name="end_date" class="form-control">
                            <div class="form-text text-muted small">Leave empty if current job</div>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Description</label>
                        <textarea name="summary" class="form-control" rows="3"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Save Experience</button>
                </div>
            </form>
        </div>
    </div>

    {{-- 2. Add Education Modal --}}
    <div class="modal fade" id="addEducationModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <form class="modal-content" action="{{ route('education.store') }}" method="POST">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">Add Education</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-bold">Institution / University</label>
                        <input type="text" name="institution" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Degree</label>
                        <input type="text" name="degree" class="form-control" required placeholder="e.g. BSc Computer Science">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Graduation Year</label>
                        <input type="number" name="graduation_year" class="form-control" required min="1900" max="2030">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Save Education</button>
                </div>
            </form>
        </div>
    </div>

    {{-- 3. Add Skill Modal --}}
    <div class="modal fade" id="addSkillModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <form class="modal-content" action="{{ route('skills.store') }}" method="POST">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">Add Skill</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-bold">Skill Name</label>
                        <input type="text" name="name" class="form-control" required placeholder="e.g. Python">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Level</label>
                        <select name="level" class="form-select">
                            <option value="Beginner">Beginner</option>
                            <option value="Intermediate">Intermediate</option>
                            <option value="Advanced">Advanced</option>
                            <option value="Expert">Expert</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Add Skill</button>
                </div>
            </form>
        </div>
    </div>

    {{-- 4. Upload CV Modal --}}
    <div class="modal fade" id="uploadCvModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <form id="cvUploadForm" class="modal-content" action="{{ route('profile.cv.update') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">Upload Resume</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-bold">Select PDF File (Max 5MB)</label>
                        <input type="file" name="cv_file" class="form-control" accept="application/pdf" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Upload</button>
                </div>
            </form>
        </div>
    </div>
@endif

