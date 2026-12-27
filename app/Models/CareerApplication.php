<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CareerApplication extends Model
{
    protected $fillable = [
        'name',
        'email',
        'phone',
        'address',
        'pin_code',
        'about',
        'resume_path',
        'resume_original_name',
        'ip_address',
        'status',
    ];
}
