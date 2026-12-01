<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rules\Password;

class AuthController extends Controller
{
    // صفحه ورود
    public function showLogin()
    {
        if (Auth::check()) {
            return redirect()->to(
                Auth::user()->isAdmin()
                    ? route('admin.dashboard')
                    : route('home')
            );
        }

        return view('auth.login');
    }

    // ورود کاربر
    public function login(Request $request)
    {
        $request->merge([
            'email' => strtolower(trim($request->input('email', ''))),
        ]);

        $credentials = $request->validate([
            'email' => 'required|email|max:150',
            'password' => 'required|string',
        ], [
            'email.required' => 'ایمیل الزامی است.',
            'email.email' => 'فرمت ایمیل صحیح نیست.',
            'email.max' => 'ایمیل بیش از حد طولانی است.',
            'password.required' => 'رمز عبور الزامی است.',
        ]);

        $credentials['is_active'] = true;

        if (!Auth::attempt(
            $credentials,
            $request->boolean('remember')
        )) {
            return response()->json([
                'success' => false,
                'message' => 'اطلاعات ورود نادرست است یا حساب شما غیرفعال است.',
            ], 422);
        }

        $request->session()->regenerate();

        $user = Auth::user();

        return response()->json([
            'success' => true,
            'message' => 'خوش آمدید ' . $user->name,
            'redirect' => $user->isAdmin()
                ? route('admin.dashboard')
                : route('home'),
        ]);
    }

    // صفحه ثبت‌نام
    public function showRegister()
    {
        if (Auth::check()) {
            return redirect()->to(
                Auth::user()->isAdmin()
                    ? route('admin.dashboard')
                    : route('home')
            );
        }

        return view('auth.register');
    }

    // ثبت‌نام کاربر
    public function register(Request $request)
    {
        $request->merge([
            'name' => trim($request->input('name', '')),
            'email' => strtolower(trim($request->input('email', ''))),
            'phone' => trim($request->input('phone', '')),
        ]);

        $data = $request->validate([
            'name' => 'required|string|min:3|max:100',

            'email' => 'required|email|max:150|unique:users,email',

            'phone' => 'nullable|string|max:15|unique:users,phone',

            'password' => [
                'required',
                'confirmed',
                Password::min(6),
            ],
        ], [
            'name.required' => 'نام الزامی است.',
            'name.min' => 'نام باید حداقل ۳ کاراکتر باشد.',
            'name.max' => 'نام بیش از حد طولانی است.',

            'email.required' => 'ایمیل الزامی است.',
            'email.email' => 'فرمت ایمیل صحیح نیست.',
            'email.max' => 'ایمیل بیش از حد طولانی است.',
            'email.unique' => 'این ایمیل قبلاً ثبت شده است.',

            'phone.max' => 'شماره تلفن معتبر نیست.',
            'phone.unique' => 'این شماره قبلاً به یک حساب متصل شده است.',

            'password.required' => 'رمز عبور الزامی است.',
            'password.confirmed' => 'تکرار رمز عبور مطابقت ندارد.',
            'password.min' => 'رمز عبور باید حداقل ۶ کاراکتر باشد.',
        ]);

        $phone = $data['phone'] !== ''
            ? $data['phone']
            : null;

        // اگر شماره وارد شده باشد، باید قبلاً تأیید شده باشد.
        if ($phone !== null) {

            $verifiedPhone = $request->session()->get(
                'registration_phone_verified'
            );

            $verifiedAt = $request->session()->get(
                'registration_phone_verified_at'
            );

            $isVerified = is_string($verifiedPhone)
                && hash_equals($verifiedPhone, $phone)
                && is_numeric($verifiedAt)
                && (int) $verifiedAt <= now()->timestamp
                && now()->timestamp - (int) $verifiedAt <= 600;

            if (!$isVerified) {
                return response()->json([
                    'success' => false,
                    'message' => 'ابتدا شماره تلفن خود را تأیید کنید.',
                    'errors' => [
                        'phone' => [
                            'برای ثبت‌نام با شماره تلفن، تأیید آن الزامی است.',
                        ],
                    ],
                ], 422);
            }
        }

        // بررسی مجدد شماره تلفن
        if (
            $phone !== null
            && User::where('phone', $phone)->exists()
        ) {
            return response()->json([
                'success' => false,
                'message' => 'این شماره قبلاً به یک حساب متصل شده است.',
                'errors' => [
                    'phone' => [
                        'این شماره قبلاً ثبت شده است.',
                    ],
                ],
            ], 422);
        }

        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'phone' => $phone,

            // مدل User خودش رمز را هش می‌کند.
            'password' => $data['password'],

            // کاربران جدید همیشه مشتری هستند.
            'role' => 'customer',
            'is_active' => true,
        ]);

        // پاک‌کردن اطلاعات موقت تأیید شماره
        $request->session()->forget([
            'registration_phone_verified',
            'registration_phone_verified_at',
        ]);

        Auth::login($user);

        $request->session()->regenerate();

        return response()->json([
            'success' => true,
            'message' => 'حساب شما با موفقیت ساخته شد. خوش آمدید!',
            'redirect' => route('home'),
        ]);
    }

    // خروج از حساب
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return response()->json([
            'success' => true,
            'message' => 'با موفقیت خارج شدید.',
            'redirect' => route('home'),
        ]);
    }
}
