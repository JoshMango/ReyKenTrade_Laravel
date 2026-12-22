@extends('layouts.app')
@section('title','My orders')
@section('content')
<div class="wrap page narrow stack">
    <h1>My orders</h1>
    @forelse($orders as $order)
        <x-order :order="$order"/>
    @empty
        <x-empty title="No orders yet" message="When you place an order, you’ll find your receipts and delivery status here."/>
    @endforelse
    <x-pages :items="$orders"/>
</div>
@endsection
