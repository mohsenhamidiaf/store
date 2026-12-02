<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class AdminUserController extends Controller
{
    public function index(Request $request)
    {
        $filters = $request->validate([
            'q' => 'nullable|string|max:100',
            'role' => ['nullable', Rule::in(['admin', 'customer'])],
            'status' => ['nullable', Rule::in(['active', 'inactive'])],
        ]);

        $query = User::query()->latest();

        $search = trim($filters['q'] ?? '');

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        if (!empty($filters['role'])) {
            $query->where('role', $filters['role']);
        }

        if (($filters['status'] ?? null) === 'active') {
            $query->where('is_active', true);
        } elseif (($filters['status'] ?? null) === 'inactive') {
            $query->where('is_active', false);
        }

        $users = $query->paginate(15)->withQueryString();

        return view('admin.users.index', compact('users'));
    }

    public function edit(User $user)
    {
        return view('admin.users.edit', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($user->id),
            ],
            'phone' => 'nullable|string|max:15',
            'role' => ['required', Rule::in(['admin', 'customer'])],
        ], [
            'name.required' => 'نام کاربر الزامی است.',
            'email.required' => 'ایمیل الزامی است.',
            'email.email' => 'فرمت ایمیل معتبر نیست.',
            'email.unique' => 'این ایمیل قبلاً ثبت شده است.',
            'role.in' => 'نقش انتخاب‌شده معتبر نیست.',
        ]);

        $validated['name'] = trim($validated['name']);
        $validated['email'] = strtolower(trim($validated['email']));
        $validated['phone'] = isset($validated['phone'])
            ? trim($validated['phone'])
            : null;

        $validated['is_active'] = $request->boolean('is_active');

        // جلوگیری از غیرفعال کردن یا حذف نقش مدیریتی خود
        if ($user->id === Auth::id()) {
            if ($validated['role'] !== 'admin' || !$validated['is_active']) {
                return back()
                    ->withErrors([
                        'role' => 'نمی‌توانید نقش مدیریتی یا وضعیت فعال حساب خود را تغییر دهید.',
                    ])
                    ->withInput();
            }
        }

        // جلوگیری از حذف آخرین مدیر فعال سیستم
        $isActiveAdmin = $user->role === 'admin' && $user->is_active;

        $removingAdminAccess = $validated['role'] !== 'admin'
            || !$validated['is_active'];

        if (
            $isActiveAdmin &&
            $removingAdminAccess &&
            User::where('role', 'admin')->where('is_active', true)->count() <= 1
        ) {
            return back()
                ->withErrors([
                    'role' => 'امکان تغییر وضعیت آخرین مدیر فعال سیستم وجود ندارد.',
                ])
                ->withInput();
        }

        $user->update($validated);

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'اطلاعات کاربر با موفقیت به‌روزرسانی شد.');
    }

    public function destroy(User $user)
    {
        if ($user->id === Auth::id()) {
            return redirect()
                ->route('admin.users.index')
                ->with('error', 'نمی‌توانید حساب کاربری خودتان را حذف کنید.');
        }

        // جلوگیری از حذف آخرین مدیر فعال
        if (
            $user->role === 'admin' &&
            $user->is_active &&
            User::where('role', 'admin')->where('is_active', true)->count() <= 1
        ) {
            return redirect()
                ->route('admin.users.index')
                ->with('error', 'امکان حذف آخرین مدیر فعال سیستم وجود ندارد.');
        }

        $user->delete();

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'کاربر با موفقیت حذف شد.');
    }
}
