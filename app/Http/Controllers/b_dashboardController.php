<?php
namespace App\Http\Controllers;


use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Bus\DispatchesJobs;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller as BaseController;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Exception;

/* My include */
use Carbon\Carbon;
use App\Models\users;
use App\Models\address;
use App\Models\purchase_order;
use App\Models\relate_order_product;
use App\Models\product;
use App\Services\AuditLogger;
use App\Support\BackendRole;
use Illuminate\Support\Facades\Schema;

/**
 * Controller ฝั่งหลังบ้านสำหรับหน้าแดชบอร์ดภาพรวม, ค้นหากลาง (Global Search),
 * การเข้าสู่ระบบ/ออกจากระบบแอดมิน (user_type 4, 8), ยืนยันอีเมลสมาชิก และการจัดการบัญชีสมาชิก (CRUD)
 */
class b_dashboardController extends BaseController
{
    use AuthorizesRequests, DispatchesJobs, ValidatesRequests;

    /**
     * แสดงหน้าแดชบอร์ดสรุปภาพรวมฝั่ง E-Commerce:
     * - ยอด KPI 4 ตัว (รายได้รวม, จำนวนออเดอร์สำเร็จ, จำนวนสมาชิกที่สั่งซื้อ, สมาชิกทั้งหมด)
     * - สินค้าขายดี 5 อันดับ และออเดอร์ล่าสุด 10 รายการ
     * - กราฟเปรียบเทียบยอดออเดอร์ 7 วันล่าสุดกับช่วงเดียวกันเดือนก่อน พร้อม % การเติบโต
     * - กราฟเปรียบเทียบรายได้รวม 4 เดือนล่าสุดกับช่วงเดียวกันของปีที่แล้ว
     */
    public function index(Request $request)
    {       
        $data = null;
        $data['order_status_text'] = Config::get('globalconfig.order_status_text');

        /* ====== get 4 Amount (รายได้รวมทั้งหมด, ยอดขายทั้งหมด, สมาชิกที่สั่งซื้อ, ยอดสมัครทั้งหมด)  =========*/
        {
            $data['totalIncome'] = purchase_order::where('status',3)->sum('total_cost');
            // $data['totalOrder'] = relate_order_product::leftJoin('purchase_order','purchase_order.id','=','relate_order_product.purchase_order_id')
            // ->where('purchase_order.status','!=',4)
            // ->sum('amount');

            $data['totalOrder'] = purchase_order::where('status',3)        
            ->get()->count();

            $data['amountUserPurcharge'] = purchase_order::where('status',3)
            ->groupBy('user_id')
            ->get()->count();

            //dd($data['amountUserPurcharge']);

            $data['amount_user'] = users::where('user_type',1)->get()->count();
        }
        /* ====== get 2 table สินค้าขายดี  ออเดอร์ล่าสุด =========*/
        {
            $data['hot_product'] = product::select('product.id',
            'product.name',
            'product.model_name',
            'product.sale_price',
            'product.name',
            'product_type.name as type_name',
            DB::raw('SUM(relate_order_product.amount) as amount')
            )
            ->leftJoin('product_type','product_type.id','=','product.product_type_id')
            ->leftJoin('relate_order_product','relate_order_product.product_id','=','product.id')
            ->where('amount','>',0)
            ->groupBy('product.id')
            ->take(5)->get();

            $data['lastOrder'] = purchase_order::select('id',
            'first_name',
            'last_name',
            'status'        
            )
            ->orderBy('id','desc')
            ->take(10)->get();
        }
        /* ====== get Chart กราฟจำนวนยอดออเดอร์ =========*/
        {
            /* get last 7 day and month */
            $lastSevenDays = [];
            // Get the current date
            $currentDate = strtotime('today');
            // Loop to get the last 7 days
            for ($i = 6; $i >= 0; $i--) {
                $date = strtotime("-$i days", $currentDate);
                $formattedDate = date('d', $date);
                $lastSevenDays[] = $formattedDate;
            }
            $data['lastSevenDays'] = json_encode($lastSevenDays);

            $data['monthName'] = date('F');

            /* get data */
            $today = now();
            $startDateTime = now()->subMonth()->subDays(6)->startOfDay();
            $endDateTime = now()->subMonth()->endOfDay();

            /* get order by map for each day of this month */
            $orderSumLast7Days  = purchase_order::select(
                DB::raw('DATE(purchase_order.created_at) as order_day'),            
                DB::raw('SUM(relate_order_product.amount) as total_amount')
            )
            ->leftJoin('relate_order_product','relate_order_product.purchase_order_id','=','purchase_order.id')
            ->where('purchase_order.created_at', '>=', now()->subDays(7))
            ->groupBy('order_day')
            ->orderBy('order_day','desc')
            ->get();
            /* get order by map for each day of last month */
            $lastMonthSevenDays = purchase_order::select(
                DB::raw('DATE(purchase_order.created_at) as order_day'),            
                DB::raw('SUM(relate_order_product.amount) as total_amount')
            )
            ->leftJoin('relate_order_product','relate_order_product.purchase_order_id','=','purchase_order.id')
            ->whereBetween('created_at', [$startDateTime, $endDateTime])
            ->groupBy('order_day')
            ->orderBy('order_day','desc')
            ->get();

            $max_order = 0;
            $order_this_month = [];
            $order_last_month = [];
            foreach ($lastSevenDays as $key => $day) { /* array of 7 last days */
                /* Add Day of this month */
                $IsMatch = false;
                foreach($orderSumLast7Days as $orderMonth) {
                    $dateParts = explode('-', $orderMonth->order_day);
                    
                    if(end($dateParts) == $day) {
                        $IsMatch = true;
                        array_push($order_this_month, $orderMonth->total_amount);
                        /* get max order */
                        if($max_order < $orderMonth->total_amount) {
                            $max_order = $orderMonth->total_amount;
                        }
                    }
                }
                if($IsMatch == false) {
                    array_push($order_this_month, 0);
                }
                /* Add Day of this last month */
                $IsMatch = false;
                foreach($lastMonthSevenDays as $orderMonth) {
                    $dateParts = explode('-', $orderMonth->order_day);
                    
                    if(end($dateParts) == $day) {
                        $IsMatch = true;
                        array_push($order_last_month, $orderMonth->total_amount);
                        /* get max order */
                        if($max_order < $orderMonth->total_amount) {
                            $max_order = $orderMonth->total_amount;
                        }
                    }
                }
                if($IsMatch == false) {
                    array_push($order_last_month, 0);
                }
            }

            //dd($lastSevenDays, $orderSumLast7Days, $lastMonthSevenDays, $order_this_month, $order_last_month);
            $data['order_this_month'] = json_encode($order_this_month );
            $data['order_last_month'] = json_encode($order_last_month );
            $data['max_order'] = json_encode($max_order);

            // Calculate the average for each array
            $average_this_month = array_sum($order_this_month ) / count($order_this_month );
            $average_last_month = array_sum($order_last_month) / count($order_last_month);
            
            if($average_last_month != 0) {
                // Calculate the percentage growth
                $data['percentage_growth'] = (($average_this_month - $average_last_month) / $average_last_month) * 100;
            }else{
                if($average_this_month != 0) {
                    $data['percentage_growth'] = 100;
                }else{
                    $data['percentage_growth'] = 0;
                }
                
            }
            
        }
        /* ====== get Chart รายได้รวม =========*/
        {
            $FirstThisMonth = now()->lastOfMonth()->firstOfMonth();
            $endDateTime = now()->lastOfMonth()->endOfDay();                                
            $FirstLast1Month = now()->subMonths(1)->firstOfMonth()->startOfDay();
            $endLast1Month = now()->subMonths(1)->endOfMonth();                    
            $FirstLast2Month = now()->subMonths(2)->firstOfMonth()->startOfDay();
            $endLast2Month = now()->subMonths(2)->endOfMonth();                    
            $FirstLast3Month = now()->subMonths(3)->firstOfMonth()->startOfDay();
            $endLast3Month = now()->subMonths(3)->endOfMonth();
        
            // dd($FirstThisMonth->format('Y-m-d'), $endDateTime->format('Y-m-d'));
            // dd($FirstLast1Month->format('Y-m-d'), $endLast1Month->format('Y-m-d'));
            // dd($FirstLast2Month->format('Y-m-d'), $endLast2Month->format('Y-m-d'));
            // dd($FirstLast3Month->format('Y-m-d'), $endLast3Month->format('Y-m-d'));

            $arrayQuarterThisYear = [];
            $profitLast3Month = purchase_order::select()
            ->where('status',3)
            ->whereBetween('created_at', [$FirstLast3Month, $endLast3Month])
            ->sum('total_cost');
            array_push($arrayQuarterThisYear, $profitLast3Month);
            
            $profitLast2Month = purchase_order::select()
            ->where('status',3)
            ->whereBetween('created_at', [$FirstLast2Month, $endLast2Month])
            ->sum('total_cost');
            array_push($arrayQuarterThisYear, $profitLast2Month);

            $profitLast1Month = purchase_order::select()
            ->where('status',3)
            ->whereBetween('created_at', [$FirstLast1Month, $endLast1Month])
            ->sum('total_cost');
            array_push($arrayQuarterThisYear, $profitLast1Month);

            $profitThisMonth = purchase_order::select()
            ->where('status',3)
            ->whereBetween('created_at', [$FirstThisMonth, $endDateTime])
            ->sum('total_cost');
            array_push($arrayQuarterThisYear, $profitThisMonth);    
            //dd($arrayQuarterThisYear);
            $data['arrayQuarterThisYear'] = json_encode($arrayQuarterThisYear);  

            $LastYear_FirstThisMonth = now()->subYear()->lastOfMonth()->firstOfMonth();
            $LastYear_endDateTime = now()->subYear()->lastOfMonth()->endOfDay(); 
            $LastYear_FirstLast1Month = now()->subYear()->subMonths(1)->firstOfMonth()->startOfDay();
            $LastYear_endLast1Month = now()->subYear()->subMonths(1)->endOfMonth();                    
            $LastYear_FirstLast2Month = now()->subYear()->subMonths(2)->firstOfMonth()->startOfDay();
            $LastYear_endLast2Month = now()->subYear()->subMonths(2)->endOfMonth();                    
            $LastYear_FirstLast3Month = now()->subYear()->subMonths(3)->firstOfMonth()->startOfDay();
            $LastYear_endLast3Month = now()->subYear()->subMonths(3)->endOfMonth();      

            $arrayQuarterLastYear = [];
            $profitLast3Month = purchase_order::select()
            ->where('status',3)
            ->whereBetween('created_at', [$LastYear_FirstLast3Month, $LastYear_endLast3Month])
            ->sum('total_cost');
            array_push($arrayQuarterLastYear, $profitLast3Month);
            
            $profitLast2Month = purchase_order::select()
            ->where('status',3)
            ->whereBetween('created_at', [$LastYear_FirstLast2Month, $LastYear_endLast2Month])
            ->sum('total_cost');
            array_push($arrayQuarterLastYear, $profitLast2Month);

            $profitLast1Month = purchase_order::select()
            ->where('status',3)
            ->whereBetween('created_at', [$LastYear_FirstLast1Month, $LastYear_endLast1Month])
            ->sum('total_cost');
            array_push($arrayQuarterLastYear, $profitLast1Month);

            $profitThisMonth = purchase_order::select()
            ->where('status',3)
            ->whereBetween('created_at', [$LastYear_FirstThisMonth, $LastYear_endDateTime])
            ->sum('total_cost');
            array_push($arrayQuarterLastYear, $profitThisMonth);     
            $data['arrayQuarterLastYear'] = json_encode($arrayQuarterLastYear);  
                   
            $last4Months = [];
            for ($i = 0; $i < 4; $i++) {
                array_unshift($last4Months, now()->subMonths($i)->format('M'));
            }
            $data['last4Months'] = json_encode($last4Months);
        }
        return view('backend/dashboard/index')->with($data);
    }
    /** ส่งต่อการแสดงหน้าโปรไฟล์พนักงานไปยัง b_staffController::profile */
    public function staff_profile(Request $request)
    {
        return app(b_staffController::class)->profile($request);
    }

    /**
     * Endpoint AJAX ค้นหากลาง (Global Search) จากแถบด้านบนของ /backend
     * กรองขอบเขตข้อมูลที่จะค้นหาตามสิทธิ์ Role ของผู้ใช้ (orders, products, members, projects) และจำกัดสูงสุด 10 รายการ
     */
    public function global_search(Request $request)
    {
        $q = trim((string) $request->query('q', ''));
        if ($q === '') {
            return response()->json(['results' => []]);
        }

        $role = BackendRole::currentFromSession();
        $like = '%' . $q . '%';
        $results = [];

        try {
            if (BackendRole::canAccess($role, 'orders')) {
                $orders = purchase_order::where('order_number', 'like', $like)
                    ->orWhere('tracking_number', 'like', $like)
                    ->orWhere('first_name', 'like', $like)
                    ->orWhere('last_name', 'like', $like)
                    ->orderByDesc('id')
                    ->take(4)
                    ->get();
                foreach ($orders as $o) {
                    $code = $o->order_number ?: ('PO-' . str_pad((string) $o->id, 5, '0', STR_PAD_LEFT));
                    $results[] = [
                        'type' => 'คำสั่งซื้อ',
                        'title' => $code . ' · ' . trim($o->first_name . ' ' . $o->last_name),
                        'sub' => '฿' . number_format((float) $o->total_cost, 2) . ($o->tracking_number ? ' · ' . $o->tracking_number : ''),
                        'url' => '/backend/purchaseorder_view/' . $o->id,
                    ];
                }

                $quotes = \App\Models\quatation::where('quote_number', 'like', $like)
                    ->orWhere('name', 'like', $like)
                    ->orWhere('company', 'like', $like)
                    ->orWhere('email', 'like', $like)
                    ->orderByDesc('id')
                    ->take(4)
                    ->get();
                foreach ($quotes as $qt) {
                    $code = $qt->quote_number ?: ('QT-' . str_pad((string) $qt->id, 5, '0', STR_PAD_LEFT));
                    $results[] = [
                        'type' => 'ใบเสนอราคา',
                        'title' => $code . ' · ' . ($qt->company ?: $qt->name),
                        'sub' => $qt->email ?: '-',
                        'url' => '/backend/view_quatation/' . $qt->id,
                    ];
                }
            }

            if (BackendRole::canAccess($role, 'products')) {
                $products = product::where('name', 'like', $like)
                    ->orWhere('model_name', 'like', $like)
                    ->orderByDesc('id')
                    ->take(4)
                    ->get();
                foreach ($products as $p) {
                    $results[] = [
                        'type' => 'สินค้า',
                        'title' => $p->name,
                        'sub' => ($p->model_name ?: 'SKU #' . $p->id) . ' · ฿' . number_format((float) $p->sale_price, 2),
                        'url' => '/backend/viewproduct/' . $p->id,
                    ];
                }
            }

            if (BackendRole::canAccess($role, 'members')) {
                $members = users::where('user_type', 1)
                    ->where(function ($sub) use ($like) {
                        $sub->where('username', 'like', $like)
                            ->orWhere('firstname', 'like', $like)
                            ->orWhere('surname', 'like', $like)
                            ->orWhere('email', 'like', $like);
                    })
                    ->orderByDesc('id')
                    ->take(3)
                    ->get();
                foreach ($members as $m) {
                    $results[] = [
                        'type' => 'สมาชิก',
                        'title' => trim(($m->firstname ?? '') . ' ' . ($m->surname ?? '')) ?: $m->username,
                        'sub' => $m->email ?: '-',
                        'url' => '/backend/member_edit/' . $m->id,
                    ];
                }
            }

            if (BackendRole::canAccess($role, 'projects') && Schema::hasTable('drd_projects')) {
                $projects = DB::table('drd_projects')
                    ->where('name', 'like', $like)
                    ->orWhere('customerName', 'like', $like)
                    ->orWhere('drawingNo', 'like', $like)
                    ->take(3)
                    ->get();
                foreach ($projects as $prj) {
                    $results[] = [
                        'type' => 'โปรเจกต์ DRD',
                        'title' => $prj->name,
                        'sub' => ($prj->customerName ?? '-') . ' · ' . ($prj->progress ?? 0) . '%',
                        'url' => '/backend/dashboard?view=projects',
                    ];
                }
            }
        } catch (\Throwable $e) {
            // Return partial results cleanly
        }

        return response()->json(['results' => array_slice($results, 0, 10)]);
    }
    /**
     * จัดการหน้า Login และ POST เข้าสู่ระบบฝั่งหลังบ้าน (/backend-login)
     * รองรับทั้ง Username และ Email (ไม่สนตัวพิมพ์เล็ก/ใหญ่), อัปเกรดรหัสผ่านจาก SHA-256 เดิมเป็น Bcrypt อัตโนมัติ,
     * ตรวจสถานะ isActive ฝั่งตาราง drd_users (ถ้ามี), regenerate session และบันทึก Audit Log ทั้งกรณีสำเร็จและล้มเหลว
     */
    public function login(Request $request)
    {
        $isBackendLoggedIn = session()->get('backend_logined') === true
            && session()->has('backend_user_id')
            && in_array((int) session()->get('backend_user_type'), [4, 8], true);

        if ($isBackendLoggedIn) {
            $isActiveAdmin = users::where('id', session()->get('backend_user_id'))
                ->whereIn('user_type', [4, 8])
                ->where('status', 1)
                ->exists();

            if (!$isActiveAdmin) {
                $request->session()->forget([
                    'backend_user_id',
                    'backend_username',
                    'backend_display_name',
                    'backend_user_type',
                    'backend_role',
                    'backend_position',
                    'backend_email',
                    'backend_logined',
                ]);
                $isBackendLoggedIn = false;
            }
        }

        if (!$isBackendLoggedIn) {
            if ($request->isMethod('post')) {
                $loginRaw = trim((string) ($request->input('login') ?? $request->input('email') ?? ''));
                $request->merge(['login' => $loginRaw]);

                $credentials = $request->validate([
                    'login' => 'required|string|max:255',
                    'password' => 'required|string',
                ], [
                    'login.required' => 'กรุณากรอก Username หรือ Email',
                    'password.required' => 'กรุณากรอก Password',
                ]);

                $loginIdentifier = $credentials['login'];
                $userQuery = users::whereIn('user_type', [4, 8])->where('status', 1);

                if (strpos($loginIdentifier, '@') !== false) {
                    $user = (clone $userQuery)
                        ->whereRaw('LOWER(email) = ?', [strtolower($loginIdentifier)])
                        ->first();
                } else {
                    $user = (clone $userQuery)
                        ->whereNotNull('username')
                        ->where('username', '!=', '')
                        ->whereRaw('LOWER(username) = ?', [strtolower($loginIdentifier)])
                        ->first();
                }

                $passwordValid = false;
                if ($user) {
                    // รองรับรหัสผ่านแบบ Bcrypt มาตรฐาน และอัปเกรดรหัสผ่านเก่าที่เป็น SHA-256 ให้เป็น Bcrypt อัตโนมัติเมื่อผู้ใช้ล็อกอินสำเร็จ
                    if (Hash::check($credentials['password'], $user->password)) {
                        $passwordValid = true;
                        if (Hash::needsRehash($user->password)) {
                            $user->password = Hash::make($credentials['password']);
                            $user->save();
                        }
                    } elseif (hash_equals((string) $user->password, hash('sha256', $credentials['password']))) {
                        $passwordValid = true;
                        $user->password = Hash::make($credentials['password']);
                        $user->save();
                    }
                }

                if ($passwordValid && $user) {
                    // ตรวจสถานะฝั่งตาราง drd_users ด้วย เผื่อบัญชีถูกปิดใช้งานในโมดูล DRD Operations
                    $emailLower = strtolower(trim((string) $user->email));
                    if ($emailLower !== '' && Schema::hasTable('drd_users')) {
                        try {
                            $drdActive = DB::table('drd_users')
                                ->whereRaw('LOWER(email) = ?', [$emailLower])
                                ->value('isActive');
                            if ($drdActive !== null && (int) $drdActive === 0) {
                                $passwordValid = false;
                            }
                        } catch (\Throwable $e) {
                            // Ignore if DRD table schema differs
                        }
                    }
                }

                if ($passwordValid && $user) {
                    $resolvedRole = BackendRole::resolveForUser($user);
                    $displayName = BackendRole::displayName($user);
                        // ป้องกัน session fixation ด้วยการ regenerate session id หลังยืนยันตัวตนสำเร็จ
                        $request->session()->regenerate();
                    session([
                        'backend_user_id' => $user->id,
                        'backend_username' => $user->username !== '' && $user->username !== null ? $user->username : $displayName,
                        'backend_display_name' => $displayName,
                        'backend_user_type' => (int) $user->user_type,
                        'backend_role' => $resolvedRole,
                        'backend_position' => (string) ($user->position ?? ''),
                        'backend_email' => $user->email,
                        'backend_logined' => true,
                    ]);

                    AuditLogger::log('backend_login_success', 'users', $user->id, [
                        'role' => $resolvedRole,
                        'login_via' => strpos($loginIdentifier, '@') !== false ? 'email' : 'username',
                    ], $request);

                    if ($request->expectsJson()) {
                        return response()->json([
                            'ok' => true,
                            'redirect' => '/backend/dashboard',
                        ]);
                    }
                    return redirect('/backend/dashboard');
                }

                AuditLogger::log('backend_login_failed', 'users', null, [
                    'login_via' => strpos($loginIdentifier, '@') !== false ? 'email' : 'username',
                    'identifier' => $loginIdentifier,
                ], $request);

                if ($request->expectsJson()) {
                    return response()->json([
                        'ok' => false,
                        'message' => 'Username/Email หรือ Password ไม่ถูกต้อง',
                    ], 401);
                }

                return redirect('/backend-login')
                    ->withInput($request->only('login', 'email'))
                    ->with('login_err', 'Username/Email หรือ Password ไม่ถูกต้อง');
            }

            return view('backend/login/login');
        }

        return redirect('/backend/dashboard');
    }
    /** ล้าง session หลังบ้าน, invalidate session และสร้าง CSRF token ใหม่ก่อนส่งกลับหน้า /backend-login */
    public function logout(Request $request)
    {
        $request->session()->forget([
            'backend_user_id',
            'backend_username',
            'backend_display_name',
            'backend_user_type',
            'backend_role',
            'backend_position',
            'backend_email',
            'backend_logined',
        ]);
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/backend-login');
    }
    /** ยืนยันอีเมลสมาชิกฝั่งหน้าเว็บจาก remember_token และเปิดใช้งานบัญชี (status = 1) */
    public function verify_email(Request $request)
    {
        if(isset($request->token)) {
            $item = users::where('remember_token',$request->token)
            ->where('status',0)
            ->where('user_type',1)
            ->first();
            if(isset($item)) {
                $item->user_type = 1;
                $item->status = 1;
                $item->update();
                return redirect("/")->with("register_success","Verify Email Sucess , Please Login");
            }else{              
                return redirect("/")->with("register_err","ไม่สามารถ Verify Email ได้ ไม่พบ User ที่เกี่ยวข้อง!!");  
            }
        }else{
            return redirect("/")->with("register_err","ไม่สามารถ Verify Email ได้ Token ไม่สมบูรณ์!!");  
        }
        
    }    
    /** แสดงรายชื่อสมาชิก (user_type = 1) พร้อมที่อยู่ล่าสุด รองรับกรอง level, status และเบอร์โทร */
    public function list_member(Request $request)
    {
        $data = null;
        $data['level'] = "";
        $data['status'] = "1";
        if ($request->isMethod('get'))    
        {
            $data['users'] = users::select('users.id',
            'users.email',
            'users.firstname',
            'users.surname',
            'users.phone',
            'users.status',
            'users.created_at',
            'address.id as address_id',
            'address.address1',
            'address.address2',
            'address.address3',
            'address.postcode',
            )
            ->where('user_type',1)
            ->leftJoin('address','address.user_id','=','users.id');
            
            if(isset($request->level)) {  
                $data['level'] = $request->level;              
                $data['users']->where('users.level',$request->level);
            }
            
            if(isset($request->status)) {
                $data['status'] = $request->status;
                $data['users']->where('users.status',$request->status);
            }
            if(isset($request->phone)) {
                $data['phone'] = $request->phone;
                $data['users']->where('users.phone',$request->phone);
            }
            
            $data['users'] = $data['users']->get();
           
        }
        return view('backend/dashboard/list_member')->with($data);
    }    
    /** แสดงฟอร์มเพิ่มสมาชิกใหม่ฝั่งหลังบ้าน */
    public function member_add(Request $request)
    {
        $data['user_id'] = $request->id;
        return view('backend/dashboard/member_add')->with($data);
    }
    /** แสดงฟอร์มแก้ไขข้อมูลสมาชิกพร้อมที่อยู่ล่าสุดตาม id */
    public function member_edit(Request $request)
    {
        $data['user_id'] = $request->id;
        $data['item'] = users::where('id',$request->id)->first();
        if(false == isset($data['item'])) 
        {
            return redirect('/backend/member')->with("fail_status","ไม่พบ User");
        }
        $data['address'] = address::where('user_id',$request->id)->orderBy('id', 'DESC')->first();
        return view('backend/dashboard/member_edit')->with($data);
    }    
    /** แสดงหน้ารีเซ็ตรหัสผ่านสมาชิกตาม id */
    public function member_reset_password(Request $request)
    {
        $data['user_id'] = $request->id;
        $data['item'] = users::where('id',$request->id)->first();
        if(false == isset($data['item'])) 
        {
            return redirect('/backend/member')->with("fail_status","ไม่พบ User");
        }
        
        return view('backend/dashboard/member_reset_password')->with($data);
    }
    /** แสดงฟอร์มเพิ่มที่อยู่ให้สมาชิก (ป้องกันเพิ่มซ้ำหากมีที่อยู่เดิมอยู่แล้ว) */
    public function member_address(Request $request)
    {
        $data['user_id'] = $request->id;
        $data['item'] = users::where('id',$request->id)->first();
        if(false == isset($data['item'])) 
        {
            return redirect('/backend/member')->with("fail_status","ไม่พบ User");
        }

        $address = address::where('user_id',$request->id)->first();
        if(isset($address)) {
            return redirect('/backend/member_edit/'.$request->id)->with("fail_status","มี address อยู่แล้ว");
        }
        return view('backend/dashboard/member_address')->with($data);
    }
    /** ตรวจสอบข้อมูลและสร้างบัญชีสมาชิกใหม่ (user_type = 1) โดยเข้ารหัสรหัสผ่านด้วย Hash::make */
    public function member_create(Request $request)
    {
        if ($request->isMethod('post'))
        {
            $validatedData = $request->validate([                                            
                'email' => 'required|email',
                // 'firstname' => 'required|max:256',
                // 'surname' => 'required|max:256',
                // 'prefix' => 'required|max:10',
                'phone' => 'required|numeric|digits_between :9,10',                
                'password' => 'required|max:256|min:8',
                'password_confirm' => 'required|same:password',
                'status' => 'required',
                'level' => 'required|numeric',                
            ]); 

            try{
                /* prepare */
                $pass = Hash::make($request->password);  

                $user = new users();
                $user->email = $request->email;
                $user->username = "";                                     
                $user->password = $pass;
                $user->prefix = $request->prefix;
                $user->firstname = $request->firstname;
                $user->surname = $request->surname;
                $user->phone = $request->phone;
                $user->level = $request->level;
                $user->status = $request->status;
                $user->user_type = 1;
                $user->save();
                return redirect('/backend/member')->with("red_status","บันทึกข้อมูลเรียบร้อย");

            }catch(Exception $ex) {
                
                return redirect('/backend/member')->with("fail_status",$ex->getMessage());
            }
            
        }else{
            return redirect('/backend/member')->with("fail_status","บันทึกไม่สำเร็จ");
        }
    }
    /** ตรวจสอบข้อมูลและอัปเดตข้อมูลสมาชิกตาม id */
    public function member_update(Request $request)
    {
        if ($request->isMethod('post'))
        {
            $validatedData = $request->validate([                                            
                'email' => 'required|email',
                // 'firstname' => 'required|max:256',
                // 'surname' => 'required|max:256',
                // 'prefix' => 'required|max:10',
                'phone' => 'required|numeric|digits_between :9,10',                                
                'status' => 'required',
                'level' => 'required|numeric',                
            ]); 

            try{
                $user = users::where('id',$request->id)->first();
                
                if(isset($user)) {
                    $user->email = $request->email;
                    $user->phone = $request->phone;
                    $user->level = $request->level;
                    $user->status = $request->status; 

                    
                    if(isset($request->prefix)) {
                        $user->prefix = $request->prefix;
                    }
                    if(isset($request->firstname)) {
                    $user->firstname = $request->firstname;
                    }
                        if(isset($request->surname)) {
                        $user->surname = $request->surname;
                    }
                                       
                    $user->update();

                    return redirect('/backend/member')->with("red_status","บันทึกข้อมูลเรียบร้อย");
                }else{
                    return redirect('/backend/member')->with("fail_status","ไม่พบยูเซอร์");
                }

            }catch(Exception $ex) {
                
                return redirect('/backend/member')->with("fail_status",$ex->getMessage());
            }
            
        }else{
            return redirect('/backend/member')->with("fail_status","บันทึกไม่สำเร็จ");
        }        
    }
    /** เพิ่มข้อมูลที่อยู่ใหม่ในตาราง address ให้กับสมาชิกที่ระบุ */
    public function member_add_address(Request $request)
    {
        if ($request->isMethod('post'))
        {
            $validatedData = $request->validate([                                            
                'id' => 'required',
                'address1' => 'required|max:256',
                'address2' => 'required|max:256',
                'address3' => 'required|max:256',
                'postcode' => 'required|numeric',                                
            ]); 
            try{                
                $user = users::where('id',$request->id)->first();
                
                if(isset($user)) {                                
                    $address = new address();
                    $address->user_id = $request->id;
                    $address->address1 = $request->address1;
                    $address->address2 = $request->address2;
                    $address->address3 = $request->address3;
                    $address->postcode = $request->postcode;
                    $address->save();

                    return redirect('/backend/member_edit/'.$request->id)->with("red_status","บันทึกข้อมูลเรียบร้อย");
                }else{
                    return redirect('/backend/member')->with("fail_status","ไม่พบยูเซอร์");
                }

            }catch(Exception $ex) {
                
                return redirect('/backend/member')->with("fail_status",$ex->getMessage());
            }
            
        }else{
            return redirect('/backend/member')->with("fail_status","บันทึกไม่สำเร็จ");
        }              
    }    
    /** ลบบัญชีสมาชิกตาม id ออกจากตาราง users */
    public function member_delete(Request $request)
    {
        if ($request->isMethod('get'))
        {
            try{                
                $user = users::where('id',$request->id)->first();
                
                if(isset($user)) {                                
                    $user->delete();

                    return redirect('/backend/member')->with("red_status","Delete เรียบร้อย");
                }else{
                    return redirect('/backend/member')->with("fail_status","ไม่พบยูเซอร์");
                }

            }catch(Exception $ex) {
                
                return redirect('/backend/member')->with("fail_status",$ex->getMessage());
            }
            
        }else{
            return redirect('/backend/member')->with("fail_status","ลบไม่สำเร็จ");
        }      
    }
    /** ลบที่อยู่ของสมาชิกตาม address id ออกจากตาราง address */
    public function member_address_delete(Request $request)
    {
        if ($request->isMethod('get'))
        {
            try{                
                $data = address::where('id',$request->id)->first();
                
                if(isset($data)) {                                
                    $data->delete();

                    return redirect()->back()->with(["red_status" => "Delete เรียบร้อย"]);
                }else{
                    return redirect('/backend/member')->with("fail_status","ไม่พบยูเซอร์");
                }

            }catch(Exception $ex) {
                
                return redirect('/backend/member')->with("fail_status",$ex->getMessage());
            }
            
        }else{
            return redirect('/backend/member')->with("fail_status","ลบไม่สำเร็จ");
        }      
    }
    /** รีเซ็ตรหัสผ่านของสมาชิกที่ระบุโดยแอดมิน (ขั้นต่ำ 8 ตัวอักษร) */
    public function member_update_password(Request $request)
    {
        if ($request->isMethod('post'))
        {
            $validatedData = $request->validate([                                            
                'password' => 'required|max:256|min:8',              
            ]); 

            try{                
                $user = users::where('id',$request->id)->first();
                
                if(isset($user)) {
                    /* prepare */
                    $pass = Hash::make($request->password);  
                    $user->password = $pass;                                       
                    $user->update();

                    return redirect('/backend/member')->with("red_status","Reset Password เรียบร้อย");
                }else{
                    return redirect('/backend/member')->with("fail_status","ไม่พบยูเซอร์");
                }

            }catch(Exception $ex) {
                
                return redirect('/backend/member')->with("fail_status",$ex->getMessage());
            }
            
        }else{
            return redirect('/backend/member')->with("fail_status","บันทึกไม่สำเร็จ");
        }      
        
    }
    /**
     * เปลี่ยนรหัสผ่านของพนักงานที่ล็อกอินอยู่ (ตรวจป้องกันไม่ให้ส่ง id ผู้อื่นมาแก้ไขแทนด้วย abort 403)
     */
    public function staff_update_password(Request $request)
    {
        if ($request->isMethod('post'))
        {
            $staffId = session()->get('backend_user_id');
            if (empty($staffId)) {
                return redirect('/backend-login');
            }

            if ($request->filled('id') && (int) $request->input('id') !== (int) $staffId) {
                abort(403, 'Unauthorized action.');
            }

            $validatedData = $request->validate([                                            
                'password' => 'required|string|max:256|min:8',              
            ], [
                'password.required' => 'กรุณากรอกรหัสผ่านใหม่',
                'password.min' => 'รหัสผ่านต้องมีอย่างน้อย 8 ตัวอักษร',
            ]); 

            try{                
                $user = users::where('id', $staffId)
                    ->whereIn('user_type', [4, 8])
                    ->where('status', 1)
                    ->first();
                
                if(isset($user)) {
                    /* prepare */
                    $user->password = Hash::make($validatedData['password']);                                       
                    $user->update();

                    return redirect('/backend/staff_profile')->with("red_status","Reset Password เรียบร้อย");
                }else{
                    return redirect('/backend/staff_profile')->with("fail_status","ไม่พบยูเซอร์");
                }

            }catch(Exception $ex) {
                
                return redirect('/backend/staff_profile')->with("fail_status",$ex->getMessage());
            }
            
        }else{
            return redirect('/backend/staff_profile')->with("fail_status","บันทึกไม่สำเร็จ");
        }      
        
    }
    /** Helper ดึงรายการข้อมูลย้อนหลัง 7 วันสิ้นเดือนของเดือนที่แล้วจาก Query Builder ที่ส่งเข้ามา */
    public function getLast7DaysOfLastMonth($db)
    {
        $startDateTime = now()->subMonth()->subDays(6)->startOfDay();
        $endDateTime = now()->subMonth()->endOfDay();

        return $db->whereBetween('created_at', [$startDateTime, $endDateTime])->get();
    }
}




