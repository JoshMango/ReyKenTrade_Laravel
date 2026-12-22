@extends('layouts.app')
@section('title','Help & FAQs')
@section('content')
<div class="wrap page narrow stack faq">
    <div class="kicker">Customer help</div>
    <h1>Help & FAQs</h1>
    <details class="panel" open>
        <summary>How do I find the right tire?</summary>
        <p>Check your vehicle’s tire placard for the recommended size. Use the width, aspect ratio and rim diameter in our tire finder, then check each tire’s load index and speed rating.</p>
        <button class="link" data-open="guide"><x-icon name="guide"/> Read the tire size guide</button>
    </details>
    <details class="panel">
        <summary>Are prices for a set or one tire?</summary>
        <p>Each price is for one tire in Philippine pesos. Set your quantity on the product page or update it in the cart. Check your total before placing the order.</p>
    </details>
    <details class="panel">
        <summary>Do I need an account to shop?</summary>
        <p>You can browse, save tires and add them to your cart as a guest. At checkout, sign in or register so you can track your order. Saved tires last for your current session.</p>
    </details>
    <details class="panel">
        <summary>How can I pay?</summary>
        <p>Choose Cash on Delivery to pay when your tires arrive. @if(config('shop.gcash_name') && config('shop.gcash_number')) For GCash, follow the payment details at checkout and enter your transaction reference for manual verification. @endif</p>
    </details>
    <details class="panel">
        <summary>Where can I see delivery updates?</summary>
        <p>Open My orders from the account menu. Pending orders are awaiting seller review. Confirmed orders are being prepared. Shipped orders are on the way. Delivered and rejected orders stay in your history.</p>
        @unless(auth()->user()?->isSeller())<a class="link" href="{{ route('orders.my') }}">My orders <x-icon name="arrow"/></a>@endunless
    </details>
    <details class="panel">
        <summary>How do I change an item in my cart?</summary>
        <p>Choose a new quantity and select Update, or use the trash icon to remove an item. If a tire sells out, remove it before checking out.</p>
        @unless(auth()->user()?->isSeller())<a class="link" href="{{ route('cart.index') }}">View cart <x-icon name="arrow"/></a>@endunless
    </details>
</div>
@endsection
