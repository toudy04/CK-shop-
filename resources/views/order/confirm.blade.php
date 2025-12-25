@include('parts.head')
@include('parts.header')

<section class="order-confirm">
    <div class="container">
        <div class="order-confirm__header">
            <h2 class="order-confirm__title">
                Xác nhận đơn hàng:
                <span class="order-confirm__order-number">
                    {{ $order->name }} #{{ $order->id }}
                </span>
            </h2>
        </div>

        <div class="order-confirm__content">
            <div class="order-confirm__message">
                <h1 class="order-confirm__heading">
                    Xác nhận đơn hàng
                </h1>

                <p class="order-confirm__text">
                    Đơn hàng của bạn sẽ được xử lý sau khi xác nhận.  
                    Vui lòng nhấn nút bên dưới để hoàn tất xác nhận.
                </p>
            </div>

            <form action="{{ route('order.success') }}" method="POST">
                @csrf
                <input type="hidden" name="token" value="{{ $order->token }}">

                <button type="submit" class="order-confirm__button">
                    Xác nhận đơn hàng
                </button>
            </form>
        </div>
    </div>
</section>

@include('parts.footer')
