@extends('layouts.app')
@section('title','Shop tires')
@section('content')
<div class="wrap page">
    <div class="spread heading"><h1>Shop tires</h1><button class="link" data-open="guide"><x-icon name="guide"/> Tire size guide</button></div>
    <form class="panel filters" action="{{ route('products.index') }}">
        <div class="search-line">
            <input type="search" name="search" aria-label="Search tires" placeholder="Search by model, brand, size or type" maxlength="100" value="{{ request('search') }}">
            <select name="sort" aria-label="Sort by">
                @foreach(['featured'=>'Featured first','low'=>'Price · Low to high','high'=>'Price · High to low','new'=>'Newest first'] as $sort=>$label)
                    <option value="{{ $sort }}" @selected(request('sort') === $sort)>{{ $label }}</option>
                @endforeach
            </select>
        </div>
        <div class="filter-grid">
            @foreach($filters as $key=>$values)
                <label>{{ ucfirst($key) }}
                    <select name="{{ $key }}"><option value="">All {{ $key }}s</option>
                        @foreach($values as $value)<option @selected(request($key) === $value)>{{ $value }}</option>@endforeach
                    </select>
                </label>
            @endforeach
            <label>Min price (₱)<input type="number" name="min_price" min="0" step=".01" value="{{ request('min_price') }}" placeholder="0"></label>
            <label>Max price (₱)<input type="number" name="max_price" min="0" step=".01" value="{{ request('max_price') }}" placeholder="Any"></label>
            <button class="btn"><x-icon name="filter"/> Apply</button>
        </div>
    </form>
    <div class="spread results"><strong>{{ $products->total() }} {{ Str::plural('tire',$products->total()) }} found</strong><a class="link" href="{{ route('products.index') }}">Clear filters</a></div>
    @if($products->isNotEmpty())
        <div class="grid">@foreach($products as $product)<x-tire :product="$product"/>@endforeach</div>
        <x-pages :items="$products"/>
    @else
        <x-empty title="No matching tires" message="Try another size or a wider price range." label="Reset filters"/>
    @endif
</div>
@endsection
