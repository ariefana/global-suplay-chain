<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WeatherAlert extends Model
{
    protected $fillable = [
        'location',
        'lat',
        'lng',
        'type',
        'title',
        'severity',
        'temp',
        'wind_speed',
        'humidity',
        'status',
        'description',
        'forecast',
    ];

    protected function casts(): array
    {
        return [
            'forecast' => 'array',
        ];
    }
}
