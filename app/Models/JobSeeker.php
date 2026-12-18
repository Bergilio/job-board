<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JobSeeker extends Model
{
    protected $table = 'job_seeker';
    protected $primaryKey = 'user_id';
    public $incrementing = false;
    public $timestamps = false;

    protected $fillable = ['user_id', 'resume', 'open_to_work'];

    public function experience()
    {
        return $this->hasMany(Experience::class, 'job_seeker_id', 'user_id')
                    ->orderBy('start_date', 'desc'); // Newest jobs first
    }

    public function education()
    {
        return $this->hasMany(Education::class, 'job_seeker_id', 'user_id')
                    ->orderBy('graduation_year', 'desc');
    }

    public function skills()
    {
        return $this->belongsToMany(Skill::class, 'job_seeker_skill', 'job_seeker_id', 'skill_id');
    }

    public function savedJobs()
    {
    return $this->hasMany(SavedJob::class, 'user_id', 'user_id');
    }
}
