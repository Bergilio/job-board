<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SavedJob extends Model
{
    protected $table = 'saved_job';
    public $timestamps = false;
    protected $fillable = ['user_id', 'posting_id'];

    protected $primaryKey = ['user_id', 'posting_id'];
    public $incrementing = false;
    
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'user_id');
    }
    
    public function job()
    {
        return $this->belongsTo(Job::class, 'posting_id', 'posting_id');
    }
}