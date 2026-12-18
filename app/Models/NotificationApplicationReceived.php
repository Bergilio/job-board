<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NotificationApplicationReceived extends Model
{
    protected $table = 'notification_application_received';
    protected $primaryKey = 'notification_id';
    public $incrementing = false;
    public $timestamps = false;

    public function application()
    {
        return $this->belongsTo(Application::class, 'application_id', 'application_id');
    }
}