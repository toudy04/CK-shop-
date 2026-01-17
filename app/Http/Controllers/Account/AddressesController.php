<?php

namespace App\Http\Controllers\Account;

use App\Http\Controllers\Controller;
use App\Models\Address;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AddressesController extends Controller
{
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
