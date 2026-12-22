<?php

namespace App\Support;

use App\Models\users;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Support Helper: BackendRole
 * ศูนย์กลางกำหนดสิทธิ์และบทบาท (RBAC) ของพนักงานหลังบ้าน ใช้ร่วมกันทั้ง Laravel `/backend` และ DRD SPA
 *
 * แก้ปัญหาอะไร:
 * - รวมรายการ Role ทั้ง 6 ระดับ (ADMIN, PROGRAMMER, PROJECT_MANAGER, TEAM_LEADER, STORE, STAFF),
 *   ชื่อตำแหน่งมาตรฐาน (POSITIONS), metadata สำหรับ UI และตารางสิทธิ์รายโมดูล (MODULE_ACCESS) ไว้ที่เดียว
 *
 * ข้อควรระวัง:
 * - ADMIN และ PROGRAMMER ได้สิทธิ์เข้าถึงทุกโมดูลเสมอ (short-circuit เป็น true ใน canAccess())
 * - `user_type` ในตาราง `users`: PROGRAMMER = 8 ส่วนบทบาทหลังบ้านอื่น = 4
 * - หากแก้ไขสิทธิ์ในคลาสนี้ ควรตรวจสอบสิทธิ์ฝั่ง DRD API (`app/Services/Drd/api.php` และ `db.php`) ให้สอดคล้องกัน
 */
class BackendRole
{
    public const ADMIN = 'ADMIN';
    public const PROGRAMMER = 'PROGRAMMER';
    public const PROJECT_MANAGER = 'PROJECT_MANAGER';
    public const TEAM_LEADER = 'TEAM_LEADER';
    public const STORE = 'STORE';
    public const STAFF = 'STAFF';

    /**
     * รายการชื่อตำแหน่งมาตรฐานสำหรับเลือกในฟอร์มจัดการพนักงาน (สอดคล้องกับหน้างาน DRD)
     */
    public const POSITIONS = [
        'ผู้บริหาร / ผู้ดูแลระบบ',
        'ผู้จัดการโครงการ',
        'โฟร์แมน / หัวหน้าช่าง',
        'ช่างเทคนิค',
        'วิศวกรเครื่องกล',
        'วิศวกรไฟฟ้า',
        'โปรแกรมเมอร์ PLC / HMI',
        'โปรแกรมเมอร์ระบบเว็บ / IT',
        'ประกอบและเดินสาย',
        'QC / Testing',
        'เจ้าหน้าที่คลังชิ้นงาน/Product',
        'ผู้ประสานงานโครงการ',
        'ฝ่ายขาย / แอดมินเพจ',
        'อื่น ๆ',
    ];

    /**
     * ข้อมูล metadata ของแต่ละบทบาท (label, badge CSS, user_type และคำอธิบายสิทธิ์)
     * ใช้แสดงผลร่วมกันทั้ง Laravel /backend และ DRD SPA
     */
    public const DEFINITIONS = [
        self::ADMIN => [
            'label' => 'Master Admin (สิทธิ์เต็มทุกโมดูล)',
            'short_label' => 'Master Admin',
            'badge_class' => 'dr-pill-success',
            'user_type' => 4,
            'description' => 'เข้าถึงทุกเมนู จัดการผู้ใช้งานหลังบ้าน อนุมัติใบเสนอราคา ออเดอร์ สินค้า สมาชิก สต๊อก KPI และ Audit Logs',
        ],
        self::PROGRAMMER => [
            'label' => 'Programmer / System Dev (สิทธิ์ระบบ & พัฒนา)',
            'short_label' => 'Programmer',
            'badge_class' => 'dr-pill-info',
            'user_type' => 8,
            'description' => 'เข้าถึงระบบหลังบ้านครบทุกโมดูล บทความ Link Program Mail ผู้ใช้งานหลังบ้าน AI และ Audit Logs',
        ],
        self::PROJECT_MANAGER => [
            'label' => 'Project Manager (โครงการ งาน สต๊อก ออเดอร์ KPI)',
            'short_label' => 'Project Manager',
            'badge_class' => 'dr-pill-success',
            'user_type' => 4,
            'description' => 'บริหารโครงการ มอบหมายงาน ตรวจรับงาน ดู KPI จัดการสต๊อก/BOM สินค้า คำสั่งซื้อ ใบเสนอราคา และผู้ช่วย AI',
        ],
        self::TEAM_LEADER => [
            'label' => 'Team Leader / Foreman (โครงการ งานวิศวกรรม KPI)',
            'short_label' => 'Team Leader',
            'badge_class' => 'dr-pill-warn',
            'user_type' => 4,
            'description' => 'ดูภาพรวมโครงการ สร้าง/มอบหมาย/อัปเดตงานในตาราง Gantt และดูรายงาน KPI ทีมวิศวกรรม',
        ],
        self::STORE => [
            'label' => 'Store / Inventory (สต๊อก สินค้า คำสั่งซื้อ)',
            'short_label' => 'Store',
            'badge_class' => 'dr-pill-info',
            'user_type' => 4,
            'description' => 'จัดการสต๊อกอะไหล่ รับเข้า-เบิกออก BOM จัดการสินค้า/เครื่องจักร คำสั่งซื้อ ใบเสนอราคา และของแถมเกม',
        ],
        self::STAFF => [
            'label' => 'Staff / Technician (ภาพรวม & งานตนเอง)',
            'short_label' => 'Staff',
            'badge_class' => 'dr-pill-neutral',
            'user_type' => 4,
            'description' => 'ดูภาพรวมและอัปเดตความคืบหน้างาน (Tasks) ที่ได้รับมอบหมาย พร้อมเข้าถึงคู่มือและโปรไฟล์ตนเอง',
        ],
    ];

    /**
     * ตารางกำหนดสิทธิ์การเข้าถึงระดับโมดูลสำหรับเมนูและ route ใน /backend
     * หมายเหตุ: หากเพิ่มโมดูลใหม่และไม่ได้ใส่ไว้ที่นี่ ระบบจะจำกัดให้เข้าได้เฉพาะ ADMIN และ PROGRAMMER โดยปริยาย
     */
    public const MODULE_ACCESS = [
        'dashboard' => [self::ADMIN, self::PROGRAMMER, self::PROJECT_MANAGER, self::TEAM_LEADER, self::STORE, self::STAFF],
        'profile' => [self::ADMIN, self::PROGRAMMER, self::PROJECT_MANAGER, self::TEAM_LEADER, self::STORE, self::STAFF],
        'manual' => [self::ADMIN, self::PROGRAMMER, self::PROJECT_MANAGER, self::TEAM_LEADER, self::STORE, self::STAFF],
        'sandbox' => [self::ADMIN, self::PROGRAMMER, self::PROJECT_MANAGER, self::TEAM_LEADER, self::STORE, self::STAFF],
        'projects' => [self::ADMIN, self::PROGRAMMER, self::PROJECT_MANAGER, self::TEAM_LEADER],
        'tasks' => [self::ADMIN, self::PROGRAMMER, self::PROJECT_MANAGER, self::TEAM_LEADER, self::STAFF],
        'kpi' => [self::ADMIN, self::PROGRAMMER, self::PROJECT_MANAGER, self::TEAM_LEADER],
        'documents' => [self::ADMIN, self::PROGRAMMER, self::PROJECT_MANAGER, self::TEAM_LEADER, self::STORE],
        'stock' => [self::ADMIN, self::PROGRAMMER, self::PROJECT_MANAGER, self::STORE],
        'orders' => [self::ADMIN, self::PROGRAMMER, self::PROJECT_MANAGER, self::STORE],
        'products' => [self::ADMIN, self::PROGRAMMER, self::PROJECT_MANAGER, self::STORE],
        'gifts' => [self::ADMIN, self::PROGRAMMER, self::STORE],
        'members' => [self::ADMIN, self::PROGRAMMER],
        'content' => [self::ADMIN, self::PROGRAMMER],
        'ai' => [self::ADMIN, self::PROGRAMMER, self::PROJECT_MANAGER],
        'staff' => [self::ADMIN, self::PROGRAMMER],
        'audit' => [self::ADMIN, self::PROGRAMMER],
    ];

    /**
     * คืนค่า role ทั้งหมดพร้อม metadata
     */
    public static function all(): array
    {
        return self::DEFINITIONS;
    }

    /**
     * คืนค่ารายชื่อรหัส role ทั้งหมด
     */
    public static function keys(): array
    {
        return array_keys(self::DEFINITIONS);
    }

    /**
     * ตรวจสอบว่ารหัส role ที่ส่งมาอยู่ใน DEFINITIONS หรือไม่
     */
    public static function isValid(?string $role): bool
    {
        if ($role === null || $role === '') {
            return false;
        }

        return array_key_exists(strtoupper(trim($role)), self::DEFINITIONS);
    }

    /**
     * แปลงค่า role ให้เป็นตัวพิมพ์ใหญ่ที่ถูกต้อง หากไม่รู้จักจะ fallback ตาม user_type (8=PROGRAMMER, อื่นๆ=ADMIN)
     */
    public static function normalize(?string $role, int $fallbackUserType = 4): string
    {
        $candidate = strtoupper(trim((string) $role));
        if (array_key_exists($candidate, self::DEFINITIONS)) {
            return $candidate;
        }

        return $fallbackUserType === 8 ? self::PROGRAMMER : self::ADMIN;
    }

    /**
     * แปลงชื่อ role เป็นค่า user_type ในตาราง `users` (8 สำหรับ PROGRAMMER, 4 สำหรับ role หลังบ้านอื่น)
     */
    public static function userTypeForRole(string $role): int
    {
        $normalized = self::normalize($role);

        return (int) (self::DEFINITIONS[$normalized]['user_type'] ?? 4);
    }

    /**
     * หา role ที่แท้จริงของผู้ใช้ตามลำดับความสำคัญ:
     * 1) คอลัมน์ `users.backend_role` ถ้ามีค่าถูกต้อง
     * 2) ค้นจากตาราง `drd_users` ด้วยอีเมล (ถ้ามีตาราง)
     * 3) fallback จาก `user_type` (8=PROGRAMMER, อื่นๆ=ADMIN)
     */
    public static function resolveForUser(users $user): string
    {
        $explicit = strtoupper(trim((string) ($user->backend_role ?? '')));
        if (array_key_exists($explicit, self::DEFINITIONS)) {
            return $explicit;
        }

        $email = strtolower(trim((string) ($user->email ?? '')));
        if ($email !== '' && Schema::hasTable('drd_users')) {
            try {
                $drdRole = DB::table('drd_users')
                    ->whereRaw('LOWER(email) = ?', [$email])
                    ->value('role');
                $drdNormalized = strtoupper(trim((string) $drdRole));
                if (array_key_exists($drdNormalized, self::DEFINITIONS)) {
                    return $drdNormalized;
                }
            } catch (\Throwable $e) {
                // Safe fallback when DRD table is unavailable
            }
        }

        return ((int) $user->user_type === 8) ? self::PROGRAMMER : self::ADMIN;
    }

    /**
     * ตรวจสอบว่า role ที่ระบุสามารถเข้าถึงโมดูลนั้นได้หรือไม่
     * ADMIN และ PROGRAMMER ผ่านทุกโมดูลเสมอ
     */
    public static function canAccess(?string $role, string $module): bool
    {
        $normalized = self::normalize($role);
        if ($normalized === self::ADMIN || $normalized === self::PROGRAMMER) {
            return true;
        }

        $allowed = self::MODULE_ACCESS[$module] ?? [self::ADMIN, self::PROGRAMMER];

        return in_array($normalized, $allowed, true);
    }

    /**
     * คืนชื่อเต็มสำหรับแสดงผลของ role
     */
    public static function label(?string $role): string
    {
        $normalized = self::normalize($role);

        return self::DEFINITIONS[$normalized]['label'] ?? $normalized;
    }

    /**
     * คืนชื่อย่อสำหรับ badge/ตารางของ role
     */
    public static function shortLabel(?string $role): string
    {
        $normalized = self::normalize($role);

        return self::DEFINITIONS[$normalized]['short_label'] ?? $normalized;
    }

    /**
     * คืนชื่อคลาส CSS ของ badge ตาม role
     */
    public static function badgeClass(?string $role): string
    {
        $normalized = self::normalize($role);

        return self::DEFINITIONS[$normalized]['badge_class'] ?? 'dr-pill-neutral';
    }

    /**
     * คืนคำอธิบายขอบเขตสิทธิ์ของ role
     */
    public static function description(?string $role): string
    {
        $normalized = self::normalize($role);

        return self::DEFINITIONS[$normalized]['description'] ?? '';
    }

    /**
     * สร้างชื่อที่แสดงผลของผู้ใช้ โดยไล่จาก firstname+surname -> name -> username -> email
     */
    public static function displayName(users $user): string
    {
        $full = trim(((string) ($user->firstname ?? '')) . ' ' . ((string) ($user->surname ?? '')));
        if ($full !== '') {
            return $full;
        }

        $name = trim((string) ($user->name ?? ''));
        if ($name !== '') {
            return $name;
        }

        $username = trim((string) ($user->username ?? ''));
        if ($username !== '') {
            return $username;
        }

        return (string) ($user->email ?? 'Staff');
    }

    /**
     * ดึงตัวอักษรย่อ 2 ตัวแรกสำหรับทำ avatar (รองรับ UTF-8 / ภาษาไทย)
     */
    public static function initials(string $displayName): string
    {
        $clean = trim($displayName);
        if ($clean === '') {
            return 'DR';
        }

        return mb_strtoupper(mb_substr($clean, 0, 2, 'UTF-8'), 'UTF-8');
    }

    /**
     * อ่าน role ปัจจุบันจาก Laravel session (`backend_role`) หากไม่พบจะ fallback จาก `backend_user_type`
     */
    public static function currentFromSession(): string
    {
        $role = session()->get('backend_role');
        if (self::isValid($role)) {
            return strtoupper(trim((string) $role));
        }

        $userType = (int) session()->get('backend_user_type', 4);

        return $userType === 8 ? self::PROGRAMMER : self::ADMIN;
    }
}
