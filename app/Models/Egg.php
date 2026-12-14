<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

#[Fillable(['user_id', 'egg_type_id', 'status', 'warmth', 'cleanliness', 'affection', 'hatch_progress', 'adopted_at', 'hatched_at', 'last_cared_at', 'rotten_at'])]
class Egg extends Model
{
    protected function casts(): array
    {
        return [
            'adopted_at' => 'datetime',
            'hatched_at' => 'datetime',
            'last_cared_at' => 'datetime',
            'rotten_at' => 'datetime',
        ];
    }

    public function markRottenIfNeglected(): bool
    {
        if ($this->status !== 'incubating') {
            return false;
        }

        $lastCaredAt = $this->last_cared_at ?? $this->adopted_at ?? $this->created_at;

        if ($lastCaredAt === null || $lastCaredAt->copy()->addHours(24)->isFuture()) {
            return false;
        }

        $this->status = 'rotten';
        $this->rotten_at = $lastCaredAt->copy()->addHours(24);
        $this->save();

        return true;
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
