<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Program extends Model
{
    protected $fillable = [
        'name',
        'description',
        'category',
        'type',
        'schedule',
        'coordinator',
        'contact',
        'capacity',
        'current_participants',
        'fee',
        'is_free',
        'is_active',
        'is_featured',
        'requires_registration',
        'start_date',
        'end_date',
        'image_path',
        'requirements',
        'benefits'
    ];

    protected $casts = [
        'schedule' => 'array',
        'fee' => 'decimal:2',
        'is_free' => 'boolean',
        'is_active' => 'boolean',
        'is_featured' => 'boolean',
        'requires_registration' => 'boolean',
        'start_date' => 'date',
        'end_date' => 'date',
        'benefits' => 'array'
    ];

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }

    public function scopeByCategory($query, $category)
    {
        return $query->where('category', $category);
    }

    public function scopeByType($query, $type)
    {
        return $query->where('type', $type);
    }

    public function hasCapacity()
    {
        if (!$this->capacity) {
            return true;
        }
        return $this->current_participants < $this->capacity;
    }
}
