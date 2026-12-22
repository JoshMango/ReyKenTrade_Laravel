<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Services\Basket;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function __construct(private Basket $basket) {}

    public function index()
    {
        abort_if(auth()->user()?->isSeller(), 403);

        return view('shopping_cart', ['lines' => $this->basket->lines()]);
    }

    public function store(Request $request)
    {
        $request->validate(['product_id' => 'required|integer', 'quantity' => 'required|integer|between:1,99']);
        $this->basket->change(Product::listed()->findOrFail($request->product_id), $request->integer('quantity'), true);

        return back()->with('success', 'Added to your cart.')->with('showCart', true);
    }

    public function update(Request $request, Product $product)
    {
        $request->validate(['quantity' => 'required|integer|between:1,99']);
        $this->basket->change($product, $request->integer('quantity'));

        return back()->with('success', 'Cart updated.');
    }

    public function destroy(Product $product)
    {
        $this->basket->change($product, 0);

        return back()->with('success', 'Tire removed.');
    }
}
