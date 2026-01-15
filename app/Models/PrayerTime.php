<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PrayerTime extends Model
{
    protected $fillable = [
        'date',
        'fajr',
        'dhuhr',
        'asr',
        'maghrib',
        'isha',
        'sunrise',
        'hijri_date',
        'latitude',
        'longitude'
    ];

    protected $casts = [
        'date' => 'date',
        'fajr' => 'datetime:H:i',
        'dhuhr' => 'datetime:H:i',
        'asr' => 'datetime:H:i',
        'maghrib' => 'datetime:H:i',
        'isha' => 'datetime:H:i',
        'sunrise' => 'datetime:H:i',
        'latitude' => 'decimal:8',
        'longitude' => 'decimal:8'
    ];

    public function scopeToday($query)
    {
        return $query->where('date', today());
    }

    public function scopeCurrentWeek($query)
    {
        return $query->whereBetween('date', [now()->startOfWeek(), now()->endOfWeek()]);
    }
}
