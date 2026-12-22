@extends('layouts.app')
@section('title','Saved tires')
@section('content')
<div class="wrap page">
    <h1>Saved tires</h1>
    <p class="results">Your shortlist for this browsing session.</p>
    @if($products->isNotEmpty())
        <div class="grid">@foreach($products as $product)<x-tire :product="$product"/>@endforeach</div>
    @else
        <x-empty title="No saved tires yet" message="Select the heart on any tire to keep it here."/>
    @endif
</div>
@endsection
