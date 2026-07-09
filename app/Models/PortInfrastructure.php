<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PortInfrastructure extends Model
{
    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'port_code',
        'berths',
        'max_draft',
        'area',
        'cranes',
        'loading_delay',
        'customs_delay',
        'quarantine_delay',
    ];

    /**
     * The attributes that should be cast.
     */
    protected $casts = [
        'berths' => 'integer',
        'max_draft' => 'float',
        'cranes' => 'integer',
        'loading_delay' => 'integer',
        'customs_delay' => 'integer',
        'quarantine_delay' => 'integer',
    ];

    /**
     * Get the port that owns the infrastructure.
     */
    public function port(): BelongsTo
    {
        return $this->belongsTo(Port::class, 'port_code', 'code');
    }
}
