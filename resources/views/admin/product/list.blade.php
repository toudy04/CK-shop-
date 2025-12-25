@extends('admin.main')
@section('content')
            <div class="admin-content__list">
            <table class="product-table">
                <thead class="product-table__head">
                    <tr>
                        <th>ID</th>
                        <th>Ảnh</th>
                        <th>Tên sản phẩm</th>
                        <th>Giá bán</th>
                        <th>Giá giảm</th>
                        <th>Ngày đăng</th>
                        <th>Tùy chỉnh</th>
                    </tr>
                </thead>

                <tbody class="product-table__body">
                 @foreach ($products as $product)
                      <tr class="product-table__row">
                        <td class="product-table__cell">{{$product -> id}}</td>
                        <td class="product-table__cell"><img class="product-table__img" src="{{asset($product->image)}}" alt=""></td>
                        <td class="product-table__cell">{{$product -> name}}</td>
                        <td class="product-table__cell">{{$product -> price_normal}}</td>
                        <td class="product-table__cell">{{$product -> price_sale}}</td>
                        <td class="product-table__cell">{{$product -> created_at}}</td>
                        <td class="product-table__cell product-table__action">

                            <a href="/admin/product/edit/{{$product -> id}}" class="product-table__link product-table__link--edit">Sửa</a>
                            <span>|</span>
                            <a onclick="removeRow({{ $product->id }}, '/admin/product/delete/{{ $product->id }}')" href="#" class="product-table__link product-table__link--delete">Xóa</a>
                        </td>
                      </tr>
                 @endforeach
                </tbody>
                
            </table>
        </div>

 <script src="{{asset('backend/asset/js/product_ajax.js')}}"> </script>
@endsection
