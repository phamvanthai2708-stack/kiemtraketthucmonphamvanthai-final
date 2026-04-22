<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Product;
use App\Models\Category;

class AdminProductController extends Controller
{
    public function getProductList(){
        $products = Product::with('product_type')->get();
        return view('admin.product.prod-list', compact('products'));
    }

    public function getProductAdd(){
        $cates = Category::all();
        return view('admin.product.prod-add', compact('cates'));
    }

    public function postProductAdd(Request $request){
        $request->validate(['name' => 'required', 'id_type' => 'required', 'unit_price' => 'required']);
        Product::create($request->all());
        return redirect()->route('admin.getProductList')->with('success', 'Thêm Sản phẩm thành công');
    }

    public function getProductEdit($id){
        $product = Product::findOrFail($id);
        $cates = Category::all();
        return view('admin.product.prod-edit', compact('product', 'cates'));
    }

    public function postProductEdit(Request $request, $id){
        $product = Product::findOrFail($id);
        $product->update($request->all());
        return redirect()->route('admin.getProductList')->with('success', 'Sửa Sản phẩm thành công');
    }

    public function getProductDelete($id){
        Product::findOrFail($id)->delete();
        return redirect()->route('admin.getProductList')->with('success', 'Xóa Sản phẩm thành công');
    }
}
