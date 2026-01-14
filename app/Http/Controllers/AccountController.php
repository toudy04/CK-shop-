<?php

namespace App\Http\Controllers;
use App\Models\User;
use App\Http\Requests\Auth\RegisterRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;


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
            'email' => 'required|email|unique:users,email,' . Auth::id(),
        ]);
        $user = User::findOrFail(Auth::id());
        $user ->update([
          'name'  => $request->name,
          'email' => $request->email,
        ]);
        
        return redirect() ->route('account.info');
            
    }
    public function destroy()
    {
        $user = Auth::user();
        Auth::logout();
        $user->delete();

        return redirect()->route('home');
 
        }
    private
}
