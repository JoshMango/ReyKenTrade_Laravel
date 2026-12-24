@extends('layouts.app')
@section('title','Shop tires')
@section('content')
<div class="wrap page">
    <div class="spread heading"><h1>Shop tires<em>.</em></h1><button class="link" data-open="guide"><x-icon name="ruler"/> Tire size guide</button></div>
    <div class="catalog">
        <form id="catalog" action="{{ route('products.index') }}">
            <div class="spread filter-title"><span><x-icon name="filter"/> Filters</span><a href="{{ route('products.index') }}">Reset</a></div>
            <details class="filters" open>
                <summary><x-icon name="filter"/> Filters <x-icon name="down"/></summary>
                <div class="stack">
                    @foreach($filters as $key=>$values)
                        <label>{{ $key === 'type' ? 'Driving style' : ucfirst($key) }}
                            <select name="{{ $key }}"><option value="">All {{ $key }}s</option>
                                @foreach($values as $value)<option @selected(request($key) === $value)>{{ $value }}</option>@endforeach
                            </select>
                        </label>
                    @endforeach
                    <div class="fields">
                        <label>Min price (₱)<input type="number" name="min_price" min="0" step=".01" value="{{ request('min_price') }}" placeholder="0"></label>
                        <label>Max price (₱)<input type="number" name="max_price" min="0" step=".01" value="{{ request('max_price') }}" placeholder="Any"></label>
                    </div>
                    <button class="btn">Apply filters <x-icon name="arrow"/></button>
                    <a class="reset link" href="{{ route('products.index') }}">Reset filters</a>
                </div>
            </details>
        </form>
        <div class="listings">
            <div class="search-line">
                <div class="search-box">
                    <input form="catalog" type="search" name="search" aria-label="Search tires" placeholder="Search tires" maxlength="100" value="{{ request('search') }}">
                    <button form="catalog" aria-label="Search"><x-icon name="search"/></button>
                </div>
                <select form="catalog" name="sort" aria-label="Sort by">
                    @foreach(['featured'=>'Featured first','low'=>'Price · Low to high','high'=>'Price · High to low','new'=>'Newest first'] as $sort=>$label)
                        <option value="{{ $sort }}" @selected(request('sort') === $sort)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div class="spread results">
                <strong>{{ $products->total() }} {{ Str::plural('tire',$products->total()) }} found</strong>
                @if(request()->anyFilled(['size','brand','type','min_price','max_price','search']))
                    <a class="link" href="{{ route('products.index') }}">Clear filters</a>
                @endif
                <div class="view-switch" hidden>
                    @foreach(['grid','list'] as $view)
                    <button data-view="{{ $view }}" aria-label="{{ ucfirst($view) }} view" aria-pressed="{{ $loop->first ? 'true' : 'false' }}"><x-icon :name="$view"/></button>
                    @endforeach
                </div>
            </div>
            @if($products->isNotEmpty())
                <div class="grid">@foreach($products as $product)<x-tire :product="$product"/>@endforeach</div>
                <x-pages :items="$products"/>
            @else
                <x-empty title="No matching tires" message="Try another size or a wider price range." label="Reset filters"/>
            @endif
        </div>
    </div>
</div>
@endsection
