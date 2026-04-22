<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Slide;
use App\Models\Cart;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use App\Mail\OrderPlaced;
use App\Models\Coupon;
use Illuminate\Support\Facades\DB;

class PageController extends Controller
{
    //hàm trả về trang chủ
    public function getIndex(){
        $slides= Slide::all();  //trả về kiểu dữ liệu Collection, Illuminate\Database\Eloquent\Collection

        //lấy về sản phẩm mới hiển thị ra trang chủ
        $new_products= Product::where('new',1)->paginate(8);   //trả về kiểu dữ liệu Collection

        //lấy về sản phẩm đề nghị hiển thị ra trang chủ
        $top_products= Product::where('top',1)->paginate(8);   //trả về kiểu dữ liệu Collection

        //lấy về sản phẩm khuyến mãi hiển thị ra trang chủ
        $promotion_products= Product::where('promotion_price','<>',0)->paginate(4);
       
        return view('banhang.index',compact('slides','new_products','top_products','promotion_products'));
    }

    public function getChiTiet($sanpham_id){
        $sanpham=Product::find($sanpham_id);
        $related_products = Product::where('id_type', $sanpham->id_type)->where('id', '<>', $sanpham->id)->paginate(3);
        $top_products = Product::where('top', 1)->paginate(4);
        $new_products = Product::where('new', 1)->paginate(4);
        return view('banhang.product-detail',compact('sanpham', 'related_products', 'top_products', 'new_products'));
    }

   public function addToCart(Request $request,$id){
      $product=Product::find($id);
      $oldCart=Session('cart')?Session::get('cart'):null;
      $cart=new Cart($oldCart);
      $cart->add($product,$id);
      $request->session()->put('cart',$cart);
      return redirect()->back();
   }
    public function delCartItem($id){
        $oldCart=Session::has('cart')?Session::get('cart'):null;
        $cart=new Cart($oldCart);
        $cart->removeItem($id);
        if(count($cart->items)>0){
            Session::put('cart',$cart);
        }else Session::forget('cart');
        return redirect()->back();
    }

    public function reduceCartItem($id){
        $oldCart=Session::has('cart')?Session::get('cart'):null;
        $cart=new Cart($oldCart);
        $cart->reduceByOne($id);
        if(count($cart->items)>0){
            Session::put('cart',$cart);
        }else Session::forget('cart');
        return redirect()->back();
    }

    public function getCheckout(){
        $coupons = Coupon::where('active', 1)->where('expiry_date', '>=', date('Y-m-d'))->get();
        return view('banhang.checkout', compact('coupons'));
    }

    public function postCheckout(Request $request){
        if (!Session::has('cart')) {
            return redirect()->route('banhang.index');
        }
        $cart=Session::get('cart');
        $customer=new \App\Models\Customer();
        $customer->name=$request->input('name');
        $customer->gender=$request->input('gender');
        $customer->email=$request->input('email');
        $customer->address=$request->input('address');
        $customer->phone_number=$request->input('phone_number');
        $customer->note=$request->input('notes') ?? "";
        $customer->save();

        $bill=new \App\Models\Bill();
        $bill->id_customer=$customer->id;
        if(Auth::check()){
            $bill->id_user = Auth::user()->id;
        }
        $bill->date_order=date('Y-m-d');
        
        // Tính phí ship (ví dụ: < 1 triệu thì 30k, >= 1 triệu free)
        $ship = ($cart->totalPrice < 1000000) ? 30000 : 0;
        $bill->shipping_fee = $ship;
        
        $discount = 0;
        $coupon_code = null;
        if($cart->discount > 0){
            $discount = $cart->discount;
            $coupon_code = $cart->couponCode;
        }
        $bill->discount = $discount;
        $bill->coupon_code = $coupon_code;
        
        $bill->total = ($cart->totalPrice - $discount) + $ship;
        
        $bill->payment=$request->input('payment_method');
        $bill->status = 'Pending';
        $bill->note=$request->input('notes') ?? "";
        $bill->save();

        foreach($cart->items as $key=>$value)
        {
            $bill_detail=new \App\Models\BillDetail();
            $bill_detail->id_bill=$bill->id;
            $bill_detail->id_product=$key;
            $bill_detail->quantity=$value['qty'];
            $bill_detail->unit_price=$value['price']/$value['qty'];
            $bill_detail->save();
        }
        Session::forget('cart');

        // Gửi email thông báo đơn hàng
        try {
            Mail::to($customer->email)->send(new OrderPlaced($bill));
        } catch (\Exception $e) {
            // Log lỗi nếu gửi mail thất bại nhưng vẫn để đơn hàng thành công
            \Log::error("Lỗi gửi mail xác nhận đơn hàng: " . $e->getMessage());
        }

        return redirect()->back()->with('success','Đặt hàng thành công. Phí ship: '.number_format($ship).'đ');
    }

    public function getLoaiSp($type){
        $sp_theoloai = Product::where('id_type',$type)->get();
        $sp_khac = Product::where('id_type','<>',$type)->paginate(3);
        $loai = \App\Models\TypeProduct::all();
        $loai_sp = \App\Models\TypeProduct::where('id',$type)->first();
        return view('banhang.product_type',compact('sp_theoloai','sp_khac','loai','loai_sp'));
    }

    public function getLienHe(){
        return view('banhang.contacts');
    }

    public function getGioiThieu(){
        return view('banhang.about');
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
        if(Auth::attempt($credentials)){//The attempt method will return true if authentication was successful. Otherwise, false will be returned.
            return redirect()->route('banhang.index')->with(['flag'=>'alert','message'=>'Đăng nhập thành công']);
        }
        else{
            return redirect()->back()->with(['flag'=>'danger','message'=>'Đăng nhập không thành công']);
        }
    }

    public function getLogout(Request $request){
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('banhang.index');
    }

    public function getOrderHistory()
    {
        if(Auth::check()){
            $id_user = Auth::user()->id;
            $bills = \App\Models\Bill::where('id_user', $id_user)->orderBy('created_at', 'desc')->get();
            return view('banhang.order_history', compact('bills'));
        }
        return redirect()->route('getlogin');
    }

    public function getProfile()
    {
        if(Auth::check()){
            $user = Auth::user();
            return view('banhang.profile', compact('user'));
        }
        return redirect()->route('getlogin');
    }

    public function postProfile(Request $request)
    {
        $user = User::find(Auth::user()->id);
        $user->full_name = $request->full_name;
        $user->phone = $request->phone;
        $user->address = $request->address;
        
        if ($request->password) {
            $request->validate([
                'password' => 'min:6',
                'repassword' => 'same:password'
            ]);
            $user->password = Hash::make($request->password);
        }
        
        $user->save();
        return redirect()->back()->with('success', 'Cập nhật thông tin thành công');
    }

    public function getNotifications() {
        if (!Auth::check()) return redirect()->route('getlogin');
        $all_notifications = Auth::user()->notifications()->paginate(10);
        return view('banhang.notifications', compact('all_notifications'));
    }

    public function markRead($id) {
        $notification = Auth::user()->notifications()->where('id', $id)->first();
        if ($notification) {
            $notification->markAsRead();
            return redirect()->route('banhang.orderhistory');
        }
        return redirect()->back();
    }

    public function postApplyCoupon(Request $request) {
        $code = $request->coupon_code;
        if(!$code) {
            if($request->ajax()) return response()->json(['status'=>'error', 'message'=>'Vui lòng nhập mã giảm giá']);
            return redirect()->back()->with('error', 'Vui lòng nhập mã giảm giá');
        }

        $coupon = Coupon::where('code', $code)->where('active', 1)->first();

        if(!$coupon) {
            if($request->ajax()) return response()->json(['status'=>'error', 'message'=>'Mã giảm giá không chính xác hoặc đã hết hạn']);
            return redirect()->back()->with('error', 'Mã giảm giá không chính xác hoặc đã hết hạn');
        }

        // Kiểm tra ngày hết hạn
        if($coupon->expiry_date && $coupon->expiry_date < date('Y-m-d')) {
            if($request->ajax()) return response()->json(['status'=>'error', 'message'=>'Mã giảm giá đã hết hạn sử dụng']);
            return redirect()->back()->with('error', 'Mã giảm giá đã hết hạn sử dụng');
        }

        // Kiểm tra giá trị đơn hàng tối thiểu
        $cart = Session::get('cart');
        if($cart->totalPrice < $coupon->min_order_value) {
            $err = 'Đơn hàng tối thiểu '.number_format($coupon->min_order_value).'đ mới được áp dụng mã này';
            if($request->ajax()) return response()->json(['status'=>'error', 'message'=>$err]);
            return redirect()->back()->with('error', $err);
        }

        $cart->applyCoupon($coupon->code, $coupon->type, $coupon->value);
        Session::put('cart', $cart);

        $ship = ($cart->totalPrice < 1000000) ? 30000 : 0;
        $total_checkout = ($cart->totalPrice - $cart->discount) + $ship;

        if($request->ajax()) {
            return response()->json([
                'status' => 'success',
                'message' => 'Áp dụng mã giảm giá thành công!',
                'discount_amount' => $cart->discount,
                'discount_html' => number_format($cart->discount) . ' đồng',
                'ship_fee' => $ship,
                'ship_html' => number_format($ship) . ' đồng',
                'total_checkout' => $total_checkout,
                'total_checkout_html' => number_format($total_checkout) . ' đồng',
                'coupon_code' => $cart->couponCode
            ]);
        }

        return redirect()->back()->with('success_coupon', 'Áp dụng mã giảm giá thành công! Bạn được giảm '.number_format($cart->discount).'đ');
    }

    public function getSearch(Request $request) {
        $keyword = $request->s;
        $products = Product::where('name', 'like', "%$keyword%")->orWhere('unit_price', $keyword)->get();
        return view('banhang.search', compact('products', 'keyword'));
    }
}
