<?php

namespace Database\Seeders;

use App\Models\EggType;
use Illuminate\Database\Seeder;

class EggTypeSeeder extends Seeder
{
    public function run(): void
    {
        $eggTypes = [
            [
                'slug' => 'meadow',
                'name' => 'Meadow Egg',
                'description' => 'A soft green egg with a little wildflower magic inside.',
                'emoji' => '🌱',
                'shell_color' => '#d8edc8',
                'accent_color' => '#56895a',
                'possible_pets' => ['Bunny', 'Fawn'],
                'hatch_actions_required' => 5,
            ],
            [
                'slug' => 'starlight',
                'name' => 'Starlight Egg',
                'description' => 'A midnight-blue shell that glimmers with sky-born wonder.',
                'emoji' => '🌙',
                'shell_color' => '#d9d8f6',
                'accent_color' => '#6964a7',
                'possible_pets' => ['Fox kit', 'Owl chick'],
                'hatch_actions_required' => 5,
            ],
            [
                'slug' => 'sunburst',
                'name' => 'Sunburst Egg',
                'description' => 'A bright, warm egg carrying a spark of summer.',
                'emoji' => '☀️',
                'shell_color' => '#ffe5ae',
                'accent_color' => '#bd783a',
                'possible_pets' => ['Puppy', 'Duckling'],
                'hatch_actions_required' => 5,
            ],
        ];

        foreach ($eggTypes as $eggType) {
            EggType::query()->updateOrCreate(
                ['slug' => $eggType['slug']],
                $eggType
            );
        }
    }
}
