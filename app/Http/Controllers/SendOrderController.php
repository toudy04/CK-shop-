<?php

namespace App\Http\Controllers;

use App\Http\Requests\Order\SendCartOrderRequest;
use App\Mail\TestMail;
use App\Models\order;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Session;
use Str;

class SendOrderController extends Controller
{
    public function send_order(SendCartOrderRequest $request)
    {
        $cart = Session::get('cart');

        if (!$cart || empty($cart)) {
            return redirect('/cart')->with('error', 'Giỏ hàng trống');
        }

        $token = Str::random(64);

        $order = new order();
        $order->name     = $request->name;
        $order->phone    = $request->phone;
        $order->email    = $request->email;
        $order->province = $request->province;
        $order->district = $request->district;
        $order->ward     = $request->ward;
        $order->address  = $request->address;
        $order->note     = $request->note;
        $order->order_detail = json_encode($cart);
        $order->token = $token;
        $order->status = 0;
        $order->save();

        Session::forget('cart');

        Mail::to($order->email)->send(new TestMail($order));

        return redirect()->route('order.notice');
    }

    public function order_confirm(Request $request)
    {
        $order = Order::where('token', $request->token)
            ->where('status', 0)
            ->firstOrFail();

        $orderProducts = json_decode($order->order_detail, true);
        $products = Product::whereIn('id', array_keys($orderProducts))->get();

        return view('order.confirm', [
            'order' => $order,
            'products' => $products,
            'quantities' => $orderProducts
        ]);
    }

    public function confirm_success(Request $request)
    {
        $order = Order::where('token', $request->token)
            ->where('status', 0)
            ->firstOrFail();

        $order->status = 1;
        $order->save();

        return view('order.success');
    }
}
