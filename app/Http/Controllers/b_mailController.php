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
use App\Mail\DuckMail;
use App\Mail\DuckMail_register;
use App\Mail\DuckMail_forget_password;

use Carbon\Carbon;

class b_mailController extends BaseController
{
    use AuthorizesRequests, DispatchesJobs, ValidatesRequests;

    public function index(Request $request) {
        return view("backend/mail/mailtest");
    }
    public function sendMail(Request $request) {

        $details = [
            "title" => $request->title,
            'body' => $request->body           
        ];
        $subject = $request->subject;
        $emailTo = $request->tomail;
        \Mail::to($emailTo)            
            ->send(new DuckMail($details, $subject));
        
        if (\Mail::failures()) {
            return redirect('/backend/mail')->with("red_fail","Fail , ไม่สามารถส่ง Email");
        }

        return redirect('/backend/mail')->with("red_status","ส่งอีเมลถึง ". $emailTo ." เรียบร้อย");
    }
    public static function sendMailRegister($link, $tomail, $user_id) {

        $details = [            
            'link' => $link           
        ];
        $subject = "Duckrider : Verification Email for Register (สมัครสมาชิก ".$user_id.")";
        $emailTo = $tomail;
        \Mail::to($emailTo)            
            ->send(new DuckMail_register($details, $subject));
        
        if (\Mail::failures()) {
            return false;
        }

        return true;
    }
    public static function sendMailForgetPassword($new_pass, $tomail, $user_id) {

        $details = [            
            'new_pass' => $new_pass           
        ];
        $subject = "Duckrider : Reset Password for Login (ลืมรหัสผ่าน ".$user_id.")";
        $emailTo = $tomail;
        \Mail::to($emailTo)            
            ->send(new DuckMail_forget_password($details, $subject));
        
        if (\Mail::failures()) {
            return false;
        }

        return true;
    }
}



