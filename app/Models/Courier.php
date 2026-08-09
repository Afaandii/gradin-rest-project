<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Laravel\Sanctum\HasApiTokens;

class Courier extends Model
{
    use HasFactory, HasApiTokens;

    protected $fillable = [
        'full_name',
        'email',
        'phone',
        'address',
        'vechile_type',
        'license_plate',
        'level',
        'rating',
        'task_status',
        'courier_status',
        'is_active',
    ];

    protected $casts = [
        'level' => 'integer',
        'rating' => 'float',
        'is_active' => 'boolean',
    ];
}