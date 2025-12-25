@extends('admin.main')

@section('content')

<div class="admin-content__order-list">
    <table class="order-table">
        <thead class="order-table__head">
            <tr>
                <th>ID</th>
                <th>Tên</th>
                <th>Phone</th>
                <th>Email</th>
                <th>Địa chỉ</th>
                <th>Ghi chú</th>
                <th>Chi tiết</th>
                <th>Ngày</th>
                <th>Trạng thái</th>
                <th>Tùy biến</th>
            </tr>
        </thead>

        <tbody class="order-table__body">
        @foreach ($orders as $order)
            <tr class="order-table__row">
                <td>{{ $order->id }}</td>
                <td>{{ $order->name }}</td>
                <td>{{ $order->phone }}</td>
                <td>{{ $order->email }}</td>
                <td>{{ $order->address }}</td>
                <td>{{ $order->note }}</td>

                <td>
                    <a href="{{ route('admin.order.detail', $order->id) }}"
                       class="order-table__link order-table__link--detail">Xem</a>
                </td>
                <td>{{$order->created_at}}</td>
                <td>
                    @if ($order->status == 0)
                        <span class="order-table__status order-table__status--pending">Chờ xác nhận</span>
                    @else
                        <span class="order-table__status order-table__status--confirm">Đã xác nhận</span>
                    @endif
                </td>
                <td>
                    <form action="{{ route('admin.order.delete', $order->id) }}" method="POST"
                          onsubmit="return confirm('Bạn có chắc muốn xóa đơn hàng này?')">
                        @csrf
                        @method('DELETE')

                        <button type="submit"
                                class="order-table__link order-table__link--delete">Xóa</button>
                    </form>
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>
</div>

@endsection
