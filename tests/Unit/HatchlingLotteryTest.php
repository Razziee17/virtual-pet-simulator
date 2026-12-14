<?php

namespace Tests\Unit;

use App\Services\HatchlingLottery;
use PHPUnit\Framework\TestCase;

class HatchlingLotteryTest extends TestCase
{
    public function test_rolls_from_one_through_ten_select_a_rare_bird(): void
    {
        $lottery = new HatchlingLottery;

        foreach ([1, 10] as $roll) {
            $hatchling = $lottery->draw($roll);

            $this->assertContains($hatchling['species'], [
                'Scarlet macaw',
                'Blue-and-gold macaw',
                'African grey',
                'Budgie',
                'Cockatiel',
                'Duckling',
            ]);
            $this->assertContains($hatchling['coat_color'], ['#a8d86e', '#2f7fd6', '#e8362e', '#f6d84b', '#8a8f98']);
        }
    }

    public function test_rolls_above_ten_select_a_common_pet(): void
    {
        $lottery = new HatchlingLottery;

        foreach ([11, 100] as $roll) {
            $hatchling = $lottery->draw($roll);

            $this->assertContains($hatchling['species'], [
                'Maltese',
                'Corgi puppy',
                'Husky puppy',
                'Golden puppy',
                'Samoyed',
                'Pomeranian',
                'Poodle',
                'Shiba Inu',
                'Cavalier puppy',
                'Siamese cat',
                'Calico cat',
                'Gray tabby',
                'Ginger kitten',
                'Bunny',
            ]);
            $this->assertContains($hatchling['coat_color'], [
                '#faf8f2',
                '#d98943',
                '#6a7080',
                '#e7ad53',
                '#f0a04b',
                '#e8b98a',
                '#d9803a',
                '#f1e4cf',
                '#ffffff',
                '#8e96a3',
                '#f5b070',
                '#38343b',
                '#e6d8cf',
                '#c49a78',
            ]);
        }
    }
}
