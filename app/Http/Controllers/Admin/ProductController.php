<?php

namespace App\Http\Controllers\Admin;
use App\Models\Product;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;



class ProductController extends Controller
{   
    public function add_product(){
        return view('admin.product.add',[
            'title' => 'Thêm Sản Phẩm'
        ]);
    }
     public function list_product(){
      
        $product = Product::orderBy('created_at', 'desc')
                   ->limit(5)
                   ->get();

        return view('admin.product.list',[
             'title' => 'Danh Sách Sản Phẩm',
             'products' =>  $product    
        ]);
     }
    public function insert_product(Request $request){
         $product = new Product();
         $product -> tag = $request -> input('tag');
         $product -> name = $request -> input('name');
         $product -> sku = $request -> input('sku');
         $product -> price_normal = $request -> input('price_normal');
         $product -> price_sale = $request -> input('price_sale');
         $product -> note = $request -> input('note');
         $product -> description = $request -> input('description');
         $product -> content = $request -> input('content');
         $product -> image = $request -> input('image');
         $product->images = $request->input('images');
         $product ->save();
         return redirect()->back();
    }

    public function delete_product(Request $request){
         Product::find($request -> product_id)-> delete();
         return response()->json(['success'=> true]);
     }


   public function edit_product($id)
   {
     $product = Product::find($id);
 
     if (!$product) {
         abort(404);
     }
     $images = [];
     if (!empty($product->images)) {
        $images = explode(',', $product->images); // tách thành mảng
     }
 
    return view('admin.product.edit', [
        'title' => 'Sửa sản phẩm',
        'product' => $product,
        'images' => $images
    ]);
   }
    public function update_product(Request $request){
        $product = Product::find($request -> id);
        $product -> tag = $request -> input('tag');
        $product -> name = $request -> input('name');
        $product -> sku = $request -> input('sku');
        $product -> price_normal = $request -> input('price_normal');
        $product -> price_sale = $request -> input('price_sale');
        $product -> note = $request -> input('note');
        $product -> description = $request -> input('description');
        $product -> content = $request -> input('content');
        $product -> image = $request -> input('image');
        $product->images = $request->input('images');
        $product ->save();
         return redirect('/admin/product/list');
     }

}