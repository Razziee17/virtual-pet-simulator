@extends('layouts.game')

@section('title', 'Pet shop')

@section('content')
<div class="container page">
    <div class="page-heading">
        <div>
            <span class="eyebrow">Goodies for your companion</span>
            <h1>Pet shop</h1>
            <p>Spend your coins on meals and medicine for your pet.</p>
        </div>
        <div class="actions">
            <span class="inventory-pill" aria-label="Coin balance">🪙 {{ $coinBalance }} coins</span>
            <span class="inventory-pill" aria-label="Food portions">{{ $foodCount }} food portions</span>
            <span class="inventory-pill" aria-label="Medicine supplies">{{ $medicineCount }} medicine doses</span>
        </div>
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
            <article class="card shop-card">
                <span class="eyebrow">{{ $slug === 'food' ? 'Daily care' : 'Health supplies' }}</span>
                <h2>{{ $product['name'] }}</h2>
                <p>{{ $product['description'] }}</p>
                <p><strong>{{ $product['price'] }} coins per purchase</strong></p>
                <p>In your bag: {{ $stockCount }} {{ $slug === 'food' ? 'food portions' : 'medicine doses' }}.</p>
                <form method="POST" action="{{ route('shop.purchase') }}">
                    @csrf
                    <input type="hidden" name="product" value="{{ $slug }}">
                    <label>
                        Quantity
                        <select name="quantity">
                            @for ($quantity = 1; $quantity <= 10; $quantity++)
                                <option value="{{ $quantity }}" @selected(old('quantity', 1) == $quantity)>
                                    {{ $quantity }} {{ $quantity === 1 ? 'purchase' : 'purchases' }}
                                </option>
                            @endfor
                        </select>
                    </label>
                    <button class="button small" type="submit" @disabled($coinBalance < $product['price'])>
                        Buy {{ $product['name'] }}
                    </button>
                </form>
            </article>
        @endforeach
    </div>

    <div class="actions">
        <a class="button secondary" href="{{ route('garden') }}">Back to my pets</a>
        <a class="button secondary" href="{{ route('mini-games.index') }}">Earn coins in mini-games</a>
    </div>
</div>
@endsection
