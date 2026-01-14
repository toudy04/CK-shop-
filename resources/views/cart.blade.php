@extends('main')
@section('content')
     <!-- Cart Section -->
<section class="cart-section">     
 <div class="container">
            <h2 class="cart-section__title">Giỏ Hàng</h2>
       
     <div class="cart-section__container">
                <!-- Cart Table -->
                <div class="cart-table">
                    <div class="cart-table__header">
                        <div>Ảnh</div>
                        <div>Sản phẩm</div>
                        <div>Thành Tiền</div>
                        <div>Xóa</div>
                    </div>
                    
                    <!-- Cart Item 1 -->     
        <form action="{{ route('cart.update') }}" method="POST">
           @foreach ($cartProducts as $product)
              <div class="cart-table__item">
                <img src="{{ asset($product->image) }}" class="cart-table__img">
 
         <div class="cart-table__product-info">
                <div class="cart-table__product-name">  {{ $product->name }} </div>
            <div class="cart-table__product-price">
                @if($product->price_sale && $product->price_sale > 0)
                    <span class="product__price--old">
                        {{ number_format($product->price_normal) }} <span>đ</span>
                    </span>
                    <span class="product__price--new">
                        {{ number_format($product->cart_price) }} <span>đ</span>
                    </span>
                @else
                    <span class="product__price--new">
                        {{ number_format($product->cart_price) }} <span>đ</span>
                    </span>
                @endif
             </div>
            <div class="product-detail__quantity-input cart-qty">
           <i class="fa-solid fa-minus qty-minus"></i>
             <input  type="number" name="qty[{{ $product->id }}]" class="quantity-input" value="{{ $product->cart_qty }}" min="1" readonly >
                  <i class="fa-solid fa-plus qty-plus"></i>
                </div>
         </div>
        <div class="cart-table__total"> {{ number_format($product->cart_total) }} <span>đ</span> </div>
        <a href="{{ url('/cart/delete/'.$product->id) }}"  class="cart-table__remove">  <i class="fa-solid fa-xmark"></i></a>
     </div>
     @endforeach
   
      <div class="cart-table__footer">
         <button type="submit" class="cart-table__continue-btn">Cập Nhật Giỏ Hàng</button>
      <div class="cart-table__total-section">
        <span class="cart-table__total-label">Tổng Tiền:</span>
        <span class="cart-table__total-price"> {{ number_format($total) }} <span>đ</span></span>
              </div>
           </div>   
              @csrf
      </form>         
         </div>
        
                <!-- Delivery Form -->
                <div class="delivery-form">
                  <form action="/cart/send" method="POST">
                   @csrf  
                   <div class="delivery-form__title">
                    <h3>Thông Tin Giao Hàng</h3>  
                    
                   </div>

       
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