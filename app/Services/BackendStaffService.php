<?php

namespace App\Services;

use App\Models\users;
use App\Support\BackendRole;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

/**
 * Service: BackendStaffService
 * จัดการวงจรชีวิตบัญชีพนักงานหลังบ้าน (สร้าง, แก้ไข, เปิด/ปิดใช้งาน, รีเซ็ตรหัสผ่าน, อัปเดตโปรไฟล์ตนเอง)
 * พร้อมซิงก์ข้อมูลให้ตรงกันระหว่างตาราง `users` (Laravel) และ `drd_users` (DRD SPA)
 *
 * แก้ปัญหาอะไร:
 * - ป้องกันปัญหาข้อมูลพนักงานและสิทธิ์สองระบบหลุดซิงก์กัน
 * - กันไม่ให้แอดมินปิดใช้งานหรือลดสิทธิ์บัญชีของตัวเองโดยไม่ตั้งใจ
 * - รองรับพนักงานที่ไม่มีอีเมลบริษัท โดยสร้างอีเมลภายใน `@staff.duckriders.local` ให้อัตโนมัติ
 *
 * ข้อควรระวัง:
 * - ทำการแก้ไขเฉพาะผู้ใช้ที่มี `user_type IN (4, 8)` เท่านั้น (ไม่ยุ่งกับสมาชิกหน้าเว็บ)
 * - การอัปเดตโปรไฟล์ตนเอง (`updateOwnProfile`) จะไม่อนุญาตให้เปลี่ยนสิทธิ์ (`backend_role`)
 * - ใช้ `Schema::hasColumn()` เช็กคอลัมน์เสริมเพื่อรองรับทั้งฐานข้อมูลเก่าและใหม่
 */
class BackendStaffService
{
    /**
     * ตรวจสอบรูปแบบ Username (3-50 ตัวอักษร, ใช้ได้เฉพาะ a-z, A-Z, 0-9, ., _, -)
     * และเช็กไม่ให้ซ้ำกับบัญชีอื่นแบบ case-insensitive
     *
     * @throws ValidationException
     */
    public function validateUsername(string $rawUsername, ?int $ignoreUserId = null): string
    {
        $username = trim($rawUsername);
        if ($username === '') {
            throw ValidationException::withMessages([
                'username' => ['กรุณากรอก Username สำหรับเข้าสู่ระบบ'],
            ]);
        }

        if (preg_match('/^[a-zA-Z0-9._-]{3,50}$/', $username) !== 1) {
            throw ValidationException::withMessages([
                'username' => ['Username ต้องยาว 3-50 ตัวอักษร และใช้ได้เฉพาะ a-z, A-Z, 0-9, ., _, -'],
            ]);
        }

        $dupQuery = users::where('username', '!=', '')
            ->whereRaw('LOWER(username) = ?', [strtolower($username)]);
        if ($ignoreUserId !== null) {
            $dupQuery->where('id', '!=', $ignoreUserId);
        }

        if ($dupQuery->exists()) {
            throw ValidationException::withMessages([
                'username' => ['Username นี้ถูกใช้งานแล้ว กรุณาใช้ชื่ออื่น'],
            ]);
        }

        return $username;
    }

    /**
     * ตรวจสอบอีเมลและเช็กความซ้ำ หากไม่ได้กรอกจะสร้างอีเมลภายในแบบไม่ซ้ำให้
     * รูปแบบ `<username>@staff.duckriders.local` (ต่อ +1, +2 ไปเรื่อยๆ ถ้าชน)
     *
     * @throws ValidationException
     */
    public function resolveUniqueEmail(?string $rawEmail, string $username, ?int $ignoreUserId = null): string
    {
        $email = strtolower(trim((string) $rawEmail));

        if ($email !== '') {
            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                throw ValidationException::withMessages([
                    'email' => ['รูปแบบอีเมลไม่ถูกต้อง'],
                ]);
            }

            $dupQuery = users::whereRaw('LOWER(email) = ?', [$email]);
            if ($ignoreUserId !== null) {
                $dupQuery->where('id', '!=', $ignoreUserId);
            }
            if ($dupQuery->exists()) {
                throw ValidationException::withMessages([
                    'email' => ['อีเมลนี้ถูกใช้งานในระบบแล้ว'],
                ]);
            }

            return $email;
        }

        $baseLocal = strtolower(preg_replace('/[^a-zA-Z0-9._-]/', '', $username) ?: 'staff');
        $candidate = $baseLocal . '@staff.duckriders.local';
        $suffix = 1;

        while (true) {
            $dupQuery = users::whereRaw('LOWER(email) = ?', [$candidate]);
            if ($ignoreUserId !== null) {
                $dupQuery->where('id', '!=', $ignoreUserId);
            }
            if (!$dupQuery->exists()) {
                return $candidate;
            }
            $candidate = $baseLocal . '+' . $suffix . '@staff.duckriders.local';
            $suffix++;
        }
    }

    /**
     * สร้างหรือแก้ไขบัญชีพนักงานหลังบ้านภายใน DB transaction แล้วซิงก์ต่อไปยัง `drd_users`
     * - ป้องกันไม่ให้ `$actorUserId` ปิดใช้งานหรือลดสิทธิ์ของตัวเอง
     * - บังคับรหัสผ่านอย่างน้อย 8 ตัวอักษร (ตอนสร้างบังคับกรอก, ตอนแก้ไขจะเปลี่ยนเฉพาะเมื่อกรอกมา)
     * - รองรับการระบุตำแหน่งกำหนดเอง (`__custom__` หรือเลือก `อื่น ๆ` พร้อม `position_custom`)
     *
     * @throws ValidationException
     */
    public function saveStaff(array $data, ?int $editingUserId = null, ?int $actorUserId = null): users
    {
        $existing = null;
        if ($editingUserId !== null) {
            $existing = users::where('id', $editingUserId)
                ->whereIn('user_type', [4, 8])
                ->firstOrFail();
        }

        $previousEmail = $existing ? strtolower(trim((string) $existing->email)) : null;

        $username = $this->validateUsername((string) ($data['username'] ?? ''), $existing ? (int) $existing->id : null);
        $email = $this->resolveUniqueEmail($data['email'] ?? null, $username, $existing ? (int) $existing->id : null);

        $role = BackendRole::normalize((string) ($data['backend_role'] ?? 'STAFF'));
        $isActive = array_key_exists('status', $data)
            ? ((string) $data['status'] === '1' || $data['status'] === 1 || $data['status'] === true)
            : true;

        if ($existing && $actorUserId !== null && (int) $existing->id === $actorUserId) {
            if (!$isActive) {
                throw ValidationException::withMessages([
                    'status' => ['ไม่สามารถปิดใช้งานบัญชีของตนเองได้'],
                ]);
            }
            if (!BackendRole::canAccess($role, 'staff')) {
                throw ValidationException::withMessages([
                    'backend_role' => ['ไม่สามารถลดสิทธิ์ของตนเองออกจากกลุ่มผู้ดูแลระบบได้'],
                ]);
            }
        }

        $firstname = trim((string) ($data['firstname'] ?? ''));
        $surname = trim((string) ($data['surname'] ?? ''));
        $fullName = trim($firstname . ' ' . $surname);
        if ($fullName === '' && !empty($data['full_name'])) {
            $parts = preg_split('/\s+/', trim((string) $data['full_name']), 2);
            $firstname = $parts[0] ?? '';
            $surname = $parts[1] ?? '';
            $fullName = trim($firstname . ' ' . $surname);
        }
        if ($firstname === '') {
            throw ValidationException::withMessages([
                'firstname' => ['กรุณากรอกชื่อผู้ใช้งาน'],
            ]);
        }

        $rawPassword = (string) ($data['password'] ?? '');
        if (!$existing && strlen($rawPassword) < 8) {
            throw ValidationException::withMessages([
                'password' => ['กรุณากำหนดรหัสผ่านอย่างน้อย 8 ตัวอักษร'],
            ]);
        }
        if ($existing && $rawPassword !== '' && strlen($rawPassword) < 8) {
            throw ValidationException::withMessages([
                'password' => ['รหัสผ่านใหม่ต้องมีอย่างน้อย 8 ตัวอักษร'],
            ]);
        }

        $positionCustom = trim((string) ($data['position_custom'] ?? ''));
        $position = trim((string) ($data['position'] ?? ''));
        if ($position === '__custom__' || ($position === 'อื่น ๆ' && $positionCustom !== '')) {
            $position = $positionCustom !== '' ? $positionCustom : 'อื่น ๆ';
        }
        if ($position === '') {
            $position = 'ช่างเทคนิค';
        }

        $department = trim((string) ($data['department_name'] ?? ''));
        $prefix = trim((string) ($data['prefix'] ?? ''));
        $phone = preg_replace('/\D+/', '', (string) ($data['phone'] ?? ''));

        return DB::transaction(function () use (
            $existing,
            $previousEmail,
            $username,
            $email,
            $rawPassword,
            $prefix,
            $firstname,
            $surname,
            $fullName,
            $phone,
            $position,
            $department,
            $role,
            $isActive
        ) {
            $user = $existing ?: new users();
            $user->username = $username;
            $user->email = $email;
            $user->prefix = $prefix;
            $user->firstname = $firstname;
            $user->surname = $surname;
            $user->phone = $phone;
            $user->level = $user->level ?? 1;
            $user->user_type = BackendRole::userTypeForRole($role);
            $user->status = $isActive ? 1 : 0;
            $user->email_verify = 1;

            if (Schema::hasColumn('users', 'name')) {
                $user->name = $fullName;
            }
            if (Schema::hasColumn('users', 'backend_role')) {
                $user->backend_role = $role;
            }
            if (Schema::hasColumn('users', 'position')) {
                $user->position = $position;
            }
            if (Schema::hasColumn('users', 'department_name')) {
                $user->department_name = $department;
            }
            if ($rawPassword !== '') {
                $user->password = Hash::make($rawPassword);
            }

            $user->save();
            $this->syncToDrdUsers($user, $previousEmail, $role, $position, $department);

            return $user->fresh();
        });
    }

    /**
     * เปิด/ปิดสถานะการใช้งานบัญชีพนักงานพร้อมซิงก์ต่อไปยัง `drd_users`
     * ไม่อนุญาตให้ผู้ใช้ปิดใช้งานบัญชีของตนเอง
     *
     * @throws ValidationException
     */
    public function toggleStatus(int $userId, bool $active, ?int $actorUserId = null): users
    {
        $user = users::where('id', $userId)
            ->whereIn('user_type', [4, 8])
            ->firstOrFail();

        if (!$active && $actorUserId !== null && (int) $user->id === $actorUserId) {
            throw ValidationException::withMessages([
                'status' => ['ไม่สามารถปิดใช้งานบัญชีของตนเองได้'],
            ]);
        }

        $user->status = $active ? 1 : 0;
        $user->save();

        $this->syncToDrdUsers($user, $user->email);

        return $user->fresh();
    }

    /**
     * รีเซ็ตรหัสผ่านใหม่ให้กับบัญชีพนักงาน (user_type 4 หรือ 8) โดยเข้ารหัสด้วย Hash::make()
     */
    public function resetPassword(int $userId, string $newPassword): users
    {
        $user = users::where('id', $userId)
            ->whereIn('user_type', [4, 8])
            ->firstOrFail();

        $user->password = Hash::make($newPassword);
        $user->save();

        return $user->fresh();
    }

    /**
     * อัปเดตข้อมูลโปรไฟล์พื้นฐานของผู้ใช้ที่ล็อกอินอยู่ และซิงก์ไป `drd_users`
     * หมายเหตุ: เมธอดนี้จะไม่แก้ไข `backend_role` หรือ `user_type` เพื่อป้องกันการยกระดับสิทธิ์เอง
     *
     * @throws ValidationException
     */
    public function updateOwnProfile(users $user, array $data): users
    {
        $previousEmail = strtolower(trim((string) $user->email));
        $username = $this->validateUsername((string) ($data['username'] ?? ''), (int) $user->id);
        $email = $this->resolveUniqueEmail($data['email'] ?? null, $username, (int) $user->id);

        $firstname = trim((string) ($data['firstname'] ?? ''));
        $surname = trim((string) ($data['surname'] ?? ''));
        if ($firstname === '') {
            throw ValidationException::withMessages([
                'firstname' => ['กรุณากรอกชื่อผู้ใช้งาน'],
            ]);
        }
        $fullName = trim($firstname . ' ' . $surname);

        $positionCustom = trim((string) ($data['position_custom'] ?? ''));
        $position = trim((string) ($data['position'] ?? ($user->position ?? '')));
        if ($position === '__custom__' || ($position === 'อื่น ๆ' && $positionCustom !== '')) {
            $position = $positionCustom !== '' ? $positionCustom : 'อื่น ๆ';
        }

        $department = trim((string) ($data['department_name'] ?? ($user->department_name ?? '')));
        $prefix = trim((string) ($data['prefix'] ?? ''));
        $phone = preg_replace('/\D+/', '', (string) ($data['phone'] ?? ''));

        $user->username = $username;
        $user->email = $email;
        $user->prefix = $prefix;
        $user->firstname = $firstname;
        $user->surname = $surname;
        $user->phone = $phone;

        if (Schema::hasColumn('users', 'name')) {
            $user->name = $fullName;
        }
        if (Schema::hasColumn('users', 'position')) {
            $user->position = $position;
        }
        if (Schema::hasColumn('users', 'department_name')) {
            $user->department_name = $department;
        }

        $user->save();
        $role = BackendRole::resolveForUser($user);
        $this->syncToDrdUsers($user, $previousEmail, $role, $position, $department);

        return $user->fresh();
    }

    /**
     * ซิงก์ข้อมูลพนักงานจากตาราง `users` ไปยัง `drd_users` (ทำงานเฉพาะเมื่อมีตาราง `drd_users`)
     * จะค้นหาแถวเดิมจากอีเมลเก่า (`$previousEmail`) ก่อนแล้วค่อยอีเมลปัจจุบัน
     * เพื่อให้กรณีเปลี่ยนอีเมลยังคงอัปเดตแถวเดิมแทนการสร้างซ้ำ
     */
    public function syncToDrdUsers(
        users $user,
        ?string $previousEmail = null,
        ?string $resolvedRole = null,
        ?string $resolvedPosition = null,
        ?string $resolvedDepartment = null
    ): void {
        if (!Schema::hasTable('drd_users')) {
            return;
        }

        $email = strtolower(trim((string) $user->email));
        if ($email === '') {
            return;
        }

        $role = $resolvedRole ?: BackendRole::resolveForUser($user);
        $fullName = BackendRole::displayName($user);
        $position = $resolvedPosition !== null
            ? $resolvedPosition
            : (string) ($user->position ?? '');
        $department = $resolvedDepartment !== null
            ? $resolvedDepartment
            : (string) ($user->department_name ?? '');
        $isActive = ((int) $user->status === 1) ? 1 : 0;

        $lookupEmails = array_values(array_unique(array_filter([
            strtolower(trim((string) $previousEmail)),
            $email,
        ])));

        $existingDrd = null;
        foreach ($lookupEmails as $candidateEmail) {
            $existingDrd = DB::table('drd_users')
                ->whereRaw('LOWER(email) = ?', [$candidateEmail])
                ->first();
            if ($existingDrd) {
                break;
            }
        }

        $payload = [
            'email' => $email,
            'fullName' => $fullName,
            'role' => $role,
            'isActive' => $isActive,
            'position' => $position !== '' ? $position : 'ผู้ปฏิบัติงาน',
            'departmentName' => $department,
        ];

        if (Schema::hasColumn('drd_users', 'updatedAt')) {
            $payload['updatedAt'] = now()->format('Y-m-d H:i:s');
        }

        if ($existingDrd) {
            DB::table('drd_users')->where('id', $existingDrd->id)->update($payload);
            return;
        }

        $payload['id'] = (string) Str::uuid();
        if (Schema::hasColumn('drd_users', 'departmentId')) {
            $payload['departmentId'] = '';
        }
        if (Schema::hasColumn('drd_users', 'createdAt')) {
            $payload['createdAt'] = now()->format('Y-m-d H:i:s');
        }

        DB::table('drd_users')->insert($payload);
    }
}
