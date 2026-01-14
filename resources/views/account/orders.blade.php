@extends('account.main')
@section('content')
  
     <div class="content-header"> 
        <h1>ĐƠN HÀNG CỦA BẠN</h1> </div>
     <table class="orders-table"> 
        <thead> 
        <tr> 
            <th>Mã đơn hàng</th> 
            <th>Ngày đặt</th> 
            <th>Ghi chú</th> 
            <th>Trạng thái</th> 
            <th>Thao tác</th> 
        </tr> 
    </thead>

   @forelse($orders as $order)
    <tr>
    <td>#DH{{ $order->id }}</td>
    <td>{{ $order->created_at->format('d/m/Y') }}</td>
   <td>{{ $order->note }}</td>


    <td>
        @if($order->status == 0)
            <span class="order-status status-processing">Đang xử lý</span>
        @elseif($order->status == 1)
            <span class="order-status status-completed">Hoàn thành</span>
        @else
            <span class="order-status status-cancel">Đã hủy</span>
        @endif
    </td>

    <td>
        <a href="{{ route('orders.show', $order->id) }}" class="btn-view">
            Xem chi tiết
        </a>
    </td>
  </tr>
    @empty
     <tr>
    <td colspan="5" style="text-align:center">
        Bạn chưa có đơn hàng nào
    </td>
   </tr>
    @endforelse
  </table>
           
@endsection


    
   
