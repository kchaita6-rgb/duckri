<?php

namespace App\Http\Controllers\NewBackend;

use App\Http\Controllers\Controller;
use App\Models\users;
use App\Services\NewBackend\AuditLogger;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class StaffProfileController extends Controller
{
    public function show()
    {
        $staffId = (int) session('backend_user_id');
        $staff = users::where('id', $staffId)
            ->whereIn('user_type', [4, 8])
            ->where('status', 1)
            ->firstOrFail();

        return view('new-backend.staff_profile', compact('staff'));
    }

    public function updateProfile(Request $request)
    {
        $staffId = (int) session('backend_user_id');

        if ($request->filled('id') && (int) $request->input('id') !== $staffId) {
            abort(403, 'Unauthorized action.');
        }

        $validated = $request->validate([
            'username' => 'required|string|max:255',
            'prefix' => 'nullable|string|max:32',
            'firstname' => 'nullable|string|max:64',
            'surname' => 'nullable|string|max:64',
            'phone' => 'nullable|string|max:20',
        ], [
            'username.required' => 'กรุณากรอกชื่อผู้ใช้',
        ]);

        $staff = users::where('id', $staffId)
            ->whereIn('user_type', [4, 8])
            ->where('status', 1)
            ->firstOrFail();

        $staff->username = $validated['username'];
        $staff->prefix = $validated['prefix'] ?? '';
        $staff->firstname = $validated['firstname'] ?? '';
        $staff->surname = $validated['surname'] ?? '';
        $staff->phone = $validated['phone'] ?? '';
        $staff->save();

        session(['backend_username' => $staff->username]);

        AuditLogger::log(
            'staff_profile_updated',
            'users',
            $staff->id,
            ['username' => $staff->username],
            $request
        );

        return redirect('/new-backend/staff-profile')
            ->with('red_status', 'อัปเดตข้อมูลโปรไฟล์เรียบร้อยแล้ว');
    }

    public function updatePassword(Request $request)
    {
        $staffId = (int) session('backend_user_id');

        if ($request->filled('id') && (int) $request->input('id') !== $staffId) {
            abort(403, 'Unauthorized action.');
        }

        $validated = $request->validate([
            'current_password' => 'required|string',
            'password' => 'required|string|min:8|max:256|confirmed|different:current_password',
        ], [
            'current_password.required' => 'กรุณากรอกรหัสผ่านปัจจุบัน',
            'password.required' => 'กรุณากรอกรหัสผ่านใหม่',
            'password.min' => 'รหัสผ่านใหม่ต้องมีอย่างน้อย 8 ตัวอักษร',
            'password.confirmed' => 'ยืนยันรหัสผ่านใหม่ไม่ตรงกัน',
            'password.different' => 'รหัสผ่านใหม่ต้องแตกต่างจากรหัสผ่านปัจจุบัน',
        ]);

        $staff = users::where('id', $staffId)
            ->whereIn('user_type', [4, 8])
            ->where('status', 1)
            ->firstOrFail();

        $currentValid = Hash::check($validated['current_password'], $staff->password)
            || hash_equals((string) $staff->password, hash('sha256', $validated['current_password']));

        if (!$currentValid) {
            throw ValidationException::withMessages([
                'current_password' => ['รหัสผ่านปัจจุบันไม่ถูกต้อง'],
            ]);
        }

        $staff->password = Hash::make($validated['password']);
        $staff->save();

        $request->session()->regenerate();

        AuditLogger::log(
            'staff_password_updated',
            'users',
            $staff->id,
            [],
            $request
        );

        return redirect('/new-backend/staff-profile')
            ->with('red_status', 'เปลี่ยนรหัสผ่านเรียบร้อยแล้ว');
    }
}
