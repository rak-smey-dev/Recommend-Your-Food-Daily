<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UserPreference extends Model
{
    protected $fillable = [
        'user_id',
        'daily_budget',
        'dietary_preferences',
        'food_interests',
        'lifestyle_interests',
    ];

    protected function casts(): array
    {
        return [
            'daily_budget' => 'decimal:2',
            'dietary_preferences' => 'array',
            'food_interests' => 'array',
            'lifestyle_interests' => 'array',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
