<?php

namespace App\Http\Controllers\Account;

use App\Http\Controllers\Controller;
use App\Http\Requests\Account\ChangePasswordRequest;
use App\Http\Requests\Account\UpdateProfileRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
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
        
        return view('account.edit', compact('user')
           );
    }

 
    public function update(UpdateProfileRequest $request)
    {

    Auth::user()->update($request->only([
        'name', 'email', 'address', 'phone'
    ]));

    return redirect()->route('account.info');
    }
//order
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

//change password
   public function showChangePassword(){
    return view('account.change_password');
   }

   public function changePassword(ChangePasswordRequest $request){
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

    
   }
   



