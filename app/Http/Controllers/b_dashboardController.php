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
use App\Models\users;
use App\Models\address;

use Carbon\Carbon;

class b_dashboardController extends BaseController
{
    use AuthorizesRequests, DispatchesJobs, ValidatesRequests;

    public function index(Request $request)
    {       
        return view('backend/dashboard/index');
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




