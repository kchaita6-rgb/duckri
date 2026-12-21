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

/**
 * Controller สำหรับทดสอบการส่งอีเมลฝั่งหลังบ้าน และมี static helper สำหรับส่งอีเมลยืนยันสมัครสมาชิก / รีเซ็ตรหัสผ่าน
 * เรียกใช้งาน Mailable: DuckMail, DuckMail_register และ DuckMail_forget_password
 */
class b_mailController extends BaseController
{
    use AuthorizesRequests, DispatchesJobs, ValidatesRequests;

    /** แสดงหน้าฟอร์มทดสอบส่งอีเมล (/backend/mail) */
    public function index(Request $request) {
        return view("backend/mail/mailtest");
    }
    /**
     * ส่งอีเมลทดสอบจากหน้าหลังบ้าน
     * มีการตัดอักขระขึ้นบรรทัดใหม่ (\r, \n) ออกจากอีเมลผู้รับ/หัวข้อ/title เพื่อป้องกัน Email Header Injection
     */
    public function sendMail(Request $request) {
        $validated = $request->validate([
            'tomail' => 'required|email|max:255',
            'subject' => 'required|string|max:255',
            'title' => 'nullable|string|max:255',
            'body' => 'required|string|max:20000',
        ], [
            'tomail.required' => 'กรุณากรอกอีเมลผู้รับ',
            'tomail.email' => 'รูปแบบอีเมลผู้รับไม่ถูกต้อง',
            'subject.required' => 'กรุณากรอกหัวข้ออีเมล (Subject)',
            'body.required' => 'กรุณากรอกเนื้อหาอีเมล (Body)',
        ]);

        // ตัด \r และ \n ป้องกันการแทรก header แปลกปลอมลงในอีเมล
        $sanitizeHeader = function (?string $value): string {
            return trim(str_replace(["\r", "\n"], ' ', (string) $value));
        };

        $emailTo = $sanitizeHeader($validated['tomail']);
        $subject = $sanitizeHeader($validated['subject']);
        $title = $sanitizeHeader($validated['title'] ?? '');
        if ($title === '') {
            $title = $subject;
        }
        $body = (string) $validated['body'];

        $details = [
            'title' => $title,
            'body' => $body,
            'subject' => $subject,
        ];

        try {
            \Mail::to($emailTo)
                ->send(new DuckMail($details, $subject));

            if (\Mail::failures()) {
                return redirect('/backend/mail')
                    ->withInput()
                    ->with('red_fail', 'Fail , ไม่สามารถส่ง Email ได้ กรุณาตรวจสอบการตั้งค่า SMTP');
            }
        } catch (\Throwable $e) {
            return redirect('/backend/mail')
                ->withInput()
                ->with('red_fail', 'ไม่สามารถส่ง Email ได้: ' . e($e->getMessage()));
        }

        return redirect('/backend/mail')->with('red_status', 'ส่งอีเมลถึง ' . e($emailTo) . ' เรียบร้อย');
    }
    /**
     * ส่งอีเมลพร้อมลิงก์ยืนยันตัวตนหลังสมัครสมาชิกใหม่ (เรียกใช้จาก fn_page_control)
     *
     * @param  string  $link     URL สำหรับกดยืนยันอีเมล
     * @param  string  $tomail   อีเมลผู้รับ
     * @param  int|string  $user_id  รหัสสมาชิก
     * @return bool  คืน true หากส่งสำเร็จ, false หากมีรายการ failure
     */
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
    /**
     * ส่งรหัสผ่านใหม่ที่ระบบสุ่มขึ้นไปยังอีเมลของผู้ใช้กรณีลืมรหัสผ่าน
     *
     * @param  string  $new_pass  รหัสผ่านใหม่ (plaintext ที่จะส่งให้ผู้ใช้ไปล็อกอิน)
     * @param  string  $tomail    อีเมลผู้รับ
     * @param  int|string  $user_id  รหัสสมาชิก
     * @return bool  คืน true หากส่งสำเร็จ, false หากมีรายการ failure
     */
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



