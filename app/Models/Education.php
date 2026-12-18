<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Education extends Model
{
    protected $table = 'education';
    protected $primaryKey = 'edu_id';
    public $timestamps = false;

    protected $fillable = [
        'job_seeker_id', 'institution', 'degree', 'graduation_year'
    ];
}