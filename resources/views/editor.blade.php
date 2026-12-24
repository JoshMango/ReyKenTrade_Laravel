@extends('layouts.app')
@section('title','Tire editor')
@section('content')
<div class="wrap page stack editor">
    <a href="{{ route('seller.landing') }}" class="link"><x-icon name="back"/> Inventory</a>
    <h1>{{ $product->exists ? 'Edit tire' : 'Add tire' }}</h1>
    <form class="panel stack" method="post" action="{{ $product->exists ? route('products.update',$product) : route('products.store') }}" enctype="multipart/form-data">
        @csrf
        @if($product->exists) @method('PUT') @endif
        <div class="edit-fields stack"><h2>Details</h2>
        <div class="fields">
            <label>Product name<input name="productName" maxlength="120" value="{{ old('productName',$product->productName) }}" required></label>
            <label>Brand<input name="brand" maxlength="100" value="{{ old('brand',$product->brand) }}" required></label>
            <label>Size<input name="size" placeholder="205/55R16" value="{{ old('size',$product->size) }}" required></label>
            <label>Type<input name="type" placeholder="All-Season" value="{{ old('type',$product->type) }}" required></label>
            <label>Load index<input type="number" min="1" max="200" name="load_index" value="{{ old('load_index',$product->load_index) }}"></label>
            <label>Speed rating<input name="speed_rating" maxlength="4" value="{{ old('speed_rating',$product->speed_rating) }}"></label>
            <label>Unit price (₱)<input type="number" min="0.01" max="999999" step=".01" name="productPrice" value="{{ old('productPrice',$product->productPrice) }}" required></label>
            <label>Stock <span>· blank for untracked</span><input type="number" min="0" max="999999" name="stock" value="{{ old('stock',$product->stock) }}"></label>
        </div>
        <label>Description<textarea name="productDesc" maxlength="3000" rows="4" required>{{ old('productDesc',$product->productDesc) }}</textarea></label>
        </div>
        <div class="stack upload">
            <h2>Photo</h2>
            <div class="visual">
                <x-icon name="plus"/>
                <img data-preview @if($product->exists) src="{{ $product->imageUrl() }}" @else hidden @endif alt="Tire photo preview">
            </div>
        <label>Product image <span>· JPG, PNG or WebP, up to 4 MB</span><input type="file" name="productImage" accept="image/png,image/jpeg,image/webp" @required(!$product->exists)></label>
        <button class="btn">Save tire <x-icon name="check"/></button>
        </div>
    </form>
</div>
@endsection
