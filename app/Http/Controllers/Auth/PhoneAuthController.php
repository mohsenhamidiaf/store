<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\OtpService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;

class PhoneAuthController extends Controller
{
    public function __construct(
        protected OtpService $otpService
    ) {
    }

    public function sendOtp(Request $request)
    {
        $data = $request->validate([
            'phone' => 'required|string|max:15',
        ], [
            'phone.required' => 'شماره تلفن الزامی است.',
            'phone.max' => 'شماره تلفن معتبر نیست.',
        ]);

        $phone = trim($data['phone']);

        if ($phone === '') {
            return response()->json([
                'success' => false,
                'message' => 'شماره تلفن معتبر نیست.',
            ], 422);
        }

        if (User::where('phone', $phone)->exists()) {
            return response()->json([
                'success' => false,
                'message' => 'این شماره قبلاً به یک حساب متصل شده است.',
            ], 422);
        }

        // تا زمان راه‌اندازی سرویس پیامک، ارسال فقط در محیط محلی مجاز است.
        if (!app()->isLocal()) {
            return response()->json([
                'success' => false,
                'message' => 'سرویس ارسال پیامک هنوز راه‌اندازی نشده است.',
            ], 503);
        }

        $sendKey = 'otp-send:' . $request->ip() . ':' . hash('sha256', $phone);

        if (RateLimiter::tooManyAttempts($sendKey, 3)) {
            return response()->json([
                'success' => false,
                'message' => 'درخواست‌های زیادی ارسال کرده‌اید. لطفاً بعداً تلاش کنید.',
            ], 429);
        }

        RateLimiter::hit($sendKey, 600);

        // با درخواست کد جدید، تأیید قبلی باطل می‌شود.
        $request->session()->forget([
            'registration_phone_verified',
            'registration_phone_verified_at',
        ]);

        $request->merge(['phone' => $phone]);

        $code = $this->otpService->generate($phone);

        return response()->json([
            'success' => true,
            'message' => 'کد تأیید با موفقیت ایجاد شد.',
            'debug_otp' => $code,
        ]);
    }

    public function verifyOtp(Request $request)
    {
        $data = $request->validate([
            'phone' => 'required|string|max:15',
            'otp' => ['required', 'string', 'regex:/^[0-9]{6}$/'],
        ], [
            'phone.required' => 'شماره تلفن الزامی است.',
            'otp.required' => 'کد تأیید را وارد کنید.',
            'otp.regex' => 'کد تأیید باید شامل ۶ رقم باشد.',
        ]);

        $phone = trim($data['phone']);
        $otp = $data['otp'];

        if ($phone === '') {
            return response()->json([
                'success' => false,
                'message' => 'شماره تلفن معتبر نیست.',
            ], 422);
        }

        $verifyKey = 'otp-verify:' . $request->ip() . ':' . hash('sha256', $phone);

        if (RateLimiter::tooManyAttempts($verifyKey, 5)) {
            return response()->json([
                'success' => false,
                'message' => 'تعداد تلاش‌ها بیش از حد مجاز است. بعداً تلاش کنید.',
            ], 429);
        }

        if (User::where('phone', $phone)->exists()) {
            return response()->json([
                'success' => false,
                'message' => 'این شماره قبلاً به یک حساب متصل شده است.',
            ], 422);
        }

        RateLimiter::hit($verifyKey, 600);

        if (!$this->otpService->verify($phone, $otp)) {
            return response()->json([
                'success' => false,
                'message' => 'کد واردشده نامعتبر یا منقضی شده است.',
            ], 422);
        }

        RateLimiter::clear($verifyKey);

        $request->session()->put([
            'registration_phone_verified' => $phone,
            'registration_phone_verified_at' => now()->timestamp,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'شماره تلفن با موفقیت تأیید شد.',
            'verified_phone' => $phone,
        ]);
    }
}
