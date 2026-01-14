@extends('account.main')

@section('content')

<div class="content-header">
    <h1>CHI TIẾT ĐƠN HÀNG #DH{{ $order->id }}</h1>
</div>

<div class="order-detail">


    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <table class="order-table">
        <thead class="order-table__head">
            <tr>
                <th>Ảnh</th>
                <th>Tên</th>
                <th>Giá</th>
                <th>Số lượng</th>
                <th>Thành tiền</th>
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
                    <td class="order-table__cell">
                        <img class="order-table__img" style="width:70px" src="{{ asset($product->image) }}" alt="">
                    </td>
                    <td class="order-table__cell">{{ $product->name }}</td>
                    <td class="order-table__cell">{{ number_format($product->price_sale) }}</td>
                    <td class="order-table__cell">{{ $order_detail[$product->id] }}</td>
                    <td class="order-table__cell">{{ number_format($price) }}</td>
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

    <hr>

    <div class="order-actions">
        <a href="{{ route('orders') }}" class="btn-back">
            ← Quay lại danh sách đơn hàng
        </a>
    </div>

</div>

@endsection
