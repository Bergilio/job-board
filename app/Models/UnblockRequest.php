<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UnblockRequest extends Model
{
    protected $table = 'unblock_request';

    protected $primaryKey = 'request_id';

    public $timestamps = false;

    protected $fillable = [
        'user_id',
        'reason',
        'status',
        'created_at',
        'reviewed_at',
        'reviewed_by',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'user_id');
    }

    public function reviewer()
    {
        return $this->belongsTo(User::class, 'reviewed_by', 'user_id');
    }
}