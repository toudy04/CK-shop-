<!DOCTYPE html>
<html lang="en">
<head>
   @include('parts.head')
</head>
<body>
     <!--header-->
             @include('parts.header')
       <!--slider-->
       <section class="slider">
        <div class="slider-items">
               <div class="slider-item">
                <img src="{{asset('frontend/asset/images/banner1.1.webp')}}" alt="">
               </div>
               <div class="slider-item">
                <img src="{{asset('frontend/asset/images/banner2.webp')}}" alt="">
               </div>
               <div class="slider-item">
                <img src="{{asset('frontend/asset/images/banner3.webp')}}" alt="">
               </div>
        </div>
        <div class="slider-arrow">
            <i class="fa-solid fa-arrow-left"></i>
            <i class="fa-solid fa-arrow-right"></i>
        </div>
       </section>
       <section class="category">
            <div class="header-container">
                <div class="logo">Calvin Klein Shop</div>
                <span>|</span>
                <div class="header-info">Gọi Cẩm - Năng Động - Cá Tính</div>
                <span>|</span>
                <div class="header-right">Phong cách cá tính trẻ trung và riêng biệt</div>
            </div>
        <main class="main-container">
            <div class="categories-grid">
                <!-- Accessories Category -->
                <div class="category-card">
                    <div class="image-container">
                        <img src="{{asset('frontend/asset/images/CK_FA25_CKJ_MINI_BANNER_ACC.webp')}}" alt="Phụ Kiện">
                    </div>
                    <div class="category-info">
                        <h2 class="category-title">PHỤ KIỆN</h2>
                        <a href="#" class="category-link">Xem Ngay</a>
                    </div>
                </div>
                <!-- Men Category -->
                <div class="category-card">
                    <div class="image-container">
                        <img src="{{asset('frontend/asset/images/CK_FA25_CKJ_MINI_BANNER_MEN.webp')}}" alt="Nam">
                    </div>
                    <div class="category-info">
                        <h2 class="category-title">NAM</h2>
                        <a href="#" class="category-link">Xem Ngay</a>
                    </div>
                </div>

                <!-- Women Category -->
                <div class="category-card">
                    <div class="image-container">
                        <img src="{{asset('frontend/asset/images/CK_FA25_CKJ_MINI_BANNER_WOMEN.webp')}}" alt="Nữ">
                    </div>
                    <div class="category-info">
                        <h2 class="category-title">NỮ</h2>
                        <a href="#" class="category-link">Xem Ngay</a>
                    </div>
                </div>
            </div>
        </main>
    </section>
     <!--product-->
        <section class="product-main">
        <div class="container">
         <p class="product__title">Sản Phẩm Mới</p>
            <div class="product__row-grid">
                @foreach ($products as $product)
           <div class="product__item">
                <a href="/product/{{$product -> id}}"><img src="{{asset($product -> image)}}" alt="" class="product__img"></a>
                <p><a href="/product/{{$product -> id}}" class="product__name">{{($product -> name)}}</a></p>
                <h2 class="product__tag">{{($product -> tag)}}</h2>
                <div class="product__price">
                   <span class="product__price--old">{{number_format($product -> price_normal)}} <span>đ</span> </span>
                    <span class="product__price--new">{{number_format($product -> price_sale)}} <span>đ</span> </span>
                    </div>
                    
                </div>
       @endforeach     
                
            </div>   
        </div>
      </section> 
      <!--product-popular-->
       @include('parts.product_main')
      <!--footer-->
      @include('parts.footer')
 
</body>
</html>