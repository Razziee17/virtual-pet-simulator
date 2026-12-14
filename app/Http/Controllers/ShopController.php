<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ShopController extends Controller
{
    private const PRODUCTS = [
        'food' => [
            'name' => 'Food bag',
            'description' => 'Five nourishing meals for your pet.',
            'price' => 40,
            'stock_column' => 'food_count',
            'stock_per_purchase' => 5,
            'stock_unit' => 'meal',
        ],
        'medicine' => [
            'name' => 'Medicine dose',
            'description' => 'One dose to help treat an illness.',
            'price' => 60,
            'stock_column' => 'medicine_count',
            'stock_per_purchase' => 1,
            'stock_unit' => 'dose',
        ],
    ];

    public function index(Request $request): View
    {
        return view('shop.index', [
            'products' => self::PRODUCTS,
            'coinBalance' => $request->user()->coins,
            'foodCount' => $request->user()->food_count,
            'medicineCount' => $request->user()->medicine_count,
        ]);
    }

    public function purchase(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'product' => ['required', 'string', Rule::in(array_keys(self::PRODUCTS))],
            'quantity' => ['required', 'integer', 'min:1', 'max:10'],
        ]);
        $product = self::PRODUCTS[$validated['product']];
        $quantity = (int) $validated['quantity'];
        $totalPrice = $product['price'] * $quantity;

        $purchase = DB::transaction(function () use ($request, $product, $quantity, $totalPrice): array {
            $user = User::query()
                ->whereKey($request->user()->getKey())
                ->lockForUpdate()
                ->firstOrFail();

            if ($user->coins < $totalPrice) {
                return ['state' => 'insufficient_coins'];
            }

            $user->decrement('coins', $totalPrice);
            $user->increment($product['stock_column'], $product['stock_per_purchase'] * $quantity);

            return ['state' => 'purchased'];
        });

        if ($purchase['state'] === 'insufficient_coins') {
            return to_route('shop.index')
                ->withErrors(['coins' => "You need {$totalPrice} coins to buy that item."])
                ->withInput();
        }

        $stockReceived = $product['stock_per_purchase'] * $quantity;
        $stockLabel = $product['stock_unit'].($stockReceived === 1 ? '' : 's');

        return to_route('shop.index')->with(
            'status',
            "Bought {$stockReceived} {$stockLabel} from {$product['name']} for {$totalPrice} coins.",
        );
    }
}
