<?php

namespace App\Http\Controllers;

use App\Mail\TestMail;
use App\Models\order;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Session;
use  App\Http\Controllers\EmailNotification;
use Illuminate\Support\Facades\Auth;

class FrontendController extends Controller
{    
    //home
    public function home()
    {
        $products = Product::select(
            'id','image','tag','name','price_normal','price_sale'
        )
        ->orderBy('id', 'desc')
        ->take(5)
        ->get();

        return view('home', compact('products'));
    }
    //pages
    public function underwear()
    {
        $products = Product::select(
            'id','image','tag','name','price_normal','price_sale'
        )
        ->where('tag', 'CK UNDERWEAR')
        ->orderBy('id', 'desc')
        ->paginate(12);

        return view('pages.underwear', compact('products'));
    }

    public function daily()
    {
        $products = Product::select(
            'id','image','tag','name','price_normal','price_sale'
        )
        ->where('tag', 'CK JEANS')
        ->orderBy('id', 'desc')
        ->paginate(12);

        return view('pages.daily', compact('products'));
    }
    public function sport()
    {
        $products = Product::select(
            'id','image','tag','name','price_normal','price_sale'
        )
        ->where('tag', 'CK SPORT')
        ->orderBy('id', 'desc')
        ->paginate(12);

        return view('pages.sport', compact('products'));
    }
    public function privateProduct()
  {
    $products = Product::select(
        'id','image','tag','name','price_normal','price_sale'
    )
    ->where('tag', 'private')
    ->orderBy('id', 'desc')
    ->paginate(12);

    return view('pages.private', compact('products'));
  }


    //product detail
    public function detail(Request $request)
   {
    $product = Product::findOrFail($request -> id);

    $products = Product::select(
        'id',
        'image',
        'tag',
        'name',
        'price_normal',
        'price_sale',
        'description',
        'content',
    )
    ->orderBy('id', 'desc')
    ->take(5)
    ->get();

    return view('product', [
        'product' => $product,
        'products' => $products
    ]);
  }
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

    //order cart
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
    //delete
  public function delete_cart($id)
  {
    $cart = Session::get('cart', []);
    if (isset($cart[$id])) {
        unset($cart[$id]);
    }
    //  rỗng -> xóa session
    if (empty($cart)) {
        Session::forget('cart');
    } else {
        Session::put('cart', $cart);
    }
    return redirect('/cart');
  }
//update
  public function update(Request $request)
  {
    $cart = session()->get('cart', []);

    foreach ($request->qty as $productId => $qty) {
        $cart[$productId] = (int) $qty;
    }

    session()->put('cart', $cart);

    return redirect()->back();
  }
//send cart
public function send_cart(Request $request)
{
    $cart = Session::get('cart');

    if (!$cart || empty($cart)) {
        return redirect('/cart')->with('error', 'Giỏ hàng trống');
    }

    $token = Str::random(64); 

    $order = new Order();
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
    $token = $request->token;

    $order = Order::where('token', $token)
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

  public function send_buy_now(Request $request)
  {
    $request->validate([
        'product_id' => 'required|exists:products,id',
        'qty'        => 'required|integer|min:1',
        'name'       => 'required',
        'phone'      => 'required',
        'email'      => 'required|email',
        'province'   => 'required',
        'district'   => 'required',
        'ward'       => 'required',
        'address'    => 'required',
    ]);

    $product = Product::findOrFail($request->product_id);
    $qty = $request->qty;

    $price = ($product->price_sale && $product->price_sale > 0)
        ? $product->price_sale
        : $product->price_normal;

    $orderDetail = [
        $product->id => [
            'name'  => $product->name,
            'price' => $price,
            'qty'   => $qty,
            'total' => $price * $qty,
            'image' => $product->image,
        ]
    ];

    $order = new Order();
    $order->name     = $request->name;
    $order->phone    = $request->phone;
    $order->email    = $request->email;
    $order->province = $request->province;
    $order->district = $request->district;
    $order->ward     = $request->ward;
    $order->address  = $request->address;
    $order->note     = $request->note;
    $order->order_detail = json_encode($orderDetail);
    $order->token    = Str::random(64);
    $order->status   = 0;
    $order->save();

    Mail::to($order->email)->send(new TestMail($order));

    return redirect()->route('order.notice');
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




//login
 public function show_login()
{
    return view('login');
}

public function check_login(Request $request)
{
    // Validate dữ liệu
    $request->validate([
        'email' => 'required|email',
        'password' => 'required'
    ]);

    // Thử đăng nhập
    if (Auth::attempt($request->only('email', 'password'))) {
        $request->session()->regenerate();
        return redirect()->route('admin.home');
    }

    // Login thất bại
    return back()->withErrors([
        'email' => 'Email hoặc mật khẩu không đúng',
    ])->withInput();
 }
}