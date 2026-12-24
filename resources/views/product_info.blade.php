@extends('layouts.app')
@section('title',$product->productName)
@section('content')
<div class="wrap page">
    <div class="duo">
        <div class="visual detail">
            @if($product->bestseller)<span class="tag hot">Bestseller</span>@endif
            @unless(auth()->user()?->isSeller())<x-save :product="$product"/>@endunless
            <button class="zoom" data-open="photo" aria-label="Enlarge tire photo">
                <img src="{{ $product->imageUrl() }}" alt="{{ $product->productName }}">
                <x-icon name="zoom"/>
            </button>
            <dialog id="photo" aria-label="Product photograph">
                <button class="circle" data-close aria-label="Close"><x-icon name="close"/></button>
                <img src="{{ $product->imageUrl() }}" alt="{{ $product->productName }}">
            </dialog>
        </div>
        <div class="stack specs-copy">
            <div class="kicker">{{ $product->brand }} · {{ $product->type }}</div>
            <h1>{{ $product->productName }}</h1>
            <div class="price">₱{{ number_format($product->productPrice,2) }} <small>per tire</small></div>
            <p>{{ $product->productDesc }}</p>
            <dl class="specs">
                <dt>Tire size</dt><dd>{{ $product->size }}</dd>
                @if($product->load_index)<dt>Load index</dt><dd>{{ $product->load_index }}</dd>@endif
                @if($product->speed_rating)<dt>Speed rating</dt><dd>{{ $product->speed_rating }}</dd>@endif
                @if($product->stock !== null)<dt>Stock</dt><dd>{{ $product->stock }} available</dd>@endif
            </dl>
            <button class="link" data-open="guide"><x-icon name="ruler"/> Check your size</button>
            @if(auth()->user()?->isSeller())
                <a class="btn" href="{{ route('seller.edit',$product) }}">Edit tire</a>
            @elseif($product->limitPerOrder())
                <form method="post" action="{{ route('cart.store') }}" class="purchase">
                    @csrf<input type="hidden" name="product_id" value="{{ $product->getKey() }}">
                    <x-quantity :product="$product"/>
                    <button class="btn"><x-icon name="cart"/> Add to cart</button>
                </form>
            @else <strong>Sold out</strong> @endif
        </div>
    </div>
    @if($related->isNotEmpty())
    <section class="section">
        <div class="section-head spread"><h2>More in this size<em>.</em></h2><a class="link" href="{{ route('products.index',['size'=>$product->size]) }}">Shop {{ $product->size }} <x-icon name="diagonal"/></a></div>
        <div class="grid">@foreach($related as $other)<x-tire :product="$other"/>@endforeach</div>
    </section>
    @endif
</div>
@endsection
