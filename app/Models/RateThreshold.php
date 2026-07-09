<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RateThreshold extends Model
{
    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'threshold',
        'email_alerts',
        'telegram_alerts',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_alerts' => 'boolean',
        'telegram_alerts' => 'boolean',
        'threshold' => 'float',
    ];
}
