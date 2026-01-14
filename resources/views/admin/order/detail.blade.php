@extends('admin.main')
@section('content')
<div class="admin-content__order-detail">

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <table class="order-table">
        <thead class="order-table__head">
            <tr>
                <th>ID</th>
                <th>Ảnh</th>
                <th>Tên</th>
                <th>Giá</th>
                <th>Số lượng</th>
                <th>Thành tiền</th>
                <th>Tùy biến</th>
            </tr>
        </thead>
        @php $total = 0; @endphp   
        @foreach ($products as $product)
           @php
        $quantity = $order_detail[$product->id];
        $price =  $product->price_sale *  $quantity;
        $total += $price;
        @endphp

            
            <tbody class="order-table__body">
                <tr class="order-table__row">
                    <td class="order-table__cell">{{ $product->id }}</td>
                    <td class="order-table__cell">
                        <img class="order-table__img" src="{{ asset($product->image) }}" alt="">
                    </td>
                    <td class="order-table__cell">{{ $product->name }}</td>
                    <td class="order-table__cell">{{ number_format($product->price_sale) }}</td>
                    <td class="order-table__cell">{{ $order_detail[$product->id] }}</td>
                    <td class="order-table__cell">{{ number_format($price) }}</td>
                    <td class="order-table__cell order-table__action">
                        <form action="{{ route('admin.order.detail.delete', [$order->id, $product->id]) }}" method="POST" onsubmit="return confirm('Bạn có chắc muốn xóa sản phẩm này khỏi đơn hàng?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="order-table__link order-table__link--delete">Xóa</button>
                        </form>
                    </td>
                </tr>
            </tbody>
        @endforeach

        <tfoot class="order-table__footer">
            <tr>
                <td colspan="5" class="order-table__cell order-table__total-label">Tổng cộng</td>
                <td class="order-table__cell order-table__total-price">{{ number_format($total) }}</td>
                <td></td>
            </tr>
        </tfoot>
    </table>

</div>
@endsection
