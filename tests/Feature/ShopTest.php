<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ShopTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_player_can_buy_food_and_medicine_with_coins(): void
    {
        $user = User::factory()->create([
            'coins' => 140,
            'food_count' => 3,
            'medicine_count' => 2,
        ]);

        $this->actingAs($user)
            ->get(route('shop.index'))
            ->assertOk()
            ->assertSee('Food bag')
            ->assertSee('Medicine dose')
            ->assertSee('40 coins per purchase')
            ->assertSee('60 coins per purchase');

        $this->post(route('shop.purchase'), ['product' => 'food', 'quantity' => 2])
            ->assertRedirect(route('shop.index'))
            ->assertSessionHas('status', 'Bought 10 meals from Food bag for 80 coins.');

        $this->post(route('shop.purchase'), ['product' => 'medicine', 'quantity' => 1])
            ->assertRedirect(route('shop.index'))
            ->assertSessionHas('status', 'Bought 1 dose from Medicine dose for 60 coins.');

        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'coins' => 0,
            'food_count' => 13,
            'medicine_count' => 3,
        ]);
    }

    public function test_a_player_cannot_buy_items_without_enough_coins(): void
    {
        $user = User::factory()->create([
            'coins' => 39,
            'food_count' => 0,
            'medicine_count' => 0,
        ]);

        $this->actingAs($user)
            ->from(route('shop.index'))
            ->post(route('shop.purchase'), ['product' => 'food', 'quantity' => 1])
            ->assertRedirect(route('shop.index'))
            ->assertSessionHasErrors([
                'coins' => 'You need 40 coins to buy that item.',
            ]);

        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'coins' => 39,
            'food_count' => 0,
            'medicine_count' => 0,
        ]);
    }

    public function test_invalid_shop_quantity_does_not_change_coins_or_inventory(): void
    {
        $user = User::factory()->create(['coins' => 100]);

        $this->actingAs($user)
            ->from(route('shop.index'))
            ->post(route('shop.purchase'), ['product' => 'food', 'quantity' => 11])
            ->assertRedirect(route('shop.index'))
            ->assertSessionHasErrors('quantity');

        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'coins' => 100,
            'food_count' => 3,
        ]);
    }
}
