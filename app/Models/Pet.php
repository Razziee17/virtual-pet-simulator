<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use InvalidArgumentException;

#[Fillable(['user_id', 'egg_id', 'name', 'species', 'placement', 'health', 'hunger', 'happiness', 'cleanliness', 'energy'])]
class Pet extends Model
{
    protected $attributes = [
        'hunger' => 0,
    ];

    protected function casts(): array
    {
        return [
            'last_needs_updated_at' => 'datetime',
        ];
    }

    public function refreshNeeds(): void
    {
        $now = now();
        $lastUpdatedAt = $this->last_needs_updated_at ?? $this->created_at;

        if ($lastUpdatedAt === null) {
            $this->last_needs_updated_at = $now;
            $this->save();

            return;
        }

        $elapsedHours = max(0, (int) $lastUpdatedAt->diffInHours($now, false));

        if ($elapsedHours === 0) {
            return;
        }

        $this->hunger = min(100, (int) $this->hunger + 8 * $elapsedHours);
        $this->happiness = max(0, (int) $this->happiness - 4 * $elapsedHours);
        $this->cleanliness = max(0, (int) $this->cleanliness - 3 * $elapsedHours);
        $this->energy = max(0, (int) $this->energy - 5 * $elapsedHours);

        if ($this->hunger >= 80 || $this->cleanliness <= 20) {
            $this->health = max(0, (int) $this->health - 5 * $elapsedHours);
        }

        $this->last_needs_updated_at = $lastUpdatedAt->copy()->addHours($elapsedHours);
        $this->save();
    }

    public function careFor(string $action): void
    {
        $this->refreshNeeds();

        switch ($action) {
            case 'feed':
                $this->hunger = max(0, (int) $this->hunger - 25);
                break;
            case 'clean':
                $this->cleanliness = min(100, (int) $this->cleanliness + 25);
                break;
            case 'play':
                $this->happiness = min(100, (int) $this->happiness + 20);
                $this->energy = max(0, (int) $this->energy - 10);
                break;
            case 'rest':
                $this->energy = min(100, (int) $this->energy + 30);
                break;
            default:
                throw new InvalidArgumentException("Unsupported pet care action [{$action}].");
        }

        $this->last_needs_updated_at = now();
        $this->save();
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function egg(): BelongsTo
    {
        return $this->belongsTo(Egg::class);
    }
}
