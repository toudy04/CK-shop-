@include('parts.head')
@include('parts.header')

<section class="order-success">
    <div class="container">
        <div class="order-success__header">
            <h2 class="order-success__title">
                Xác nhận thành công
            </h2>
        </div>

        <div class="order-success__content">
            <div class="order-success__message">
                <h1 class="order-success__heading">
                     Đơn hàng đã được xác nhận
                </h1>

                <p class="order-success__text">
                    Cảm ơn bạn đã mua hàng tại CK-Shop.  
                    Đơn hàng của bạn sẽ được giao trong thời gian sớm nhất.
                </p>

                <p class="order-success__delivery">
                    Trạng thái: Đang xử lý
                </p>
            </div>

            <a href="{{ url('/') }}" class="order-confirm__button">
                Quay về trang chủ
            </a>
        </div>
    </div>
</section>

@include('parts.footer')
