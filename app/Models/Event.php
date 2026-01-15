<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    protected $fillable = [
        'title',
        'description',
        'type',
        'start_datetime',
        'end_datetime',
        'location',
        'speaker',
        'capacity',
        'registered_count',
        'fee',
        'is_free',
        'requires_registration',
        'status',
        'image_path',
        'contact_info',
        'requirements'
    ];

    protected $casts = [
        'start_datetime' => 'datetime',
        'end_datetime' => 'datetime',
        'fee' => 'decimal:2',
        'is_free' => 'boolean',
        'requires_registration' => 'boolean',
        'contact_info' => 'array'
    ];

    public function scopeUpcoming($query)
    {
        return $query->where('start_datetime', '>', now());
    }

    public function scopeThisWeek($query)
    {
        return $query->whereBetween('start_datetime', [now()->startOfWeek(), now()->endOfWeek()]);
    }

    public function scopePublished($query)
    {
        return $query->where('status', 'published');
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
        return $this->registered_count < $this->capacity;
    }
}
