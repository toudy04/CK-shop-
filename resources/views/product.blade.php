@extends('main')

@section('content')
<section class="product-detail">
    <div class="container">

        {{-- breadcrumb --}}
        <div class="product-detail__hit">
            <p class="product-detail__title product-detail__title--category">Sản Phẩm</p>
            <i class="product-detail__icon fa-solid fa-arrow-right"></i>
            <p class="product-detail__title product-detail__title--name">
                {{ $product->name }}
            </p>
        </div>

        <div class="product-detail__grid">

            {{-- LEFT --}}
            <div class="product-detail__left">
                <img class="main-image" src="{{ asset($product->image) }}" alt="">

                <div class="product-detail__items">
                    @php
                        $product_images = explode(',', $product->images);
                    @endphp
                    @foreach ($product_images as $index => $img)
                        <img src="{{ asset($img) }}" class="{{ $index === 0 ? 'active' : '' }}">
                    @endforeach
                </div>
            </div>

            {{-- RIGHT --}}
            <div class="product-detail__right">

                <h2 class="product-detail__tag">{{ $product->tag }}</h2>
                <div class="product-detail__name">{{ $product->name }}</div>
                <div class="product-detail__sku">SKU: {{ $product->sku }}</div>

                <div class="product-detail__price-wrapper">
                    <span class="product__price--old">
                        {{ number_format($product->price_normal) }} đ
                    </span>
                    <span class="product__price--new">
                        {{ number_format($product->price_sale) }} đ
                    </span>
                </div>

                <div class="product-detail__note">
                    <span>Lưu ý:</span> {{ $product->note }}
                </div>

                <div class="product-detail__description">
                    <span>Mô tả sản phẩm</span>
                    {!! $product->description !!}
                </div>

                {{-- FORM DUY NHẤT --}}
                <form action="{{ route('product.action') }}" method="POST" class="product-form">
                    @csrf

                    <input type="hidden" name="product_id" value="{{ $product->id }}">

                    {{-- QUANTITY --}}
                    <div class="product-detail__quantity">
                        <h2 class="product-detail__quantity-title">Số lượng</h2>

                        <div class="product-detail__quantity-input">
                            <i class="fa-solid fa-minus qty-minus"></i>
                            <input
                                class="quantity-input"
                                name="qty"
                                type="number"
                                value="1"
                                min="1"
                                readonly
                            >
                            <i class="fa-solid fa-plus qty-plus"></i>
                        </div>
                    </div>

                    {{-- ACTIONS --}}
                    <div class="product-detail__actions">
                        <button
                            type="submit"
                            name="action"
                            value="buy"
                            class="product-detail__buy-btn">
                            MUA NGAY
                        </button>

                        <button
                            type="submit"
                            name="action"
                            value="cart"
                            class="product-detail__addcart-btn">
                            THÊM VÀO GIỎ
                        </button>
                    </div>
                </form>

            </div>
        </div>

        {{-- CONTENT --}}
        <div class="product-detail__content">
            <span>Chi tiết sản phẩm</span>
            <ul>{!! $product->content !!}</ul>
        </div>

    </div>
</section>
@endsection
