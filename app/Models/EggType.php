<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['name', 'slug', 'description', 'emoji', 'shell_color', 'accent_color', 'possible_pets', 'hatch_actions_required', 'price'])]
class EggType extends Model
{
    protected function casts(): array
    {
        return [
            'possible_pets' => 'array',
            'price' => 'integer',
        ];
    }

    public function eggs(): HasMany
    {
        return $this->hasMany(Egg::class);
    }
}
