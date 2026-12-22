<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $request->validate([
            'search' => 'nullable|string|max:100',
            'brand' => 'nullable|string|max:100',
            'size' => 'nullable|string|max:40',
            'type' => 'nullable|string|max:80',
            'min_price' => 'nullable|numeric|min:0',
            'max_price' => 'nullable|numeric|min:0',
            'sort' => 'nullable|in:featured,low,high,new',
        ]);

        $query = Product::listed()->search($request->input('search'));
        foreach (['brand', 'size', 'type'] as $key) {
            if ($request->filled($key)) {
                $query->where($key, $request->input($key));
            }
        }
        if ($request->filled('min_price')) {
            $query->where('productPrice', '>=', $request->min_price);
        }
        if ($request->filled('max_price')) {
            $query->where('productPrice', '<=', $request->max_price);
        }
        match ($request->sort) {
            'low' => $query->orderBy('productPrice'),
            'high' => $query->orderByDesc('productPrice'),
            'new' => $query->orderByDesc('product_id'),
            default => $query->orderByDesc('bestseller'),
        };
        $products = $query->orderBy('product_id')->paginate(12)->withQueryString();
        $filters = [];
        foreach (['brand', 'size', 'type'] as $key) {
            $filters[$key] = Product::listed()->whereNotNull($key)->distinct()->orderBy($key)->pluck($key);
        }

        return view('product_listing', compact('products', 'filters'));
    }

    public function show(Product $product)
    {
        abort_unless($product->published, 404);
        $related = Product::available()->whereKeyNot($product->getKey())
            ->where('size', $product->size)->limit(4)->get();

        return view('product_info', compact('product', 'related'));
    }

    public function saved()
    {
        $products = Product::listed()->whereKey(session('saved', []))->get();
        session(['saved' => $products->modelKeys()]);

        return view('saved', compact('products'));
    }

    public function toggle(Product $product)
    {
        abort_unless($product->published, 404);
        $ids = collect(session('saved', []));
        $remove = $ids->contains($product->getKey());
        session(['saved' => ($remove ? $ids->diff([$product->getKey()]) : $ids->push($product->getKey()))->values()->all()]);

        return back()->with('success', $remove ? 'Removed from saved tires.' : 'Tire saved for this session.');
    }
}
