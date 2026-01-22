<?php

namespace App\Http\Controllers;

use App\Mail\TestMail;
use App\Models\order;
use App\Models\product;
use App\Models\User;
use App\Notifications\EmailNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Session;

use function PHPUnit\Framework\isNull;

class FrontendController extends Controller
{
    public function index(){
        $products = product::all();
        return view('home',[
            'products' => $products
        ]);
    }
    public function show_product(Request $request){
        $product = product::find($request -> id);
        return view('product',[
            'product' => $product
        ]);
    }
    //Cart
    public function add_cart(Request $request){
        $product_id = $request -> product_id;
        $product_qty = $request -> product_qty;
        if(is_null( Session::get('cart'))){
            Session::put('cart',[
                $product_id => $product_qty
            ]);
            return redirect('/cart');
        }
        else{
            $cart = Session::get('cart');
            if(Arr::exists($cart, $product_id)){
                $cart[$product_id] = $cart[$product_id] + $product_qty;
                Session::put('cart',$cart);
                return redirect('/cart');
            }else{
                $cart[$product_id] = $product_qty;
                Session::put('cart',$cart);
                return redirect('/cart');
            }
        }
    }
    public function show_cart(){
        $cart = Session::get('cart');
        $product_id = array_keys($cart);
        $products = product::whereIn('id', $product_id) -> get();
        return view('cart',[
            'products' => $products
        ]);
    }
    public function delete_cart(Request $request){
        $cart = Session::get('cart');
        $product_id = $request -> id;
        unset($cart[$product_id]);
        Session::put('cart',$cart);
        return redirect('/cart');
    }
    public function update_cart(Request $request){
        $cart = $request -> product_id;
        Session::put('cart',$cart);
        return redirect('/cart');
    }
    public function send_cart(Request $request){
        $token = Str::random(12);
        $order = new order;
        $order -> ten = $request -> input('ten');
        $order -> dienthoai = $request -> input('dienthoai');
        $order -> email = $request -> input('email');
        $order -> thanhpho = $request -> input('thanhpho');
        $order -> quanhuyen = $request -> input('quanhuyen');
        $order -> phuongxa = $request -> input('phuongxa');
        $order -> diachi = $request -> input('diachi');
        $order -> ghichu = $request -> input('ghichu');
        $chitiet = json_encode($request -> input('product_id'));
        $order -> chitiet = $chitiet;
        $order -> token = $token;
        $order -> save();
        $mailFor = $order -> email;
        $nameFor = $order -> ten;
        Session::forget('cart');
        $Mail = Mail::to($mailFor)->send(new TestMail($nameFor));
        Notification::send($order, new EmailNotification($order));
        return view('/order/confirm',[
            'order' => $order
        ]);
    }
   

    public function show_login(){
        return view('login');
    }
    public function check_login(Request $request){
        if(Auth::attempt(['email' => $request -> input('email'), 'password' => $request -> input('password')]))
        {
            $user = Auth::user();
            if($user->role == 1)
            {
                return redirect('admin');
            }
            if($user->role == 0){
                return redirect('/');
                
            }
        }
        return redirect() -> back();
    }
    public function show_register(){
        return view('register');
    }
    public function send_register(Request $request){
        $user = new User();

        $email = $request->input('email');
        $name = explode('@', $email)[0];

        $user -> name = $name;
        $user -> email = $request -> input('email');
        $user -> password = $request -> input('password');
        $user -> role = 0;
        $user -> save();
        session()->flash('success', 'Đăng ký thành công!');
        return redirect('register');
    }
    public function logout(){
        Auth::logout(); // Đăng xuất người dùng
        Session::flush(); 
        return redirect('/'); // Chuyển hướng về trang chủ sau khi đăng xuất
    }
}
