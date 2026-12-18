<?php

namespace App\Models;

use App\Models\BlockedUser;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Auth\Passwords\CanResetPassword;

// Import Eloquent relationship classes.
use Illuminate\Database\Eloquent\Relations\HasMany;

class User extends Authenticatable
{
    use Notifiable, CanResetPassword;

    // CRITICAL: Matches your SQL schema
    protected $table = 'users';
    protected $primaryKey = 'user_id';
    public $timestamps = false;

    protected $fillable = [
        'username', 'email', 'password', 'name',
        'role', 'picture', 'bio', 'contact', 'created_at'
    ];

    protected $hidden = ['password'];

    // Relationships
    public function jobSeeker() {
        return $this->hasOne(JobSeeker::class, 'user_id', 'user_id');
    }

    public function employer() {
        return $this->hasOne(Employer::class, 'user_id', 'user_id');
    }

    public function blockedUser(){
        return $this->hasOne(BlockedUser::class, 'user_id', 'user_id');
    }

    public function isBlocked(){
        return $this->blockedUser()->exists();
    }
}
