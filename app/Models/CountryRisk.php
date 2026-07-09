<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CountryRisk extends Model
{
    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'code',
        'region',
        'risk_score',
        'severity',
        'gdp_growth',
        'inflation_rate',
        'currency',
        'geopolitical_status',
        'logistics_risk',
        'lat',
        'lng',
        'credit_rating',
        'stability_index',
        'currency_volatility',
        'ports_list',
        'waiting_time',
        'tariff_info',
        'mitigation_strategy',
        'gdp_history',
        'inflation_history',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'ports_list' => 'array',
        'gdp_history' => 'array',
        'inflation_history' => 'array',
    ];
}
