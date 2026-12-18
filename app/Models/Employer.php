<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Employer extends Model
{
    protected $table = 'employer';
    protected $primaryKey = 'user_id';
    public $incrementing = false; 
    public $timestamps = false;

    protected $fillable = ['user_id', 'company_name', 'industry', 'founded_date', 'website'];
}