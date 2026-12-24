@extends('layouts.app')
@section('title','Reset password')
@section('content')
@php($reset = request()->routeIs('password.reset'))
<div class="auth wrap">
    <x-account-art/>
    <form class="panel stack" method="post" action="{{ route($reset ? 'password.update' : 'password.email') }}">
        @csrf
        <h1>Reset password</h1>
        <label>Account email<input name="email" type="email" autocomplete="email" value="{{ old('email',request('email')) }}" required></label>
        @if($reset)
            <input type="hidden" name="token" value="{{ request()->route('token') }}">
            @include('components.passwords')
        @endif
        <button class="btn">{{ $reset ? 'Update password' : 'Send reset link' }} <x-icon name="arrow"/></button>
        <a class="link" href="{{ route('login') }}">Back to sign in</a>
    </form>
</div>
@endsection
