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
use App\Mail\RequestQuoteMail;
use App\Services\OrderTrackingService;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;

/**
 * Controller หลักฝั่งหน้าเว็บไซต์ลูกค้า (Frontend) ของ DuckRiders
 * ครอบคลุมหน้าแสดงเนื้อหา (Home, สินค้า, โซลูชัน, บทความ, เกม), ระบบสมาชิก (Login/Register/ลืมรหัสผ่าน/โปรไฟล์),
 * ตะกร้าสินค้า/สั่งซื้อ/อัปโหลดสลิป, ระบบขอใบเสนอราคาหลายรายการ และติดตามสถานะคำสั่งซื้อ
 */
class fn_page_control extends BaseController
{
    use AuthorizesRequests, DispatchesJobs, ValidatesRequests;

    // แผนที่เมนูหลักฝั่งหน้าบ้าน (ใช้กำหนด pageName, ชื่อไทย/อังกฤษ และลิงก์ให้ทุก View)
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
            'request_quote' => [ 'activeBanner' => false,'pageName'=> 'request_quote',  'name_eng' => 'request_quote',   'name_th' => 'ขอใบเสนอราคา' , 'link' => '/request-quote'],   
            'checkout' => [ 'activeBanner' => false,'pageName'=> 'checkout',  'name_eng' => 'checkout',   'name_th' => 'ชำระเงิน' , 'link' => '/checkout'],   
            'terms' => [ 'activeBanner' => false,'pageName'=> 'terms',  'name_eng' => 'terms',   'name_th' => 'ข้อกำหนดและเงื่อนไข' , 'link' => '/terms'],
            'privacy' => [ 'activeBanner' => false,'pageName'=> 'privacy',  'name_eng' => 'privacy',   'name_th' => 'นโยบายความเป็นส่วนตัว' , 'link' => '/privacy'],
            '404' => [ 'activeBanner' => false,'pageName'=> '404',  'name_eng' => '404',   'name_th' => 'ไม่พบหน้าที่ต้องการ' , 'link' => '/'],
        ];

    // รายการรูปแบนเนอร์หลักสำหรับหน้าแรก
    private static $banner = [
            "/frontend/img/banner_main2.png",
            "/frontend/img/banner_main.jpg",
            "/frontend/img/Banner-02.jpg",
            "/frontend/img/Banner-03.jpg",
            "/frontend/img/Banner-04.jpg",
            "/frontend/img/Banner-05.jpg",
        ];

    /** หน้าแรกของเว็บไซต์ */
    public function home(Request $request)
    {
        return self::getView($request, null);
    }
    /** หน้ารายละเอียดสินค้าตาม id */
    public function product(Request $request, $id)
    {
        return self::getView($request, $id);
    }
    /** หน้ารวมสินค้าทั้งหมด (พร้อม 301 redirect จาก type=19 เดิมไปยัง type=shirota เพื่อ SEO) */
    public function products(Request $request)
    {
        $rawType = strtolower(trim((string) $request->query('type', '')));
        $rawCat = strtolower(trim((string) $request->query('category', '')));
        if ($rawType === '19' || ($rawType === '' && $rawCat === '19')) {
            $query = $request->query();
            $query['type'] = 'shirota';
            unset($query['category']);
            return redirect('/products?' . http_build_query($query), 301);
        }
        return self::getView($request, null);
    }
    /** หน้ารายละเอียดเครื่องจักร/โซลูชันตาม id */
    public function solution(Request $request, $id)
    {
        return self::getView($request, $id);
    }
    /** หน้ารวมเครื่องจักร/โซลูชันทั้งหมด */
    public function solutions(Request $request)
    {
        return self::getView($request, null);
    }
    /** หน้าบริการวิศวกรรม */
    public function service(Request $request)
    {
        return self::getView($request, null);
    }
    /** หน้าติดต่อเรา */
    public function contact(Request $request)
    {
        return self::getView($request, null);
    }
    /** หน้ารวมบทความทั้งหมด */
    public function blogs(Request $request)
    {
        return self::getView($request, null);
    }
    /** หน้าอ่านบทความตาม id (หรือ slug 'fujimac_drd', 'ElectricActuator') */
    public function blog(Request $request, $id)
    {
        if (is_string($id) && strcasecmp($id, 'ElectricActuator') === 0 && $id !== 'ElectricActuator') {
            return redirect('/blog/ElectricActuator', 301);
        }
        return self::getView($request, $id);
    }
    /** หน้าเล่นเกม FujiMAC Air Flow (แสดงผ่าน wrapper layout พร้อมข้อมูล SEO) */
    public function fujimac_air_flow(Request $request)
    {
        return view('frontend.games.wrapper', array_merge(self::getWebInformation('games'), [
            'pageName' => 'game',
            'gameSlug' => 'fujimac-air-flow',
            'gameTitle' => 'FujiMAC Air Flow',
            'seoTitle' => 'FujiMAC Air Flow — เกมต่อสายยางเติมอากาศ | Duck Riders',
            'seoDesc' => 'ทดลองเล่นเกม 2D Puzzle ต่อสายยางเติมอากาศจากปั๊มลม FujiMAC พร้อมระบบจำลองแรงดันลมแบบเรียลไทม์ 5 ด่าน',
            'embedUrl' => url('/games/embed/fujimac-air-flow'),
            'maxWidth' => '960px',
            'frameBg' => '#eef3f8',
        ]));
    }
    /** หน้าเล่นเกม FujiMAC Match & Pull (แสดงผ่าน wrapper layout พร้อมข้อมูล SEO) */
    public function fujimac_match_pull(Request $request)
    {
        return view('frontend.games.wrapper', array_merge(self::getWebInformation('games'), [
            'pageName' => 'game',
            'gameSlug' => 'fujimac-match-pull',
            'gameTitle' => 'FujiMAC Match & Pull',
            'seoTitle' => 'FujiMAC Match & Pull — เกมสลับเพชรลากสายลมฟูจิแมค | Duck Riders',
            'seoDesc' => 'ทดลองเล่นเกม 2D Puzzle สลับเพชรลากสายลมเติมอากาศจากปั๊มลม FujiMAC พร้อมโหมดเทอร์โบ',
            'embedUrl' => url('/games/embed/fujimac-match-pull'),
            'maxWidth' => '780px',
            'frameBg' => '#0f172a',
        ]));
    }
    /** View ตัวเกม FujiMAC Air Flow แบบฝังใน iframe */
    public function fujimac_air_flow_embed(Request $request)
    {
        return view('frontend.games.fujimac_air_flow');
    }
    /** View ตัวเกม FujiMAC Match & Pull แบบฝังใน iframe */
    public function fujimac_match_pull_embed(Request $request)
    {
        return view('frontend.games.fujimac_match_pull');
    }
    /** หน้าตะกร้าสินค้า */
    public function cart(Request $request, $name = null)
    {
        return self::getView($request, $name);
    }
    /** หน้าขอใบเสนอราคา (รองรับเลือกสินค้าไม่มีราคาและโซลูชันหลายรายการ) */
    public function request_quote(Request $request)
    {
        return self::getView($request, null);
    }
    /** หน้าสรุปรายการและกรอกข้อมูลสั่งซื้อ (Checkout) */
    public function checkout(Request $request, $name = null)
    {
        return self::getView($request, $name);
    }
    /** หน้าเกี่ยวกับเรา */
    public function about(Request $request, $name = null)
    {
        return self::getView($request, $name);
    }

    /** หน้าโปรไฟล์สมาชิก */
    public function profile(Request $request)
    {
        return self::getView($request, $name = null);
    }
    /** หน้าตั้งค่าความปลอดภัย/เปลี่ยนรหัสผ่านสมาชิก */
    public function security(Request $request)
    {
        return self::getView($request, null);
    }
    /**
     * หน้าประวัติการสั่งซื้อและค้นหาสถานะคำสั่งซื้อ/ใบเสนอราคา
     * หากเรียกแบบ JSON/AJAX จะคืนข้อมูลค้นหาและประวัติผ่าน OrderTrackingService ทันที
     */
    public function purchase_history(Request $request)
    {
        if ($request->expectsJson()) {
            $trackingService = new OrderTrackingService();
            $searchCode = trim((string) $request->query('code', $request->query('q', '')));
            $userId = session()->has('logined') ? (int) session()->get('user_id', 0) : 0;
            $userEmail = session()->has('logined') ? (string) session()->get('email', '') : '';
            $results = ($searchCode !== '')
                ? $trackingService->searchByCode($searchCode, $userId > 0 ? $userId : null)
                : [];
            $history = $trackingService->getMemberHistory($userId, $userEmail);

            return response()->json([
                'ok' => true,
                'code' => $searchCode,
                'has_searched' => ($searchCode !== ''),
                'results' => $results,
                'orders' => $history['orders'],
                'quotations' => $history['quotations'],
            ]);
        }

        return self::getView($request, null);
    }
    /** หน้ารายละเอียดคำสั่งซื้อตาม id */
    public function order_detail(Request $request,$id)
    {
        return self::getView($request, $id);
    }
    /** หน้าดาวน์โหลดโปรแกรมและเอกสารตามระดับสมาชิก (level) */
    public function downloads(Request $request)
    {
        return self::getView($request, null);
    }

    /**
     * ดาวน์โหลดไฟล์ PDF ใบเสนอราคาสำหรับสมาชิกที่เป็นเจ้าของเอกสารเท่านั้น
     * ตรวจสิทธิ์เทียบทั้ง user_id และอีเมลก่อนส่งไฟล์กลับ
     */
    public function download_quotation_pdf($id, Request $request)
    {
        if (!self::isLogin()) {
            return redirect('/')->with('login_error', 'กรุณาเข้าสู่ระบบเพื่อดาวน์โหลดใบเสนอราคา');
        }
        $quote = quatation::where('id', $id)->first();
        if (!$quote || empty($quote->pdf_path)) {
            abort(404, 'ไม่พบไฟล์ใบเสนอราคา');
        }
        $userId = (int) session()->get('user_id', 0);
        $userEmail = strtolower(trim((string) session()->get('email', '')));
        $quoteEmail = strtolower(trim((string) ($quote->email ?? '')));
        if ((int) $quote->user_id !== $userId && ($userEmail === '' || $quoteEmail !== $userEmail)) {
            abort(403, 'ไม่มีสิทธิ์เข้าถึงใบเสนอราคานี้');
        }
        $fullPath = public_path($quote->pdf_path);
        if (!is_file($fullPath)) {
            abort(404, 'ไม่พบไฟล์ PDF บนเซิร์ฟเวอร์');
        }
        $qtCode = $quote->quote_number ?: ('QT-' . str_pad((string) $quote->id, 5, '0', STR_PAD_LEFT));
        $safeName = (preg_replace('/[^A-Za-z0-9_-]/', '', $qtCode) ?: 'quotation') . '.pdf';
        return response()->download($fullPath, $safeName, ['Content-Type' => 'application/pdf']);
    }

    /** ทำเครื่องหมายแจ้งเตือนของสมาชิกเป็นอ่านแล้ว (รองรับระบุ id เดียว หรือ 'all') */
    public function mark_notification_read($id, Request $request)
    {
        if (!self::isLogin()) {
            return response()->json(['ok' => false, 'message' => 'Unauthorized'], 401);
        }
        $userId = (int) session()->get('user_id', 0);
        if (\Illuminate\Support\Facades\Schema::hasTable('customer_notifications')) {
            if ($id === 'all') {
                \App\Models\CustomerNotification::where('user_id', $userId)
                    ->where('is_read', false)
                    ->update(['is_read' => true, 'read_at' => now()]);
            } else {
                \App\Models\CustomerNotification::where('id', (int) $id)
                    ->where('user_id', $userId)
                    ->update(['is_read' => true, 'read_at' => now()]);
            }
        }
        return response()->json(['ok' => true]);
    }
    /** หน้าข้อกำหนดและเงื่อนไขการใช้งาน */
    public function terms(Request $request)
    {
        return self::getView($request, null);
    }
    /** หน้านโยบายความเป็นส่วนตัว */
    public function privacy(Request $request)
    {
        return self::getView($request, null);
    }


    
    /**
     * เข้าสู่ระบบสมาชิกหน้าเว็บ (user_type = 1, status = 1)
     * รองรับทั้งการอัปเกรดรหัสผ่านจาก SHA-256 เดิมเป็น Bcrypt อัตโนมัติ และคืนผลลัพธ์ได้ทั้ง Redirect และ JSON
     */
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
                        // หากยังเก็บรหัสผ่านแบบ SHA-256 เดิมไว้ จะอัปเกรดเป็น Bcrypt ให้อัตโนมัติทันทีที่ล็อกอินผ่าน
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
                        if ($request->expectsJson()) {
                            return response()->json([
                                'ok' => true,
                                'redirect' => url()->previous(),
                            ]);
                        }
                        return redirect()->back();
                    }else{
                        $errMsg = __('commerce.messages.login_err');
                        if ($request->expectsJson()) {
                            return response()->json([
                                'ok' => false,
                                'message' => $errMsg,
                            ], 401);
                        }
                        return redirect()->back()->with("login_err", $errMsg);
                    }                
                }
                if ($request->expectsJson()) {
                    return response()->json([
                        'ok' => false,
                        'message' => __('commerce.messages.login_required'),
                    ], 422);
                }
            }
            return redirect("/");
        }else{
            if ($request->expectsJson()) {
                return response()->json([
                    'ok' => true,
                    'redirect' => url('/'),
                ]);
            }
            return redirect("/");
        }
        return redirect('/');
    }

    /**
     * สมัครสมาชิกใหม่ (สร้างสถานะ status = 0 รอยืนยันอีเมล และส่งลิงก์ยืนยันผ่าน b_mailController::sendMailRegister)
     */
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
                                return redirect("/")->with("register_err", __('commerce.messages.register_email_exists'));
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
                                    return redirect("/")->with("register_success", __('commerce.messages.register_success'));
                                }else{
                                    return redirect("/")->with("register_err", __('commerce.messages.forgot_email_missing'));
                                }
                                // return redirect("/");
                            }else{
                                return redirect("/")->with("register_err", __('commerce.messages.login_err'));
                            } 
                        }else{
                            return redirect("/")->with("register_err", __('commerce.messages.register_pw_mismatch'));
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
    /**
     * แจ้งลืมรหัสผ่าน: จำกัดการส่งซ้ำทุก 5 นาที (ใช้คอลัมน์ email_verified_at เก็บเวลาส่งล่าสุด)
     * สุ่มรหัสผ่านใหม่ 8 ตัวอักษร บันทึกแบบ Hash และส่งทางอีเมลให้ผู้ใช้
     */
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
                            return redirect("/")->with("forget_err", __('commerce.messages.forgot_email_missing'));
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
                            return redirect("/")->with("forget_success", __('commerce.messages.forgot_sent'));
                        }else{
                            return redirect("/")->with("forget_err", __('commerce.messages.forgot_email_missing'));
                        }                       
                    
                    }catch(Exception $ex) {
                        
                        return redirect('/')->with("forget_err",$ex->getMessage());
                    }
                }
            }
        }
        return redirect("/")->with("forget_err","password ไม่ตรงกัน");
    }
    /** สุ่ม string ตัวอักษรอังกฤษและตัวเลขตามความยาวที่กำหนด (ใช้สร้างรหัสผ่านใหม่ชั่วคราว) */
    function generateRandomString($length = 10) {
        $characters = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
        $randomString = '';
    
        for ($i = 0; $i < $length; $i++) {
            $randomString .= $characters[rand(0, strlen($characters) - 1)];
        }
    
        return $randomString;
    }
    /** เพิ่มสินค้าเข้าตะกร้าใน session (รองรับทั้ง AJAX JSON และ POST form ปกติ) */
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
                            'message' => __('frontend.toast.added_to_cart'),
                            'cartCount' => self::getCountCart(),
                            'itemAmount' => $cart[$request->id]['amount']
                        ]);
                    }

                    return redirect()->back()->with('cart_success', __('frontend.toast.added_to_cart'));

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

    /** อัปเดตจำนวนสินค้าทั้งหมดในตะกร้าจากฟอร์มหน้า /cart แล้วส่งต่อไปยังหน้า /checkout */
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
    

    /** ลบสินค้าออกจากตะกร้าใน session ตาม product id แล้วกลับหน้า /cart */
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
    /** บันทึกข้อมูลชื่อ เบอร์โทร และที่อยู่จัดส่งลงทั้งตาราง address และตาราง users */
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

        return redirect('/profile')->with("success", __('commerce.messages.profile_saved'));
        // return redirect('/profile');
    }

    /** เปลี่ยนรหัสผ่านของสมาชิกที่ล็อกอินอยู่ (หน้า /security) */
    public function update_password(Request $request)
    {
        if(isset($request->password) &&isset($request->confirm_password) ){
            if($request->password == $request->confirm_password){
                $user = users::where('id', session()->get('user_id'))->first();
                if (!$user) {
                    return redirect('/security')->with("error", __('commerce.messages.login_first'));
                }
                $user->password = Hash::make($request->password);
                $user->save();
                return redirect('/security')->with("success", __('commerce.messages.password_saved'));
            }else{
                return redirect('/security')->with("error", __('commerce.messages.password_mismatch'));
            }
        }
        return redirect('/security');
    }
    
    /**
     * ยืนยันการสั่งซื้อจากหน้า /checkout:
     * คำนวณราคาจริงจากตาราง product ฝั่งเซิร์ฟเวอร์ (ไม่เชื่อราคาจาก client), รองรับสร้างบัญชีสมาชิกใหม่พร้อมสั่งซื้อ,
     * คิด VAT 7%, สร้างเลขที่ PO-00001, บันทึกรายการใน relate_order_product และล้างตะกร้าใน session
     */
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

        // กำหนดรายการและยอดเงินจริงจาก DB เสมอ (ไม่รับราคาจากฝั่ง client เพื่อป้องกันการแก้ไขราคา)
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
                return back()->with("error", __('commerce.messages.register_email_exists'));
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
                return redirect("/checkout")->with("error", __('commerce.messages.login_err'));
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
            return redirect('/checkout')->with("error", __('commerce.messages.login_required'));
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
        if (empty($order->order_number)) {
            $order->order_number = 'PO-' . str_pad((string) $order->id, 5, '0', STR_PAD_LEFT);
            $order->save();
        }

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
        return redirect('/order_detail/'.$order->id)->with("success", __('commerce.messages.quote_sent'));
    }

    /** ยกเลิกคำสั่งซื้อของสมาชิกที่เป็นเจ้าของเท่านั้น (เปลี่ยน status เป็น 4) */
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
    /** บันทึกคำขอใบเสนอราคาสำหรับโซลูชัน/เครื่องจักรรายการเดียว (quote_type = solution) */
    public function request_solution(Request $request){
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:64',
            'detail' => 'nullable|string|max:5000',
            'id' => 'nullable|integer',
        ]);

        $quatation = new quatation();
        if(session()->has('logined')) { 
            $quatation->user_id = session()->get('user_id');            
        }
        $quatation->name = trim((string) $request->name);
        $quatation->email = trim((string) $request->email);
        $quatation->detail = trim((string) $request->input('detail', ''));
        $quatation->solution_id = (int) $request->input('id', 0);
        $quatation->phone = trim((string) $request->phone);
        $quatation->quote_type = 'solution';
        $quatation->status = 0; 
        $quatation->save();
        $quatation->quote_number = 'QT-' . str_pad((string) $quatation->id, 5, '0', STR_PAD_LEFT);
        $quatation->save();
        return back()
            ->with("success", __('commerce.messages.quote_sent') . ' (' . $quatation->quote_number . ')')
            ->with('solution_quote_success', [
                'ref' => $quatation->quote_number,
                'solution_id' => (int) $quatation->solution_id,
            ]);
    }

    /**
     * รับคำขอใบเสนอราคาหลายรายการ (รองรับทั้งสินค้า โซลูชัน หรือแบบผสม mixed)
     * ดึงชื่อ/แบรนด์/ประเภทจริงจากฐานข้อมูล, ลบรายการสินค้าที่ขอราคาออกจากตะกร้า และส่งอีเมลแจ้งทีมงานผ่าน RequestQuoteMail
     */
    public function submit_quote(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:64',
            'company' => 'nullable|string|max:255',
            'detail' => 'nullable|string|max:5000',
            'items' => 'required|array|min:1',
            'items.*.id' => 'required|integer',
            'items.*.item_type' => 'nullable|in:product,solution',
            'items.*.amount' => 'required|integer|min:1|max:9999',
        ], [
            'items.required' => __('commerce.quote.js_min_one'),
            'items.min' => __('commerce.quote.js_min_one'),
        ]);

        $submittedItems = $request->input('items', []);
        $productIds = [];
        $solutionIds = [];
        foreach ($submittedItems as $item) {
            $itype = ($item['item_type'] ?? 'product') === 'solution' ? 'solution' : 'product';
            if ($itype === 'solution') {
                $solutionIds[] = (int) $item['id'];
            } else {
                $productIds[] = (int) $item['id'];
            }
        }
        $productIds = array_values(array_unique($productIds));
        $solutionIds = array_values(array_unique($solutionIds));

        $dbProducts = !empty($productIds)
            ? product::select(
                'product.id',
                'product.name',
                'product_brand.name as brand_name',
                'product_type.name as type_name'
            )
                ->leftJoin('product_brand', 'product_brand.id', '=', 'product.product_brand_id')
                ->leftJoin('product_type', 'product_type.id', '=', 'product.product_type_id')
                ->whereIn('product.id', $productIds)
                ->get()
                ->keyBy('id')
            : collect();

        $dbSolutions = !empty($solutionIds)
            ? solution::select('id', 'name')
                ->whereIn('id', $solutionIds)
                ->get()
                ->keyBy('id')
            : collect();

        $itemsPayload = [];
        foreach ($submittedItems as $item) {
            $pid = (int) $item['id'];
            $itype = ($item['item_type'] ?? 'product') === 'solution' ? 'solution' : 'product';
            $amount = max(1, (int) $item['amount']);
            if ($itype === 'solution') {
                $sol = $dbSolutions->get($pid);
                $itemsPayload[] = [
                    'id' => $pid,
                    'item_type' => 'solution',
                    'name' => $sol ? $sol->name : ('Solution #' . $pid),
                    'brand' => 'Duck Riders Solutions',
                    'type' => 'Solutions / เครื่องจักร',
                    'amount' => $amount,
                ];
            } else {
                $prod = $dbProducts->get($pid);
                $itemsPayload[] = [
                    'id' => $pid,
                    'item_type' => 'product',
                    'name' => $prod ? $prod->name : ('Product #' . $pid),
                    'brand' => $prod ? ($prod->brand_name ?? '') : '',
                    'type' => $prod ? ($prod->type_name ?? '') : '',
                    'amount' => $amount,
                ];
            }
        }

        $quatation = new quatation();
        $quatation->user_id = session()->has('logined') ? (int) session()->get('user_id') : 0;
        $quatation->name = trim($request->input('name'));
        $quatation->email = trim($request->input('email'));
        $quatation->phone = trim($request->input('phone'));
        $quatation->company = trim((string) $request->input('company', ''));
        $quatation->solution_id = (!empty($solutionIds) && empty($productIds)) ? $solutionIds[0] : 0;
        $quatation->quote_type = (!empty($solutionIds) && empty($productIds)) ? 'solution' : ((!empty($solutionIds) && !empty($productIds)) ? 'mixed' : 'product');
        $quatation->detail = trim((string) $request->input('detail', ''));
        $quatation->items_json = json_encode($itemsPayload, JSON_UNESCAPED_UNICODE);
        $quatation->status = 0;
        $quatation->save();

        $refCode = 'QT-' . str_pad((string) $quatation->id, 5, '0', STR_PAD_LEFT);
        $quatation->quote_number = $refCode;
        $quatation->save();

        // Remove quoted items from cart session
        if (session()->has('cart')) {
            $cart = session()->get('cart');
            foreach ($productIds as $pid) {
                unset($cart[$pid]);
                unset($cart[(string) $pid]);
            }
            session()->put('cart', $cart);
        }

        $recipients = $this->resolveQuoteRecipients(!empty($productIds));
        if (!empty($recipients)) {
            try {
                Mail::to($recipients)->send(new RequestQuoteMail([
                    'ref' => $refCode,
                    'submitted_at' => now()->format('Y-m-d H:i:s'),
                    'name' => $quatation->name,
                    'company' => $quatation->company,
                    'email' => $quatation->email,
                    'phone' => $quatation->phone,
                    'quote_type' => $quatation->quote_type,
                    'detail' => $quatation->detail,
                    'items' => $itemsPayload,
                ]));

                $failures = Mail::failures();
                if (!empty($failures)) {
                    Log::warning('RequestQuoteMail reported delivery failures', [
                        'ref' => $refCode,
                        'failures' => $failures,
                    ]);
                }
            } catch (\Throwable $e) {
                Log::error('Failed to send RequestQuoteMail', [
                    'ref' => $refCode,
                    'recipients' => $recipients,
                    'error' => $e->getMessage(),
                ]);
            }
        }

        return redirect('/request-quote')->with('quote_success', [
            'ref' => $refCode,
            'name' => $quatation->name,
            'email' => $quatation->email,
            'count' => count($itemsPayload),
        ]);
    }

    /**
     * Resolve quote notification recipients based on application environment
     * and whether the request includes product items.
     *
     * @param bool $hasProducts
     * @return array
     */
    /**
     * กำหนดอีเมลผู้รับแจ้งเตือนคำขอใบเสนอราคาตาม environment (production/non-production)
     * และเพิ่มอีเมลทีมสินค้ากรณีคำขอมีรายการ product รวมอยู่ด้วย
     */
    private function resolveQuoteRecipients(bool $hasProducts = false): array
    {
        if (!app()->environment('production')) {
            $testRecipients = config('globalconfig.quote_mail.test_to', ['kchaita6@gmail.com']);
            return is_array($testRecipients)
                ? array_values(array_filter(array_map('trim', $testRecipients)))
                : ['kchaita6@gmail.com'];
        }

        $recipients = config('globalconfig.quote_mail.production_to', ['Center@duckriders.co.th', 'kchaita6@gmail.com']);
        $recipients = is_array($recipients)
            ? $recipients
            : ['Center@duckriders.co.th', 'kchaita6@gmail.com'];

        if ($hasProducts) {
            $extra = config('globalconfig.quote_mail.product_production_extra_to', ['lirawan@duckriders.co.th']);
            if (is_array($extra)) {
                $recipients = array_merge($recipients, $extra);
            }
        }

        return array_values(array_unique(array_filter(array_map('trim', $recipients))));
    }

    

    /** รับไฟล์อัปโหลดสลิปการโอนเงิน บันทึกไว้ใต้ public/imgs/pay_slip และอัปเดตคอลัมน์ img_pay_slip ของคำสั่งซื้อ */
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
        return back()->with("success", __('commerce.messages.slip_uploaded'));
    }
    

    



    /** เมธอดสำหรับทดสอบกำหนด session user_id = 1 */
    public function test_login(Request $request)
    {
        session()->put('user_id','1');
        return redirect('/');
    }

    /** ล้าง session สมาชิกฝั่งหน้าเว็บและ redirect กลับหน้าแรก */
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
    /**
     * ตัวช่วยหลักในการ render view ฝั่งหน้าบ้าน ตามชื่อเมธอดของ route ปัจจุบัน
     * ผสานข้อมูลเฉพาะหน้า (getMyContent) เข้ากับข้อมูลส่วนกลางของเว็บไซต์ (getWebInformation)
     */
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

    /**
     * รวบรวมข้อมูลส่วนกลางที่ทุกหน้าฝั่งหน้าบ้านต้องใช้ (แบนเนอร์, สถานะล็อกอิน, จำนวนสินค้าในตะกร้า,
     * เมนู, ค่า ENV และรายการแจ้งเตือนของสมาชิกที่ยังไม่ได้อ่าน)
     */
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
            'customerNotifications' => collect(),
            'unreadNotificationCount' => 0,
        ];
        if (self::isLogin() && (int) session()->get('user_id', 0) > 0 && \Illuminate\Support\Facades\Schema::hasTable('customer_notifications')) {
            $uid = (int) session()->get('user_id', 0);
            $notifs = \App\Models\CustomerNotification::where('user_id', $uid)
                ->orderByDesc('id')
                ->limit(10)
                ->get();
            $data['customerNotifications'] = $notifs;
            $data['unreadNotificationCount'] = $notifs->where('is_read', false)->count();
        }
        if(session()->has('first_login')){
            $data['first_login'] = true;
            session()->forget('first_login');
        }
        return $data;
    }

    /** เก็บข้อความ error ชั่วคราวไว้ใน session ตาม key */
    public static function setError($key, $err){
        session()->put($key,$err);
    }

    /** ดึงข้อความ error จาก session ตาม key แล้วลบทิ้งทันที (flash-style) */
    public static function getError($key){
        $err = session()->get($key);
        session()->forget($key);
        return $err;
    }

    /** คืนรายการเมนูทั้งหมดหรือเฉพาะหน้าที่ระบุ พร้อมกำหนด label ตามภาษาปัจจุบัน (th/en) */
    public static function getMenu($name=null){
        $menu = self::$menu;
        foreach ($menu as $key => &$item) {
            $item['label'] = dr_is_en() ? ucfirst(str_replace('_', ' ', $item['name_eng'])) : $item['name_th'];
        }
        unset($item);

        if($name){
            if(isset($menu[$name])){
                return $menu[$name];
            }else{
                return $menu['home'];
            }
        }else{
            return $menu;
        }
        
    }

    /**
     * ดึงข้อมูลเนื้อหาหลักของแต่ละหน้าฝั่งหน้าบ้านแยกตาม $name
     * รองรับทั้งข้อมูลสองภาษา (dr_t_field) และข้อมูล fallback สำหรับบทความ/สินค้าแนะนำบางรายการกรณีไม่มีข้อมูลใน DB
     */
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
            $featuredBlogIds = [15, 9, 10];
            $dbBlogs = blog::select('id', 'title', 'title_en', 'description', 'description_en', 'img', 'created_at')
                ->where('status', 1)
                ->whereIn('id', $featuredBlogIds)
                ->get()
                ->keyBy('id');

            $featuredBlogImgFallbacks = [
                15 => '01_toyo_gth8-rbg.png',
            ];

            $data['blogs'] = collect($featuredBlogIds)
                ->map(function ($blogId) use ($dbBlogs, $featuredBlogImgFallbacks) {
                    $blog = $dbBlogs->get($blogId);
                    if ($blog) {
                        if (empty($blog->img) && isset($featuredBlogImgFallbacks[$blogId])) {
                            $blog->img = $featuredBlogImgFallbacks[$blogId];
                        }
                        $blog->title = dr_t_field($blog, 'title');
                        $blog->description = dr_t_field($blog, 'description');
                    }
                    return $blog;
                })
                ->filter()
                ->values();

            $data['solutions'] = self::sanitizeSolutionItems(solution::select('solution.id','solution.name','solution.name_en','solution.about','solution.about_en', DB::raw('MIN(solution_picture.name) as img'))
            ->leftjoin('solution_picture', 'solution.id', '=' , 'solution_picture.solution_id')
            ->where('solution.status',1)
            ->groupBy('solution.id', 'solution.name', 'solution.name_en', 'solution.about', 'solution.about_en')
            ->limit(5)
            ->get());
            foreach ($data['solutions'] as $solItem) {
                $solItem->name = dr_t_field($solItem, 'name');
                $solItem->about = dr_t_field($solItem, 'about');
            }

            $bestSellerIds = [40, 47, 49, 51, 53, 54];
        // ข้อมูลสินค้าขายดีสำรองกรณีบาง product_id ยังไม่มีข้อมูลหรือรูปภาพในฐานข้อมูล
        $bestSellerFallbacks = [
                40 => [
                    'id' => 40,
                    'original_price' => 0,
                    'sale_price' => 0,
                    'about' => 'เครื่องเติมอากาศไดอะแฟรมประสิทธิภาพสูง Made in Japan ออกแบบสำหรับการใช้งานต่อเนื่อง ทนทาน เสียงรบกวนต่ำเพียง 32 dB ประหยัดพลังงาน 27W อัตราการไหลลม 40 L/min',
                    'about_en' => 'High-efficiency Made-in-Japan diaphragm air pump designed for continuous operation. Ultra-quiet 32 dB, energy-saving 27W, 40 L/min airflow.',
                    'name' => 'FujiMAC 40RⅡ',
                    'name_en' => 'FujiMAC 40RⅡ',
                    'img' => 'fujimac_40r2_thumb.png',
                ],
                47 => [
                    'id' => 47,
                    'original_price' => 0,
                    'sale_price' => 0,
                    'about' => 'เครื่องเติมอากาศ MAC250RII ผลิตและนำเข้าจากประเทศญี่ปุ่น ด้วยวัสดุคุณภาพสูง อัตราลม 250L/min แรงดัน 20 kPa กำลังไฟฟ้า 186 W ระดับเสียง 48 db',
                    'about_en' => 'Made-in-Japan FujiMAC MAC250RII diaphragm air pump with 250 L/min airflow, 20 kPa pressure, 186 W power, and 48 dB operation.',
                    'name' => 'FujiMAC 250RⅡ',
                    'name_en' => 'FujiMAC 250RⅡ',
                    'img' => 'MAC250RII.png',
                ],
                49 => [
                    'id' => 49,
                    'original_price' => 0,
                    'sale_price' => 0,
                    'about' => 'แอคชูเอเตอร์ขับเคลื่อนด้วยบอลสกรูอุตสาหกรรม TOYO GTH Series ความแม่นยำสูง ±0.005 มม. โครงสร้างแข็งแกร่ง รองรับงานหนัก',
                    'about_en' => 'Industrial TOYO GTH Series ball screw linear actuator with ±0.005 mm high repeatability and rigid heavy-duty frame.',
                    'name' => 'GTH Series Ball Screw Actuator',
                    'name_en' => 'GTH Series Ball Screw Actuator',
                    'img' => 'GTH8@2x.webp',
                ],
                51 => [
                    'id' => 51,
                    'original_price' => 0,
                    'sale_price' => 0,
                    'about' => 'กระบอกสูบไฟฟ้า TOYO Rod Type Actuator (Electric Piston) รุ่น Y43–Y65 ระยะชัก 50–700 มม. รับโหลดแนวราบสูงสุด 110 กก. แม่นยำ ±0.01 มม.',
                    'about_en' => 'TOYO Rod Type Actuator (Electric Piston Cylinder) Y43–Y65 series with 50–700 mm stroke, up to 110 kg horizontal load, and ±0.01 mm repeatability.',
                    'name' => 'Rod Type Actuator (Electric Piston Actuator)',
                    'name_en' => 'Rod Type Actuator (Electric Piston Actuator)',
                    'img' => 'Y-SERIES.png',
                ],
                53 => [
                    'id' => 53,
                    'original_price' => 0,
                    'sale_price' => 0,
                    'about' => 'แอคชูเอเตอร์แบบมีมอเตอร์และไดร์ฟเวอร์ในตัว TOYO CGTH Series กะทัดรัด ประหยัดพื้นที่ ปิดลูปแม่นยำระดับไมครอน',
                    'about_en' => 'Compact TOYO CGTH Series motor-and-driver integrated actuator with closed-loop micron-level positioning.',
                    'name' => 'CGTH Series Motor Integrated Actuators',
                    'name_en' => 'CGTH Series Motor Integrated Actuators',
                    'img' => 'CGTH5@2x.webp',
                ],
                54 => [
                    'id' => 54,
                    'original_price' => 0,
                    'sale_price' => 0,
                    'about' => 'มือจับไฟฟ้าความเร็วสูง TOYO CHG2 Series ควบคุมแรงจับได้แม่นยำ ขนาดกะทัดรัด น้ำหนักเบา ความแม่นยำ ±0.05 มม.',
                    'about_en' => 'High-speed TOYO CHG2 Series electric gripper with programmable gripping force, compact body, and ±0.05 mm repeatability.',
                    'name' => 'CHG2 Series Electric Gripper',
                    'name_en' => 'CHG2 Series Electric Gripper',
                    'img' => 'CHG2@2x.webp',
                ],
            ];

            $dbBestSellers = product::select(
                    'product.id',
                    'product.original_price',
                    'product.sale_price',
                    'product.about',
                    'product.about_en',
                    'product.name',
                    'product.name_en',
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
                    $row['name'] = dr_t_field($row, 'name');
                    $row['about'] = dr_t_field($row, 'about');
                    if (empty($row['img']) && isset($bestSellerFallbacks[$pid])) {
                        $row['img'] = $bestSellerFallbacks[$pid]['img'];
                    }
                    $bestSellers[] = $row;
                } elseif (isset($bestSellerFallbacks[$pid])) {
                    $fb = $bestSellerFallbacks[$pid];
                    $fb['name'] = dr_t_field($fb, 'name');
                    $fb['about'] = dr_t_field($fb, 'about');
                    $bestSellers[] = $fb;
                }
            }
            $data['product'] = $bestSellers;

            // dd($data['product']);

             return $data;
        }
        else if ($name == 'purchase_history') {
            $trackingService = new OrderTrackingService();
            $searchCode = trim((string) ($request ? $request->query('code', $request->query('q', '')) : ''));
            $userId = session()->has('logined') ? (int) session()->get('user_id', 0) : 0;
            $userEmail = session()->has('logined') ? (string) session()->get('email', '') : '';

            $data['searchCode'] = $searchCode;
            $data['hasSearched'] = ($searchCode !== '');
            $data['lookupResults'] = ($searchCode !== '')
                ? $trackingService->searchByCode($searchCode, $userId > 0 ? $userId : null)
                : [];

            $memberHistory = $trackingService->getMemberHistory($userId, $userEmail);
            $data['purchase_history_items'] = $memberHistory['orders'];
            $data['quotation_history_items'] = $memberHistory['quotations'];
            $data['purchase_history'] = $userId > 0
                ? purchase_order::where('user_id', $userId)->orderByDesc('id')->get()
                : collect();

            return $data;
        }
        else if ($name == 'downloads') {
            $userId = session()->get('user_id');
            $user = $userId ? users::select('level')->where('id', $userId)->first() : null;
            $level = $user ? ($user->level ?? 1) : 1;
            $links = link_program::where('level', '<=', $level)->get();
            foreach ($links as $lk) {
                $lk->program_name = dr_t_field($lk, 'program_name');
            }
            $data['link_program'] = $links;
            return $data;
        }
        else if ($name == 'order_detail') {

            $data['purchase_order'] = purchase_order::find($subData);
            $data['linked_project'] = ($data['purchase_order'])
                ? (new OrderTrackingService())->getLinkedProjectForRecord('PURCHASE_ORDER', (int) $data['purchase_order']->id)
                : null;
            $data['relate_order_product'] = relate_order_product::where('purchase_order_id', $subData)->get();
            $product_id = [];
            $cart = [];
            foreach( $data['relate_order_product'] as $item){
                $product_id[] = $item['product_id'];
                $cart[$item['product_id']] = $item;
            }
            $data['cart'] =   $cart;
            $orderProducts = product::select('product.id',
            'product.original_price', 
            'product.sale_price',
            'product.about',
            'product.about_en',
             'product.name',
             'product.name_en',
             'product.created_at',
             'product_picture.name as img'  )
            ->leftjoin('product_picture', 'product_picture.product_id', '=' , 'product.id')
            ->where('product_picture.type',1)
            ->whereIn('product.id', $product_id)
            ->groupBy('product.id')
            ->get();
            foreach ($orderProducts as $op) {
                $op->name = dr_t_field($op, 'name');
                $op->about = dr_t_field($op, 'about');
            }
            $data['product'] = $orderProducts;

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
            $trackingService = new OrderTrackingService();
            $memberHistory = $trackingService->getMemberHistory((int) session()->get('user_id', 0), (string) ($data['email'] ?? ''));
            $data['quotation_history_items'] = $memberHistory['quotations'] ?? [];
            return $data;
        }
        
        else if ($name == 'checkout') {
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

            // กำหนดรายการและยอดเงินจริงจาก DB เสมอ (ไม่รับราคาจากฝั่ง client เพื่อป้องกันการแก้ไขราคา)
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
        else if ($name == 'request_quote') {
            $cart = session()->get('cart', []);

            $noPriceProducts = product::select(
                'product.id',
                'product.original_price',
                'product.sale_price',
                'product.about',
                'product.about_en',
                'product.name',
                'product.name_en',
                'product_type.name as product_type_name',
                'product_type.name_en as product_type_name_en',
                'product_brand.name as product_brand_name',
                'product_brand.name_en as product_brand_name_en',
                DB::raw('MIN(product_picture.name) as img')
            )
                ->leftJoin('product_type', 'product_type.id', '=', 'product.product_type_id')
                ->leftJoin('product_brand', 'product_brand.id', '=', 'product.product_brand_id')
                ->leftJoin('product_picture', function ($join) {
                    $join->on('product_picture.product_id', '=', 'product.id')
                        ->where('product_picture.type', '=', 1);
                })
                ->where(function ($q) {
                    $q->whereNull('product.sale_price')
                      ->orWhere('product.sale_price', '<=', 0);
                })
                ->groupBy('product.id', 'product.original_price', 'product.sale_price', 'product.about', 'product.about_en', 'product.name', 'product.name_en', 'product_type.name', 'product_type.name_en', 'product_brand.name', 'product_brand.name_en')
                ->orderBy('product.id', 'asc')
                ->get();

            foreach ($noPriceProducts as $npItem) {
                $npItem->name = dr_t_field($npItem, 'name');
                $npItem->about = dr_t_field($npItem, 'about');
                $npItem->product_type_name = dr_t_field($npItem, 'product_type_name');
                $npItem->product_brand_name = dr_t_field($npItem, 'product_brand_name');
            }

            $solutionsCatalog = solution::select(
                'solution.id',
                'solution.name',
                'solution.name_en',
                'solution.about',
                'solution.about_en',
                DB::raw('MIN(solution_picture.name) as img')
            )
                ->leftJoin('solution_picture', 'solution.id', '=', 'solution_picture.solution_id')
                ->where('solution.status', 1)
                ->groupBy('solution.id', 'solution.name', 'solution.name_en', 'solution.about', 'solution.about_en')
                ->orderBy('solution.id', 'asc')
                ->get();

            foreach ($solutionsCatalog as $scItem) {
                $scItem->name = dr_t_field($scItem, 'name');
                $scItem->about = dr_t_field($scItem, 'about');
            }

            $noPriceMap = $noPriceProducts->keyBy('id');
            $quoteItems = [];

            // 1. Add no-price items already in cart
            foreach ($cart as $cartItem) {
                $pid = (int) ($cartItem['id'] ?? 0);
                if ($pid > 0 && $noPriceMap->has($pid)) {
                    $p = $noPriceMap->get($pid);
                    $quoteItems['product:' . $pid] = [
                        'id' => $pid,
                        'item_type' => 'product',
                        'name' => $p->name,
                        'img' => $p->img,
                        'brand' => $p->product_brand_name,
                        'type' => $p->product_type_name,
                        'about' => $p->about,
                        'amount' => max(1, (int) ($cartItem['amount'] ?? 1)),
                    ];
                }
            }

            // 2. If ?product_id= is provided, include it in the quote list
            $reqPid = (int) $request->input('product_id', 0);
            if ($reqPid > 0) {
                $reqAmount = max(1, (int) $request->input('amount', 1));
                $prod = $noPriceMap->get($reqPid);
                if (!$prod) {
                    $prod = product::select(
                        'product.id',
                        'product.about',
                        'product.about_en',
                        'product.name',
                        'product.name_en',
                        'product_type.name as product_type_name',
                        'product_type.name_en as product_type_name_en',
                        'product_brand.name as product_brand_name',
                        'product_brand.name_en as product_brand_name_en',
                        DB::raw('MIN(product_picture.name) as img')
                    )
                        ->leftJoin('product_type', 'product_type.id', '=', 'product.product_type_id')
                        ->leftJoin('product_brand', 'product_brand.id', '=', 'product.product_brand_id')
                        ->leftJoin('product_picture', function ($join) {
                            $join->on('product_picture.product_id', '=', 'product.id')
                                ->where('product_picture.type', '=', 1);
                        })
                        ->where('product.id', $reqPid)
                        ->groupBy('product.id', 'product.about', 'product.about_en', 'product.name', 'product.name_en', 'product_type.name', 'product_type.name_en', 'product_brand.name', 'product_brand.name_en')
                        ->first();
                    if ($prod) {
                        $prod->name = dr_t_field($prod, 'name');
                        $prod->about = dr_t_field($prod, 'about');
                        $prod->product_type_name = dr_t_field($prod, 'product_type_name');
                        $prod->product_brand_name = dr_t_field($prod, 'product_brand_name');
                    }
                }
                if ($prod) {
                    $key = 'product:' . $reqPid;
                    if (isset($quoteItems[$key])) {
                        if ($request->has('amount')) {
                            $quoteItems[$key]['amount'] = $reqAmount;
                        }
                    } else {
                        $quoteItems[$key] = [
                            'id' => $reqPid,
                            'item_type' => 'product',
                            'name' => $prod->name,
                            'img' => $prod->img,
                            'brand' => $prod->product_brand_name,
                            'type' => $prod->product_type_name,
                            'about' => $prod->about,
                            'amount' => $reqAmount,
                        ];
                    }
                }
            }

            // 3. If ?solution_id= is provided, include it in the quote list
            $reqSid = (int) $request->input('solution_id', 0);
            if ($reqSid > 0) {
                $sol = $solutionsCatalog->firstWhere('id', $reqSid);
                if ($sol) {
                    $quoteItems['solution:' . $reqSid] = [
                        'id' => $reqSid,
                        'item_type' => 'solution',
                        'name' => $sol->name,
                        'img' => $sol->img,
                        'brand' => 'Duck Riders Solutions',
                        'type' => __('commerce.quote.solutions_group'),
                        'about' => $sol->about,
                        'amount' => max(1, (int) $request->input('amount', 1)),
                    ];
                }
            }

            $data['quoteItems'] = array_values($quoteItems);
            $data['noPriceProducts'] = $noPriceProducts;
            $data['solutionsCatalog'] = $solutionsCatalog;
            $data['customerName'] = trim((string) session()->get('first_name', '') . ' ' . (string) session()->get('last_name', ''));
            $data['customerEmail'] = (string) session()->get('email', '');
            $data['customerPhone'] = (string) session()->get('phone', '');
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
            $cartProducts = product::select('product.id',
            'product.original_price', 
            'product.sale_price',
            'product.about',
            'product.about_en',
             'product.name',
             'product.name_en',
             'product.created_at',
             'product_type.id as product_type_id',
             'product_type.name as product_type_name',
             'product_type.name_en as product_type_name_en',
             'product_category.id as product_category_id', 
             'product_category.name as product_category_name',
             'product_category.name_en as product_category_name_en',
             'product_brand.id as product_brand_id', 
             'product_brand.name as product_brand_name',
             'product_brand.name_en as product_brand_name_en',
             'product_picture.name as img'  )
           ->leftjoin('product_type', 'product_type.id', '=' , 'product.product_type_id')
           ->leftjoin('product_category', 'product_category.id', '=' , 'product.product_category_id')
           ->leftjoin('product_brand', 'product_brand.id', '=' , 'product.product_brand_id')
           ->leftjoin('product_picture', function($join) {
               $join->on('product_picture.product_id', '=' , 'product.id')
                    ->where('product_picture.type', 1);
           })
           ->whereIn('product.id', $product_id)
           ->groupBy('product.id')
           ->get();
           foreach ($cartProducts as $cp) {
               $cp->name = dr_t_field($cp, 'name');
               $cp->about = dr_t_field($cp, 'about');
               $cp->product_type_name = dr_t_field($cp, 'product_type_name');
               $cp->product_category_name = dr_t_field($cp, 'product_category_name');
               $cp->product_brand_name = dr_t_field($cp, 'product_brand_name');
           }
           $data['product'] = $cartProducts;
           $data['cart'] = $cart;
           return $data;
        }
        
        else if ($name == 'products') {
            $types = product_type::select('*')->get();
            foreach ($types as $t) {
                $t->raw_name = $t->name;
                $t->name = dr_t_field($t, 'name');
            }
            $data['product_type'] = $types;

            $brands = product_brand::select('id', 'name', 'name_en')->get();
            foreach ($brands as $b) {
                $b->raw_name = $b->name;
                $b->name = dr_t_field($b, 'name');
            }
            $data['product_brand'] = $brands;

            $productsList = product::select('product.id',
             'product.original_price', 
             'product.sale_price',
              'product.name',
              'product.name_en',
              'product.about',
              'product.about_en',
              'product.created_at',
              'product_type.id as product_type_id',
              'product_type.name as product_type_name',
              'product_type.name_en as product_type_name_en',
              'product_category.id as product_category_id', 
              'product_category.name as product_category_name',
              'product_category.name_en as product_category_name_en',
              'product_brand.id as product_brand_id', 
              'product_brand.name as product_brand_name',
              'product_brand.name_en as product_brand_name_en',
              'product_picture.name as img'  )
            ->leftjoin('product_type', 'product_type.id', '=' , 'product.product_type_id')
            ->leftjoin('product_category', 'product_category.id', '=' , 'product.product_category_id')
            ->leftjoin('product_brand', 'product_brand.id', '=' , 'product.product_brand_id')
            ->leftjoin('product_picture', 'product_picture.product_id', '=' , 'product.id')
            ->where('product_picture.type',1)
            ->groupBy('product.id')
            ->orderBy('product.id', 'desc')
            ->get();

            foreach ($productsList as $pItem) {
                $pItem->name = dr_t_field($pItem, 'name');
                $pItem->about = dr_t_field($pItem, 'about');
                $pItem->product_type_name = dr_t_field($pItem, 'product_type_name');
                $pItem->product_category_name = dr_t_field($pItem, 'product_category_name');
                $pItem->product_brand_name = dr_t_field($pItem, 'product_brand_name');
            }
            $data['product'] = $productsList;

            return $data;
        }
        else if ($name == 'product') {
            $prodItem = product::select('product.*',
              'product_type.id as product_type_id',
              'product_type.name as product_type_name',
              'product_type.name_en as product_type_name_en',
              'product_category.id as product_category_id', 
              'product_category.name as product_category_name',
              'product_category.name_en as product_category_name_en',
              'product_brand.id as product_brand_id', 
              'product_brand.name as product_brand_name',
              'product_brand.name_en as product_brand_name_en'
              )
            ->leftjoin('product_type', 'product_type.id', '=' , 'product.product_type_id')
            ->leftjoin('product_category', 'product_category.id', '=' , 'product.product_category_id')
            ->leftjoin('product_brand', 'product_brand.id', '=' , 'product.product_brand_id')
            ->where('product.id', $subData)
            ->first();

            if ($prodItem) {
                $prodItem->name = dr_t_field($prodItem, 'name');
                $prodItem->about = dr_t_field($prodItem, 'about');
                $prodItem->description = dr_t_field($prodItem, 'description');
                $prodItem->product_type_name = dr_t_field($prodItem, 'product_type_name');
                $prodItem->product_category_name = dr_t_field($prodItem, 'product_category_name');
                $prodItem->product_brand_name = dr_t_field($prodItem, 'product_brand_name');
            }
            $data['product'] = $prodItem;

               /* get image */
        $data['images'] = product_picture::where('product_id',$subData)
        ->where('type',1)
        ->get();
        
        $data['specs'] = product_picture::where('product_id',$subData)
        ->where('type',2)
        ->get();

            return $data;
        }
        else if ($name == 'solutions') {
            
            //Page no.
            $offset_size = 0;
            $page = 1;
            if(isset($request['page'])){
                if($request['page'] > 0){
                    $offset_size = (int) $request['page'] - 1;
                    $page = (int) $request['page'];
                }
            }
            //limit per page
            $pase_size = 12;
            //Content
            $solItems = self::sanitizeSolutionItems(solution::select('solution.id','solution.name','solution.name_en','solution.about','solution.about_en', DB::raw('MIN(solution_picture.name) as img'))
            ->leftjoin('solution_picture', 'solution.id', '=' , 'solution_picture.solution_id')
            ->where('solution.status',1)
            ->groupBy('solution.id', 'solution.name', 'solution.name_en', 'solution.about', 'solution.about_en')
            // แยกคำสั่งเรียงลำดับตาม driver เพื่อให้รันได้ทั้ง MySQL (FIELD) และ SQLite (CASE) สำหรับการทดสอบ
            ->orderByRaw(\Illuminate\Support\Facades\DB::connection()->getDriverName() === 'sqlite'
                ? 'CASE solution.id WHEN 1 THEN 1 WHEN 5 THEN 2 WHEN 2 THEN 3 WHEN 3 THEN 4 WHEN 4 THEN 5 ELSE 99 END, solution.id ASC'
                : 'FIELD(solution.id, 1, 5, 2, 3, 4), solution.id ASC')
            ->limit($pase_size)
            ->offset( $offset_size * $pase_size)
            ->get());
            foreach ($solItems as $sItem) {
                $sItem->name = dr_t_field($sItem, 'name');
                $sItem->about = dr_t_field($sItem, 'about');
            }
            $data['myContent'] = $solItems;

            //Total size
            $totalCount = solution::where('status',1)->count();
            $data['totalPage'] = max(1, (int) ceil($totalCount / $pase_size));

            //currentPage
            $data['currentPage'] =  $page;
            $data['pageSize'] =  $pase_size;

            $data['projectShowcases'] = __('solutions_service.project_showcases');

            return $data;
        }else if ($name == 'service') {
            // Engineering capability pillars (moved from /solutions to /service)
            $data['capabilityPillars'] = __('solutions_service.capability_pillars');

            return $data;
        }else if ($name == 'solution') {
            $solDetail = solution::select('solution.id','solution.name','solution.name_en','solution.about','solution.about_en','solution.description','solution.description_en','solution.price','solution_picture.name as img')
            ->leftjoin('solution_picture', 'solution.id', '=' , 'solution_picture.solution_id')
            ->where('solution.status',1)
            ->where('solution.id',$subData)
            ->orderBy('solution_picture.id', 'asc')
            ->first();
            if ($solDetail) {
                self::sanitizeSolutionItems([$solDetail]);
                $solDetail->name = dr_t_field($solDetail, 'name');
                $solDetail->about = dr_t_field($solDetail, 'about');
                $solDetail->description = dr_t_field($solDetail, 'description');
            }
            $data['myContent'] = $solDetail;
            return $data;
        }else if ($name == 'blogs') {

            $search_text = null;
            $filter_date = null;
            //Page no.
            $offset_size = 0;
            $page = 1;
            if(isset($request['page'])){
                if($request['page'] > 0){
                    $offset_size = $request['page'] - 1;
                    $page = $request['page'];
                }
            }
            //limit per page
            $pase_size = 5;
            //Content
            $blogQuery = blog::where('status', 1);
            if(isset($request['search_text']) && trim($request['search_text']) !== ''){
                $search_text = trim($request['search_text']);
                $blogQuery->where(function($query) use ($search_text) {
                    $query->where('blog.title', 'like', '%'.$search_text.'%')
                          ->orWhere('blog.title_en', 'like', '%'.$search_text.'%')
                          ->orWhere('blog.description', 'like', '%'.$search_text.'%')
                          ->orWhere('blog.description_en', 'like', '%'.$search_text.'%')
                          ->orWhere('blog.content', 'like', '%'.$search_text.'%')
                          ->orWhere('blog.content_en', 'like', '%'.$search_text.'%');
                });
            }
            if(isset($request['filter_date']) && preg_match('/^\d{4}-\d{2}-\d{2}$/', trim($request['filter_date']))){
                $filter_date = trim($request['filter_date']);
                $blogQuery->whereDate('blog.created_at', $filter_date);
            }
            $totalCount = (clone $blogQuery)->count();
            $blogRows = (clone $blogQuery)
                ->select('id', 'title', 'title_en', 'description', 'description_en', 'img', 'created_at')
                ->orderBy('created_at', 'desc')
                ->orderBy('id', 'desc')
                ->limit($pase_size)
                ->offset($offset_size * $pase_size)
                ->get();

            foreach ($blogRows as $bRow) {
                $bRow->title = dr_t_field($bRow, 'title');
                $bRow->description = dr_t_field($bRow, 'description');
            }
            $data['myContent'] = $blogRows;

            $data['availableDates'] = blog::where('status', 1)
                ->selectRaw('DATE(created_at) as publish_date')
                ->groupBy('publish_date')
                ->orderBy('publish_date', 'desc')
                ->pluck('publish_date')
                ->toArray();

            //Total size
            $data['totalPage'] = $totalCount > 0 ? (int) ceil($totalCount / $pase_size) : 0;

            //currentPage
            $data['currentPage'] =  $page;
            $data['pageSize'] =  $pase_size;
            $data['search_text'] =  $search_text;
            $data['filter_date'] =  $filter_date;
            return $data;
        }else if ($name == 'blog') {
            $slugMap = [
                'fujimac_drd' => 9,
                'ElectricActuator' => 15,
            ];
            $lookupId = $slugMap[$subData] ?? $subData;

            $blogItem = blog::select('*')
            ->where('status',1)
            ->where('id',$lookupId)
            ->first();

            if ($blogItem) {
                $blogItem->title = dr_t_field($blogItem, 'title');
                $blogItem->description = dr_t_field($blogItem, 'description');
                $blogItem->content = dr_t_field($blogItem, 'content');
            }
            $data['myContent'] = $blogItem;

            if (empty($data['myContent']) && (int)$lookupId === 15) {
                $fb15 = [
                    'id' => 15,
                    'title' => 'คู่มือเลือก Electric Actuator แบรนด์ TOYO Robotics: GTH vs ETH vs Rod Type vs ETB',
                    'title_en' => 'TOYO Robotics Electric Actuator Selection Guide: GTH vs ETH vs Rod Type vs ETB',
                    'description' => 'เปรียบเทียบและวิธีเลือกใช้ Electric Actuator แบรนด์ TOYO Robotics รุ่น GTH, ETH, ETB, Rod Type, CGTH และ CHG2 Electric Gripper พร้อมสเปกและคำแนะนำจากวิศวกร DRD',
                    'description_en' => 'Side-by-side comparison and selection guide for TOYO Robotics Electric Actuators—GTH, ETH, ETB, Rod Type, CGTH, and CHG2 Electric Gripper—with specs and DRD engineering tips.',
                    'content' => '',
                    'img' => '01_toyo_gth8-rbg.png',
                    'created_at' => '2026-12-04 10:00:00',
                    'updated_at' => '2026-12-22 13:30:00',
                ];
                $fb15['title'] = dr_t_field($fb15, 'title');
                $fb15['description'] = dr_t_field($fb15, 'description');
                $data['myContent'] = $fb15;
            }
            
            return $data;
        }
        return null;
    }

    

    /** แก้คำสะกดผิดและปรับสำนวนข้อความของรายการโซลูชันที่แสดงบนหน้าเว็บให้สละสลวยขึ้น */
    private static function sanitizeSolutionItems($items)
    {
        $replacements = [
            'ไนโตรเจร' => 'ไนโตรเจน',
            'ละยังสามารถ' => 'และยังสามารถ',
            'สามรถ' => 'สามารถ',
            'เชื่อมพร้อมกัน3ช่องทาง' => 'เชื่อมพร้อมกัน 3 ช่องทาง',
            'ใช้งานง่าย ใช้งานได้หลากหลาย ปรับขึ้นลง ขยับได้รอบ หนักมั่นคง ล้อลื่น เคลื่อนย้ายง่าย ครบชุด พร้อมใช้งาน' => 'ขาตั้งหุ่นยนต์อุตสาหกรรมและโคบอท โครงสร้างเหล็กแข็งแรงมั่นคง ปรับระดับความสูงและตำแหน่งได้รอบทิศทาง พร้อมล้อเลื่อนแบบล็อกได้ เคลื่อนย้ายสะดวกและพร้อมติดตั้งใช้งาน',
            'AUTO BRAZZING 3 WAY' => 'AUTO BRAZING 3 WAY',
        ];
        foreach ($items as $item) {
            if (!empty($item->name)) {
                $item->name = strtr($item->name, $replacements);
            }
            if (!empty($item->about)) {
                $item->about = strtr($item->about, $replacements);
            }
        }
        return $items;
    }

    /** คืนจำนวนรายการสินค้า (SKU) ที่อยู่ในตะกร้า session ปัจจุบัน */
    public static function getCountCart(){
        $total = 0;
        if(session()->has('cart')){
            $cart =  session()->get('cart');
            $total = sizeof( $cart );
        }
        return $total;
    }


    /** ตรวจสอบว่ามี session สมาชิกฝั่งหน้าบ้านล็อกอินอยู่หรือไม่ */
    public static function isLogin(){
        return session()->has('user_id');
    }
}
