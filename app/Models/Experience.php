<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Experience extends Model
{
    protected $table = 'experience';
    protected $primaryKey = 'exp_id';
    public $timestamps = false;

    protected $fillable = [
        'job_seeker_id', 'company', 'position', 
        'start_date', 'end_date', 'summary'
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
    ];
}