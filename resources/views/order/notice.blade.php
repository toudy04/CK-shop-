@include('parts.head')
@include('parts.header')

<section class="order-comfirm">
    <div style="padding: 100px" class="container">
        <div class="order-confirm__content">
            <div class="order-confirm__message">
                <h1 class="order-confirm__heading">
                     Vui lòng kiểm tra email
                </h1>

                <p class="order-confirm__text">
                    Chúng tôi đã gửi link xác nhận đơn hàng tới
                    <span class="order-confirm__email">
                        {{ $order->email ?? 'email của bạn' }}
                    </span>.
                    <br>
                    Vui lòng bấm vào link trong email để xác nhận đơn hàng.
                </p>
            </div>

            <a href="{{ url('/') }}" class="order-confirm__button">
                Tiếp tục mua hàng
            </a>
        </div>
    </div>
</section>

@include('parts.footer')
