<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ShippingRoute extends Model
{
    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'name',
        'ports',
        'coords',
    ];

    /**
     * The attributes that should be cast.
     */
    protected $casts = [
        'ports' => 'array',
        'coords' => 'array',
    ];
}
