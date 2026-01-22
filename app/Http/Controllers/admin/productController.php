<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\product;
use Illuminate\Http\Request;

class productController extends Controller
{
    public function add_product(){
        return view('admin.product.add',[
            'title' => 'Thêm Sản Phẩm'
        ]);
    }
    public function insert_product(Request $request){
       $product = new product();
       $product -> ten = $request -> input('ten');
       $product -> chatlieu = $request -> input('chatlieu');
       $product -> gia = $request -> input('gia');
       $product -> giamgia = $request -> input('giamgia');
       $product -> mota = $request -> input('mota');
       $product -> noidung = $request -> input('noidung');
       $product -> image = $request -> input('image');
       $product_images = implode('*', $request -> input('images'));
       $product -> images = $product_images;
       $product -> save();
       return redirect() -> back();
    }
    public function list_product(){
        $product = product::all();
        return view('admin.product.list',[
            'title' => 'Danh Sách Sản Phẩm',
            'products' => $product
        ]);
    }
    public function delete_product(Request $request){
        product::find($request -> product_id) ->delete();
        return response() ->json([
            'success' => true
        ]);
    }
    public function edit_product(Request $request){
        $product = product::find($request ->id);
        return view('admin.product.edit',[
            'title' => "Sửa Sản Phẩm",
            'product' => $product
        ]);
    }
    public function update_product(Request $request){
        $product = product::find($request ->id);
        $product -> ten = $request -> input('ten');
        $product -> chatlieu = $request -> input('chatlieu');
        $product -> gia = $request -> input('gia');
        $product -> giamgia = $request -> input('giamgia');
        $product -> mota = $request -> input('mota');
        $product -> noidung = $request -> input('noidung');
        $product -> image = $request -> input('image');
        $product_images = implode('*', $request -> input('images'));
        $product -> images = $product_images;
        $product -> save();
        return redirect('/admin/product/list');
    }

}
