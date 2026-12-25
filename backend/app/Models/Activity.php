<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Activity extends Model
{
    protected $fillable = [
        'lifestyle_category_id',
        'name',
        'description',
        'estimated_cost',
        'location',
    ];

    protected function casts(): array
    {
        return [
            'estimated_cost' => 'decimal:2',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(
            LifestyleCategory::class,
            'lifestyle_category_id'
        );
    }

    public function recommendationItems(): HasMany
    {
        return $this->hasMany(RecommendationItem::class);
    }

    public function activityHistories(): HasMany
    {
        return $this->hasMany(ActivityHistory::class);
    }
}
