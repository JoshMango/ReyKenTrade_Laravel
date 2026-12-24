@props(['order','sellerView'=>false,'transitions'=>[]])
<article class="panel stack receipt">
    <div class="spread">
        <div><h3>Order #{{ $order->order_id }}</h3><p>{{ $order->order_date->timezone('Asia/Manila')->format('M j, Y · g:i A') }} PHT</p></div>
        <span class="tag hot">{{ $order->order_status==='Undelivered' ? 'Pending' : $order->order_status }}</span>
    </div>
    @if($order->order_status !== 'Rejected')
        @php
            $steps = ['Undelivered'=>'Pending','Confirmed'=>'Confirmed','Shipped'=>'Shipped','Delivered'=>'Delivered'];
            $current = array_search($order->order_status, array_keys($steps), true);
        @endphp
        <ol class="progress" aria-label="Order progress">
            @foreach($steps as $status=>$step)
                <li @class(['done'=>$current !== false && $loop->index <= $current]) @if($status===$order->order_status) aria-current="step" @endif>{{ $step }}</li>
            @endforeach
        </ol>
    @endif
    @if($sellerView)
        <div><strong>{{ $order->user->fullname }}</strong> · {{ $order->user->email }}</div>
    @endif
    @foreach($order->items as $item)
        <div class="receipt-line">
            <img class="thumb" loading="lazy" src="{{ $item->product->imageUrl() }}" alt="">
            <div><strong>{{ $item->product_name ?? $item->product->productName }}</strong><p>{{ $item->size ?? $item->product->size }} · {{ $item->quantity }} × ₱{{ number_format($item->unit_price,2) }}</p></div>
            <strong>₱{{ number_format($item->total_price,2) }}</strong>
        </div>
    @endforeach
    <div class="spread total"><span>Total</span> ₱{{ number_format($order->total_amount,2) }}</div>
    <p>{{ $order->payment_mode }} @if($order->refNumber) · Reference {{ $order->refNumber }} @endif</p>
    <p><x-icon name="truck"/> @if($order->recipient){{ $order->recipient }} · @endif{{ $order->shipping_address }} · {{ $order->customer_number }}</p>
    @if($sellerView && ($transitions[$order->order_status] ?? []))
        <form class="row" method="post" action="{{ route('orders.updateStatus',$order) }}" data-confirm="Apply this status to order #{{ $order->order_id }}?">
            @csrf @method('PUT')
            <select name="order_status" aria-label="New order status" required>
                <option value="">Choose new status</option>
                @foreach($transitions[$order->order_status] as $next)<option>{{ $next }}</option>@endforeach
            </select>
            <button class="btn">Update status</button>
        </form>
    @elseif(!$sellerView && request()->routeIs('orders.my'))
        <a class="link" href="{{ route('order.confirmation',$order) }}">View receipt <x-icon name="arrow"/></a>
    @endif
</article>
