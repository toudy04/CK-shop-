<?php

namespace App\Http\Controllers;

use App\Models\Address;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Models\order;
use App\Models\Product;
use Illuminate\Support\Facades\Hash;

class AccountController extends Controller
{
    public function index(){
        $user = Auth::user();

        return view('account.info', compact('user'));
    }
      
    public function edit(){
        $user = Auth::user();
        
        return view('account.edit', compact('user'));
    }

 
    public function update(Request $request)
    {
    $request->validate([
        'name'    => 'required|string|max:255',
        'email'   => 'required|email|unique:users,email,' . Auth::id(),
        'address' => 'required|string|max:255',
        'phone'   => 'required|string|max:10',
    ]);

    Auth::user()->update($request->only([
        'name', 'email', 'address', 'phone'
    ]));

    return redirect()->route('account.info');
    }

    public function orders()
   {
    $user = Auth::user();

    $orders = Order::where('email', $user->email)
        ->select('id', 'note', 'status', 'created_at')
        ->orderBy('created_at', 'desc')
        ->get();

    return view('account.orders', compact('orders'));
    }
  

     public function orderShow($id)
    {
      
     $order = Order::findOrFail($id);
        $order_detail = json_decode($order->order_detail, true);
        $product_id = array_keys($order_detail);
        $products = Product::whereIn('id', $product_id)->get();
        return view('account.order_show', [
            'products' => $products,
            'order_detail' => $order_detail,
            'order' => $order
        ]);
}


   public function showChangePassword(){
    return view('account.change_password');
   }

   public function changePassword(Request $request){
     $user = Auth::user();

       
        if (!Hash::check($request->current_password, $user->password)) {
            return back()->withErrors([
                'current_password' => 'Mật khẩu hiện tại không chính xác'
            ])->withInput();
        }

       
        if (Hash::check($request->input('new-password'), $user->password)) {
            return back()->withErrors([
                'new-password' => 'Mật khẩu mới phải khác mật khẩu hiện tại'
            ])->withInput();
        }

        // Cập nhật mật khẩu
        $user->password = Hash::make($request->input('new-password'));
        $user->save();

      
        return redirect()->route('account.info')
            ->with('success', 'Đổi mật khẩu thành công!');
    }

     public function addresses()
   {
    $addresses = Address::where('user_id', Auth::id())
        ->get();

    return view('account.address', compact('addresses'));
    }
    public function addressCreate()
    {
    return view('account.address_create');
    }

    public function addressStore(Request $request)
   {
    $data = $request->validate([
        'name' => 'required',
        'phone' => 'required',
        'province' => 'required',
        'district' => 'required',
        'ward' => 'required',
        'address' => 'required',
    ]);

    $data['user_id'] = Auth::id();

    Address::create($data);

    return redirect()->route('address');
   }
   public function addressEdit($id)
{
    $address = Address::where('id', $id)
        ->where('user_id', Auth::id())
        ->firstOrFail();

    return view('account.address_edit', compact('address'));
}
   
public function addressUpdate(Request $request, $id)
{
    $address = Address::where('id', $id)
        ->where('user_id', Auth::id())
        ->firstOrFail();

    $address->update($request->only([
        'name', 'phone', 'province', 'district', 'ward', 'address'
    ]));

    return redirect()->route('address');
}
   public function addressDelete($id)
{
    Address::where('id', $id)
        ->where('user_id', Auth::id())
        ->delete();

    return back();
}


   }
   



