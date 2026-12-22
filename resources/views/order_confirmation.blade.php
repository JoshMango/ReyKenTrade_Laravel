@extends('layouts.app')
@section('title','Order #'.$order->order_id)
@section('content')
<div class="wrap page narrow stack">
    <div class="kicker">Reyken Traders</div>
    <h1>{{ session('placed') ? 'Order received' : 'Your receipt' }}</h1>
    @if(session('placed'))<p>Thank you, {{ auth()->user()->fullname }}. Follow your order in My orders as the seller reviews and prepares it.</p>@endif
    <x-order :order="$order"/>
    <div class="spread"><a class="link" href="{{ route('orders.my') }}">My orders <x-icon name="arrow"/></a><button class="btn outline" onclick="window.print()">Print receipt</button></div>
</div>
@endsection
