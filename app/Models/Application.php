<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Application extends Model
{
    protected $table = 'application';
    protected $primaryKey = 'application_id';
    public $timestamps = false;

    protected $fillable = [
        'job_seeker_id',
        'posting_id',
        'applied_at',
        'status',
        'cover_text'
    ];

    protected $casts = [
        'applied_at' => 'datetime',
    ];

    // Application belongs to a Job Seeker (user)
    public function user()
    {
        return $this->belongsTo(User::class, 'job_seeker_id', 'user_id');
    }

    // Application belongs to a Job Posting
    public function job()
    {
        return $this->belongsTo(Job::class, 'posting_id', 'posting_id');
    }
}