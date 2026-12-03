<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['user_id', 'egg_id', 'name', 'species', 'health', 'hunger', 'happiness', 'cleanliness', 'energy'])]
class Pet extends Model
{
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function egg(): BelongsTo
    {
        return $this->belongsTo(Egg::class);
    }
}
