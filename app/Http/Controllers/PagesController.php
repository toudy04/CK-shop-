<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class PagesController extends Controller
{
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

    public function detail(Request $request)
    {
        $product = Product::findOrFail($request->id);

        $products = Product::select(
            'id','image','tag','name','price_normal','price_sale',
            'description','content'
        )
        ->orderBy('id', 'desc')
        ->take(5)
        ->get();

        return view('product', [
            'product'  => $product,
            'products' => $products
        ]);
    }
}
