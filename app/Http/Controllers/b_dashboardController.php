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
        return view('backend/dashboard/list_member')->with($data);
    }
    public function member_edit(Request $request)
    {
        $data['user_id'] = $request->id;
        return view('backend/dashboard/member_edit')->with($data);
    }
    public function member_reset_password(Request $request)
    {
        $data['user_id'] = $request->id;
        return view('backend/dashboard/member_reset_password')->with($data);
    }
    public function member_address(Request $request)
    {
        $data['user_id'] = $request->id;
        return view('backend/dashboard/member_address')->with($data);
    }
    public function member_update(Request $request)
    {
        
        return redirect('/backend/member')->with("red_status","บันทึกข้อมูลเรียบร้อย");
    }
    public function member_add_address(Request $request)
    {
        
        return redirect('/backend/member_edit/1')->with("red_status","บันทึกข้อมูลเรียบร้อย");
    }
    public function member_update_password(Request $request)
    {
        
        return redirect('/backend/member')->with("red_status","Reset Password เรียบร้อย");
    }
    
}




