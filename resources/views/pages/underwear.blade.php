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
                <img src="{{asset('frontend/asset/images/banner3.webp')}}" alt=""> 
        </div>
       </section>
     <section class="category">
            <div class="header-container">
                <div class="logo">Calvin Klein Underwear</div>
                <span>|</span>
                <div class="header-info">Gọi Cẩm - Năng Động - Cá Tính</div>
                <span>|</span>
                <div class="header-right">Những Items nội y nóng bỏng</div>
            </div>
        <main class="main-container">
            <div class="categories-grid">
                <div class="category-card">
                    <div class="image-container">
                        <img src="{{asset('frontend/asset/images/CKU_MINI_BANNER.webp')}}" alt="Phụ Kiện">
                    </div>
                    <div class="category-info">
                        <h2 class="category-title">PHỤ KIỆN</h2>
                        <a href="#" class="category-link">Xem Ngay</a>
                    </div>
                </div>
                <div class="category-card">
                    <div class="image-container">
                        <img src="{{asset('frontend/asset/images/CKU_MINI_BANNER_MEN.webp')}}" alt="Nam">
                    </div>
                    <div class="category-info">
                        <h2 class="category-title">NAM</h2>
                        <a href="#" class="category-link">Xem Ngay</a>
                    </div>
                </div>
                <div class="category-card">
                    <div class="image-container">
                        <img src="{{asset('frontend/asset/images/CKU_MINI_BANNER_WOMEN.webp')}}" alt="Nữ">
                    </div>
                    <div class="category-info">
                        <h2 class="category-title">NỮ</h2>
                        <a href="#" class="category-link">Xem Ngay</a>
                    </div>
                </div>
            </div>
        </main>
    </section>

      <!--product-popular-->
       @include('parts.product_main')
      <!--footer-->
      @include('parts.footer')
 
</body>
</html>