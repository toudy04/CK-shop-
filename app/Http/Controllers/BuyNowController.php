<?php

namespace App\Http\Controllers;

use App\Http\Requests\BuyNow\BuyNowRequest;
use App\Http\Requests\BuyNow\SendBuyNowRequest;
use App\Models\Product;
use App\Models\Order;
use App\Mail\TestMail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class BuyNowController extends Controller
{  
    public function buy_now(BuyNowRequest $request)
    {
        $product = Product::findOrFail($request->product_id);
        $qty = $request->qty ?? 1;

        $cart_price = ($product->price_sale && $product->price_sale > 0)
            ? $product->price_sale
            : $product->price_normal;

        $cartProduct = (object)[
            'id' => $product->id,
            'name' => $product->name,
            'image' => $product->image,
            'price_normal' => $product->price_normal,
            'price_sale' => $product->price_sale,
            'cart_price' => $cart_price,
            'cart_qty' => $qty,
            'cart_total' => $cart_price * $qty,
        ];

        $products = Product::latest()->take(5)->get();

        return view('buy', [
            'cartProducts' => collect([$cartProduct]),
            'total' => $cartProduct->cart_total,
            'products' => $products
        ]);
    }

    public function send_buy_now(SendBuyNowRequest $request)
    {
        $product = Product::findOrFail($request->product_id);
        $qty = $request->qty;

        $price = ($product->price_sale && $product->price_sale > 0)
            ? $product->price_sale
            : $product->price_normal;

        $orderDetail = [
            $product->id => [
                'name' => $product->name,
                'price' => $price,
                'qty' => $qty,
                'total' => $price * $qty,
                'image' => $product->image,
            ]
        ];

        $order = new Order();
        $order->name = $request->name;
        $order->phone = $request->phone;
        $order->email = $request->email;
        $order->province = $request->province;
        $order->district = $request->district;
        $order->ward = $request->ward;
        $order->address = $request->address;
        $order->note = $request->note;
        $order->order_detail = json_encode($orderDetail);
        $order->token = Str::random(64);
        $order->status = 0;
        $order->save();

        Mail::to($order->email)->send(new TestMail($order));

        return redirect()->route('order.notice');
    }
}
