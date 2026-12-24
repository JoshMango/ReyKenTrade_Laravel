@extends('layouts.app')
@section('title','Your cart')
@section('content')
<div class="wrap page">
    <div class="spread heading"><h1>Your cart<em>.</em></h1><a class="link" href="{{ route('products.index') }}">Continue shopping <x-icon name="arrow"/></a></div>
    @if($lines->isEmpty())
        <x-empty title="Your cart is empty" message="Find your tire size and add a set to get started."/>
    @else
    <div class="split">
        <div class="cart-items">
            @foreach($lines as $line)
            @php($product = $line->product)
            <article class="panel cart-line">
                <img class="thumb" src="{{ $product->imageUrl() }}" alt="">
                <div class="stack">
                    <div class="spread">
                        <h3>@if($product->published)<a href="{{ route('products.show',$product) }}">{{ $product->productName }}</a>@else{{ $product->productName }}@endif</h3>
                        <strong>₱{{ number_format($line->cents/100,2) }}</strong>
                    </div>
                    <p>{{ $product->size }} · ₱{{ number_format($product->productPrice,2) }} each</p>
                    @unless($line->valid)<strong class="warn">{{ $product->limitPerOrder() ? 'Reduce quantity to '.$product->limitPerOrder().' or fewer.' : 'Unavailable. Remove this item to continue.' }}</strong>@endunless
                    <div class="spread">
                        @if($product->limitPerOrder())
                        <form class="row" method="post" action="{{ route('cart.update',$product) }}">
                            @csrf @method('PUT')
                            <x-quantity :product="$product" :value="$line->quantity"/>
                            <button class="link">Update</button>
                        </form>
                        @endif
                        <form method="post" action="{{ route('cart.destroy',$product) }}">
                            @csrf @method('DELETE')
                            <button class="muted" aria-label="Remove {{ $product->productName }}"><x-icon name="trash"/></button>
                        </form>
                    </div>
                </div>
            </article>
            @endforeach
        </div>
        <aside class="panel stack">
            <div class="kicker">01 / 02 &nbsp; Cart</div>
            <h2>Summary</h2>
            <div class="spread"><span>Tires</span><strong>{{ $lines->sum('quantity') }}</strong></div>
            <div class="spread total"><strong>Total</strong> ₱{{ number_format($lines->sum('cents')/100,2) }}</div>
            @if($lines->every('valid'))
                <p class="warn" id="cart-warning" hidden>Update your quantities before continuing.</p>
                <a class="btn" id="checkout-link" href="{{ route('checkout') }}">{{ auth()->check() ? 'Checkout' : 'Sign in to check out' }} <x-icon name="arrow"/></a>
            @else <p>Resolve the highlighted items to check out.</p> @endif
        </aside>
    </div>
    @endif
</div>
@endsection
