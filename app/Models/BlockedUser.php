<?php

namespace App\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;

class BlockedUser extends Model{
    protected $table = 'blocked_users';
    protected $primaryKey = 'blocked_id';
    public $timestamps = false;

    protected $fillable = ['user_id', 'reason', 'blocked_at'];

    public function user(){
        return $this->belongsTo(User::class, 'user_id', 'user_id');
    }
}
