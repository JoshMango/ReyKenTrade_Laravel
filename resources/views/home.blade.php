@extends('layouts.app')
@section('content')
<section class="hero">
    <div class="scene"><i class="trail"></i><img src="{{ asset('images/track.webp') }}" fetchpriority="high" alt="" width="2020" height="778"></div>
    <div class="wrap hero-body">
        <div class="kicker">Premium tires for every drive</div>
        <h1>Own the<br><em>road.</em></h1>
        <p>From city streets to rugged trails, find the right tires for your vehicle and your driving style.</p>
        <div class="row">
            <a class="btn" href="{{ route('products.index') }}">Shop tires <x-icon name="arrow"/></a>
            <button class="btn outline" data-open="guide"><x-icon name="guide"/> Tire size guide</button>
        </div>
    </div>
</section>
<div class="wrap">
    <form id="finder" class="panel" action="{{ route('products.index') }}" data-sizes="{{ $sizes->toJson() }}">
        <div class="finder-title row">
            <x-icon name="wheel"/>
            <div><h2>Find your tires</h2><button type="button" data-open="guide">Where’s my size?</button></div>
        </div>
        <label class="full-size">Tire size<select name="size"><option value="">All sizes</option>@foreach($sizes as $size)<option>{{ $size }}</option>@endforeach</select></label>
        @foreach(['Width'=>'mm', 'Aspect ratio'=>'%', 'Rim diameter'=>'in'] as $key=>$unit)
            <label class="part" hidden>{{ $key }} <span>({{ $unit }})</span><select required data-part><option value="">Select {{ strtolower($key) }}</option></select></label>
        @endforeach
        <button class="btn"><x-icon name="search"/> Find tires</button>
    </form>
    @if($featured->isNotEmpty())
    <section class="section">
        <div class="spread section-head"><h2 class="striped">Featured tires</h2><a class="link" href="{{ route('products.index') }}">View all tires <x-icon name="arrow"/></a></div>
        <div class="grid">@foreach($featured as $product)<x-tire :product="$product"/>@endforeach</div>
    </section>
    @endif
    @if($types->isNotEmpty())
    <section class="section">
        <h2 class="striped">Shop by driving style</h2>
        <div class="grid styles">
            @foreach($types as $type)
                <a class="panel {{ Str::slug($type->type) }}" href="{{ route('products.index', ['type'=>$type->type]) }}"><span>{{ $type->total }} {{ Str::plural('tire', $type->total) }}</span><h3>{{ $type->type }} <x-icon name="arrow"/></h3></a>
            @endforeach
        </div>
    </section>
    @endif
</div>
@endsection
