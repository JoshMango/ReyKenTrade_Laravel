@props(['title','message','href'=>route('products.index'),'label'=>'Shop tires'])
<div class="panel empty">
    <x-icon name="wheel"/>
    <h2>{{ $title }}</h2>
    <p>{{ $message }}</p>
    <a class="btn" href="{{ $href }}">{{ $label }} <x-icon name="arrow"/></a>
</div>
