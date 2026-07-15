<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Alert extends Model
{
    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'category',
        'severity',
        'title',
        'location',
        'description',
        'mitigation',
        'status',
    ];

    /**
     * Get the recommendations for the alert.
     */
    public function recommendations()
    {
        return $this->hasMany(Recommendation::class);
    }
}
