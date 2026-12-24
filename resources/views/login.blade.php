@extends('layouts.app')
@section('title','Sign in')
@section('content')
<div class="auth wrap">
    <x-account-art/>
    <form class="panel stack" method="post" action="{{ route('login') }}">
        @csrf
        <div class="kicker">Your account</div>
        <h1>Welcome back</h1>
        @if(session('url.intended')===route('checkout'))<p>Sign in or create an account to complete your order. We’ll keep your cart.</p>@endif
        <label>Username<input name="username" autocomplete="username" value="{{ old('username') }}" required></label>
        <label>Password<input name="password" type="password" autocomplete="current-password" required></label>
        <a class="link" href="{{ route('password.request') }}">Forgot your password?</a>
        <button class="btn">Sign in <x-icon name="arrow"/></button>
        <p>New here? <a class="link" href="{{ route('register') }}">Create an account</a></p>
    </form>
</div>
@endsection
