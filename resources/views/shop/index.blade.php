@extends('layouts.game')

@section('title', 'Pet shop')

@section('content')
<div class="container page">
    <div class="page-heading">
        <div>
            <span class="eyebrow">Goodies for your companion</span>
            <h1>Pet shop</h1>
            <p>Thoughtful supplies for happy, healthy days together.</p>
        </div>
        <div class="shop-wallet" aria-label="Your supplies and balance">
            <span class="inventory-pill inventory-pill--coin" aria-label="Coin balance">🪙 {{ $coinBalance }} coins</span>
            <span class="inventory-pill inventory-pill--food" aria-label="Food portions">🍓 {{ $foodCount }} meals</span>
            <span class="inventory-pill inventory-pill--medicine" aria-label="Medicine doses">🩹 {{ $medicineCount }} doses</span>
        </div>
    </div>

    <div class="shop-intro">
        <span class="shop-intro-icon" aria-hidden="true">🧺</span>
        <div>
            <strong>A little care goes a long way</strong>
            <p>Choose a supply below. Purchases are added to your inventory straight away.</p>
        </div>
        <a class="shop-earn-link" href="{{ route('mini-games.index') }}">Need more coins? Play a game <span aria-hidden="true">→</span></a>
    </div>

    @if (session('status'))
        <div class="alert" role="status">{{ session('status') }}</div>
    @endif

    @if ($errors->any())
        <div class="alert error" role="alert">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="shop-grid">
        @foreach ($products as $slug => $product)
            @php($stockCount = $slug === 'food' ? $foodCount : $medicineCount)
            @php($affordableQuantity = min(10, intdiv($coinBalance, $product['price'])))
            <article class="card shop-card shop-card--{{ $slug }}">
                <div class="shop-product-art shop-product-art--{{ $slug }}" aria-hidden="true">
                    @if ($slug === 'food')
                        <svg viewBox="0 0 160 140" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <ellipse cx="80" cy="116" rx="54" ry="9" fill="#6C9A7B" fill-opacity=".16"/>
                            <path d="M37 69h86l-9 37a12 12 0 0 1-12 9H58a12 12 0 0 1-12-9l-9-37Z" fill="#F9B8A0"/>
                            <path d="M37 69c0 18 19 32 43 32s43-14 43-32" fill="#E98668"/>
                            <path d="M37 69c0 8 19 15 43 15s43-7 43-15" fill="#FFF2DC"/>
                            <ellipse cx="80" cy="67" rx="43" ry="13" fill="#FFF9ED"/>
                            <path d="M58 57c5-12 13-17 22-13 9-6 20-2 23 9-12 8-32 10-45 4Z" fill="#A8794F"/>
                            <circle cx="69" cy="56" r="3" fill="#795438"/>
                            <circle cx="88" cy="53" r="3" fill="#795438"/>
                            <circle cx="99" cy="58" r="2.5" fill="#795438"/>
                            <path d="M65 108c10 6 20 8 30 5" stroke="#FFF1E7" stroke-width="3" stroke-linecap="round"/>
                            <path d="M123 39c7-8 16-6 18 1-3 7-11 9-18 4-6 2-11-2-10-7 2-4 6-4 10 2Z" fill="#72A878"/>
                            <path d="m122 39 5 1" stroke="#F0FFF0" stroke-width="2" stroke-linecap="round"/>
                        </svg>
                    @else
                        <svg viewBox="0 0 160 140" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <ellipse cx="80" cy="117" rx="47" ry="8" fill="#6C9A7B" fill-opacity=".16"/>
                            <path d="M64 34V22h32v12l9 9v61a10 10 0 0 1-10 10H65a10 10 0 0 1-10-10V43l9-9Z" fill="#E8F0D8"/>
                            <path d="M64 22h32v12H64z" fill="#8BA87B"/>
                            <path d="M55 60h50v42a10 10 0 0 1-10 10H65a10 10 0 0 1-10-10V60Z" fill="#FFF9EA"/>
                            <path d="M80 66c-3-7-13-6-13 2 0 7 13 15 13 15s13-8 13-15c0-8-10-9-13-2Z" fill="#E98668"/>
                            <path d="M76 94h8m-4-4v8" stroke="#71936F" stroke-width="3" stroke-linecap="round"/>
                            <path d="M59 44h42" stroke="#B8C9A7" stroke-width="3" stroke-linecap="round"/>
                            <circle cx="112" cy="51" r="10" fill="#F2D38C"/>
                            <path d="M112 46v10m-5-5h10" stroke="#FFF9EA" stroke-width="2.5" stroke-linecap="round"/>
                        </svg>
                    @endif
                </div>
                <div class="shop-product-copy">
                    <span class="eyebrow">{{ $slug === 'food' ? 'Daily care' : 'Health supplies' }}</span>
                    <h2>{{ $product['name'] }}</h2>
                    <p>{{ $product['description'] }}</p>
                    <div class="shop-product-facts">
                        <span class="shop-price">🪙 {{ $product['price'] }} coins per purchase</span>
                        <span class="shop-stock">{{ $slug === 'food' ? '🍽️' : '🧴' }} {{ $stockCount }} {{ $slug === 'food' ? 'meals' : 'doses' }} owned</span>
                    </div>
                </div>
                <form method="POST" action="{{ route('shop.purchase') }}">
                    @csrf
                    <input type="hidden" name="product" value="{{ $slug }}">
                    <label>
                        <span>How many packs?</span>
                        <select name="quantity" @disabled($affordableQuantity === 0)>
                            @for ($quantity = 1; $quantity <= max(1, $affordableQuantity); $quantity++)
                                <option value="{{ $quantity }}" @selected(old('quantity', 1) == $quantity)>
                                    {{ $quantity }} {{ $quantity === 1 ? 'pack' : 'packs' }}
                                </option>
                            @endfor
                        </select>
                    </label>
                    <button class="button" type="submit" @disabled($affordableQuantity === 0)>
                        @if ($affordableQuantity === 0)
                            Not enough coins
                        @else
                            Buy {{ $product['name'] }} <span aria-hidden="true">→</span>
                        @endif
                    </button>
                </form>
            </article>
        @endforeach
    </div>

    <div class="shop-footer">
        <span>Every purchase helps keep your companion cared for.</span>
        <a class="button secondary" href="{{ route('garden') }}"><span aria-hidden="true">←</span> Back to my pets</a>
    </div>
</div>
@endsection
