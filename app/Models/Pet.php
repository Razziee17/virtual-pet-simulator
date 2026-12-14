<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use InvalidArgumentException;

#[Fillable(['user_id', 'egg_id', 'name', 'species', 'coat_color', 'placement', 'health', 'hunger', 'happiness', 'cleanliness', 'energy', 'illness', 'last_cared_at', 'died_at'])]
class Pet extends Model
{
    private const ILLNESSES = [
        'tummy_trouble' => [
            'name' => 'Tummy Trouble',
            'symptoms' => ['Grumbly tummy', 'Low energy'],
        ],
        'skin_irritation' => [
            'name' => 'Skin Irritation',
            'symptoms' => ['Itchy skin', 'Restlessness'],
        ],
    ];

    protected $attributes = [
        'hunger' => 0,
    ];

    protected function casts(): array
    {
        return [
            'last_needs_updated_at' => 'datetime',
            'last_cared_at' => 'datetime',
            'died_at' => 'datetime',
        ];
    }

    public function refreshNeeds(): void
    {
        $now = now();
        $lastCaredAt = $this->last_cared_at ?? $this->created_at;

        if ($this->died_at !== null) {
            return;
        }

        if ($lastCaredAt !== null && ! $lastCaredAt->copy()->addHours(24)->isFuture()) {
            $this->died_at = $lastCaredAt->copy()->addHours(24);
            $this->save();

            return;
        }

        $lastUpdatedAt = $this->last_needs_updated_at ?? $this->created_at;

        if ($lastUpdatedAt === null) {
            $this->last_needs_updated_at = $now;
            $this->save();

            return;
        }

        $elapsedHours = max(0, (int) $lastUpdatedAt->diffInHours($now, false));

        if ($elapsedHours === 0) {
            if ($this->developIllness()) {
                $this->save();
            }

            return;
        }

        $wasIll = $this->illness !== null;
        $this->hunger = min(100, (int) $this->hunger + 8 * $elapsedHours);
        $this->happiness = max(0, (int) $this->happiness - 4 * $elapsedHours);
        $this->cleanliness = max(0, (int) $this->cleanliness - 3 * $elapsedHours);
        $this->energy = max(0, (int) $this->energy - 5 * $elapsedHours);

        if ($wasIll) {
            $this->health = max(0, (int) $this->health - 7 * $elapsedHours);
        } elseif ($this->hunger >= 80 || $this->cleanliness <= 20) {
            $this->health = max(0, (int) $this->health - 5 * $elapsedHours);
        }

        $this->last_needs_updated_at = $lastUpdatedAt->copy()->addHours($elapsedHours);
        $this->developIllness();
        $this->save();
    }

    /**
     * @return array{name: string, symptoms: list<string>}|null
     */
    public function illnessDetails(): ?array
    {
        return self::ILLNESSES[$this->illness] ?? null;
    }

    public function needsCareBeforeTreatment(): bool
    {
        return $this->hunger >= 95 || $this->cleanliness <= 10;
    }

    public function treat(): void
    {
        if ($this->illness === null) {
            throw new InvalidArgumentException('A healthy pet cannot be treated for an illness.');
        }

        $this->health = min(100, (int) $this->health + 30);
        $this->illness = null;
        $this->last_needs_updated_at = now();
        $this->last_cared_at = now();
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
        $this->last_cared_at = now();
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

    private function developIllness(): bool
    {
        if ($this->illness !== null) {
            return false;
        }

        if ($this->hunger >= 95) {
            $this->illness = 'tummy_trouble';

            return true;
        }

        if ($this->cleanliness <= 10) {
            $this->illness = 'skin_irritation';

            return true;
        }

        return false;
    }
}
