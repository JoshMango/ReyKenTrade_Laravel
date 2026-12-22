<?php

namespace App\Services;

use App\Models\Product;
use App\Models\User;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class Basket
{
    public function count(): int
    {
        return auth()->check() ? auth()->user()->cartItems()->sum('quantity') : array_sum(session('basket', []));
    }

    public function lines(bool $lock = false): Collection
    {
        if (auth()->check()) {
            $query = auth()->user()->cartItems()->orderBy('product_id');
            $quantities = ($lock ? $query->lockForUpdate() : $query)->pluck('quantity', 'product_id');
        } else {
            $quantities = collect(session('basket', []));
        }
        $products = Product::whereKey($quantities->keys()->all())->orderBy('product_id');

        return ($lock ? $products->lockForUpdate() : $products)->get()->map(function ($product) use ($quantities) {
            $qty = $quantities[$product->getKey()];

            return (object) [
                'product' => $product, 'quantity' => $qty,
                'cents' => (int) round($product->productPrice * 100) * $qty,
                'valid' => $qty > 0 && $qty <= $product->limitPerOrder(),
            ];
        });
    }

    public function change(Product $product, int $quantity, bool $add = false): void
    {
        abort_if(auth()->user()?->isSeller(), 403);
        $id = $product->getKey();
        DB::transaction(function () use ($product, $quantity, $add, $id) {
            $user = auth()->user();
            $basket = session('basket', []);
            if ($user) {
                User::whereKey($user->getKey())->lockForUpdate()->firstOrFail();
                $line = $user->cartItems()->where('product_id', $id)->first();
                $current = $line?->quantity ?? 0;
            } else {
                $current = $basket[$id] ?? 0;
            }
            $qty = $quantity + ($add ? $current : 0);
            if ($qty > $product->limitPerOrder()) {
                throw ValidationException::withMessages(['quantity' => "You can order up to {$product->limitPerOrder()} of this tire, including any already in your cart."]);
            }
            if ($user) {
                if ($qty) {
                    $user->cartItems()->updateOrCreate(['product_id' => $id], ['quantity' => $qty]);
                } else {
                    $line?->delete();
                }
            } else {
                if ($qty) {
                    $basket[$id] = $qty;
                } else {
                    unset($basket[$id]);
                }
                session(['basket' => $basket]);
            }
        });
    }

    public function merge(): void
    {
        $guest = session('basket', []);
        foreach (Product::whereKey(array_keys($guest))->get() as $product) {
            try {
                $this->change($product, $guest[$product->getKey()], true);
            } catch (ValidationException $e) {
                session()->flash('notice', 'Some tires exceeded availability and could not be added. Please review your cart.');
            }
        }
        session()->forget('basket');
    }
}
