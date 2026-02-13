<?php

namespace App\Http\Controllers\Api\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Models\User;

class VerifyEmailController extends Controller
{
    
 public function verifyEmail(Request $request)
    {
        // 1️⃣ Validation
        $validator = Validator::make($request->all(), [
            'email' => 'required|email',
            'code' => 'required|digits:6',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        // 2️⃣ جلب المستخدم
        $user = User::where('email', $request->email)->first();
        if (! $user) {
            return response()->json([
                'status' => false,
                'message' => 'User not found',
            ], 404);
        }

        // 3️⃣ التحقق إن كان مفعل مسبقًا
        if ($user->email_verified_at) {
            return response()->json([
                'status' => false,
                'message' => 'Email already verified',
            ], 400);
        }

        // 4️⃣ التحقق من الكود
        if (
            $user->email_verification_code !== $request->code ||
            ! $user->email_verification_expires_at ||
            now()->greaterThan($user->email_verification_expires_at)
        ) {
            return response()->json([
                'status' => false,
                'message' => 'Invalid or expired verification code',
            ], 422);
        }
        // 5️⃣ نجاح التحقق → تفعيل الحساب
        $user->update([
            'email_verified_at' => now(),
            'email_verification_code' => null,
            'email_verification_expires_at' => null,
            'is_active' => true
        ]);

         return response()->json([
            'status' => true,
            'message' => 'Email verified successfully',
        ]);
    }
}
