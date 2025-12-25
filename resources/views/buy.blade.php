@extends('main')
@section('content')

<section class="cart-section">
    <div class="container">
        <h2 class="cart-section__title">MUA NGAY</h2>

        <div class="cart-section__container">

            <!-- DANH SÁCH SẢN PHẨM -->
            <div class="cart-table">
                <div class="cart-table__header">
                    <div>Ảnh</div>
                    <div>Sản phẩm</div>
                    <div>Thành tiền</div>
                </div>

                @foreach ($cartProducts as $product)
                <div class="cart-table__item">
                    <img src="{{ asset($product->image) }}" class="cart-table__img">

                    <div class="cart-table__product-info">
                        <div class="cart-table__product-name">
                            {{ $product->name }}
                        </div>

                        <div class="cart-table__product-price">
                            @if($product->price_sale && $product->price_sale > 0)
                                <span class="product__price--old">
                                    {{ number_format($product->price_normal) }} đ
                                </span>
                                <span class="product__price--new">
                                    {{ number_format($product->cart_price) }} đ
                                </span>
                            @else
                                <span class="product__price--new">
                                    {{ number_format($product->cart_price) }} đ
                                </span>
                            @endif
                        </div>
                       
                        <div class="product-detail__quantity-input cart-qty">
              <i class="fa-solid fa-minus qty-minus"></i>
             <input  type="number" name="qty[{{ $product->id }}]" class="quantity-input" value="{{ $product->cart_qty }}" min="1" readonly >
                  <i class="fa-solid fa-plus qty-plus"></i>
                </div>
                    </div>

                    <div class="cart-table__total">
                        {{ number_format($product->cart_total) }} đ
                    </div>
                </div>
                @endforeach

                <div class="cart-table__footer">
                    <div class="cart-table__total-section">
                        <span class="cart-table__total-label">Tổng tiền:</span>
                        <span class="cart-table__total-price">
                            {{ number_format($total) }} đ
                        </span>
                    </div>
                </div>
            </div>

          
             <!-- Delivery Form -->
                <div class="delivery-form">
                  <form action="{{ route('order.buy.send') }}" method="POST">
                   @csrf  
                    <input type="hidden" name="product_id" value="{{ $cartProducts[0]->id }}">
                    <input type="hidden" name="qty" value="{{ $cartProducts[0]->cart_qty }}">
                    <h3 class="delivery-form__title">Thông Tin Giao Hàng</h3>
                        <div class="delivery-form__row">
                            <div class="delivery-form__group">
                                <input type="text" class="delivery-form__input" placeholder="Tên" name="name" required>
                            </div>
                            <div class="delivery-form__group">
                                <input type="tel" class="delivery-form__input" placeholder="Điện thoại" name="phone" required>
                            </div>
                        </div>
                        
                        <div class="delivery-form__group">
                            <input type="email" class="delivery-form__input" placeholder="Email" name="email" required>
                        </div>
                        
                        <div class="delivery-form__row">
                            <div class="delivery-form__group">
                                <select class="delivery-form__select" id="province" name="province" required>
                                    <option value="">Chọn Tỉnh/Thành phố</option>
                                </select>
                            </div>
                            <div class="delivery-form__group">
                                <select class="delivery-form__select" id="district" name="district" required disabled>
                                    <option value="">Chọn Quận/Huyện</option>
                                </select>
                            </div>
                        </div>
                        
                        <div class="delivery-form__row">
                            <div class="delivery-form__group">
                                <select class="delivery-form__select" id="ward" name="ward" required disabled>
                                    <option value="">Chọn Phường/Xã</option>
                                </select>
                            </div>
                            <div class="delivery-form__group">
                                <input type="text" class="delivery-form__input" name="address" placeholder="Địa chỉ" required>
                            </div>
                        </div>
                        
                        <div class="delivery-form__group">
                            <textarea class="delivery-form__textarea" name="note" placeholder="Ghi chú"></textarea>
                        </div>
                        
                        <button type="submit" class="delivery-form__submit">Gửi Đơn Hàng</button>
                         </form>
                </div>
        </div>
    </div>
</section>

@endsection
