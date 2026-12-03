<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

#[Fillable(['user_id', 'egg_type_id', 'status', 'warmth', 'cleanliness', 'affection', 'hatch_progress', 'adopted_at', 'hatched_at'])]
class Egg extends Model
{
    protected function casts(): array
    {
        return [
            'adopted_at' => 'datetime',
            'hatched_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function eggType(): BelongsTo
    {
        return $this->belongsTo(EggType::class);
    }

    public function pet(): HasOne
    {
        return $this->hasOne(Pet::class);
    }

    public function careLogs(): HasMany
    {
        return $this->hasMany(EggCareLog::class);
    }
}
