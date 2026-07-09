<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Port extends Model
{
    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'name',
        'code',
        'country_code',
        'country_name',
        'status',
        'severity',
        'waiting_time',
        'operating_capacity',
        'waiting_ships',
        'shipping_lines',
        'lat',
        'lng',
        'history',
    ];

    /**
     * The attributes that should be cast.
     */
    protected $casts = [
        'shipping_lines' => 'array',
        'history' => 'array',
        'waiting_time' => 'float',
        'operating_capacity' => 'integer',
        'waiting_ships' => 'integer',
        'lat' => 'float',
        'lng' => 'float',
    ];

    /**
     * Get the port's infrastructure details.
     */
    public function infrastructure(): HasOne
    {
        return $this->hasOne(PortInfrastructure::class, 'port_code', 'code');
    }
}
