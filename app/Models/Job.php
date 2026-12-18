<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Job extends Model
{
    protected $table = 'job_posting';
    protected $primaryKey = 'posting_id';
    public $timestamps = false;

    protected $fillable = [
        'employer_id',
        'title',
        'description',
        'posted_at',
        'location',
        'work_mode',
        'job_type',
        'level',
        'salary_min',
        'salary_max',
        'status',
        'application_deadline'
    ];

    protected $casts = [
        'posted_at' => 'datetime',
        'application_deadline' => 'datetime',
    ];

    public function employer(){
        return $this->belongsTo(Employer::class, 'employer_id', 'user_id');
    }

    public function skills() {
        return $this->belongsToMany(Skill::class, 'job_posting_skill', 'posting_id', 'skill_id');
    }

        public function applications()
    {
        return $this->hasMany(Application::class, 'posting_id', 'posting_id');
    }

}