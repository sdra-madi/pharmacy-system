<?php

namespace App\Http\Controllers\Api\Auth;

use App\Http\Controllers\Controller;
use App\Mail\PasswordResetCodeMail;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Hash;

class ForgotPasswordController extends Controller
{
    public function sendOtp(Request $request)
    {
        // 1️⃣ Validation
        $request->validate([
            'email' => 'required|email',
        ]);

        // 2️⃣ المستخدم
        $user = User::where('email', $request->email)->first();

        // لأسباب أمنية لا نكشف إن كان الإيميل موجودًا أم لا
        if (! $user) {
            return response()->json([
                'status' => true,
                'message' => 'If the email exists, a reset code has been sent',
            ]);
        }

        // 3️⃣ إنشاء OTP
        $code = rand(100000, 999999);

        $user->update([
            'password_reset_code' => $code,
            'password_reset_expires_at' => now()->addMinutes(10),
        ]);

        // 4️⃣ إرسال الإيميل
        Mail::to($user->email)->send(new PasswordResetCodeMail($code));

        return response()->json([
            'status' => true,
            'message' => 'Password reset code sent to email',
        ]);
    }
    public function reset(Request $request)
    {
        // 1️⃣ Validation
        $request->validate([
            'email' => 'required|email',
            'code' => 'required|digits:6',
            'password' => 'required|min:6|confirmed',
        ]);

        // 2️⃣ المستخدم
        $user = User::where('email', $request->email)->first();

        if (! $user) {
            return response()->json([
                'status' => false,
                'message' => 'User not found',
            ], 400);
        }

        // 3️⃣ التحقق من الكود والصلاحية
        if (
            $user->password_reset_code !== $request->code ||
            ! $user->password_reset_expires_at ||
            now()->greaterThan($user->password_reset_expires_at)
        ) {
            return response()->json([
                'status' => false,
                'message' => 'Invalid or expired reset code',
            ], 422);
        }

        // 4️⃣ تحديث كلمة المرور + حذف الكود
        $user->update([
            'password' => Hash::make($request->password),
            'password_reset_code' => null,
            'password_reset_expires_at' => null,
        ]);

        // 5️⃣ حذف كل Tokens (أمان إضافي)
        $user->tokens()->delete();

        return response()->json([
            'status' => true,
            'message' => 'Password reset successfully',
        ]);
    }
}

