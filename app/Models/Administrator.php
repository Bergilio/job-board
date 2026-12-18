<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Administrator extends Model{
    use HasFactory;

    protected $table = 'administrator';
    protected $primaryKey = 'user_id';
    public $timestamps = false;
    protected $fillable = [
        'user_id',
    ];

    public function user(){
        return $this->belongsTo(User::class, 'user_id', 'user_id');
    }
}