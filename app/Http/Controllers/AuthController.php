<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class AuthController extends Controller
{
    // ============ ورود ============
    public function showLogin()
    {
        if (Auth::check()) return redirect()->intended('/');
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email'    => 'required|email',
            'password' => 'required|string',
        ], [
            'email.required'    => 'ایمیل الزامی است',
            'email.email'       => 'فرمت ایمیل صحیح نیست',
            'password.required' => 'رمز عبور الزامی است',
        ]);

        $remember = $request->boolean('remember');

        if (Auth::attempt($credentials, $remember)) {
            $request->session()->regenerate();

            $user = Auth::user();
            if (!$user->is_active) {
                Auth::logout();
                return response()->json([
                    'success' => false,
                    'message' => 'حساب شما غیرفعال شده است',
                ], 403);
            }

            // ادغام سبد مهمان با کاربر (بعداً اگه لازم شد)
            return response()->json([
                'success'  => true,
                'message'  => 'خوش آمدید ' . $user->name,
                'redirect' => $user->isAdmin() ? route('admin.dashboard') : route('home'),
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'ایمیل یا رمز عبور اشتباه است',
        ], 422);
    }

    // ============ ثبت‌نام ============
    public function showRegister()
    {
        if (Auth::check()) return redirect()->intended('/');
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $data = $request->validate([
            'name'     => 'required|string|min:3|max:100',
            'email'    => 'required|email|unique:users,email',
            'phone'    => 'nullable|string|max:15',
            'password' => ['required', 'confirmed', Password::min(6)],
        ], [
            'name.required'      => 'نام الزامی است',
            'name.min'           => 'نام باید حداقل ۳ کاراکتر باشد',
            'email.required'     => 'ایمیل الزامی است',
            'email.email'        => 'فرمت ایمیل صحیح نیست',
            'email.unique'       => 'این ایمیل قبلاً ثبت شده است',
            'password.required'  => 'رمز عبور الزامی است',
            'password.confirmed' => 'تکرار رمز عبور مطابقت ندارد',
            'password.min'       => 'رمز عبور باید حداقل ۶ کاراکتر باشد',
        ]);

        $user = User::create([
            'name'      => $data['name'],
            'email'     => $data['email'],
            'phone'     => $data['phone'] ?? null,
            'password'  => Hash::make($data['password']),
            'role'      => 'customer',
            'is_active' => true,
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        return response()->json([
            'success'  => true,
            'message'  => 'حساب شما ساخته شد. خوش آمدید!',
            'redirect' => route('home'),
        ]);
    }

    // ============ خروج ============
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return response()->json([
            'success'  => true,
            'message'  => 'با موفقیت خارج شدید',
            'redirect' => route('home'),
        ]);
    }
}