@extends('layouts.app')

@section('content')
<div class="application-container">
    <div class="job-preview">
        <h2>{{ $job->title }}</h2>
        <p class="company">{{ $job->employer->company_name }}</p>
        <p class="location">📍 {{ $job->location }}</p>
    </div>
    
    <div class="application-form-wrapper">
        <h1>Apply to this Position</h1>
        
        <form method="POST" action="{{ route('applications.store', $job->posting_id) }}" class="application-form">
            @csrf
            
            <div class="form-group">
                <label for="cover_letter">Cover Letter *</label>
                <textarea 
                    id="cover_letter" 
                    name="cover_letter" 
                    placeholder="Tell us why you're a great fit for this position..."
                    rows="10"
                    required
                    minlength="50"
                    maxlength="2000"
                >{{ old('cover_letter') }}</textarea>
                <small>Minimum 50 characters</small>
                @error('cover_letter') <span class="error">{{ $message }}</span> @enderror
            </div>
            
            <div class="form-actions">
                <button type="submit" class="btn-primary">Submit Application</button>
                <a href="{{ route('jobs.show', $job->posting_id) }}" class="btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>

<style>
.application-container {
    max-width: 700px;
    margin: 0 auto;
    padding: 20px;
}

.job-preview {
    background: #f9f9f9;
    border-left: 4px solid #0066cc;
    padding: 20px;
    border-radius: 4px;
    margin-bottom: 30px;
}

.job-preview h2 {
    margin: 0 0 10px 0;
}

.job-preview .company {
    color: #666;
    margin: 5px 0;
}

.job-preview .location {
    color: #999;
    margin: 5px 0;
}

.application-form-wrapper {
    background: white;
    padding: 30px;
    border-radius: 8px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
}

.application-form-wrapper h1 {
    margin-top: 0;
}

.form-group {
    margin-bottom: 20px;
}

label {
    display: block;
    margin-bottom: 8px;
    font-weight: bold;
    color: #333;
}

textarea {
    width: 100%;
    padding: 10px;
    border: 1px solid #ddd;
    border-radius: 4px;
    font-size: 1em;
    font-family: inherit;
    resize: vertical;
}

textarea:focus {
    border-color: #0066cc;
    outline: none;
    box-shadow: 0 0 0 2px rgba(0, 102, 204, 0.1);
}

small {
    display: block;
    color: #999;
    margin-top: 5px;
}

.error {
    display: block;
    color: #e74c3c;
    font-size: 0.9em;
    margin-top: 5px;
}

.form-actions {
    display: flex;
    gap: 10px;
    margin-top: 30px;
}

.btn-primary,
.btn-secondary {
    padding: 12px 24px;
    border-radius: 4px;
    border: none;
    text-decoration: none;
    cursor: pointer;
    font-size: 1em;
    display: inline-block;
}

.btn-primary {
    background: #27ae60;
    color: white;
}

.btn-primary:hover {
    background: #229954;
}

.btn-secondary {
    background: #95a5a6;
    color: white;
}

.btn-secondary:hover {
    background: #7f8c8d;
}
</style>
@endsection
