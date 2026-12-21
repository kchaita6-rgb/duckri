<?php

namespace App\Http\Controllers;

use App\Models\users;
use App\Services\AuditLogger;
use App\Services\BackendStaffService;
use App\Support\BackendRole;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller as BaseController;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

/**
 * Controller ฝั่งหลังบ้านสำหรับจัดการบัญชีพนักงาน/แอดมิน (user_type 4 และ 8)
 * ครอบคลุมการค้นหา, เพิ่ม/แก้ไขบัญชี, รีเซ็ตรหัสผ่าน, เปิด/ระงับสิทธิ์ และหน้าโปรไฟล์ส่วนตัวของพนักงาน
 */
class b_staffController extends BaseController
{
    /**
     * @var BackendStaffService
     */
    protected $staffService;

    public function __construct(BackendStaffService $staffService)
    {
        $this->staffService = $staffService;
    }

    /**
     * List all backend staff/admin accounts with filters and summary KPIs.
     */
    /** แสดงหน้ารายชื่อบัญชีพนักงาน/แอดมินทั้งหมด พร้อมตัวกรอง search/role/status และตัวเลขสรุป KPI */
    public function index(Request $request)
    {
        $search = trim((string) $request->query('search', ''));
        $roleFilter = strtoupper(trim((string) $request->query('role', '')));
        $statusFilter = trim((string) $request->query('status', ''));

        $allStaff = users::whereIn('user_type', [4, 8])
            ->orderByDesc('status')
            ->orderBy('id', 'asc')
            ->get()
            ->map(function (users $user) {
                $user->resolved_role = BackendRole::resolveForUser($user);
                $user->display_name = BackendRole::displayName($user);
                return $user;
            });

        $totalCount = $allStaff->count();
        $activeCount = $allStaff->where('status', 1)->count();
        $adminCount = $allStaff->filter(function ($u) {
            return in_array($u->resolved_role, [BackendRole::ADMIN, BackendRole::PROGRAMMER], true);
        })->count();
        $inactiveCount = $allStaff->where('status', 0)->count();

        $filtered = $allStaff->filter(function ($u) use ($search, $roleFilter, $statusFilter) {
            if ($roleFilter !== '' && $u->resolved_role !== $roleFilter) {
                return false;
            }
            if ($statusFilter !== '' && (string) ((int) $u->status) !== $statusFilter) {
                return false;
            }
            if ($search !== '') {
                $haystack = strtolower(implode(' ', [
                    (string) $u->username,
                    (string) $u->email,
                    (string) $u->display_name,
                    (string) ($u->position ?? ''),
                    (string) ($u->department_name ?? ''),
                    (string) $u->phone,
                ]));
                if (strpos($haystack, strtolower($search)) === false) {
                    return false;
                }
            }
            return true;
        })->values();

        return view('backend.system.staff_index', [
            'staffList' => $filtered,
            'roles' => BackendRole::all(),
            'filters' => [
                'search' => $search,
                'role' => $roleFilter,
                'status' => $statusFilter,
            ],
            'stats' => [
                'total' => $totalCount,
                'active' => $activeCount,
                'admins' => $adminCount,
                'inactive' => $inactiveCount,
            ],
            'currentUserId' => (int) session()->get('backend_user_id'),
        ]);
    }

    /**
     * Show create form for a new backend staff account.
     */
    /** แสดงฟอร์มสร้างบัญชีผู้ใช้งานหลังบ้านใหม่ */
    public function create()
    {
        return view('backend.system.staff_form', [
            'mode' => 'create',
            'staff' => null,
            'roles' => BackendRole::all(),
            'positions' => BackendRole::POSITIONS,
            'resolvedRole' => BackendRole::STAFF,
        ]);
    }

    /**
     * Store a new backend staff account.
     */
    /** บันทึกบัญชีพนักงานใหม่ผ่าน BackendStaffService และลง Audit Log */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'username' => 'required|string|max:50',
            'password' => 'required|string|min:8|max:255',
            'password_confirmation' => 'required|same:password',
            'prefix' => 'nullable|string|max:32',
            'firstname' => 'required|string|max:64',
            'surname' => 'nullable|string|max:64',
            'position' => 'required|string|max:150',
            'position_custom' => 'nullable|string|max:150',
            'department_name' => 'nullable|string|max:191',
            'email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:20',
            'backend_role' => 'required|string|in:' . implode(',', BackendRole::keys()),
            'status' => 'required|in:0,1',
        ], [
            'username.required' => 'กรุณากรอก Username สำหรับเข้าสู่ระบบ',
            'password.required' => 'กรุณากรอกรหัสผ่าน',
            'password.min' => 'รหัสผ่านต้องมีอย่างน้อย 8 ตัวอักษร',
            'password_confirmation.same' => 'การยืนยันรหัสผ่านไม่ตรงกัน',
            'firstname.required' => 'กรุณากรอกชื่อผู้ใช้งาน',
            'email.email' => 'รูปแบบอีเมลไม่ถูกต้อง',
        ]);

        $actorId = (int) session()->get('backend_user_id');
        $created = $this->staffService->saveStaff($validated, null, $actorId);

        AuditLogger::log('backend_staff_created', 'users', $created->id, [
            'username' => $created->username,
            'role' => BackendRole::resolveForUser($created),
            'position' => $created->position,
        ], $request);

        return redirect('/backend/staff')->with('red_status', 'เพิ่มผู้ใช้งานหลังบ้าน "' . $created->username . '" เรียบร้อยแล้ว');
    }

    /**
     * Show edit form for an existing backend staff account.
     */
    /** แสดงฟอร์มแก้ไขข้อมูลบัญชีพนักงานตาม id (เฉพาะ user_type 4 และ 8) */
    public function edit(int $id)
    {
        $staff = users::where('id', $id)
            ->whereIn('user_type', [4, 8])
            ->first();

        if (!$staff) {
            return redirect('/backend/staff')->with('fail_status', 'ไม่พบบัญชีผู้ใช้งานหลังบ้านที่ต้องการแก้ไข');
        }

        return view('backend.system.staff_form', [
            'mode' => 'edit',
            'staff' => $staff,
            'roles' => BackendRole::all(),
            'positions' => BackendRole::POSITIONS,
            'resolvedRole' => BackendRole::resolveForUser($staff),
        ]);
    }

    /**
     * Update an existing backend staff account.
     */
    /**
     * อัปเดตข้อมูลบัญชีพนักงานเดิม พร้อมซิงก์ค่าลง session ทันทีหากผู้ใช้กำลังแก้ไขบัญชีของตัวเอง
     */
    public function update(Request $request, int $id)
    {
        $validated = $request->validate([
            'username' => 'required|string|max:50',
            'password' => 'nullable|string|min:8|max:255',
            'password_confirmation' => 'nullable|same:password',
            'prefix' => 'nullable|string|max:32',
            'firstname' => 'required|string|max:64',
            'surname' => 'nullable|string|max:64',
            'position' => 'required|string|max:150',
            'position_custom' => 'nullable|string|max:150',
            'department_name' => 'nullable|string|max:191',
            'email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:20',
            'backend_role' => 'required|string|in:' . implode(',', BackendRole::keys()),
            'status' => 'required|in:0,1',
        ], [
            'username.required' => 'กรุณากรอก Username สำหรับเข้าสู่ระบบ',
            'password.min' => 'รหัสผ่านใหม่ต้องมีอย่างน้อย 8 ตัวอักษร',
            'password_confirmation.same' => 'การยืนยันรหัสผ่านไม่ตรงกัน',
            'firstname.required' => 'กรุณากรอกชื่อผู้ใช้งาน',
            'email.email' => 'รูปแบบอีเมลไม่ถูกต้อง',
        ]);

        if (!empty($validated['password']) && ($validated['password_confirmation'] ?? '') !== $validated['password']) {
            throw ValidationException::withMessages([
                'password_confirmation' => ['การยืนยันรหัสผ่านไม่ตรงกัน'],
            ]);
        }

        $actorId = (int) session()->get('backend_user_id');
        $updated = $this->staffService->saveStaff($validated, $id, $actorId);

        // ถ้าแอดมินแก้ไขบัญชีของตัวเอง ให้อัปเดตข้อมูลใน session ทันทีเพื่อไม่ให้ชื่อหรือสิทธิ์แสดงผลค้างค่าเก่า
        if ((int) $updated->id === $actorId) {
            $resolvedRole = BackendRole::resolveForUser($updated);
            session([
                'backend_username' => $updated->username,
                'backend_display_name' => BackendRole::displayName($updated),
                'backend_user_type' => (int) $updated->user_type,
                'backend_role' => $resolvedRole,
                'backend_position' => (string) ($updated->position ?? ''),
                'backend_email' => (string) $updated->email,
            ]);
        }

        AuditLogger::log('backend_staff_updated', 'users', $updated->id, [
            'username' => $updated->username,
            'role' => BackendRole::resolveForUser($updated),
            'position' => $updated->position,
            'status' => (int) $updated->status,
        ], $request);

        return redirect('/backend/staff')->with('red_status', 'บันทึกการแก้ไขข้อมูล "' . $updated->username . '" เรียบร้อยแล้ว');
    }

    /**
     * Quick password reset by Admin for a backend staff account.
     */
    /** รีเซ็ตรหัสผ่านของบัญชีพนักงานที่ระบุโดยแอดมิน และบันทึก Audit Log */
    public function resetPassword(Request $request, int $id)
    {
        $validated = $request->validate([
            'password' => 'required|string|min:8|max:255',
            'password_confirmation' => 'required|same:password',
        ], [
            'password.required' => 'กรุณากรอกรหัสผ่านใหม่',
            'password.min' => 'รหัสผ่านต้องมีอย่างน้อย 8 ตัวอักษร',
            'password_confirmation.same' => 'การยืนยันรหัสผ่านไม่ตรงกัน',
        ]);

        $updated = $this->staffService->resetPassword($id, $validated['password']);

        AuditLogger::log('backend_staff_password_reset', 'users', $updated->id, [
            'username' => $updated->username,
        ], $request);

        return redirect('/backend/staff/' . $id . '/edit')->with('red_status', 'ตั้งรหัสผ่านใหม่สำหรับ "' . $updated->username . '" เรียบร้อยแล้ว');
    }

    /**
     * Toggle active/inactive status for a backend staff account.
     */
    /** สลับสถานะเปิดใช้งาน (1) / ระงับใช้งาน (0) ของบัญชีพนักงานผ่าน BackendStaffService */
    public function toggleStatus(Request $request, int $id)
    {
        $actorId = (int) session()->get('backend_user_id');
        $target = users::where('id', $id)->whereIn('user_type', [4, 8])->first();
        if (!$target) {
            return redirect('/backend/staff')->with('fail_status', 'ไม่พบบัญชีผู้ใช้งาน');
        }

        $nextActive = ((int) $target->status !== 1);
        $updated = $this->staffService->toggleStatus($id, $nextActive, $actorId);

        AuditLogger::log('backend_staff_status_toggled', 'users', $updated->id, [
            'username' => $updated->username,
            'status' => (int) $updated->status,
        ], $request);

        $msg = ((int) $updated->status === 1)
            ? 'เปิดใช้งานบัญชี "' . $updated->username . '" เรียบร้อยแล้ว'
            : 'ระงับการใช้งานบัญชี "' . $updated->username . '" เรียบร้อยแล้ว';

        return redirect('/backend/staff')->with('red_status', $msg);
    }

    /**
     * Render logged-in staff member's own profile & password page.
     */
    /** แสดงหน้าโปรไฟล์ส่วนตัวของพนักงานที่ล็อกอินอยู่ (ดู Role/ตำแหน่ง และเปลี่ยนรหัสผ่านของตนเอง) */
    public function profile(Request $request)
    {
        $staffId = (int) session()->get('backend_user_id');
        $user = users::where('id', $staffId)
            ->whereIn('user_type', [4, 8])
            ->where('status', 1)
            ->first();

        if (!$user) {
            return redirect('/backend-login');
        }

        $resolvedRole = BackendRole::resolveForUser($user);

        return view('backend.dashboard.staff_profile', [
            'user' => $user,
            'username' => $user->username ?: BackendRole::displayName($user),
            'displayName' => BackendRole::displayName($user),
            'user_type' => (int) $user->user_type,
            'user_id' => $user->id,
            'resolvedRole' => $resolvedRole,
            'roleLabel' => BackendRole::label($resolvedRole),
            'roleBadge' => BackendRole::badgeClass($resolvedRole),
            'roleDescription' => BackendRole::description($resolvedRole),
            'positions' => BackendRole::POSITIONS,
        ]);
    }

    /**
     * Update logged-in staff member's own profile information (cannot elevate role).
     */
    /** อัปเดตข้อมูลโปรไฟล์ส่วนตัวของพนักงานที่ล็อกอินอยู่ (ไม่สามารถเปลี่ยน Role หรือยกระดับสิทธิ์ตัวเองได้) */
    public function updateProfile(Request $request)
    {
        $staffId = (int) session()->get('backend_user_id');
        $user = users::where('id', $staffId)
            ->whereIn('user_type', [4, 8])
            ->where('status', 1)
            ->first();

        if (!$user) {
            return redirect('/backend-login');
        }

        $validated = $request->validate([
            'username' => 'required|string|max:50',
            'prefix' => 'nullable|string|max:32',
            'firstname' => 'required|string|max:64',
            'surname' => 'nullable|string|max:64',
            'position' => 'required|string|max:150',
            'position_custom' => 'nullable|string|max:150',
            'department_name' => 'nullable|string|max:191',
            'email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:20',
        ], [
            'username.required' => 'กรุณากรอก Username',
            'firstname.required' => 'กรุณากรอกชื่อผู้ใช้งาน',
            'email.email' => 'รูปแบบอีเมลไม่ถูกต้อง',
        ]);

        $updated = $this->staffService->updateOwnProfile($user, $validated);
        $resolvedRole = BackendRole::resolveForUser($updated);

        session([
            'backend_username' => $updated->username,
            'backend_display_name' => BackendRole::displayName($updated),
            'backend_role' => $resolvedRole,
            'backend_position' => (string) ($updated->position ?? ''),
            'backend_email' => (string) $updated->email,
        ]);

        AuditLogger::log('backend_own_profile_updated', 'users', $updated->id, [
            'username' => $updated->username,
            'position' => $updated->position,
        ], $request);

        return redirect('/backend/staff_profile')->with('red_status', 'อัปเดตข้อมูลโปรไฟล์เรียบร้อยแล้ว');
    }

    /**
     * Update logged-in staff member's own password.
     */
    /**
     * เปลี่ยนรหัสผ่านของตนเอง (ตรวจป้องกันไม่ให้ส่ง id ของพนักงานคนอื่นมาแก้แทนด้วย abort 403)
     */
    public function updateOwnPassword(Request $request)
    {
        $staffId = (int) session()->get('backend_user_id');
        if ($staffId <= 0) {
            return redirect('/backend-login');
        }

        if ($request->filled('id') && (int) $request->input('id') !== $staffId) {
            abort(403, 'Unauthorized action.');
        }

        $validated = $request->validate([
            'password' => 'required|string|max:256|min:8',
            'password_confirmation' => 'nullable|same:password',
        ], [
            'password.required' => 'กรุณากรอกรหัสผ่านใหม่',
            'password.min' => 'รหัสผ่านต้องมีอย่างน้อย 8 ตัวอักษร',
            'password_confirmation.same' => 'การยืนยันรหัสผ่านไม่ตรงกัน',
        ]);

        $user = users::where('id', $staffId)
            ->whereIn('user_type', [4, 8])
            ->where('status', 1)
            ->first();

        if (!$user) {
            return redirect('/backend/staff_profile')->with('fail_status', 'ไม่พบยูเซอร์');
        }

        $user->password = Hash::make($validated['password']);
        $user->save();

        AuditLogger::log('backend_own_password_updated', 'users', $user->id, [
            'username' => $user->username,
        ], $request);

        return redirect('/backend/staff_profile')->with('red_status', 'เปลี่ยนรหัสผ่านเรียบร้อยแล้ว');
    }
}
