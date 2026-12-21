<?php

namespace App\Http\Middleware;

use App\Http\Controllers\b_dashboardController;
use App\Models\users;
use App\Support\BackendRole;
use Closure;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Middleware ตรวจสอบการล็อกอินและสถานะบัญชีสำหรับผู้ดูแล/พนักงานฝั่ง /backend
 * ตรวจสอบทั้งตาราง users (user_type 4 หรือ 8 และ status = 1) และตาราง drd_users (ถ้ามี)
 * พร้อมอัปเดตข้อมูล Role และชื่อแสดงผลลง session ให้เป็นปัจจุบันทุก request
 */
class CheckMaster
{
    /** @var b_dashboardController */
    protected $b_dashboardController;

    /**
     * รับ instance ของ b_dashboardController ผ่าน Dependency Injection (คงไว้ตามโครงสร้างเดิม)
     */
    public function __construct(b_dashboardController $b_dashboardController)
    {
        $this->b_dashboardController = $b_dashboardController;
    }

    /**
     * ตรวจสิทธิ์ session หลังบ้านก่อนอนุญาตให้ผ่านเข้าสู่ controller
     * หากไม่ผ่านเงื่อนไขหรือถูกระงับบัญชี จะล้าง session หลังบ้านและ redirect ไป /backend-login
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle($request, Closure $next)
    {
        if (session()->get('backend_logined') === true && session()->has('backend_user_id')) {
            $userId = (int) session()->get('backend_user_id');
            $userType = (int) session()->get('backend_user_type');

            // อนุญาตเฉพาะบัญชีฝั่งหลังบ้าน (user_type 4 = พนักงาน, 8 = แอดมิน/มาสเตอร์)
            if (in_array($userType, [4, 8], true)) {
                $user = users::where('id', $userId)
                    ->whereIn('user_type', [4, 8])
                    ->where('status', 1)
                    ->first();

                if ($user) {
                    // เช็กเพิ่มฝั่งระบบ DRD ด้วย เผื่อบัญชีถูกปิดใช้งานในตาราง drd_users (isActive = 0)
                    $drdInactive = false;
                    $email = strtolower(trim((string) $user->email));
                    if ($email !== '' && Schema::hasTable('drd_users')) {
                        try {
                            $drdActiveVal = DB::table('drd_users')
                                ->whereRaw('LOWER(email) = ?', [$email])
                                ->value('isActive');
                            if ($drdActiveVal !== null && (int) $drdActiveVal === 0) {
                                $drdInactive = true;
                            }
                        } catch (\Throwable $e) {
                            // ข้ามไปหากตารางหรือคอลัมน์ฝั่ง DRD ยังไม่พร้อมใช้งาน
                        }
                    }

                    if (!$drdInactive) {
                        // ซิงก์ข้อมูล Role และโปรไฟล์ล่าสุดลง session เพื่อให้การเปลี่ยนสิทธิ์มีผลทันทีโดยไม่ต้องล็อกอินใหม่
                        $resolvedRole = BackendRole::resolveForUser($user);
                        $displayName = BackendRole::displayName($user);
                        session([
                            'backend_username' => $user->username !== '' && $user->username !== null ? $user->username : $displayName,
                            'backend_display_name' => $displayName,
                            'backend_user_type' => (int) $user->user_type,
                            'backend_role' => $resolvedRole,
                            'backend_position' => (string) ($user->position ?? ''),
                            'backend_email' => (string) $user->email,
                        ]);

                        return $next($request);
                    }
                }
            }
        }

        // หาก session ไม่ถูกต้องหรือบัญชีถูกระงับ ให้ล้างข้อมูลฝั่งหลังบ้านออกทั้งหมดแล้วส่งกลับหน้าล็อกอิน
        session()->forget([
            'backend_user_id',
            'backend_username',
            'backend_display_name',
            'backend_user_type',
            'backend_role',
            'backend_position',
            'backend_email',
            'backend_logined',
        ]);

        return redirect('/backend-login');
    }
}
