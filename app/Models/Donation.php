<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Donation extends Model
{
    protected $fillable = [
        'donor_name',
        'donor_email',
        'donor_phone',
        'type',
        'category',
        'amount',
        'payment_method',
        'transaction_id',
        'status',
        'is_anonymous',
        'message',
        'purpose',
        'paid_at',
        'receipt_path',
        'payment_details'
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'is_anonymous' => 'boolean',
        'paid_at' => 'datetime',
        'payment_details' => 'array'
    ];

    public function scopeCompleted($query)
    {
        return $query->where('status', 'completed');
    }

    public function scopeByType($query, $type)
    {
        return $query->where('type', $type);
    }

    public function scopeThisMonth($query)
    {
        return $query->whereMonth('paid_at', now()->month)
                    ->whereYear('paid_at', now()->year);
    }

    public function scopeThisYear($query)
    {
        return $query->whereYear('paid_at', now()->year);
    }

    public function getDisplayNameAttribute()
    {
        return $this->is_anonymous ? 'Hamba Allah' : $this->donor_name;
    }
}
