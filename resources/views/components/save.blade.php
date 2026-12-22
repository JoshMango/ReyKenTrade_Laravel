@props(['product'])
@php($saved = in_array($product->getKey(),session('saved',[])))
<form method="post" action="{{ route('saved.toggle',$product) }}" class="save">
    @csrf
    <button type="submit" aria-pressed="{{ $saved ? 'true' : 'false' }}" aria-label="{{ $saved ? 'Unsave' : 'Save' }} {{ $product->productName }}"><x-icon name="heart"/></button>
</form>
