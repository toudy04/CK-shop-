<?php

namespace App\Http\Controllers;

use App\Http\Requests\Cart\AddToCartRequest;
use App\Http\Requests\Cart\UpdateCartRequest;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class CartController extends Controller
{    
    public function add_cart(AddToCartRequest $request)
    {   
        
        $product_id = $request->product_id;
        $product_qty = $request->product_qty;

        $cart = Session::get('cart', []);

        if (isset($cart[$product_id])) {
            $cart[$product_id] += $product_qty;
        } else {
            $cart[$product_id] = $product_qty;
        }

        Session::put('cart', $cart);

        return redirect('/cart');
    }

    public function cart()
    {
        $cart = Session::get('cart', []);
        $cartProducts = collect();
        $total = 0;

        if (!empty($cart)) {
            $cartProducts = Product::whereIn('id', array_keys($cart))->get();

            foreach ($cartProducts as $product) {
                $qty = $cart[$product->id];

                $price = ($product->price_sale && $product->price_sale > 0)
                    ? $product->price_sale
                    : $product->price_normal;

                $product->cart_qty   = $qty;
                $product->cart_price = $price;
                $product->cart_total = $price * $qty;

                $total += $product->cart_total;
            }
        }

        $products = Product::orderBy('id', 'desc')->take(5)->get();

        return view('cart', compact(
            'cartProducts',
            'products',
            'total'
        ));
    }

    public function delete_cart($id)
    {
        $cart = Session::get('cart', []);

        if (isset($cart[$id])) {
            unset($cart[$id]);
        }

        if (empty($cart)) {
            Session::forget('cart');
        } else {
            Session::put('cart', $cart);
        }

        return redirect('/cart');
    }

    public function update(UpdateCartRequest $request)
    {
        $cart = session()->get('cart', []);

        foreach ($request->qty as $productId => $qty) {
            $cart[$productId] = (int) $qty;
        }

        session()->put('cart', $cart);

        return redirect()->back();
    }
   
    
}
