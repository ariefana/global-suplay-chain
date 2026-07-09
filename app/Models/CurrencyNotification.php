<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CurrencyNotification extends Model
{
    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'currency_code',
        'change',
        'message',
        'triggered_at',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'change' => 'float',
        'triggered_at' => 'datetime',
    ];
}
