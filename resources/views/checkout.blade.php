@extends('layouts.app')
@section('title','Checkout')
@section('content')
<div class="wrap page">
    <div class="spread heading"><h1>Checkout<em>.</em></h1><a class="link" href="{{ route('cart.index') }}"><x-icon name="back"/> Edit cart</a></div>
    <form action="{{ route('orders.store') }}" method="post" class="split">
        @csrf
        <div class="stack panel">
            <div class="kicker">02 / 02 &nbsp; Checkout</div>
            <h2>Delivery</h2>
            <input type="hidden" name="review" value="{{ $review }}">
            <div class="fields"><label>Recipient name<input name="recipient" maxlength="150" value="{{ old('recipient',auth()->user()->fullname) }}" required></label>
            <label>Mobile number<input name="phonenumber" type="tel" autocomplete="tel" placeholder="09XXXXXXXXX" value="{{ old('phonenumber',auth()->user()->mobile) }}" required></label></div>
            <label>Full delivery address<textarea autocomplete="street-address" name="shipping_address" placeholder="House number, street, barangay, city, province and postal code" minlength="10" maxlength="500" rows="3" required>{{ old('shipping_address',auth()->user()->delivery_address) }}</textarea></label>
            <h2 class="rule">Payment</h2>
            <label>Payment method
                <select name="payment_method" id="payment">
                    <option>Cash on Delivery</option>
                    @if($gcash)<option @selected(old('payment_method')==='GCash')>GCash</option>@endif
                </select>
            </label>
            <fieldset id="gcash" hidden disabled>
                @if($gcash)
                <p>GCash recipient: {{ config('shop.gcash_name') }} · {{ config('shop.gcash_number') }}. The seller verifies your payment manually before confirming the order.</p>
                <label>GCash reference number<input name="reference" inputmode="numeric" value="{{ old('reference') }}" required></label>
                @endif
            </fieldset>
        </div>
        <aside class="stack panel">
            <h2>Order summary</h2>
            @foreach($lines as $line)
                <div class="receipt-line"><img class="thumb" src="{{ $line->product->imageUrl() }}" alt=""><span>{{ $line->quantity }} × {{ $line->product->productName }}<br><small class="muted">{{ $line->product->size }}</small></span><strong>₱{{ number_format($line->cents/100,2) }}</strong></div>
            @endforeach
            <div class="spread total"><span>Total</span> ₱{{ number_format($lines->sum('cents')/100,2) }}</div>
            <p>Check your tire size and delivery details before placing your order.</p>
            <button class="btn">Place order <x-icon name="arrow"/></button>
        </aside>
    </form>
</div>
@endsection
