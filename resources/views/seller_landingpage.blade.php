@extends('layouts.app')
@section('title','Inventory')
@section('content')
<div class="wrap page stack workspace">
    <div class="kicker">Seller workspace</div>
    <div class="spread"><h1>Inventory<em>.</em></h1><a class="btn" href="{{ route('seller.create') }}"><x-icon name="plus"/> Add tire</a></div>
    <form class="panel management">
        <input type="search" name="search" aria-label="Search inventory" maxlength="100" value="{{ request('search') }}" placeholder="Model, brand, size or type">
        <select name="filter" aria-label="Filter stock">
            <option value="">All inventory</option>
            @foreach(['live'=>'Published','low'=>'Low stock (0–4)','archived'=>'Archived'] as $value=>$label)
                <option value="{{ $value }}" @selected(request('filter')===$value)>{{ $label }}</option>
            @endforeach
        </select>
        <button class="btn">Filter</button>
        <a href="{{ route('seller.landing') }}">Reset</a>
    </form>
    <strong>{{ $products->total() }} {{ Str::plural('tire',$products->total()) }}</strong>
    <div class="inventory-list">
    @forelse($products as $product)
        <article class="panel inventory">
            <img class="thumb" src="{{ $product->imageUrl() }}" alt="">
            <div><h3>{{ $product->productName }}</h3><p>{{ $product->size }} · {{ $product->type }}</p></div>
            <div><strong>₱{{ number_format($product->productPrice, 2) }}</strong><p>{{ $product->stock === null ? 'Stock untracked' : $product->stock.' on hand' }}</p></div>
            <span @class(['tag','live'=>$product->published])>{{ $product->published ? 'Published' : 'Archived' }}</span>
            <div class="row">
                <a class="link" href="{{ route('seller.edit',$product) }}">Edit</a>
                <form action="{{ route('products.bestseller',$product) }}" method="post">@csrf<button>{{ $product->bestseller ? 'Unmark bestseller' : 'Mark bestseller' }}</button></form>
                <form action="{{ route('products.visibility',$product) }}" method="post" @if($product->published) data-confirm="Archive this tire and hide it from shoppers?" @endif>@csrf<button>{{ $product->published ? 'Archive' : 'Publish' }}</button></form>
            </div>
        </article>
    @empty
        <x-empty title="No tires found" message="Change your filters or add a tire." :href="route('seller.create')" label="Add tire"/>
    @endforelse
    </div>
    <x-pages :items="$products"/>
</div>
@endsection
