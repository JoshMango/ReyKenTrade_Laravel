@props(['product'])
<article class="tire panel">
    <div class="visual">
        @if(!$product->limitPerOrder())<span class="tag">Sold out</span>
        @elseif($product->bestseller)<span class="tag hot">Bestseller</span>@endif
        @unless(auth()->user()?->isSeller())<x-save :product="$product"/>@endunless
        <img loading="lazy" src="{{ $product->imageUrl() }}" alt="{{ $product->productName }}">
    </div>
    <div class="tire-copy">
        <small>{{ $product->brand }}</small>
        <h3><a href="{{ route('products.show',$product) }}">{{ $product->productName }}</a></h3>
        <p>{{ $product->size }} · {{ $product->type }}</p>
        <div class="spread">
            <strong>₱{{ number_format($product->productPrice,2) }} <span>/ tire</span></strong>
            @if($product->limitPerOrder() && !auth()->user()?->isSeller())
            <form method="post" action="{{ route('cart.store') }}">
                @csrf<input type="hidden" name="product_id" value="{{ $product->getKey() }}"><input type="hidden" name="quantity" value="1">
                <button class="quick" aria-label="Add {{ $product->productName }} to cart"><x-icon name="cart"/></button>
            </form>
            @else <x-icon name="arrow"/> @endif
        </div>
    </div>
</article>
