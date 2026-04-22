<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    public function getLogin(){
        return view('admin.login');
    }

    public function postLogin(Request $req){
        $req->validate(
        [
            'email'=>'required|email',
            'password'=>'required|min:6|max:20'
        ],
        [
            'email.required'=>'Vui lòng nhập email',
            'email.email'=>'Không đúng định dạng email',
            'password.required'=>'Vui lòng nhập mật khẩu',
            'password.min'=>'Mật khẩu ít nhất 6 ký tự'
        ]
        );
        $credentials=array('email'=>$req->email,'password'=>$req->password);
        if(Auth::attempt($credentials)){
            return redirect('/admin/category/danhsach')->with(['flag'=>'alert','message'=>'Đăng nhập thành công']);
        }
        else{
            return redirect()->back()->with(['flag'=>'danger','thongbao'=>'Đăng nhập không thành công']);
        }
    }

    public function getLogout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('admin.getLogin');
    }

    // CRUD User
    public function getUserList(){
        $users = \App\Models\User::all();
        return view('admin.user.user-list', compact('users'));
    }

    public function getUserAdd(){
        return view('admin.user.user-add');
    }

    public function postUserAdd(Request $request){
        $request->validate([
            'full_name' => 'required',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6',
            'level' => 'required'
        ]);
        $data = $request->all();
        $data['password'] = \Illuminate\Support\Facades\Hash::make($request->password);
        \App\Models\User::create($data);
        return redirect()->route('admin.getUserList')->with('success', 'Thêm User thành công');
    }

    public function getUserEdit($id){
        $user = \App\Models\User::findOrFail($id);
        return view('admin.user.user-edit', compact('user'));
    }

    public function postUserEdit(Request $request, $id){
        $user = \App\Models\User::findOrFail($id);
        $request->validate([
            'full_name' => 'required',
            'email' => 'required|email|unique:users,email,'.$id,
            'level' => 'required'
        ]);
        $data = $request->all();
        if($request->password){
            $data['password'] = \Illuminate\Support\Facades\Hash::make($request->password);
        }else{
            unset($data['password']);
        }
        $user->update($data);
        return redirect()->route('admin.getUserList')->with('success', 'Sửa User thành công');
    }

    public function getUserDelete($id){
        \App\Models\User::findOrFail($id)->delete();
        return redirect()->route('admin.getUserList')->with('success', 'Xóa User thành công');
    }
}
