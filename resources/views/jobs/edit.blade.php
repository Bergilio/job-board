@extends('layouts.app')

@section('content')
<div class="form-container">
    <h1>Edit Job Posting</h1>
    
    <form method="POST" action="{{ route('jobs.update', $job->posting_id) }}" class="job-form">
        @csrf
        @method('PUT')
        
        <div class="form-group">
            <label for="title">Job Title *</label>
            <input 
                type="text" 
                id="title" 
                name="title" 
                value="{{ old('title', $job->title) }}" 
                required
                maxlength="255"
            >
            @error('title') <span class="error">{{ $message }}</span> @enderror
        </div>
        
        <div class="form-group">
            <label for="description">Job Description *</label>
            <textarea 
                id="description" 
                name="description" 
                rows="8"
                required
                minlength="50"
            >{{ old('description', $job->description) }}</textarea>
            @error('description') <span class="error">{{ $message }}</span> @enderror
        </div>
        
        <div class="form-row">
            <div class="form-group">
                <label for="location">Location *</label>
                <input 
                    type="text" 
                    id="location" 
                    name="location" 
                    value="{{ old('location', $job->location) }}" 
                    required
                >
                @error('location') <span class="error">{{ $message }}</span> @enderror
            </div>
            
            <div class="form-group">
                <label for="job_type">Job Type *</label>
                <select id="job_type" name="job_type" class="filter-input" required>
                    <option value="">Select type</option>
                    <option value="Full-time" {{ old('job_type', $job->job_type) === 'Full-time' ? 'selected' : '' }}>Full-time</option>
                    <option value="Part-time" {{ old('job_type', $job->job_type) === 'Part-time' ? 'selected' : '' }}>Part-time</option>
                    <option value="Internship" {{ old('job_type', $job->job_type) === 'Internship' ? 'selected' : '' }}>Internship</option>
                    <option value="One-off" {{ old('job_type', $job->job_type) === 'One-off' ? 'selected' : '' }}>One-off</option>
                    <option value="Contract" {{ old('job_type', $job->job_type) === 'Contract' ? 'selected' : '' }}>Contract</option>
                </select>
            </div>
        </div>
        
        <div class="form-row">
            <div class="form-group">
                <label for="level">Experience Level</label>
                <select id="level" name="level" class="filter-input">
                    <option value="">Select level (optional)</option>
                    <option value="Entry">Entry</option>
                    <option value="Junior">Junior</option>
                    <option value="Mid">Mid</option>
                    <option value="Senior">Senior</option>
                    <option value="Lead">Lead</option>
                </select>
            </div>
            
            <div class="form-group">
                <label for="work_mode">Work Mode</label>
                <select id="work_mode" name="work_mode" class="filter-input">
                    <option value="">Select work mode (optional)</option>
                    <option value="Remote" {{ old('work_mode', $job->work_mode) === 'Remote' ? 'selected' : '' }}>Remote</option>
                    <option value="Hybrid" {{ old('work_mode', $job->work_mode) === 'Hybrid' ? 'selected' : '' }}>Hybrid</option>
                    <option value="On-site" {{ old('work_mode', $job->work_mode) === 'On-site' ? 'selected' : '' }}>On-site</option>
                </select>
            </div>
        </div>
        
        <div class="form-row">
            <div class="form-group">
                <label for="salary_min">Minimum Salary (€)</label>
                <input 
                    type="number" 
                    id="salary_min" 
                    name="salary_min" 
                    value="{{ old('salary_min', $job->salary_min) }}" 
                    min="0"
                    step="0.01"
                >
                @error('salary_min') <span class="error">{{ $message }}</span> @enderror
            </div>
            
            <div class="form-group">
                <label for="salary_max">Maximum Salary (€)</label>
                <input 
                    type="number" 
                    id="salary_max" 
                    name="salary_max" 
                    value="{{ old('salary_max', $job->salary_max) }}" 
                    min="0"
                    step="0.01"
                >
                @error('salary_max') <span class="error">{{ $message }}</span> @enderror
            </div>
        </div>
        
        <div class="form-group">
            <div class="form-group">
                <label for="skills">Required Skills * (comma separated)</label>
                <input 
                    type="text" 
                    id="skills" 
                    name="skills" 
                    value="{{ old('skills', $job->skills->pluck('name')->implode(', ')) }}" 
                    placeholder="e.g., Java, PostgreSQL, React"
                    required
                >
                <small class="help-text">Edit skills separated by commas.</small>
                @error('skills') <span class="error">{{ $message }}</span> @enderror
            </div> 

            <label for="application_deadline">Application Deadline *</label>
            <input 
                type="date" 
                id="application_deadline" 
                name="application_deadline" 
                value="{{ old('application_deadline', $job->application_deadline) }}" 
                required
            >
            @error('application_deadline') <span class="error">{{ $message }}</span> @enderror
        </div>
        
        <div class="form-actions">
            <button type="submit" class="btn-primary">Update Job Posting</button>
            <a href="{{ route('jobs.show', $job->posting_id) }}" class="btn-secondary">Cancel</a>
        </div>
    </form>
</div>

<style>
.form-container {
    max-width: 700px;
    margin: 0 auto;
    padding: 20px;
}

.job-form {
    background: white;
    padding: 30px;
    border-radius: 8px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
}

.form-group {
    margin-bottom: 20px;
}

.form-row {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 20px;
    margin-bottom: 20px;
}

.form-row .form-group {
    margin-bottom: 0;
}

label {
    display: block;
    margin-bottom: 8px;
    font-weight: bold;
    color: #333;
}

input[type="text"],
input[type="number"],
input[type="date"],
select,
textarea {
    width: 100%;
    padding: 10px;
    border: 1px solid #ddd;
    border-radius: 4px;
    font-size: 1em;
    font-family: inherit;
}

input[type="text"]:focus,
input[type="number"]:focus,
input[type="date"]:focus,
select:focus,
textarea:focus {
    border-color: #0066cc;
    outline: none;
    box-shadow: 0 0 0 2px rgba(0, 102, 204, 0.1);
}

textarea {
    resize: vertical;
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

@media (max-width: 600px) {
    .form-row {
        grid-template-columns: 1fr;
    }
}
</style>
@endsection