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
use Exception;

/* My include */
use Carbon\Carbon;
use App\Models\users;
use App\Models\address;
use App\Models\purchase_order;
use App\Models\relate_order_product;
use App\Models\product;

class b_dashboardController extends BaseController
{
    use AuthorizesRequests, DispatchesJobs, ValidatesRequests;

    public function index(Request $request)
    {       
        $data = null;
        $data['order_status_text'] = Config::get('globalconfig.order_status_text');

        /* ====== get 4 Amount  =========*/
        $data['totalIncome'] = purchase_order::where('status',3)->sum('total_cost');
        $data['totalOrder'] = relate_order_product::leftJoin('purchase_order','purchase_order.id','=','relate_order_product.purchase_order_id')
        ->where('purchase_order.status','!=',4)
        ->sum('amount');

        $data['amountUserPurcharge'] = purchase_order::where('status',3)
        ->groupBy('user_id')
        ->get()->count();

        $data['amount_user'] = users::where('user_type',1)->get()->count();

        /* ====== get 2 table  =========*/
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
        ->groupBy('product.id')
        ->take(10)->get();

        $data['lastOrder'] = purchase_order::select('id',
        'first_name',
        'last_name',
        'status'        
        )
        ->orderBy('id','desc')
        ->take(10)->get();
        
        /* ====== get 2 Chart  =========*/
        $today = now();
        $sevenDaysAgo = $today->subDays(7);
        $currentMonth = now()->format('m');
        $currentLastMonth = now()->subMonth()->format('m');
        $currentYear = now()->format('Y');
       
        $test = purchase_order::select(
            DB::raw('DATE(purchase_order.created_at) as order_day'),
            DB::raw('SUM(relate_order_product.amount) as total_amount')
        )
        ->leftJoin('relate_order_product','relate_order_product.product_id','=','purchase_order.id')
        ->where('purchase_order.created_at', '>=', now()->subDays(7))
        ->groupBy('order_day')
        ->orderBy('order_day')
        ->get();

        $test2 = purchase_order::select()
        ->whereMonth('created_at', $currentLastMonth)
        ->whereYear('created_at', $currentYear)    
        ->get();

        //dd($test, $test2);
        $order_this_month  = [100, 120, 170, 167, 180, 177, 160];
        $data['order_this_month'] = json_encode($order_this_month );

        $order_last_month  = [90, 110, 160, 157, 170, 167, 100];
        $data['order_last_month'] = json_encode($order_last_month );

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

        // Calculate the average for each array
        $average_this_month = array_sum($order_this_month ) / count($order_this_month );
        $average_last_month = array_sum($order_last_month) / count($order_last_month);

        // Calculate the percentage growth
        $data['percentage_growth'] = (($average_this_month - $average_last_month) / $average_last_month) * 100;
       
        return view('backend/dashboard/index')->with($data);
    }
    public function login(Request $request)
    {
        //dd(session()->has('logined'));
        if(false == session()->has('logined')) { 

            if(strtolower($request->method()) == 'post'){
                //dd($request->input());
                if(isset($request->email) && isset($request->password)) {

                    $pass = hash('sha256', $request->password);          
                    $user = users::select('id','username','user_type')
                    ->where('email',$request->email)
                    ->where('password',$pass)
                    ->first();
                   
                    if(isset($user)) {

                        session([
                            "username" => $user->username,
                            "user_type" => $user->user_type,
                            "logined" => "true",
                        ]);
                        return redirect("/backend/dashboard");
                    }else{
                        return redirect("/backend-login")->with("login_err","Email หรือ Password ไม่ถูกต้อง");
                    }                
                }
            }
            return view('backend/login/login');
            
        }else{
            
            return redirect("/backend/dashboard");
        }
        
    }
    public function logout(Request $request)
    {        
        session()->forget('username');
        session()->forget('user_type');
        session()->forget('logined');
        return redirect('/backend-login');       
    }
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
                $data['users']->where('level',$request->level);
            }
            if(isset($request->status)) {
                $data['status'] = $request->status;
                $data['users']->where('status',$request->status);
            }
            if(isset($request->phone)) {
                $data['phone'] = $request->phone;
                $data['users']->where('phone',$request->phone);
            }
            $data['users'] = $data['users']->get();
        }
        return view('backend/dashboard/list_member')->with($data);
    }    
    public function member_add(Request $request)
    {
        $data['user_id'] = $request->id;
        return view('backend/dashboard/member_add')->with($data);
    }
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
                $pass = hash('sha256', $request->password);  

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
                    $pass = hash('sha256', $request->password);  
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
    
}




