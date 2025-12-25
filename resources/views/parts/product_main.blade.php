 <section class="product__popular">
        <div class="container">
                   <p class="product__title">Sản Phẩm Nổi Bật</p>
    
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