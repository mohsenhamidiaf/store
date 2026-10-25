<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\OtpService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PhoneAuthController extends Controller
{
    protected $otpService;

    public function __construct(OtpService $otpService)
    {
        $this->otpService = $otpService;
    }

    public function sendOtp(Request $request)
    {
        $request->validate([
            'phone' => 'required|string|max:15',
        ]);

        $this->otpService->generate($request->phone);

        return response()->json([
            'success' => true,
            'message' => 'کد تایید ارسال شد.',
        ]);
    }

    public function verifyOtp(Request $request)
    {
        $request->validate([
            'phone' => 'required|string|max:15',
            'otp'   => 'required|string|size:6',
            'name'  => 'nullable|string|max:100', // نام فقط برای کاربران جدید
        ]);

        if (!$this->otpService->verify($request->phone, $request->otp)) {
            return response()->json([
                'success' => false,
                'message' => 'کد وارد شده نامعتبر یا منقضی شده است.',
            ], 422);
        }

        // ورود یا ثبت‌نام خودکار
        $user = User::firstOrCreate(
            ['phone' => $request->phone],
            ['name' => $request->name ?? 'کاربر جدید']
        );

        Auth::login($user, $request->boolean('remember'));
        $request->session()->regenerate();

        return response()->json([
            'success'  => true,
            'redirect' => $user->isAdmin() ? route('admin.dashboard') : route('home'),
        ]);
    }
}