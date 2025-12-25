<h1>HI! {{ $order->name }}</h1>
<h2>Xác nhận đơn hàng CK-Shop</h2>

<a href="{{ url('/order/confirm?token=' . $order->token) }}">
    Xác nhận đơn hàng
</a>
