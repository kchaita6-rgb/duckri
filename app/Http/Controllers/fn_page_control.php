<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Bus\DispatchesJobs;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Routing\Controller as BaseController;
use Illuminate\Http\Request;
use Illuminate\Routing\Route;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Hash;
use Exception;

use App\Models\product_picture;
use App\Models\product;
use App\Models\product_type;
use App\Models\solution;
use App\Models\solution_picture;
use App\Models\product_brand;
use App\Models\blog;
use App\Models\users;
use App\Models\address;
use App\Models\purchase_order;
use App\Models\relate_order_product;
use App\Models\link_program;
use App\Models\quatation;
use Illuminate\Support\Facades\Validator;

class fn_page_control extends BaseController
{
    use AuthorizesRequests, DispatchesJobs, ValidatesRequests;

    private static $menu = [
            'home' => ['activeBanner' => true, 'pageName'=> 'home',  'name_eng' => 'home',   'name_th' => 'หน้าแรก' , 'link' => '/'],
            'product' => [ 'activeBanner' => false,'pageName'=> 'product',  'name_eng' => 'product',   'name_th' => 'สินค้า' , 'link' => '/product'],
            'products' => [ 'activeBanner' => false,'pageName'=> 'products',  'name_eng' => 'products',   'name_th' => 'สินค้า' , 'link' => '/products'],
            'solutions' => [ 'activeBanner' => false,'pageName'=> 'solutions',  'name_eng' => 'solutions',   'name_th' => 'เครื่องจักร' , 'link' => '/solutions'],
            'solution' => [ 'activeBanner' => false,'pageName'=> 'solution',  'name_eng' => 'solution',   'name_th' => 'เครื่องจักร' , 'link' => '/solution'],
            'service' => [ 'activeBanner' => false,'pageName'=> 'service',  'name_eng' => 'service',   'name_th' => 'บริการ' , 'link' => '/service'],
            'blogs' => [ 'activeBanner' => false,'pageName'=> 'blogs',  'name_eng' => 'blogs',   'name_th' => 'บทความ' , 'link' => '/blogs'],
            'blog' => [ 'activeBanner' => false,'pageName'=> 'blog',  'name_eng' => 'blog',   'name_th' => 'บทความ' , 'link' => '/blog'],
            'contact' => [ 'activeBanner' => false,'pageName'=> 'contact',  'name_eng' => 'contact',   'name_th' => 'ติดต่อเรา' , 'link' => '/contact'],   
            'about' => [ 'activeBanner' => false,'pageName'=> 'about',  'name_eng' => 'about',   'name_th' => 'เกี่ยวกับเรา' , 'link' => '/about'],   
            'profile' => [ 'activeBanner' => false,'pageName'=> 'profile',  'name_eng' => 'profile',   'name_th' => 'โปรไฟล์' , 'link' => '/profile'],   
            'order_detail' => [ 'activeBanner' => false,'pageName'=> 'order_detail',  'name_eng' => 'order_detail',   'name_th' => 'โปรไฟล์' , 'link' => '/order_detail'],   
            'purchase_history' => [ 'activeBanner' => false,'pageName'=> 'purchase_history',  'name_eng' => 'purchase_history',   'name_th' => 'ประวัติการสั่งซื้อ' , 'link' => '/purchase_history'],   
            'security' => [ 'activeBanner' => false,'pageName'=> 'security',  'name_eng' => 'security',   'name_th' => 'ความปลอดภัย' , 'link' => '/security'],   
            'downloads' => [ 'activeBanner' => false,'pageName'=> 'downloads',  'name_eng' => 'downloads',   'name_th' => 'ดาวน์โหลด / เอกสาร' , 'link' => '/downloads'],   


            

            'cart' => [ 'activeBanner' => false,'pageName'=> 'cart',  'name_eng' => 'cart',   'name_th' => 'ตะกร้าสินค้า' , 'link' => '/cart'],   
            'checkout' => [ 'activeBanner' => false,'pageName'=> 'checkout',  'name_eng' => 'checkout',   'name_th' => 'ชำระเงิน' , 'link' => '/checkout'],   
            'terms' => [ 'activeBanner' => false,'pageName'=> 'terms',  'name_eng' => 'terms',   'name_th' => 'ข้อกำหนดและเงื่อนไข' , 'link' => '/terms'],
            'privacy' => [ 'activeBanner' => false,'pageName'=> 'privacy',  'name_eng' => 'privacy',   'name_th' => 'นโยบายความเป็นส่วนตัว' , 'link' => '/privacy'],
            '404' => [ 'activeBanner' => false,'pageName'=> '404',  'name_eng' => '404',   'name_th' => 'ไม่พบหน้าที่ต้องการ' , 'link' => '/'],
        ];

    private static $banner = [
            "/frontend/img/banner_main2.png",
            "/frontend/img/banner_main.jpg",
            "/frontend/img/Banner-02.jpg",
            "/frontend/img/Banner-03.jpg",
            "/frontend/img/Banner-04.jpg",
            "/frontend/img/Banner-05.jpg",
        ];

    public function home(Request $request)
    {
        return self::getView($request, null);
    }
    public function product(Request $request, $id)
    {
        return self::getView($request, $id);
    }
    public function products(Request $request)
    {
        return self::getView($request, null);
    }
    public function solution(Request $request, $id)
    {
        return self::getView($request, $id);
    }
    public function solutions(Request $request)
    {
        return self::getView($request, null);
    }
    public function service(Request $request)
    {
        return self::getView($request, null);
    }
    public function contact(Request $request)
    {
        return self::getView($request, null);
    }
    public function blogs(Request $request)
    {
        return self::getView($request, null);
    }
    public function blog(Request $request, $id)
    {
        return self::getView($request, $id);
    }
    public function cart(Request $request, $name = null)
    {
        return self::getView($request, $name);
    }
    public function checkout(Request $request, $name = null)
    {
        return self::getView($request, $name);
    }
    public function about(Request $request, $name = null)
    {
        return self::getView($request, $name);
    }

    public function profile(Request $request)
    {
        return self::getView($request, $name = null);
    }
    public function security(Request $request)
    {
        return self::getView($request, null);
    }
    public function purchase_history(Request $request)
    {
        return self::getView($request, null);
    }
    public function order_detail(Request $request,$id)
    {
        return self::getView($request, $id);
    }
    public function downloads(Request $request)
    {
        return self::getView($request, null);
    }
    public function terms(Request $request)
    {
        return self::getView($request, null);
    }
    public function privacy(Request $request)
    {
        return self::getView($request, null);
    }


    
    public function login(Request $request)
    {
        // return redirect("/")->with("login_err","Email หรือ Password ไม่ถูกต้อง");
        // dd($request->all());
        if(false == session()->has('logined')) { 
            if(strtolower($request->method()) == 'post'){
                if(isset($request->email) && isset($request->password)) {

                    $user = users::select('id','user_type','email', 'phone', 'level', 'firstname', 'surname', 'password')
                    ->where('email',$request->email)
                    ->where('user_type',1)
                    ->where('status',1)
                    ->first();

                    $passwordValid = false;
                    if(isset($user)) {
                        if (Hash::check($request->password, $user->password)) {
                            $passwordValid = true;
                            if (Hash::needsRehash($user->password)) {
                                $user->password = Hash::make($request->password);
                                $user->save();
                            }
                        } elseif (hash_equals((string) $user->password, hash('sha256', $request->password))) {
                            $passwordValid = true;
                            $user->password = Hash::make($request->password);
                            $user->save();
                        }
                    }
                   
                    if($passwordValid) {
                        $request->session()->regenerate();
                        session([
                            "user_id" => $user->id,
                            "user_type" => $user->user_type,
                            "email" => $user->email,
                            "level" => $user->level,
                            "phone" => $user->phone,
                            "logined" => "true",
                            "first_name" => $user->firstname,
                            "last_name" => $user->surname,
                        ]);
                        return redirect()->back();
                    }else{
                        return redirect()->back()->with("login_err","Email หรือ Password ไม่ถูกต้อง");
                    }                
                }
            }
            return redirect("/");
        }else{
            return redirect("/");
        }
        return redirect('/');
    }

    public function register(Request $request)
    {
        if(false == session()->has('logined')) { 
            if(strtolower($request->method()) == 'post'){

                if(isset($request->email) && isset($request->password) && isset($request->phone) && isset($request->confirm_password)) {
                    try{

                        // Define validation rules
                        $rules = [
                            'email' => 'required|email',
                            'phone' => 'required|regex:/^[0-9]{9,10}$/',
                        ];

                        // Define custom error messages
                        $messages = [
                            'phone.regex' => 'Phone number must be between 9 and 10 digits.',
                        ];

                        // Validate the request data
                        $validator = Validator::make($request->all(), $rules, $messages);

                        // Check if validation fails
                        if ($validator->fails()) {
                            
                            return redirect("/")->with("register_err",$validator->errors());
                            // You can return any response you want, such as a redirect back with errors
                        }
                        
                        if($request->password == $request->confirm_password) {
                            $user = users::select('id','user_type')
                            ->where('email',$request->email)                                                        
                            ->where('status',1)
                            ->first();

                            if(isset($user)) {
                                return redirect("/")->with("register_err","email นี้มีการใข้งานแล้ว");
                            }
                            

                            $user = new users();
                            $user->email = $request->email;
                            $user->username = "";                                     
                            $user->password = Hash::make($request->password);
                            $user->firstname = "";
                            $user->surname =  "";
                            $user->prefix = "";
                            $user->phone = $request->phone;
                            $user->level = 1;
                            $user->status = 0;
                            $user->user_type = 1;
                            $user->save();
                        

                            if(isset($user->id)) {
        
                                /* update remember_token */
                                $token = md5("register_".$user->id);
                                $user->remember_token = $token;
                                $user->update();

                                /* send email */
                                $controlMail = new b_mailController;
                                $statusMail = $controlMail->sendMailRegister(
                                    $_SERVER['SERVER_NAME']."/verify_email?token=".$token, // body                                
                                    $user->email, // tomail
                                    $user->id
                                );
                        
                                if($statusMail) {
                                    return redirect("/")->with("register_success","ส่ง Email ยืนยันตัวตนแล้ว, กรุณาเช็ค Email");
                                }else{
                                    return redirect("/")->with("register_err","ไม่สามารถส่ง Email ได้ กรุณาลองใหม่ หรือ ติดต่อแอดมิน");
                                }
                                // return redirect("/");
                            }else{
                                return redirect("/")->with("register_err","Email หรือ Password ไม่ถูกต้อง");
                            } 
                        }else{
                            return redirect("/")->with("register_err","password ไม่ตรงกัน");
                        }
                    }catch(Exception $ex) {
                        
                        return redirect('/')->with("register_err","ผิดพลาด อาจเกิดการส่งอีเมลไม่ถูกต้อง หรือ ไม่มีที่อยู่อีเมลจริง");
                        //return redirect('/')->with("register_err",$ex->getMessage());
                    }
                }else{
                    return redirect("/")->with("register_err","กรอกข้อมูลไม่ครบถ้วน");
                }
            }
        }else{
            return redirect("/")->with("register_err","มีการ Login อยู่แล้ว");
        }
        return redirect("/")->with("register_err","ผิดพลาด");
    }
    public function forget_password(Request $request)
    {
        if(false == session()->has('logined')) { 
            if(strtolower($request->method()) == 'post'){

                if(isset($request->email)) {
                    try{

                        $user = users::select('id','password','email_verified_at')
                        ->where('email',$request->email)
                        ->first();

                        /* check valid user */
                        if(false == isset($user)) {
                            return redirect("/")->with("forget_err","ไม่พบ email นี้ในระบบ");
                        }                     
                        
                        
                        /* check time send email reset password */
                        if(isset($user->email_verified_at) && !empty($user->email_verified_at)) {
                            $givenDateTimeString = $user->email_verified_at;//"2024-01-15 00:07:39";
                            $givenDateTime = new \DateTime($givenDateTimeString);
                            // Get the current time
                            $currentDateTime = new \DateTime();

                            // Calculate the difference in minutes
                            $interval = $currentDateTime->diff($givenDateTime);
                            $minutesDifference = $interval->i + $interval->h * 60 + $interval->d * 24 * 60;

                            if($minutesDifference < 5) {
                                return redirect("/")->with("forget_err","ไม่สามารถส่ง Email ซ้ำได้ กรุณารอและส่งใหม่อีกครั้ง ใน 5 นาที");
                            }
                        }
                        
                        $timenow = now()->format('Y-m-d H:i:s');

                        $new_pass = $this->generateRandomString(8);                                
                        $user->password = Hash::make($new_pass);  
                        $user->email_verified_at = $timenow;                      
                        $user->update();
                       
                        /* send email */
                        $controlMail = new b_mailController;
                        $statusMail = $controlMail->sendMailForgetPassword($new_pass, $request->email, $user->id);
                    
                        if($statusMail) {
                            return redirect("/")->with("forget_success","ส่ง Email สำหรับ reset รหัสผ่านแล้ว, กรุณาเช็ค Email");
                        }else{
                            return redirect("/")->with("forget_err","ไม่สามารถส่ง Email ได้ กรุณาลองใหม่ หรือ ติดต่อแอดมิน");
                        }                       
                    
                    }catch(Exception $ex) {
                        
                        return redirect('/')->with("forget_err",$ex->getMessage());
                    }
                }
            }
        }
        return redirect("/")->with("forget_err","password ไม่ตรงกัน");
    }
    function generateRandomString($length = 10) {
        $characters = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
        $randomString = '';
    
        for ($i = 0; $i < $length; $i++) {
            $randomString .= $characters[rand(0, strlen($characters) - 1)];
        }
    
        return $randomString;
    }
    public function addToCart(Request $request)
    {
        if(strtolower($request->method()) == 'post'){
            if(isset($request->id)) {
                try{
                    if(session()->has('cart')){
                        $cart = session()->get('cart');
                    }else{
                        $cart = [];
                    }
                    $addAmount = (int)$request->input('amount', 1);
                    if($addAmount <= 0) $addAmount = 1;

                    if(isset($cart[$request->id])) {
                        $cart[$request->id]['amount'] += $addAmount;
                    } else {
                        $cart[$request->id] = [
                            'id' => $request->id,
                            'amount' => $addAmount,
                            'price' => 0
                        ];
                    }

                    session()->put('cart', $cart);

                    if($request->ajax() || $request->wantsJson() || $request->header('X-Requested-With') == 'XMLHttpRequest') {
                        return response()->json([
                            'status' => 'success',
                            'message' => 'เพิ่มสินค้าลงในตะกร้าเรียบร้อยแล้ว',
                            'cartCount' => self::getCountCart(),
                            'itemAmount' => $cart[$request->id]['amount']
                        ]);
                    }

                    return redirect()->back()->with('cart_success', 'เพิ่มสินค้าลงในตะกร้าเรียบร้อยแล้ว');

                }catch(Exception $ex) {
                    if($request->ajax() || $request->wantsJson() || $request->header('X-Requested-With') == 'XMLHttpRequest') {
                        return response()->json([
                            'status' => 'error',
                            'message' => $ex->getMessage()
                        ], 500);
                    }
                    return redirect()->back()->with("error", $ex->getMessage());
                }
            }
        }
        if($request->ajax() || $request->wantsJson() || $request->header('X-Requested-With') == 'XMLHttpRequest') {
            return response()->json([
                'status' => 'error',
                'message' => 'Invalid request'
            ], 400);
        }
        return redirect()->back();
    }

    public function processCart(Request $request)
    {
            if(strtolower($request->method()) == 'post'){
                if(isset($request->amount) && isset($request->id)) {
                    try{

                        if(session()->has('cart')){
                            $cart =  session()->get('cart');
                        }else{
                            $cart = [];
                        }
                        for($i =0;$i < sizeof($request->amount);$i++){
                            $cart[$request->id[$i]] = [
                                'id' => $request->id[$i],
                                'amount' => $request->amount[$i]
                            ];
                        }
                        session()->put('cart',$cart);
                    }catch(Exception $ex) {
                        
                        return redirect('/cart')->with("error",$ex->getMessage());
                    }
                }
            }
        return redirect('/checkout');
    }
    

    public function removeToCart(Request $request,$id)
    {
        if(session()->has('cart')){
            $cart =  session()->get('cart');
        }else{
            $cart = [];
        }
        // dd($id);
        unset($cart[$id]); 
        session()->put('cart',$cart);
        return redirect('/cart');
    }
    public function save_profile(Request $request)
    {
        $address = address::where('user_id', session()->get('user_id'))->first();
        if(!isset($address)){
            $address = new address();
        }
        $address->user_id = session()->get('user_id');
        $address->first_name = $request->first_name;
        $address->last_name =  $request->last_name;
        $address->phone =  $request->phone;
        $address->address1 =  $request->address1;                                
        $address->address2 =  $request->address2;
        $address->address3 =  $request->address3;
        $address->postcode =   $request->postcode;
        $address->save();

        $user = users::find(session()->get('user_id'));
        $user->firstname = $request->first_name;
        $user->surname =  $request->last_name;
        $user->phone =  $request->phone;
        $user->save();

        return redirect('/profile')->with("success",'อัพเดทที่อยู่การจัดส่งแล้ว');
        // return redirect('/profile');
    }

    public function update_password(Request $request)
    {
        if(isset($request->password) &&isset($request->confirm_password) ){
            if($request->password == $request->confirm_password){
                $user = users::where('id', session()->get('user_id'))->first();
                if (!$user) {
                    return redirect('/security')->with("error", 'ไม่พบผู้ใช้งาน');
                }
                $user->password = Hash::make($request->password);
                $user->save();
                return redirect('/security')->with("success",'อัพเดท password แล้ว');
            }else{
                return redirect('/security')->with("error",'password ไม่ตรงกัน');
            }
        }
        return redirect('/security');
    }
    
    public function confirm_order(Request $request)
    {

        $subtotal = 0;
        if(session()->has('cart')){
            $cart =  session()->get('cart');
        }else{
            $cart = [];
        }
        $product_id = [];
        foreach($cart as $item){
            $product_id[] = $item['id'];
        }

        $product = product::select('product.id',
        'product.sale_price'  )
        ->whereIn('product.id', $product_id)
        ->groupBy('product.id')
        ->get();

        foreach($product as $item){
            $subtotal  += $item['sale_price'] * $cart[$item['id']]['amount'];
            $cart[$item['id']]['price'] = $item['sale_price'];
        }

        if(isset($request->create_new_account)){
            $user = users::select('id','username','user_type')
                    ->where('email',$request->email)
                    ->first();

            if(isset($user)) {
                return back()->with("error","email นี้มีการใข้งานแล้ว");
            }
            //Add new user
            $user = new users();
            $user->email = $request->email;
            $user->username = "";                                     
            $user->password = Hash::make($request->password);
            $user->firstname = "";
            $user->surname =  "";
            $user->prefix = "";
            $user->phone = $request->phone;
            $user->level = 1;
            $user->status = 1;
            $user->user_type = 1;
            $user->save();

            if(isset($user->id)) {
                session([
                    "user_id" => $user->id,
                    "user_type" => $user->user_type,
                    "email" => $user->email,
                    "level" => $user->level,
                    "logined" => "true",
                    "first_name" => $request->first_name,
                    "last_name" => $request->last_name,
                ]);
              
                $address = new address();
                $address->user_id = $user->id;
                $address->first_name = $request->first_name;
                $address->last_name =  $request->last_name;
                $address->phone =  $request->phone;
                $address->address1 =  $request->address1;                                
                $address->address2 =  $request->address2;
                $address->address3 =  $request->address3;
                $address->postcode =   $request->postcode;
                $address->save();
            }else{
                return redirect("/checkout")->with("error","Email หรือ Password ไม่ถูกต้อง");
            } 
        }

        $email = null;
        if($request->filled('email')){
            $email = trim($request->email);
        }
        if(empty($email) && session()->has('email')){
            $email = session()->get('email');
        }
        if(empty($email) && session()->has('user_id')){
            $user = users::find(session()->get('user_id'));
            if($user && !empty($user->email)){
                $email = $user->email;
                session(['email' => $email]);
            }
        }
        if(!empty($email) && !session()->has('email')){
            session(['email' => $email]);
        }

        if(empty($email)){
            return redirect('/checkout')->with("error", "กรุณาระบุอีเมล");
        }

        $order = new purchase_order();
        $order->user_id =  session()->get('user_id');
        $order->first_name = $request->first_name;
        $order->last_name =  $request->last_name;
        $order->phone =  $request->phone;
        $order->address1 =  $request->address1;                                
        $order->address2 =  $request->address2;
        $order->address3 =  $request->address3;
        $order->postcode =   $request->postcode;
        $order->email =  $email;

        $order->sub_total =  $subtotal;
        $order->vat =   $subtotal * 0.07;
        $order->total_cost =  $subtotal * 1.07;
        $order->save();

        foreach($cart as $item){
           $product =  new relate_order_product();
           $product->purchase_order_id = $order->id;
           $product->product_id =  $item['id'];
           $product->amount = $item['amount'];
           $product->price = $item['price'];
           $product->save();
        }
        session()->forget('cart');
        
       // return redirect('/security')->with("success",'อัพเดท password แล้ว');
        return redirect('/order_detail/'.$order->id)->with("success",'คำสั่งซื้อสำเร็จ');
    }

    public function cancel_order(Request $request, $id){
        $purchase_order = purchase_order::where('user_id', session()->get('user_id'))
        ->where('id', $id)
        ->first();
        if(isset($purchase_order)){
            $purchase = purchase_order::find($id);
            $purchase->status = 4;
            $purchase->save();
        }
        return redirect('/purchase_history');
    }
    public function request_solution(Request $request){

        // "name" => "213"
        // "email" => "sornphet.p55555@gmail.com"
        // "solution_name" => "AUTO BRAZING"
        // "detail" => "213asdmlsad"
        // dd($request->all());
        //TODO: send email
        
        $quatation = new quatation();
        if(session()->has('logined')) { 
            $quatation->user_id = session()->get('user_id');            
        }
        $quatation->name =   $request->name;
        $quatation->email =   $request->email;
        $quatation->detail =   $request->detail;
        $quatation->solution_id =   $request->id;
        $quatation->phone = $request->phone;
        $quatation->status = 0; 
        $quatation->save();
        return back()->with("success",'ดำเนินการส่งใบเสนอราคาแล้ว กรุณารอการติดต่อกลับค่ะ');
    }

    

    public function upload_pay_slip(Request $request){
        try{
            /* check filename */
            $image = $request->file('file');
            // dd( $request->file('file'));
            $fileClient = $image->getClientOriginalName();        
            $splitName = explode("_",$fileClient);
            $fileImgName = $splitName[0];

            /* get date */
            $date = new \Carbon\Carbon;
            $dateNow = $date->now()->format('ymd_His'); 
                            
            /* re name to increate number of file */
            $imageName = $dateNow."_".uniqid().'.'. $image->extension();

            /* put in public */
            $path = getcwd(); /* This code can use in real server and local host*/        
            $image->move($path."/imgs/pay_slip/", $request->id."_".$imageName); 
            

            $purchase_order = purchase_order::find($request->id);
            $purchase_order->img_pay_slip = $request->id."_".$imageName;
            $purchase_order->save();
            // $data_picture = new product_picture();
            // $data_picture->product_id = $request->id;
            // $data_picture->name = $imageName;

            // if($request->type == "product_image") {
            //     $data_picture->type = 1;
            // }else if($request->type == "product_spec"){
            //     $data_picture->type = 2;
            // }else{
            //     $data_picture->type = 0;
            // }
            
            // $data_picture->save();

        }catch(Exception $ex) {           
            return back()->with("error","error ".$ex->getMessage());
        }

        /* return to json */
        return back()->with("success",'อัพโหลดรูปสำเร็จ');
    }
    

    



    public function test_login(Request $request)
    {
        session()->put('user_id','1');
        return redirect('/');
    }

    public function logout(Request $request)
    {
        session()->forget('user_id');
        session()->forget('username');
        session()->forget('user_type');
        session()->forget('email');
        session()->forget('level');
        session()->forget('logined');
        return redirect('/');
    }
    

    
    
    
    /* Internal function */
    public static function getView($request ,$subData= null){  
        $name = $request->route()->getActionMethod();
        // if(isset($request->msg)){
        //     self::setError('login_error',$request->msg);
        //     return redirect('/');
        // }

        if($name == 'blog'){
           
            $return = view('frontend/blog');            
        }else{
           $return = view('frontend/'.$name);
        }

        $myContent = self::getMyContent($name, $subData, $request);
        if (is_array($myContent)) {
            $return->with($myContent);
        }
        $return->with(self::getWebInformation($name,$subData));

        return  $return;

    }

    public static function getWebInformation($name=null,$subData='default'){
        $agent_name = 'default';
        if(env('AGENT_NAME')){
            $agent_name = env('AGENT_NAME');
        }
        // $blogObj = fn_blog::getBlog($agent_name, $subData);
        // if(false == $blogObj['is_blog']){
        //     $seo = new f_seoControl;
        //     $blogObj['seo_title'] = $seo->getTitle();
        //     $blogObj['seo_description'] = $seo->getDescription();
        // }
        $data = [
            // 'seo_title' => $blogObj['seo_title'],
            // 'seo_description' => $blogObj['seo_description'],
            // 'content' => $blogObj['content'],
            'banner' => self::$banner,
            'isLogin' => self::isLogin(),
            'sizeOfCart' => self::getCountCart(),
            'login_error' => self::getError('login_error'),
            'menuList' => self::getMenu(),
            'mainPath' => env('MAIN_PATH_API'),
            'appPath' => env('APP_URL'),
            'next_path' => env('MAIN_PATH_API'),
            'isBlog' => ($name == 'blog'),
            'pageName' => $name,
            'detailPage' => self::getMenu($name),
            'agent_name' => env('AGENT_NAME'),
            'google_meta' => env('GOOGLE_META'),     
        ];
        if(session()->has('first_login')){
            $data['first_login'] = true;
            session()->forget('first_login');
        }
        return $data;
    }

    public static function setError($key, $err){
        session()->put($key,$err);
    }

    public static function getError($key){
        $err = session()->get($key);
        session()->forget($key);
        return $err;
    }

    public static function getMenu($name=null){
       
        if($name){
            if(isset(self::$menu[$name])){
                return self::$menu[$name];
            }else{
                return self::$menu['home'];
            }
        }else{
            return  self::$menu;
        }
        
    }

    public static function getMyContent($name, $subData = null, $request = null)
    {
        // if ($name == self::$menu['home']['pageName']) { 
           
        //     // return $data;
        // }
        // else if ($name == self::$menu['blogs']['pageName']) { 
        //     // $data['myContent'] = fn_blog::getBlogsList(env('AGENT_NAME'));
        //     // return $data;
        // }
        if ($name == self::$menu['home']['pageName']) { 
            $data['blogs'] = blog::select('id', 'title', 'description', 'img', 'created_at')
            ->where('status',1)
            ->orderBy('id', 'asc')
            ->limit(4)
            ->get();

            $data['solutions'] = solution::select('solution.id','solution.name','solution.about', DB::raw('MIN(solution_picture.name) as img'))
            ->leftjoin('solution_picture', 'solution.id', '=' , 'solution_picture.solution_id')
            ->where('solution.status',1)
            ->groupBy('solution.id', 'solution.name', 'solution.about')
            ->limit(5)
            ->get();

            $bestSellerIds = [40, 47, 49, 51, 53, 54];
            $bestSellerFallbacks = [
                40 => [
                    'id' => 40,
                    'original_price' => 0,
                    'sale_price' => 0,
                    'about' => 'เครื่องเติมอากาศไดอะแฟรมประสิทธิภาพสูง Made in Japan ออกแบบสำหรับการใช้งานต่อเนื่อง ทนทาน เสียงรบกวนต่ำเพียง 32 dB ประหยัดพลังงาน 27W อัตราการไหลลม 40 L/min',
                    'name' => 'FujiMAC 40RⅡ',
                    'img' => 'fujimac_40r2_thumb.png',
                ],
                47 => [
                    'id' => 47,
                    'original_price' => 0,
                    'sale_price' => 0,
                    'about' => 'เครื่องเติมอากาศ MAC250RII ผลิตและนำเข้าจากประเทศญี่ปุ่น ด้วยวัสดุคุณภาพสูง อัตราลม 250L/min แรงดัน 20 kPa กำลังไฟฟ้า 186 W ระดับเสียง 48 db',
                    'name' => 'FujiMAC 250RⅡ',
                    'img' => 'MAC250RII.png',
                ],
                49 => [
                    'id' => 49,
                    'original_price' => 0,
                    'sale_price' => 0,
                    'about' => 'แอคชูเอเตอร์ขับเคลื่อนด้วยบอลสกรูอุตสาหกรรม TOYO GTH Series ความแม่นยำสูง ±0.005 มม. โครงสร้างแข็งแกร่ง รองรับงานหนัก',
                    'name' => 'GTH Series Ball Screw Actuator',
                    'img' => 'GTH8@2x.webp',
                ],
                51 => [
                    'id' => 51,
                    'original_price' => 0,
                    'sale_price' => 0,
                    'about' => 'กระบอกสูบไฟฟ้าลิเนียร์แอคชูเอเตอร์แบบแท่งลูกสูบ Rod Type Actuator ระยะชัก 50-600 มม. รับน้ำหนักสูงสุด 40 กก.',
                    'name' => 'Rod Type Actuator (Electric Piston Actuator)',
                    'img' => 'Y-SERIES.png',
                ],
                53 => [
                    'id' => 53,
                    'original_price' => 0,
                    'sale_price' => 0,
                    'about' => 'แอคชูเอเตอร์แบบมีมอเตอร์และไดร์ฟเวอร์ในตัว TOYO CGTH Series กะทัดรัด ประหยัดพื้นที่ ปิดลูปแม่นยำระดับไมครอน',
                    'name' => 'CGTH Series Motor Integrated Actuators',
                    'img' => 'CGTH5@2x.webp',
                ],
                54 => [
                    'id' => 54,
                    'original_price' => 0,
                    'sale_price' => 0,
                    'about' => 'มือจับไฟฟ้าความเร็วสูง TOYO CHG2 Series ควบคุมแรงจับได้แม่นยำ ขนาดกะทัดรัด น้ำหนักเบา ความแม่นยำ ±0.05 มม.',
                    'name' => 'CHG2 Series Electric Gripper',
                    'img' => 'CHG2@2x.webp',
                ],
            ];

            $dbBestSellers = product::select(
                    'product.id',
                    'product.original_price',
                    'product.sale_price',
                    'product.about',
                    'product.name',
                    'product.created_at',
                    'product_picture.name as img'
                )
                ->leftJoin('product_picture', function ($join) {
                    $join->on('product_picture.product_id', '=', 'product.id')
                         ->where('product_picture.type', '=', 1);
                })
                ->whereIn('product.id', $bestSellerIds)
                ->groupBy('product.id')
                ->get()
                ->keyBy('id');

            $bestSellers = [];
            foreach ($bestSellerIds as $pid) {
                if ($dbBestSellers->has($pid)) {
                    $row = $dbBestSellers->get($pid)->toArray();
                    if (empty($row['img']) && isset($bestSellerFallbacks[$pid])) {
                        $row['img'] = $bestSellerFallbacks[$pid]['img'];
                    }
                    $bestSellers[] = $row;
                } elseif (isset($bestSellerFallbacks[$pid])) {
                    $bestSellers[] = $bestSellerFallbacks[$pid];
                }
            }
            $data['product'] = $bestSellers;

            // dd($data['product']);

             return $data;
        }
        else if ($name == 'purchase_history') {
            $data['purchase_history'] = purchase_order::where('user_id', session()->get('user_id'))->get();
            // dd($data['purchase_history']);


            return $data;
        }
        else if ($name == 'downloads') {
            $userId = session()->get('user_id');
            $user = $userId ? users::select('level')->where('id', $userId)->first() : null;
            $level = $user ? ($user->level ?? 1) : 1;
            $data['link_program'] = link_program::where('level', '<=', $level)->get();
            return $data;
        }
        else if ($name == 'order_detail') {

            $data['purchase_order'] = purchase_order::find($subData);
            $data['relate_order_product'] = relate_order_product::where('purchase_order_id', $subData)->get();
            // dd($data['relate_order_product']);
            $product_id = [];
            $cart = [];
            foreach( $data['relate_order_product'] as $item){
                $product_id[] = $item['product_id'];
                $cart[$item['product_id']] = $item;
            }
            $data['cart'] =   $cart;
            $data['product'] = product::select('product.id',
            'product.original_price', 
            'product.sale_price',
            'product.about',
             'product.name',
             'product.created_at',
             'product_picture.name as img'  )
            ->leftjoin('product_picture', 'product_picture.product_id', '=' , 'product.id')
            ->where('product_picture.type',1)
            ->whereIn('product.id', $product_id)
            ->groupBy('product.id')
            ->get();

            return $data;
        }
        else if ($name == 'profile') {
            $data['email'] = session()->get('email');
            if(empty($data['email']) && session()->has('user_id')){
                $user = users::find(session()->get('user_id'));
                if($user && !empty($user->email)){
                    $data['email'] = $user->email;
                    session(['email' => $user->email]);
                }
            }
            $data['address'] = address::where('user_id', session()->get('user_id') )->first();
            return $data;
        }
        
        else if ($name == 'checkout') {
            // dd(session()->all());
            $data['subtotal'] = 0;
            if(session()->has('cart')){
                $cart =  session()->get('cart');
            }else{
                $cart = [];
            }
            $product_id = [];
            foreach($cart as $item){
                $product_id[] = $item['id'];
            }

            $product = product::select('product.id',
            'product.sale_price'  )
            ->whereIn('product.id', $product_id)
            ->groupBy('product.id')
            ->get();

           foreach($product as $item){
                $data['subtotal']  += $item['sale_price'] * $cart[$item['id']]['amount'];
            }

            $data['address']  = address::where('user_id', session()->get('user_id'))->first();
            $data['email'] = session()->get('email');
            if(empty($data['email']) && session()->has('user_id')){
                $user = users::find(session()->get('user_id'));
                if($user && !empty($user->email)){
                    $data['email'] = $user->email;
                    session(['email' => $user->email]);
                }
            }
            return $data;
        }
        else if ($name == 'cart') {

            if(session()->has('cart')){
                $cart =  session()->get('cart');
            }else{
                $cart = [];
            }
            $product_id = [];
            foreach($cart as $item){
                $product_id[] = $item['id'];
            }
            $data['product'] = product::select('product.id',
            'product.original_price', 
            'product.sale_price',
            'product.about',
             'product.name',
             'product.created_at',
             'product_type.id as product_type_id',
             'product_type.name as product_type_name', 
             'product_category.id as product_category_id', 
             'product_category.name as product_category_name',
             'product_brand.id as product_brand_id', 
             'product_brand.name as product_brand_name',
             'product_picture.name as img'  )
           ->leftjoin('product_type', 'product_type.id', '=' , 'product.product_type_id')
           ->leftjoin('product_category', 'product_category.id', '=' , 'product.product_category_id')
           ->leftjoin('product_brand', 'product_brand.id', '=' , 'product.product_brand_id')
           ->leftjoin('product_picture', 'product_picture.product_id', '=' , 'product.id')
           ->where('product_picture.type',1)
           ->whereIn('product.id', $product_id)
           ->groupBy('product.id')
           ->get();
           $data['cart'] = $cart;
        //    dd($data['cart'][3]['amount']);
           return $data;
        }
        
        else if ($name == 'products') {
            $data['product_type'] = product_type::select('id', 'name')
            ->get();

            $data['product_brand'] = product_brand::select('id', 'name')
            ->get();

            $data['product'] = product::select('product.id',
             'product.original_price', 
             'product.sale_price',
              'product.name',
              'product.created_at',
              'product_type.id as product_type_id',
              'product_type.name as product_type_name', 
              'product_category.id as product_category_id', 
              'product_category.name as product_category_name',
              'product_brand.id as product_brand_id', 
              'product_brand.name as product_brand_name',
              'product_picture.name as img'  )
            ->leftjoin('product_type', 'product_type.id', '=' , 'product.product_type_id')
            ->leftjoin('product_category', 'product_category.id', '=' , 'product.product_category_id')
            ->leftjoin('product_brand', 'product_brand.id', '=' , 'product.product_brand_id')
            ->leftjoin('product_picture', 'product_picture.product_id', '=' , 'product.id')
            ->where('product_picture.type',1)
            ->groupBy('product.id')
            ->orderBy('product.id', 'desc')
            ->get();

            // dd($data['product']);

            

            return $data;
        }
        else if ($name == 'product') {
            $data['product'] = product::select('product.*',
              'product_type.id as product_type_id',
              'product_type.name as product_type_name', 
              'product_category.id as product_category_id', 
              'product_category.name as product_category_name',
              'product_brand.id as product_brand_id', 
              'product_brand.name as product_brand_name' 
              )
            ->leftjoin('product_type', 'product_type.id', '=' , 'product.product_type_id')
            ->leftjoin('product_category', 'product_category.id', '=' , 'product.product_category_id')
            ->leftjoin('product_brand', 'product_brand.id', '=' , 'product.product_brand_id')
            ->where('product.id', $subData)
            ->first();

               /* get image */
        $data['images'] = product_picture::where('product_id',$subData)
        ->where('type',1)
        ->get();
        
        $data['specs'] = product_picture::where('product_id',$subData)
        ->where('type',2)
        ->get();

            //  dd(  $data['product'],  $data['images']  , $data['specs']  );

        
            return $data;
        }
        else if ($name == 'solutions') {
            
            //Page no.
            $offset_size = 0;
            $page = 1;
            if(isset($request['page'])){
                if($request['page'] > 0){
                    $offset_size = $request['page'] - 1;
                    $page = $request['page'];
                }
            }
            // dd( $offset_size );
            //limit per page
            $pase_size = 5;
            //Content
            $data['myContent'] = solution::select('solution.id','solution.name','solution.about', DB::raw('MIN(solution_picture.name) as img'))
            ->leftjoin('solution_picture', 'solution.id', '=' , 'solution_picture.solution_id')
            ->where('solution.status',1)
            ->groupBy('solution.id', 'solution.name', 'solution.about')
            ->limit($pase_size)
            ->offset( $offset_size * $pase_size)
            ->get();

            //Total size
            $totalCount = solution::where('status',1)->count();
            $data['totalPage'] = max(1, (int) ceil($totalCount / $pase_size));

            //currentPage
            $data['currentPage'] =  $page;
            $data['pageSize'] =  $pase_size;

            //  dd($data['totalPage']);
            // $data['myContent'] = null;
            return $data;
        }else if ($name == 'solution') {
            // dd($subData);
            $data['myContent'] = solution::select('solution.id','solution.name','solution.about','solution.description','solution.price','solution_picture.name as img')
            ->leftjoin('solution_picture', 'solution.id', '=' , 'solution_picture.solution_id')
            ->where('status',1)
            ->where('solution.id',$subData)
            ->first();
            // dd($data['myContent']);
            return $data;
        }else if ($name == 'blogs') {

            $search_text = null;
            //Page no.
            $offset_size = 0;
            $page = 1;
            if(isset($request['page'])){
                if($request['page'] > 0){
                    $offset_size = $request['page'] - 1;
                    $page = $request['page'];
                }
            }
            // dd( $offset_size );
            //limit per page
            $pase_size = 5;
            //Content
            $blogQuery = blog::where('status', 1);
            if(isset($request['search_text']) && trim($request['search_text']) !== ''){
                $search_text = trim($request['search_text']);
                $blogQuery->where(function($query) use ($search_text) {
                    $query->where('blog.title', 'like', '%'.$search_text.'%')
                          ->orWhere('blog.description', 'like', '%'.$search_text.'%')
                          ->orWhere('blog.content', 'like', '%'.$search_text.'%');
                });
            }
            $totalCount = (clone $blogQuery)->count();
            $data['myContent'] = (clone $blogQuery)
                ->select('id', 'title', 'description', 'img', 'created_at')
                ->limit($pase_size)
                ->offset($offset_size * $pase_size)
                ->get();
            //Total size
            $data['totalPage'] = $totalCount > 0 ? (int) ceil($totalCount / $pase_size) : 0;

            //currentPage
            $data['currentPage'] =  $page;
            $data['pageSize'] =  $pase_size;
            $data['search_text'] =  $search_text;
            return $data;
            // dd($data);
        }else if ($name == 'blog') {
            
            $data['myContent'] = blog::select('*')
            ->where('status',1)
            ->where('id',$subData)
            ->first();

            
            return $data;
        }
        return null;
    }

    

    public static function getCountCart(){
        $total = 0;
        if(session()->has('cart')){
            $cart =  session()->get('cart');
            $total = sizeof( $cart );
        }
        return $total;
    }


    public static function isLogin(){
        return session()->has('user_id');
    }
}
