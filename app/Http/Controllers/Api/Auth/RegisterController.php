<?php

namespace App\Http\Controllers\Api\Auth;

use App\Http\Controllers\Controller;
use App\Mail\EmailVerificationCodeMail;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;

class RegisterController extends Controller
{
    public function register(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:6',
            'phone' => 'required|numeric|min:10',
            'role' => 'required|in:warehouse,pharmacy,admin',
            'city' => 'required|string',
            'photo' => 'nullable|image',
            'worktime_from' => 'required_if:role,warehouse|nullable',
            'worktime_to' => 'required_if:role,warehouse|nullable',
            'workdayes' => 'required_if:role,warehouse|nullable|string',
        ]);
        if ($validator->fails()) {
            return response()->json([
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        $code = rand(100000, 999999);

        $user = User::create([
            'name' => $request['name'],
            'email' => $request['email'],
            'password' => Hash::make($request['password']),
            'phone' => $request['phone'],
            'role' => $request['role'],
            'city' => $request['city'] ,
            'photo'=> $request['photo'] ?? null,
            'email_verification_code' => $code,
            'email_verification_expires_at' => now()->addMinutes(10),
            'is_active' => false,
        ]);

        if ($request['role'] === 'warehouse') {
            $user->warehouse()->create([
                'worktime_from' => $request['worktime_from'],
                'worktime_to' => $request['worktime_to'],
                'workdayes' => $request['workdayes'] ,
            ]);
        }

        Mail::to($user->email)->send(new EmailVerificationCodeMail($code));

        return response()->json([
            'message' => 'Verification code sent to email'
        ]);
    }
   
}
