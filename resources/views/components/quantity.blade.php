@props(['product','value'=>1])
<div class="quantity">
    <button type="button" data-step="down" aria-label="Decrease quantity">−</button>
    <input aria-label="Quantity for {{ $product->productName }}" type="number" name="quantity" inputmode="numeric" value="{{ $value }}" min="1" max="{{ $product->limitPerOrder() }}" required>
    <button type="button" data-step="up" aria-label="Increase quantity">+</button>
</div>
