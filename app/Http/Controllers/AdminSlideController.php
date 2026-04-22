<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Slide;

class AdminSlideController extends Controller
{
    public function getList(){
        $slides = Slide::all();
        return view('admin.slide.list', compact('slides'));
    }

    public function getAdd(){
        return view('admin.slide.add');
    }

    public function postAdd(Request $request){
        $request->validate(['image' => 'required']);
        Slide::create($request->all());
        return redirect()->route('admin.slide.list')->with('success', 'Thêm Slide thành công');
    }

    public function getEdit($id){
        $slide = Slide::findOrFail($id);
        return view('admin.slide.edit', compact('slide'));
    }

    public function postEdit(Request $request, $id){
        $slide = Slide::findOrFail($id);
        $slide->update($request->all());
        return redirect()->route('admin.slide.list')->with('success', 'Sửa Slide thành công');
    }

    public function getDelete($id){
        Slide::findOrFail($id)->delete();
        return redirect()->route('admin.slide.list')->with('success', 'Xóa Slide thành công');
    }
}
