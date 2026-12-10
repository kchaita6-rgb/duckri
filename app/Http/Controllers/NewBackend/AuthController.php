<?php

namespace App\Http\Controllers\NewBackend;

use App\Http\Controllers\Controller;
use App\Models\users;
use App\Services\NewBackend\AuditLogger;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        $isBackendLoggedIn = session()->get('backend_logined') === true
            && session()->has('backend_user_id')
            && in_array((int) session()->get('backend_user_type'), [4, 8], true);

        if ($isBackendLoggedIn) {
            $activeAdmin = users::where('id', session()->get('backend_user_id'))
                ->whereIn('user_type', [4, 8])
                ->where('status', 1)
                ->first();

            if (!$activeAdmin || (int) $activeAdmin->user_type !== (int) session()->get('backend_user_type')) {
                $request->session()->forget([
                    'backend_user_id',
                    'backend_username',
                    'backend_user_type',
                    'backend_email',
                    'backend_logined',
                ]);
                $isBackendLoggedIn = false;
            }
        }

        if (!$isBackendLoggedIn) {
            if ($request->isMethod('post')) {
                $credentials = $request->validate([
                    'email' => 'required|email',
                    'password' => 'required|string',
                ], [
                    'email.required' => 'กรุณากรอก Email',
                    'email.email' => 'รูปแบบ Email ไม่ถูกต้อง',
                    'password.required' => 'กรุณากรอก Password',
                ]);

                $user = users::select('id', 'username', 'user_type', 'email', 'password')
                    ->where('email', $credentials['email'])
                    ->whereIn('user_type', [4, 8])
                    ->where('status', 1)
                    ->first();

                $passwordValid = false;
                if ($user) {
                    if (Hash::check($credentials['password'], $user->password)) {
                        $passwordValid = true;
                        if (Hash::needsRehash($user->password)) {
                            $user->password = Hash::make($credentials['password']);
                            $user->save();
                        }
                    } elseif (hash_equals((string) $user->password, hash('sha256', $credentials['password']))) {
                        $passwordValid = true;
                        $user->password = Hash::make($credentials['password']);
                        $user->save();
                    }
                }

                if ($passwordValid) {
                    $request->session()->regenerate();
                    session([
                        'backend_user_id' => $user->id,
                        'backend_username' => $user->username,
                        'backend_user_type' => (int) $user->user_type,
                        'backend_email' => $user->email,
                        'backend_logined' => true,
                    ]);

                    AuditLogger::log(
                        'backend_login_success',
                        'users',
                        $user->id,
                        ['user_type' => (int) $user->user_type],
                        $request
                    );

                    if ($request->expectsJson()) {
                        return response()->json([
                            'ok' => true,
                            'redirect' => '/new-backend/dashboard',
                        ]);
                    }

                    return redirect('/new-backend/dashboard');
                }

                AuditLogger::log(
                    'backend_login_failed',
                    'users',
                    null,
                    ['email' => $credentials['email']],
                    $request
                );

                if ($request->expectsJson()) {
                    return response()->json([
                        'ok' => false,
                        'message' => 'Email หรือ Password ไม่ถูกต้อง',
                    ], 401);
                }

                return redirect('/new-backend-login')
                    ->withInput($request->only('email'))
                    ->with('login_err', 'Email หรือ Password ไม่ถูกต้อง');
            }

            return view('new-backend.login');
        }

        return redirect('/new-backend/dashboard');
    }

    public function logout(Request $request)
    {
        AuditLogger::log(
            'backend_logout',
            'users',
            session('backend_user_id'),
            [],
            $request
        );

        $request->session()->forget([
            'backend_user_id',
            'backend_username',
            'backend_user_type',
            'backend_email',
            'backend_logined',
        ]);
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/new-backend-login');
    }
}
