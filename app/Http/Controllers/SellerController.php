<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class SellerController extends Controller
{
    public function landing(Request $request)
    {
        $request->validate(['search' => 'nullable|string|max:100', 'filter' => 'nullable|in:live,archived,low']);
        $query = Product::search($request->input('search'));
        match ($request->filter) {
            'archived' => $query->where('published', false),
            'low' => $query->listed()->where('stock', '<=', 4),
            'live' => $query->listed(),
            default => null,
        };
        $products = $query->orderByDesc('product_id')->paginate(12)->withQueryString();

        return view('seller_landingpage', compact('products'));
    }

    public function create()
    {
        return view('editor', ['product' => new Product]);
    }

    public function edit(Product $product)
    {
        return view('editor', compact('product'));
    }

    public function store(Request $request)
    {
        return $this->update($request, new Product);
    }

    public function update(Request $request, Product $product)
    {
        $data = $request->validate([
            'productName' => ['required', 'string', 'max:120', Rule::unique('productdata', 'productName')->ignore($product)],
            'productPrice' => 'required|numeric|decimal:0,2|min:0.01|max:999999',
            'brand' => 'required|string|max:100',
            'size' => ['required', 'regex:/^\d{3}\/\d{2}R\d{2}$/i'],
            'type' => 'required|string|max:80',
            'stock' => 'nullable|integer|between:0,999999',
            'load_index' => 'nullable|integer|between:1,200',
            'speed_rating' => 'nullable|string|max:4',
            'productDesc' => 'required|string|max:3000',
            'productImage' => [$product->exists ? 'nullable' : 'required', 'image', 'mimes:png,jpg,jpeg,webp', 'max:4096'],
        ]);
        if ($request->hasFile('productImage')) {
            $path = $request->file('productImage')->store('uploads', 'public');
            if (! $path) {
                return back()->withInput()->withErrors(['productImage' => 'Could not store the image. Try again.']);
            }
            $data['productImage'] = basename($path);
        } else {
            unset($data['productImage']);
        }
        $data['size'] = strtoupper($data['size']);
        $product->fill($data)->save();

        return to_route('seller.landing')->with('success', 'Tire saved.');
    }

    public function visibility(Product $product)
    {
        $product->update(['published' => ! $product->published]);

        return back()->with('success', $product->published ? 'Tire published.' : 'Tire archived. Existing orders are preserved.');
    }

    public function markBestseller(Product $product)
    {
        $product->update(['bestseller' => ! $product->bestseller]);

        return back()->with('success', 'Bestseller selection updated.');
    }
}
