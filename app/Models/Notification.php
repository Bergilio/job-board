<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Notification extends Model
{
    protected $table = 'notification';
    protected $primaryKey = 'notification_id';
    public $timestamps = false; // Database handles created_at via default

    protected $casts = [
        'created_at' => 'datetime',
        'viewed_at' => 'datetime',
    ];

    // Relationships to Subtypes
    public function applicationStatus()
    {
        return $this->hasOne(NotificationApplicationStatus::class, 'notification_id');
    }

    public function applicationReceived()
    {
        return $this->hasOne(NotificationApplicationReceived::class, 'notification_id');
    }

    public function jobExpiring()
    {
        return $this->hasOne(NotificationJobExpiring::class, 'notification_id');
    }

    public function jobMatch()
    {
        return $this->hasOne(NotificationJobMatch::class, 'notification_id');
    }
}