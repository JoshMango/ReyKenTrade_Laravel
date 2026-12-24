@extends('layouts.app')
@section('title','Create account')
@section('content')
<div class="auth wrap">
    <x-account-art/>
    <form class="panel stack" method="post" action="{{ route('register') }}">
        @csrf
        <div class="kicker">Reyken Traders</div>
        <h1>Create account</h1>
        <label>Full name<input name="fullname" autocomplete="name" maxlength="150" value="{{ old('fullname') }}" required></label>
        <label>Email address<input name="email" type="email" autocomplete="email" maxlength="255" value="{{ old('email') }}" required></label>
        <label>Username<input name="username" autocomplete="username" minlength="3" maxlength="60" value="{{ old('username') }}" required></label>
        @include('components.passwords')
        <button class="btn">Create account <x-icon name="arrow"/></button>
        <p>Already registered? <a class="link" href="{{ route('login') }}">Sign in</a></p>
    </form>
</div>
@endsection
