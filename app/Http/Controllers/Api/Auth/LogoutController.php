<?php

namespace App\Http\Controllers\Api\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LogoutController extends Controller
{
    public function logout(Request $request)
    {
        $user = $request->user();

        // 🔹 Mobile: حذف التوكن الحالي فقط
        if ($request->bearerToken()) {
            $user->currentAccessToken()->delete();
        } 
        else {
            // 🔹 Web: تسجيل الخروج من الجلسة
            Auth::guard('web')->logout();

            // تنظيف الجلسة
            $request->session()->invalidate();
            $request->session()->regenerateToken();
        }
        return response()->json([
            'status' => true,
            'message' => 'Logged out successfully',
        ]);
    }
}
