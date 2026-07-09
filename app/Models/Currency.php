<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Currency extends Model
{
    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'code',
        'name',
        'symbol',
        'rate',
        'change',
        'volatility_buffer',
    ];

    /**
     * Relationship with historical exchange rates.
     */
    public function history()
    {
        return $this->hasMany(ExchangeRate::class, 'currency_code', 'code');
    }
}
