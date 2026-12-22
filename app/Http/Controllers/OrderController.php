<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\User;
use App\Services\Basket;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class OrderController extends Controller
{
    private const TRANSITIONS = [
        'Undelivered' => ['Confirmed', 'Rejected'],
        'Confirmed' => ['Shipped', 'Rejected'],
        'Shipped' => ['Delivered'],
        'Delivered' => [],
        'Rejected' => [],
    ];

    private function gcash(): bool
    {
        return filled(config('shop.gcash_number')) && filled(config('shop.gcash_name'));
    }

    private function reviewKey(Collection $lines): string
    {
        $summary = $lines->map(fn ($line) => [
            $line->product->getKey(), $line->product->productName, $line->product->size,
            $line->quantity, $line->cents,
        ])->values()->all();

        return hash('sha256', json_encode($summary, JSON_THROW_ON_ERROR));
    }

    public function showCheckout(Basket $basket)
    {
        $lines = $basket->lines();
        if ($lines->isEmpty() || $lines->contains('valid', false)) {
            return to_route('cart.index')->withErrors(['cart' => 'Review the items in your cart before checking out.']);
        }
        $review = $this->reviewKey($lines);
        session(['reviewed' => $review]);

        return view('checkout', ['lines' => $lines, 'review' => $review, 'gcash' => $this->gcash()]);
    }

    public function processOrder(Request $request, Basket $basket)
    {
        $request->validate([
            'recipient' => 'required|string|max:150',
            'payment_method' => ['required', Rule::in($this->gcash() ? ['Cash on Delivery', 'GCash'] : ['Cash on Delivery'])],
            'shipping_address' => 'required|string|min:10|max:500',
            'phonenumber' => ['required', 'string', 'regex:/^(09|\+639)\d{9}$/'],
            'reference' => 'exclude_unless:payment_method,GCash|required|digits_between:8,20|unique:orderdata,refNumber',
        ], ['phonenumber.regex' => 'Enter a Philippine mobile number starting with 09 or +639.']);

        $order = DB::transaction(function () use ($request, $basket) {
            $user = User::whereKey($request->user()->getKey())->lockForUpdate()->firstOrFail();
            $lines = $basket->lines(true);
            if ($lines->isEmpty() || $lines->contains('valid', false) || $request->review !== session('reviewed') || $request->review !== $this->reviewKey($lines)) {
                return null;
            }
            if ($lines->sum('cents') > 9999999999) {
                throw ValidationException::withMessages(['cart' => 'Please split this order into smaller purchases.']);
            }
            $order = $user->orders()->create([
                'recipient' => $request->recipient,
                'total_amount' => $lines->sum('cents') / 100,
                'payment_mode' => $request->payment_method,
                'refNumber' => $request->payment_method === 'GCash' ? $request->reference : null,
                'shipping_address' => $request->shipping_address,
                'customer_number' => $request->phonenumber,
                'order_date' => now(),
                'order_status' => 'Undelivered',
            ]);
            foreach ($lines as $line) {
                $product = $line->product;
                $order->items()->create([
                    'product_id' => $product->getKey(), 'product_name' => $product->productName,
                    'size' => $product->size, 'quantity' => $line->quantity,
                    'unit_price' => $product->productPrice, 'total_price' => $line->cents / 100,
                ]);
                if ($product->stock !== null) {
                    $product->decrement('stock', $line->quantity);
                }
            }
            $user->cartItems()->delete();

            return $order;
        }, 3);

        if (! $order) {
            return to_route('cart.index')->withErrors(['cart' => 'Your cart, pricing or availability changed. Review your cart and try again.']);
        }
        session()->forget('reviewed');

        return to_route('order.confirmation', $order)->with('placed', true);
    }

    public function confirmation($id)
    {
        $order = auth()->user()->orders()->with('items.product')->findOrFail($id);

        return view('order_confirmation', compact('order'));
    }

    public function myOrders()
    {
        $orders = auth()->user()->orders()->with('items.product')->latest('order_id')->paginate(8);

        return view('customer_orders', compact('orders'));
    }

    public function sellerOrders(Request $request)
    {
        $statuses = array_keys(self::TRANSITIONS);
        $request->validate(['status' => ['nullable', Rule::in($statuses)], 'search' => 'nullable|string|max:100']);
        $orders = Order::with(['user', 'items.product'])
            ->when($request->filled('status'), fn ($q) => $q->where('order_status', $request->status))
            ->when($request->filled('search'), fn ($q) => $q->where(fn ($q) => $q->where('order_id', (int) $request->search)->orWhereHas('user', fn ($u) => $u->where('fullname', 'like', '%'.$request->search.'%'))))
            ->latest('order_id')->paginate(10)->withQueryString();

        return view('seller_orders', ['orders' => $orders, 'transitions' => self::TRANSITIONS]);
    }

    public function updateStatus(Request $request, Order $order)
    {
        DB::transaction(function () use ($request, $order) {
            $order = Order::lockForUpdate()->findOrFail($order->getKey());
            $request->validate(['order_status' => ['required', Rule::in(self::TRANSITIONS[$order->order_status] ?? [])]]);
            if ($request->order_status === 'Rejected') {
                foreach ($order->items as $item) {
                    $item->product()->whereNotNull('stock')->increment('stock', $item->quantity);
                }
            }
            $order->update(['order_status' => $request->order_status]);
        }, 3);

        return back()->with('success', 'Order status updated.');
    }
}
