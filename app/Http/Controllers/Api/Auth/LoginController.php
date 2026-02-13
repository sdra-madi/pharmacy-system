<?php

namespace App\Http\Controllers\Api\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class LoginController extends Controller
{
    public function login(Request $request)
    {
        // 1️⃣ Validation
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required|string',
        ]);

        // 2️⃣ جلب المستخدم
        $user = User::where('email', $request->email)->first();

        if (! $user || ! Hash::check($request->password, $user->password)) {
            return response()->json([
                'status'  => false,
                'message' => 'Invalid email or password',
            ], 401);
        }

        // 3️⃣ منع الدخول إذا الإيميل غير مفعل
        if (! $user->email_verified_at) {
            return response()->json([
                'status'  => false,
                'message' => 'Please verify your email first',
            ], 403);
        }

        // 4️⃣ منع الدخول إذا الحساب غير نشط
        if (! $user->is_active) {
            return response()->json([
                'status'  => false,
                'message' => 'Account is disabled',
            ], 403);
        }

        // 5️⃣ تسجيل الدخول (Session) — React Web
        Auth::login($user);

        // 6️⃣ إنشاء Token — React Mobile
        $token = $user->createToken('mobile')->plainTextToken;

        return response()->json([
            'status' => true,
            'message' => 'Login successful',
            'data' => [
                'user'  => [
                    'id'    => $user->id,
                    'name'  => $user->name,
                    'email' => $user->email,
                    'role'  => $user->role,
                ],
                'token' => $token, // الموبايل فقط سيستخدمه
            ],
        ]);
    }
}

