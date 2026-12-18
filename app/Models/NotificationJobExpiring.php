<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NotificationJobExpiring extends Model
{
    protected $table = 'notification_job_expiring';
    protected $primaryKey = 'notification_id';
    public $incrementing = false;
    public $timestamps = false;

    public function posting()
    {
        return $this->belongsTo(Job::class, 'posting_id', 'posting_id');
    }
}