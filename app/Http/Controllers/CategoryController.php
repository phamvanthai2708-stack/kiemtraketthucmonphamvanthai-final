<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Category;

class CategoryController extends Controller
{
    public function getCateList(){
        $cates = Category::all();
        return view('admin.category.cate-list', compact('cates'));
    }

    public function getCateAdd(){
        return view('admin.category.cate-add');
    }

    public function postCateAdd(Request $request){
        $request->validate(['name' => 'required']);
        Category::create($request->all());
        return redirect()->route('admin.getCateList')->with('success', 'Thêm thành công');
    }

    public function getCateEdit($id){
        $cate = Category::findOrFail($id);
        return view('admin.category.cate-edit', compact('cate'));
    }

    public function postCateEdit(Request $request, $id){
        $cate = Category::findOrFail($id);
        $cate->update($request->all());
        return redirect()->route('admin.getCateList')->with('success', 'Sửa thành công');
    }

    public function getCateDelete($id){
        Category::findOrFail($id)->delete();
        return redirect()->route('admin.getCateList')->with('success', 'Xóa thành công');
    }
}
