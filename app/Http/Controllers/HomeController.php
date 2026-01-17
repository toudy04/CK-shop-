<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;

class HomeController extends Controller
{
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
}
