<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MosqueProfile extends Model
{
    protected $fillable = [
        'name',
        'description',
        'history',
        'vision',
        'mission',
        'address',
        'phone',
        'email',
        'website',
        'latitude',
        'longitude',
        'logo_path',
        'social_media',
        'facilities',
        'is_active'
    ];

    protected $casts = [
        'social_media' => 'array',
        'facilities' => 'array',
        'is_active' => 'boolean',
        'latitude' => 'decimal:8',
        'longitude' => 'decimal:8'
    ];
}
