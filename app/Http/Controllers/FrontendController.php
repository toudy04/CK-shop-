<?php

namespace App\Http\Controllers;


use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
class FrontendController extends Controller
{    
 //action product
 
 
   //add cart
   public function add_cart(Request $request)
{
    $product_id = $request->product_id;
    $product_qty = $request->product_qty;
    $cart = Session::get('cart', []);
    if (isset($cart[$product_id])) {
        $cart[$product_id] += $product_qty;
    } 
    else {
        $cart[$product_id] = $product_qty;
    }
    Session::put('cart', $cart);
    return redirect('/cart');
}


    //buy now
  public function buy_now(Request $request)
{
    $request->validate([
        'product_id' => 'required|exists:products,id',
        'qty' => 'nullable|integer|min:1'
    ]);
    $product = Product::findOrFail($request->product_id);
    $qty = $request->qty ?? 1;
    $cart_price = ($product->price_sale && $product->price_sale > 0)
        ? $product->price_sale
        : $product->price_normal;

    $cartProduct = (object) [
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

 public function productAction(Request $request)
  {
    $request->validate([
        'product_id' => 'required|exists:products,id',
        'qty'        => 'required|integer|min:1',
        'action'     => 'required|in:buy,cart',
    ]);

    if ($request->action === 'cart') {
        $request->merge([
            'product_qty' => $request->qty
        ]);

        return $this->add_cart($request);
    }

    if ($request->action === 'buy') {
        return $this->buy_now($request);
    }
}

}
