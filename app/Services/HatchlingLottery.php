<?php

namespace App\Services;

use InvalidArgumentException;

class HatchlingLottery
{
    public const COMMON_SPECIES = [
        'dog' => [
            'Maltese',
            'Corgi puppy',
            'Husky puppy',
            'Golden puppy',
            'Samoyed',
            'Pomeranian',
            'Poodle',
            'Shiba Inu',
            'Cavalier puppy',
        ],
        'cat' => [
            'Siamese cat',
            'Calico cat',
            'Gray tabby',
            'Ginger kitten',
        ],
        'rabbit' => [
            'Bunny',
        ],
    ];

    public const RARE_BIRDS = [
        'Scarlet macaw',
        'Blue-and-gold macaw',
        'African grey',
        'Budgie',
        'Cockatiel',
        'Duckling',
    ];

    private const COAT_COLORS = [
        'dog' => ['#faf8f2', '#d98943', '#6a7080', '#e7ad53', '#f0a04b', '#e8b98a', '#d9803a'],
        'cat' => ['#f1e4cf', '#ffffff', '#8e96a3', '#f5b070', '#38343b'],
        'rabbit' => ['#e6d8cf', '#c49a78', '#faf8f2'],
        'bird' => ['#a8d86e', '#2f7fd6', '#e8362e', '#f6d84b', '#8a8f98'],
    ];

    public static function allSpecies(): array
    {
        return [
            ...self::COMMON_SPECIES['dog'],
            ...self::COMMON_SPECIES['cat'],
            ...self::COMMON_SPECIES['rabbit'],
            ...self::RARE_BIRDS,
        ];
    }

    /**
     * @return array{species: string, coat_color: string}
     */
    public function draw(int $rarityRoll): array
    {
        if ($rarityRoll < 1 || $rarityRoll > 100) {
            throw new InvalidArgumentException('The rarity roll must be between 1 and 100.');
        }

        if ($rarityRoll <= 10) {
            $family = 'bird';
            $species = $this->randomValue(self::RARE_BIRDS);
        } else {
            $family = $this->randomValue(array_keys(self::COMMON_SPECIES));
            $species = $this->randomValue(self::COMMON_SPECIES[$family]);
        }

        return [
            'species' => $species,
            'coat_color' => $this->randomValue(self::COAT_COLORS[$family]),
        ];
    }

    /**
     * @param  list<string>  $values
     */
    private function randomValue(array $values): string
    {
        return $values[random_int(0, count($values) - 1)];
    }
}
