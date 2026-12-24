@extends('layouts.app')
@section('title','Manage orders')
@section('content')
<div class="wrap page narrow stack workspace">
    <div class="kicker">Seller workspace</div>
    <h1>Orders<em>.</em></h1>
    <form class="management panel">
        <input type="search" name="search" aria-label="Find an order" value="{{ request('search') }}" maxlength="100" placeholder="Order number or name">
        <select name="status" aria-label="Filter by status">
            <option value="">All statuses</option>
            @foreach(array_keys($transitions) as $status)
                <option value="{{ $status }}" @selected(request('status')===$status)>{{ $status==='Undelivered' ? 'Pending' : $status }}</option>
            @endforeach
        </select>
        <button class="btn">Apply</button>
        <a href="{{ route('seller.orders') }}">Reset</a>
    </form>
    @forelse($orders as $order)
        <x-order :order="$order" :seller-view="true" :transitions="$transitions"/>
    @empty
        <x-empty title="No orders here" message="New orders will appear here when customers check out." :href="route('seller.orders')" label="Show all orders"/>
    @endforelse
    <x-pages :items="$orders"/>
</div>
@endsection
