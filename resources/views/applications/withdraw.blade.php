@extends('layouts.app')

@section('content')
<div class="withdraw-container">
    <div class="withdraw-card">
        <h1>Withdraw Application</h1>
        
        <div class="job-info">
            <h3>{{ $application->job->title }}</h3>
            <p>{{ $application->job->employer->company_name }}</p>
        </div>
        
        <div class="warning">
            <p>⚠️ Are you sure you want to withdraw your application?</p>
            <p>Your application status will be changed to "Withdrawn".</p>
        </div>
        
        <form method="POST" action="{{ route('applications.withdraw', $application->application_id) }}">
            @csrf
            
            <div class="form-actions">
                <button type="submit" class="btn-danger">Yes, Withdraw</button>
                <a href="{{ route('applications.show', $application->application_id) }}" class="btn-secondary">
                    Cancel
                </a>
            </div>
        </form>
    </div>
</div>

<style>
.withdraw-container {
    max-width: 500px;
    margin: 0 auto;
    padding: 20px;
    display: flex;
    align-items: center;
    justify-content: center;
    min-height: 400px;
}

.withdraw-card {
    background: white;
    border: 1px solid #e0e0e0;
    border-radius: 8px;
    padding: 30px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    width: 100%;
}

.withdraw-card h1 {
    margin-top: 0;
}

.job-info {
    background: #f9f9f9;
    padding: 15px;
    border-radius: 4px;
    margin: 20px 0;
}

.job-info h3 {
    margin: 0 0 5px 0;
}

.job-info p {
    margin: 0;
    color: #666;
}

.warning {
    background: #fff3cd;
    border-left: 4px solid #ffc107;
    padding: 15px;
    border-radius: 4px;
    margin: 20px 0;
    color: #856404;
}

.warning p {
    margin: 10px 0;
}

.form-actions {
    display: flex;
    gap: 10px;
    margin-top: 30px;
}

.btn-danger,
.btn-secondary {
    padding: 12px 24px;
    border-radius: 4px;
    border: none;
    text-decoration: none;
    cursor: pointer;
    font-size: 1em;
    display: inline-block;
}

.btn-danger {
    background: #e74c3c;
    color: white;
}

.btn-danger:hover {
    background: #c0392b;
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
