<?php

namespace App\Http\Controllers;

use App\Models\users;
use App\Services\AuditLogger;
use App\Support\BackendRole;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller as BaseController;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;

/**
 * Controller สำหรับระบบหลังบ้านยุคใหม่ /backend_II (DRD Schedule Plan & Operations Console)
 * ใช้ session, RBAC (BackendRole), API (/backend/api) และ MySQL tables ชุดเดียวกับ /backend เดิม
 * PHP 7.4 compatible.
 */
class BackendIIController extends BaseController
{
    /**
     * จุดเข้าหลักของ /backend_II และ /backendII
     * - หากล็อกอินค้างไว้อยู่แล้ว → ไปที่ /backend_II/dashboard โดยตรง
     * - หากยังไม่ล็อกอิน → เด้งไปที่ /backend_II/login โดยตรง
     */
    public function entry(Request $request)
    {
        if ($this->hasValidBackendSession($request)) {
            return redirect('/backend_II/dashboard');
        }

        return redirect('/backend_II/login');
    }

    public function showLogin(Request $request)
    {
        if ($this->hasValidBackendSession($request)) {
            return redirect('/backend_II/dashboard');
        }

        return view('backend_ii.login');
    }

    public function login(Request $request)
    {
        if ($this->hasValidBackendSession($request)) {
            if ($request->expectsJson()) {
                return response()->json([
                    'ok' => true,
                    'redirect' => '/backend_II/dashboard',
                ]);
            }
            return redirect('/backend_II/dashboard');
        }

        $loginRaw = trim((string) ($request->input('login') ?? $request->input('email') ?? ''));
        $request->merge(['login' => $loginRaw]);

        $validator = \Validator::make($request->all(), [
            'login' => 'required|string|max:255',
            'password' => 'required|string',
        ], [
            'login.required' => 'กรุณากรอก Email หรือ Username',
            'password.required' => 'กรุณากรอกรหัสผ่าน',
        ]);

        if ($validator->fails()) {
            if ($request->expectsJson()) {
                return response()->json([
                    'ok' => false,
                    'message' => $validator->errors()->first(),
                    'errors' => $validator->errors(),
                ], 422);
            }
            return back()->withErrors($validator)->withInput(['login' => $loginRaw]);
        }

        $loginIdentifier = $loginRaw;
        $password = (string) $request->input('password');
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
            if (Hash::check($password, $user->password)) {
                $passwordValid = true;
                if (Hash::needsRehash($user->password)) {
                    $user->password = Hash::make($password);
                    $user->save();
                }
            } elseif (hash_equals((string) $user->password, hash('sha256', $password))) {
                $passwordValid = true;
                $user->password = Hash::make($password);
                $user->save();
            }
        }

        if ($passwordValid && $user) {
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
            $request->session()->regenerate();
            session([
                'backend_user_id' => $user->id,
                'backend_username' => $user->username !== '' && $user->username !== null ? $user->username : $displayName,
                'backend_display_name' => $displayName,
                'backend_user_type' => (int) $user->user_type,
                'backend_role' => $resolvedRole,
                'backend_position' => (string) ($user->position ?? ''),
                'backend_email' => (string) $user->email,
                'backend_logined' => true,
            ]);

            AuditLogger::log('backend_ii_login_success', 'users', $user->id, [
                'role' => $resolvedRole,
                'login_via' => strpos($loginIdentifier, '@') !== false ? 'email' : 'username',
            ], $request);

            if ($request->expectsJson()) {
                return response()->json([
                    'ok' => true,
                    'message' => 'เข้าสู่ระบบสำเร็จ',
                    'redirect' => '/backend_II/dashboard',
                ]);
            }
            return redirect('/backend_II/dashboard');
        }

        AuditLogger::log('backend_ii_login_failed', 'users', null, [
            'login' => mb_substr($loginIdentifier, 0, 120),
        ], $request);

        $msg = 'Email/Username หรือรหัสผ่านไม่ถูกต้อง หรือบัญชีถูกระงับ';
        if ($request->expectsJson()) {
            return response()->json([
                'ok' => false,
                'message' => $msg,
            ], 401);
        }

        return back()->with('error', $msg)->withInput(['login' => $loginRaw]);
    }

    public function logout(Request $request)
    {
        $userId = session()->get('backend_user_id');
        if ($userId) {
            AuditLogger::log('backend_ii_logout', 'users', $userId, [], $request);
        }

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
        $request->session()->regenerateToken();

        return redirect('/backend_II/login');
    }

    public function dashboard(Request $request)
    {
        $role = BackendRole::currentFromSession();
        $canViewBudget = in_array($role, [
            BackendRole::ADMIN,
            BackendRole::PROGRAMMER,
            BackendRole::PROJECT_MANAGER,
            BackendRole::TEAM_LEADER,
            BackendRole::STORE,
        ], true);
        $canInlineEdit = $canViewBudget; // Every role except STAFF
        $canManageTarget = $canViewBudget; // Adjustable target for all non-STAFF roles
        $canImportExcel = in_array($role, [BackendRole::ADMIN, BackendRole::PROGRAMMER], true);

        $targetMode = (string) session()->get('backend_ii_target_mode', 'auto');
        $customTargetValue = session()->get('backend_ii_target_value', null);
        if ($targetMode !== 'custom' || !is_numeric($customTargetValue) || (float) $customTargetValue <= 0) {
            $targetMode = 'auto';
            $customTargetValue = null;
        } else {
            $customTargetValue = (float) $customTargetValue;
        }

        $initialView = (string) $request->query('view', 'overview');
        $allowedViews = ['overview', 'schedule', 'gantt', 'serials', 'documents', 'customers', 'suppliers', 'import', 'settings'];
        if (!in_array($initialView, $allowedViews, true)) {
            $initialView = 'overview';
        }

        return view('backend_ii.dashboard', [
            'role' => $role,
            'roleLabel' => BackendRole::shortLabel($role),
            'displayName' => (string) session()->get('backend_display_name', 'DRD User'),
            'email' => (string) session()->get('backend_email', ''),
            'position' => (string) session()->get('backend_position', ''),
            'canViewBudget' => $canViewBudget,
            'canInlineEdit' => $canInlineEdit,
            'canManageTarget' => $canManageTarget,
            'canImportExcel' => $canImportExcel,
            'targetMode' => $targetMode,
            'customTargetValue' => $customTargetValue,
            'initialView' => $initialView,
        ]);
    }

    public function saveTarget(Request $request)
    {
        $role = BackendRole::currentFromSession();
        if ($role === BackendRole::STAFF) {
            return response()->json([
                'ok' => false,
                'message' => 'คุณไม่มีสิทธิ์ปรับเป้าหมายมูลค่างาน',
            ], 403);
        }

        $mode = strtolower(trim((string) $request->input('mode', 'auto')));
        if ($mode === 'custom') {
            $raw = str_replace([',', ' '], '', (string) $request->input('targetValue', ''));
            if ($raw === '' || !is_numeric($raw) || (float) $raw <= 0) {
                return response()->json([
                    'ok' => false,
                    'message' => 'กรุณากรอกมูลค่าเป้าหมายที่มากกว่า 0',
                ], 422);
            }
            $val = round((float) $raw, 2);
            session([
                'backend_ii_target_mode' => 'custom',
                'backend_ii_target_value' => $val,
            ]);
            return response()->json([
                'ok' => true,
                'mode' => 'custom',
                'targetValue' => $val,
            ]);
        }

        session([
            'backend_ii_target_mode' => 'auto',
            'backend_ii_target_value' => null,
        ]);

        return response()->json([
            'ok' => true,
            'mode' => 'auto',
            'targetValue' => null,
        ]);
    }

    private function hasValidBackendSession(Request $request): bool
    {
        if (session()->get('backend_logined') !== true || !session()->has('backend_user_id')) {
            return false;
        }
        $userId = (int) session()->get('backend_user_id');
        $userType = (int) session()->get('backend_user_type');
        if (!in_array($userType, [4, 8], true)) {
            return false;
        }

        $user = users::where('id', $userId)
            ->whereIn('user_type', [4, 8])
            ->where('status', 1)
            ->first();
        if (!$user) {
            $request->session()->forget([
                'backend_user_id', 'backend_username', 'backend_display_name',
                'backend_user_type', 'backend_role', 'backend_position',
                'backend_email', 'backend_logined',
            ]);
            return false;
        }

        $emailLower = strtolower(trim((string) $user->email));
        if ($emailLower !== '' && Schema::hasTable('drd_users')) {
            try {
                $drdActive = DB::table('drd_users')
                    ->whereRaw('LOWER(email) = ?', [$emailLower])
                    ->value('isActive');
                if ($drdActive !== null && (int) $drdActive === 0) {
                    return false;
                }
            } catch (\Throwable $e) {
                // Ignore
            }
        }

        return true;
    }
}
