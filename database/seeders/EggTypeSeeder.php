<?php

namespace Database\Seeders;

use App\Models\EggType;
use App\Services\HatchlingLottery;
use Illuminate\Database\Seeder;

class EggTypeSeeder extends Seeder
{
    public function run(): void
    {
        $possiblePets = HatchlingLottery::allSpecies();
        $eggTypes = [
            [
                'slug' => 'meadow',
                'name' => 'Meadow Egg',
                'description' => 'A softly speckled shell with a secret waiting inside.',
                'emoji' => '🥚',
                'shell_color' => '#f7dfcf',
                'accent_color' => '#b9634d',
                'possible_pets' => $possiblePets,
                'hatch_actions_required' => 5,
                'price' => 500,
            ],
            [
                'slug' => 'starlight',
                'name' => 'Starlight Egg',
                'description' => 'A moonlit shell that glimmers with a hidden surprise.',
                'emoji' => '🥚',
                'shell_color' => '#e9def3',
                'accent_color' => '#83659e',
                'possible_pets' => $possiblePets,
                'hatch_actions_required' => 5,
                'price' => 500,
            ],
            [
                'slug' => 'sunburst',
                'name' => 'Sunburst Egg',
                'description' => 'A bright sky-blue shell hiding its own little mystery.',
                'emoji' => '🥚',
                'shell_color' => '#d9ebf4',
                'accent_color' => '#5688a1',
                'possible_pets' => $possiblePets,
                'hatch_actions_required' => 5,
                'price' => 500,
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
