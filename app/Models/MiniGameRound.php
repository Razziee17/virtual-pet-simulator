<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['user_id', 'game', 'prompt', 'choices', 'correct_answer', 'reward_coins', 'expires_at', 'completed_at', 'won'])]
class MiniGameRound extends Model
{
    protected function casts(): array
    {
        return [
            'choices' => 'array',
            'expires_at' => 'datetime',
            'completed_at' => 'datetime',
            'won' => 'boolean',
            'reward_coins' => 'integer',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
