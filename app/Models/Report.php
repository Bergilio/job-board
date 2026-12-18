<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Report extends Model
{
    protected $table = 'report';
    
    protected $primaryKey = 'report_id'; 
    
    public $timestamps = false; 
    
    protected $fillable = [
        'submitter_id', 
        'target_user_id', 
        'reason', 
        'details', 
        'status'
    ];

    public function submitter()
    {
        return $this->belongsTo(User::class, 'submitter_id', 'user_id');
    }

    public function targetUser()
    {
        return $this->belongsTo(User::class, 'target_user_id', 'user_id');
    }
}