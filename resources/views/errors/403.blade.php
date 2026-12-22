@extends('layouts.app')
@section('title','Access restricted')
@section('content')
<div class="wrap page"><x-empty title="Access restricted" message="This page isn’t available for your account." :href="route('home')" label="Return home"/></div>
@endsection
