<!doctype html>
<html lang="en-PH">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <meta name="theme-color" content="#0b0c0e">
    <meta name="description" content="Shop tires by size, brand and driving style at Reyken Traders. Compare specifications, save your picks and track your orders.">
    <title>@yield('title','Tires for every drive') | Reyken Traders</title>
    <link rel="icon" href="{{ asset('images/mark.svg') }}">
    <link rel="preload" href="{{ asset('fonts/unbounded.woff2') }}" as="font" type="font/woff2" crossorigin>
    <link rel="stylesheet" href="{{ asset('css/store.css') }}?v=2">
    <script src="{{ asset('scripts/store.js') }}?v=2" defer></script>
</head>
<body @class(['front'=>request()->routeIs('home')]) id="top">
@php($seller = auth()->user()?->isSeller())
<a class="skip" href="#main">Skip to content</a>
<header class="mast">
    <div class="wrap mast-inner">
        <x-logo/>
        <nav id="nav" aria-label="Main">
            @foreach(($seller ? ['seller.landing'=>'Inventory','seller.orders'=>'Orders','home'=>'Storefront','products.index'=>'Shop tires'] : ['home'=>'Home','products.index'=>'Shop tires','faq'=>'Help & FAQs']) as $route=>$label)
                @if(!$seller && $route==='faq')
                    <button type="button" data-open="guide">Tire guide</button>
                @endif
                <a href="{{ route($route) }}" @if(request()->routeIs($route) || ($route==='products.index' && request()->routeIs('products.show'))) aria-current="page" @endif>{{ $label }}</a>
            @endforeach
        </nav>
        <div class="tools">
            <button type="button" aria-label="Search tires" data-open="search"><x-icon name="search"/></button>
            @unless($seller)
            <a href="{{ route('saved') }}" aria-label="Saved tires" @class(['has-saved'=>session('saved')])><x-icon name="heart"/></a>
            @endunless
            @auth
                <details class="account">
                    <summary aria-label="Account"><x-icon name="user"/></summary>
                    <div class="panel stack">
                        <strong>{{ auth()->user()->fullname }}</strong>
                        <a href="{{ route('profile') }}">My account</a>
                        <a href="{{ route($seller ? 'seller.orders' : 'orders.my') }}">{{ $seller ? 'Manage orders' : 'My orders' }}</a>
                        <form method="post" action="{{ route('logout') }}">@csrf<button>Sign out</button></form>
                    </div>
                </details>
            @else
                <a href="{{ route('login') }}" aria-label="Sign in"><x-icon name="user"/></a>
            @endauth
            @unless($seller)
                @php($count = app(\App\Services\Basket::class)->count())
                <a class="bag" href="{{ route('cart.index') }}" aria-label="Cart, {{ $count }} {{ Str::plural('tire', $count) }}"><x-icon name="cart"/><b>Cart</b><span>{{ $count }}</span></a>
            @endunless
            <button type="button" class="menu" aria-expanded="false" aria-controls="nav" aria-label="Toggle navigation"><x-icon name="menu"/></button>
        </div>
    </div>
</header>
<main id="main">
    @if(!request()->routeIs('home') && !request()->routeIs('login','register','password.*'))
    <div class="wrap crumbs"><a href="{{ route('home') }}">Home</a><span>/</span>@if(request()->routeIs('products.show'))<a href="{{ route('products.index') }}">Shop tires</a><span>/</span>@endif @yield('title')</div>
    @endif
    @if(session('success') || session('notice'))
        <div class="toast row" role="status"><x-icon name="check"/>{{ session('notice') ?? session('success') }}
            @if(session('showCart')) <a class="link" href="{{ route('cart.index') }}">View cart</a> @endif
            <button type="button" aria-label="Dismiss" data-dismiss><x-icon name="close"/></button>
        </div>
    @endif
    @if($errors->any())
        <div role="alert" class="wrap errors">@foreach($errors->all() as $error)<div>{{ $error }}</div>@endforeach</div>
    @endif
    @yield('content')
</main>
<footer>
    <div class="wrap foot-links">
        <div><x-logo/><p>Philippines &nbsp; / &nbsp; PHP ₱</p></div>
        <div><strong>Browse</strong>
            <a href="{{ route('products.index') }}">All tires</a>
            <a href="{{ route('home') }}#finder">Find by size</a>
            @unless($seller)<a href="{{ route('saved') }}">Saved tires</a>@endunless
        </div>
        <div><strong>Support</strong>
            <button data-open="guide">Tire size guide</button>
            <a href="{{ route('faq') }}">Help & FAQs</a>
            <a href="{{ route($seller ? 'seller.orders' : 'orders.my') }}">{{ $seller ? 'Manage orders' : 'My orders' }}</a>
        </div>
        <a class="circle" href="#top" aria-label="Back to top"><x-icon name="arrow"/></a>
    </div>
    <div class="wrap spread legal"><span>© {{ date('Y') }} Reyken Traders</span><span class="tread" aria-hidden="true"></span></div>
</footer>
<dialog id="search" aria-labelledby="search-title" class="panel">
    <div class="spread"><h2 id="search-title">Search tires</h2><button data-close aria-label="Close"><x-icon name="close"/></button></div>
    <form class="row" action="{{ route('products.index') }}">
        <input type="search" name="search" aria-label="Search tires" maxlength="100" placeholder="Model, brand, size or type" autofocus required>
        <button class="btn" aria-label="Search"><x-icon name="search"/></button>
    </form>
</dialog>
<dialog id="guide" aria-labelledby="guide-title" class="panel">
    <div class="spread"><h2 id="guide-title">Tire size guide</h2><button data-close aria-label="Close"><x-icon name="close"/></button></div>
    <p>Look for a code like this on the sidewall of your tire. Check it against the placard inside the driver’s door or your owner’s manual.</p>
    <div class="size-code"><em>205</em>/55 R<em>16</em></div>
    <dl class="specs">
        <dt>205 · Width</dt><dd>205 millimeters</dd>
        <dt>55 · Aspect ratio</dt><dd>Sidewall height is 55% of width</dd>
        <dt>R · Construction</dt><dd>Radial</dd>
        <dt>16 · Rim diameter</dt><dd>16 inches</dd>
    </dl>
    <p>Match the load index and speed rating to your vehicle’s requirements too.</p>
    <a class="btn" data-finder href="{{ route('home') }}#finder">Find my size <x-icon name="arrow"/></a>
</dialog>
</body>
</html>
