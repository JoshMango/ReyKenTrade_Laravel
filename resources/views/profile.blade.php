@extends('layouts.app')
@section('title','My account')
@section('content')
<div class="wrap page stack">
    <div class="kicker">Signed in as {{ auth()->user()->username }}</div>
    <h1>My account<em>.</em></h1>
    <div class="split profile">
    <form class="panel stack" method="post" action="{{ route('profile.update') }}">
        @csrf @method('PUT')
        <h2>Personal details</h2>
        <p>{{ auth()->user()->email }}</p>
        <label>Full name<input autocomplete="name" name="fullname" value="{{ old('fullname',auth()->user()->fullname) }}" maxlength="150" required></label>
        @unless(auth()->user()->isSeller())
            <p>Save delivery details to fill in future checkouts. You can change them for individual orders.</p>
            <label>Mobile number<input name="mobile" type="tel" autocomplete="tel" placeholder="09XXXXXXXXX" value="{{ old('mobile',auth()->user()->mobile) }}"></label>
            <label>Delivery address<textarea name="delivery_address" autocomplete="street-address" rows="3" maxlength="500" minlength="10">{{ old('delivery_address',auth()->user()->delivery_address) }}</textarea></label>
        @endunless
        <button class="btn">Save details</button>
    </form>
    <form class="panel stack" method="post" action="{{ route('profile.password') }}">
        @csrf @method('PUT')
        <h2>Change password</h2>
        <label>Current password<input type="password" name="current_password" autocomplete="current-password" required></label>
        @include('components.passwords')
        <button class="btn outline">Update password</button>
    </form>
    </div>
</div>
@endsection
