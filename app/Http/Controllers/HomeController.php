<?php

namespace App\Http\Controllers;

use App\Models\Product;

class HomeController extends Controller
{
    public function index()
    {
        $featured = Product::available()->orderByDesc('bestseller')->orderBy('product_id')->limit(4)->get();
        $sizes = Product::available()->whereNotNull('size')->distinct()->orderBy('size')->pluck('size');
        $types = Product::available()->whereNotNull('type')->selectRaw('type, count(*) AS total')
            ->groupBy('type')->orderByDesc('total')->orderBy('type')->limit(4)->get();

        return view('home', compact('featured', 'sizes', 'types'));
    }
}
