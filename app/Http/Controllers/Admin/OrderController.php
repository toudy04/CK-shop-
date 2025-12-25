<?php

namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\order;


class OrderController extends Controller
{
    public function list_order(){
        $orders = order::all();

        return view('admin.order.list',[
            'orders' => $orders
        ]);
    }
    public function detail_order($id)
    {
       
        $order = Order::findOrFail($id);
        $order_detail = json_decode($order->order_detail, true);
        $product_id = array_keys($order_detail);
        $products = Product::whereIn('id', $product_id)->get();
        return view('admin.order.detail', [
            'products' => $products,
            'order_detail' => $order_detail,
            'order' => $order
        ]);
    }

   public function delete_order($id)
  {
    $order = Order::find($id);
    if (!$order) {
        return redirect()->back();
    }
    $order->delete();
    return redirect()->back();
  }

 public function delete_product($orderId, $productId)
{ 
    $order = Order::find($orderId);
    if (!$order) {
        return redirect()->back()->with('error', 'Đơn hàng không tồn tại.');
    }

    $orderDetail = json_decode($order->order_detail, true); 
    if (isset($orderDetail[$productId])) {
        unset($orderDetail[$productId]);
        $order->order_detail = json_encode($orderDetail);
        $order->save();

        return redirect()->back()->with('success', 'Xóa sản phẩm thành công.');
    }

    return redirect()->back()->with('error', 'Sản phẩm không tồn tại trong đơn hàng.');
}

}

