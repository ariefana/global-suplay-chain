<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Recommendation extends Model
{
    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'alert_id',
        'option_label',
        'title',
        'cost',
        'cost_pct',
        'time',
        'time_pct',
        'risk',
        'risk_pct',
        'description',
        'status',
    ];

    /**
     * Get the alert that owns the recommendation option.
     */
    public function alert(): BelongsTo
    {
        return $this->belongsTo(Alert::class);
    }
}
