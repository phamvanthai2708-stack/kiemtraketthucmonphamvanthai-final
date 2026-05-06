<?php

namespace App\Http\Controllers;

use App\Models\Slide;
use App\Models\Product;
use App\Models\TypeProduct;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Customer;
use App\Models\Bill;
use App\Models\BillDetail;
use App\Models\Contact;
use Illuminate\Support\Facades\Auth;
class PageController extends Controller
{
    public function getIndex(){
        $slide = Slide::all();
        // new = 1 means new product
        $new_product = Product::where('new', 1)->paginate(4, ['*'], 'new_page');
        // promotion_price != 0 means top products/sale
        $sanpham_khuyenmai = Product::where('promotion_price', '<>', 0)->paginate(8, ['*'], 'promo_page');
        // recommended products = random products
        $sp_denghi = Product::inRandomOrder()->take(4)->get();
        
        return view('banhang.index', compact('slide', 'new_product', 'sanpham_khuyenmai', 'sp_denghi'));
    }

    public function getDetail(Request $req){
        $sanpham = Product::where('id', $req->id)->first();
        if(!$sanpham) abort(404);
        $sp_tuongtu = Product::where('id_type', $sanpham->id_type)->where('id', '!=', $sanpham->id)->paginate(3);
        $new_product = Product::where('new', 1)->take(4)->get();
        $best_sellers = Product::where('promotion_price', '<>', 0)->take(4)->get(); // sản phẩm bán chạy = sản phẩm đang khuyến mãi
        
        return view('banhang.product-detail', compact('sanpham', 'sp_tuongtu', 'new_product', 'best_sellers'));
    }

    public function getCheckout(){
        return view('banhang.checkout');
    }

    public function postCheckout(Request $req){
        $cart = session('cart', []);
        if(empty($cart)){
            return redirect()->route('giohang')->with('error', 'Giỏ hàng của bạn đang trống.');
        }

        $customer = new Customer();
        $customer->name = $req->name;
        $customer->gender = $req->gender;
        $customer->email = $req->email;
        $customer->address = $req->address;
        $customer->phone_number = $req->phone;
        $customer->note = $req->notes ?? '';
        $customer->save();

        $bill = new \App\Models\Bill();
        $bill->id_customer = $customer->id;
        $bill->date_order = date('Y-m-d');
        
        $totalPrice = 0;
        foreach($cart as $item){
            $totalPrice += $item['price'];
        }

        // Áp dụng mã giảm giá
        if(session('coupon')){
            $totalPrice -= ($totalPrice * session('coupon.discount'));
        }

        // Áp dụng phí vận chuyển
        if($totalPrice < 500000){
            $totalPrice += 30000;
        }

        $bill->total = $totalPrice;
        $bill->payment = $req->payment_method;
        $bill->note = $req->notes ?? '';
        $bill->status = 'mới';
        $bill->save();

        foreach($cart as $id => $item){
            $billDetail = new \App\Models\BillDetail();
            $billDetail->id_bill = $bill->id;
            $billDetail->id_product = $id;
            $billDetail->quantity = $item['qty'];
            $billDetail->unit_price = $item['price'] / $item['qty'];
            $billDetail->save();
        }

        try {
            $data = [
                'customer_name' => $customer->name,
                'cart' => $cart,
                'total_price' => $totalPrice,
                'address' => $customer->address,
                'phone' => $customer->phone_number
            ];
            \Illuminate\Support\Facades\Mail::send('emails.order-confirmation', $data, function($message) use ($customer) {
                $message->to($customer->email)->subject('Đặt hàng thành công - Mã đơn: #' . $customer->id);
            });
        } catch (\Exception $e) {
            // log error
        }

        session()->forget('cart');
        session()->forget('coupon');
        return redirect()->back()->with('success', 'Đặt hàng thành công. Chúng tôi sẽ liên hệ lại sớm nhất.');
    }

    public function getSearch(Request $req){
        $key = $req->key;
        $products = Product::where('name', 'like', '%'.$key.'%')
                            ->orWhere('unit_price', $key)
                            ->paginate(12);
        return view('banhang.search', compact('products', 'key'));
    }

    public function getProductType($id){
        $loaisp = TypeProduct::find($id);
        if(!$loaisp) abort(404);
        $products = Product::where('id_type', $id)->paginate(9);
        return view('banhang.product-type', compact('loaisp', 'products'));
    }

    public function getAllProduct(){
        $products = Product::paginate(12);
        return view('banhang.product-type', compact('products'));
    }

    public function getAbout(){
        return view('banhang.about');
    }

    public function getContact(){
        return view('banhang.contact');
    }

    public function postContact(Request $req){
        $req->validate([
            'name' => 'required|min:2',
            'email' => 'required|email',
            'message' => 'required|min:10',
        ]);

        $contact = new \App\Models\Contact();
        $contact->name = $req->name;
        $contact->email = $req->email;
        $contact->message = $req->message;
        $contact->save();

        return redirect()->back()->with('success', 'Cảm ơn bạn đã liên hệ! Chúng tôi sẽ phản hồi trong thời gian sớm nhất.');
    }

    public function getSignin(){
        return view('dangky');
    }

    public function postSignin(Request $req){
        $validated = $req->validate(
        ['email'=>'required|email|unique:users,email',
            'password'=>'required|min:6|max:20',
            'fullname'=>'required',
            'repassword'=>'required|same:password'
        ],
        ['email.required'=>'Vui lòng nhập email',
        'email.email'=>'Không đúng định dạng email',
        'email.unique'=>'Email đã có người sử dụng',
        'password.required'=>'Vui lòng nhập mật khẩu',
        'repassword.same'=>'Mật khẩu không giống nhau',
        'password.min'=>'Mật khẩu ít nhất 6 ký tự'
        ]);

        $user=new User();
        $user->full_name=$req->fullname;
        $user->email=$req->email;
        $user->password=Hash::make($req->password);
        $user->phone=$req->phone;
        $user->address=$req->address;
        $user->level=3;  //level=1: admin; level=2:kỹ thuật; level=3: khách hàng
        $user->save();
        return redirect()->back()->with('success','Tạo tài khoản thành công');
    }

    public function getLogin(){
        return view('login');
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
        $credentials=['email'=>$req->email,'password'=>$req->password];
        if(Auth::attempt($credentials)){
            return redirect('/trangchu')->with(['flag'=>'alert','message'=>'Đăng nhập thành công']);
        }
        else{
            return redirect()->back()->with(['flag'=>'danger','message'=>'Đăng nhập không thành công']);
        }
    }

    public function getLogout(Request $request){
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('trangchu');
    }

    public function getProfile(){
        $user = Auth::user();
        // Giả sử customer email map với user email để lấy bill
        $bills = \App\Models\Bill::whereHas('customer', function($q) use ($user){
            $q->where('email', $user->email);
        })->get();
        return view('banhang.profile', compact('user', 'bills'));
    }

    public function postProfile(Request $request){
        $user = User::find(Auth::id());
        $user->full_name = $request->full_name;
        $user->phone = $request->phone;
        $user->address = $request->address;
        if($request->password){
            $user->password = Hash::make($request->password);
        }
        $user->save();
        return redirect()->back()->with('success', 'Cập nhật thông tin thành công!');
    }
}
