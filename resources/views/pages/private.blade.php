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
                <img src="{{asset('frontend/asset/images/CK_SP25_TOP_BANNER_CK_ACC.webp')}}" alt=""> 
        </div>
       </section>
    

      <!--product-popular-->
       @include('parts.product_main')
      <!--footer-->
      @include('parts.footer')
 
</body>
</html>