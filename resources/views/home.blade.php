@extends('layouts.app')
@section('content')
@php
    $stories = [
        'All-Season' => ['Everyday', 'miles', 'For daily commutes, weekend errands and longer trips on paved roads.'],
        'Performance' => ['Take the', 'apex', 'Explore performance tires for responsive steering on paved roads.'],
        'All-Terrain' => ['Beyond', 'asphalt', 'Switch between city streets and gravel trails with all-terrain tires.'],
        'Mud Terrain' => ['Into the', 'mud', 'Find deep tread patterns for loose ground and muddy trails.'],
    ];
    $slides = collect([['type'=>null, 'copy'=>['Own the', 'road', 'Find the right tires for your car, SUV or pickup. Shop by size or by the roads you drive.']]]);
    foreach ($types as $type) {
        if (isset($stories[$type->type])) {
            $slides->push(['type'=>$type->type, 'copy'=>$stories[$type->type]]);
        }
    }
@endphp
<section class="hero" aria-label="Tire collections" aria-roledescription="carousel">
    @foreach($slides as $slide)
    <div class="scene {{ Str::slug($slide['type'] ?? 'cover') }}" @if(!$loop->first) hidden @endif>
        @if($loop->first)<img src="{{ asset('images/reyken-hero.png') }}" fetchpriority="high" alt="" width="2020" height="778">@endif
    </div>
    @endforeach
    <div class="wrap hero-inner">
        <div aria-live="polite" aria-atomic="true">
        @foreach($slides as $slide)
            <div class="story" @if(!$loop->first) hidden @endif>
                <div class="eyebrow"><span class="tread"></span>{{ $slide['type'] ?? 'Tires for every drive' }}</div>
                <h1>{{ $slide['copy'][0] }}<br>{{ $slide['copy'][1] }}<em>.</em></h1>
                <p>{{ $slide['copy'][2] }}</p>
                <a class="btn" href="{{ route('products.index', ['type'=>$slide['type']]) }}">{{ $loop->first ? 'Shop all tires' : 'Shop '.strtolower($slide['type']) }} <x-icon name="diagonal"/></a>
            </div>
        @endforeach
        </div>
        <button class="probe" data-open="guide"><span><x-icon name="plus"/></span> Tire size guide</button>
        @if($slides->count()>1)
        <div class="spread slide-nav" hidden>
            <div class="row">
                <button class="circle" aria-label="Previous collection" data-move="-1"><x-icon name="back"/></button>
                <button class="circle" aria-label="Next collection" data-move="1"><x-icon name="arrow"/></button>
                <span class="counter"><b>01</b><span><i style="width:{{ 100/$slides->count() }}%"></i></span>0{{ $slides->count() }}</span>
            </div>
            <div class="previews">
                @foreach($slides as $slide)
                <button class="{{ Str::slug($slide['type'] ?? 'cover') }}" aria-pressed="{{ $loop->first ? 'true' : 'false' }}" aria-label="{{ $slide['type'] ?? 'All tires' }}"><span>{{ $slide['type'] ?? 'All tires' }}</span></button>
                @endforeach
            </div>
        </div>
        @endif
    </div>
</section>
<div class="fit-band">
    <form class="wrap" id="finder" action="{{ route('products.index') }}" data-sizes="{{ $sizes->toJson() }}">
        <div class="finder-title">
            <h2>Find your fit</h2><button type="button" data-open="guide">Where’s my size? <x-icon name="diagonal"/></button>
        </div>
        <label class="full-size">Tire size<select name="size"><option value="">All sizes</option>@foreach($sizes as $size)<option>{{ $size }}</option>@endforeach</select></label>
        @foreach(['Width'=>'mm', 'Aspect ratio'=>'%', 'Rim diameter'=>'in'] as $key=>$unit)
            <label class="part" hidden>{{ $key }} <span>({{ $unit }})</span><select required data-part><option value="">Select {{ strtolower($key) }}</option></select></label>
        @endforeach
        <button class="btn">Find tires <x-icon name="search"/></button>
    </form>
</div>
<div class="wrap home-content">
    @if($featured->isNotEmpty())
    <section class="section">
        <div class="spread section-head"><h2>Featured tires<em>.</em></h2><a class="link" href="{{ route('products.index') }}">All tires <x-icon name="diagonal"/></a></div>
        <div class="grid">@foreach($featured as $product)<x-tire :product="$product"/>@endforeach</div>
    </section>
    @endif
    @if($types->isNotEmpty())
    <section class="section terrain">
        <div><div class="kicker">Driving styles</div><h2>Where do<br>you drive<em>?</em></h2>
            <div class="terrain-art {{ Str::slug($types->first()->type) }}" aria-hidden="true"></div>
        </div>
        <div class="terrain-list">
            @foreach($types as $type)
                <a data-terrain="{{ Str::slug($type->type) }}" href="{{ route('products.index', ['type'=>$type->type]) }}">
                    <span>0{{ $loop->iteration }}</span><strong>{{ $type->type }}</strong>
                    <small>{{ $type->total }} {{ Str::plural('tire', $type->total) }}</small><x-icon name="diagonal"/>
                </a>
            @endforeach
        </div>
    </section>
    @endif
</div>
@endsection
