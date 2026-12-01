<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Coupon;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Str;

class AdminCouponController extends Controller
{
    public function index(Request $request)
    {
        $query = Coupon::query()->latest();

        if ($request->filled('q')) {
            $search = trim($request->input('q'));

            $query->where('code', 'like', "%{$search}%");
        }

        if ($request->status === 'active') {
            $query->where('is_active', true)
                ->where(function ($q) {
                    $q->whereNull('starts_at')
                        ->orWhere('starts_at', '<=', now());
                })
                ->where(function ($q) {
                    $q->whereNull('expires_at')
                        ->orWhere('expires_at', '>', now());
                })
                ->where(function ($q) {
                    $q->whereNull('max_uses')
                        ->orWhereColumn('used_count', '<', 'max_uses');
                });
        } elseif ($request->status === 'expired') {
            $query->whereNotNull('expires_at')
                ->where('expires_at', '<=', now());
        } elseif ($request->status === 'inactive') {
            $query->where('is_active', false);
        }

        $coupons = $query->paginate(15)->withQueryString();

        return view('admin.coupons.index', compact('coupons'));
    }

    public function create()
    {
        return view('admin.coupons.create');
    }

    public function store(Request $request)
    {
        $validated = $this->validateCoupon($request);

        $validated['is_active'] = $request->boolean('is_active');
        $validated['used_count'] = 0;

        Coupon::create($validated);

        return redirect()
            ->route('admin.coupons.index')
            ->with('success', 'کد تخفیف با موفقیت ایجاد شد.');
    }

    public function edit(Coupon $coupon)
    {
        return view('admin.coupons.edit', compact('coupon'));
    }

    public function update(Request $request, Coupon $coupon)
    {
        $validated = $this->validateCoupon($request, $coupon->id);

        $validated['is_active'] = $request->boolean('is_active');

        // جلوگیری از کمتر شدن سقف استفاده از تعداد استفاده‌شده
        if (
            isset($validated['max_uses'])
            && $validated['max_uses'] !== null
            && $validated['max_uses'] < $coupon->used_count
        ) {
            return back()
                ->withErrors([
                    'max_uses' => 'حداکثر استفاده نمی‌تواند کمتر از تعداد استفاده‌شده باشد.',
                ])
                ->withInput();
        }

        $coupon->update($validated);

        return redirect()
            ->route('admin.coupons.index')
            ->with('success', 'کد تخفیف با موفقیت به‌روزرسانی شد.');
    }

    public function destroy(Coupon $coupon)
    {
        $coupon->delete();

        return redirect()
            ->route('admin.coupons.index')
            ->with('success', 'کد تخفیف با موفقیت حذف شد.');
    }

    private function validateCoupon(Request $request, $id = null): array
    {
        // یکسان‌سازی حروف کد تخفیف
        $request->merge([
            'code' => Str::upper(trim((string) $request->input('code'))),
        ]);

        $rules = [
            'code' => [
                'required',
                'string',
                'max:50',
                Rule::unique('coupons', 'code')->ignore($id),
            ],

            'type' => [
                'required',
                Rule::in(['percent', 'fixed']),
            ],

            'value' => [
                'required',
                'integer',
                'min:1',
                $request->input('type') === 'percent'
                    ? 'max:100'
                    : 'max:999999999999',
            ],

            'min_order_amount' => [
                'nullable',
                'numeric',
                'min:0',
            ],

            'max_uses' => [
                'nullable',
                'integer',
                'min:1',
            ],

            'starts_at' => [
                'nullable',
                'date',
            ],

            'expires_at' => [
                'nullable',
                'date',
                'after_or_equal:starts_at',
            ],
        ];

        return $request->validate($rules, [
            'code.required' => 'کد تخفیف الزامی است.',
            'code.unique' => 'این کد تخفیف قبلاً ثبت شده است.',
            'type.required' => 'نوع تخفیف را انتخاب کنید.',
            'type.in' => 'نوع تخفیف معتبر نیست.',
            'value.required' => 'مقدار تخفیف الزامی است.',
            'value.integer' => 'مقدار تخفیف باید عدد صحیح باشد.',
            'value.min' => 'مقدار تخفیف باید حداقل ۱ باشد.',
            'value.max' => 'تخفیف درصدی نمی‌تواند بیشتر از ۱۰۰ درصد باشد.',
            'min_order_amount.min' => 'حداقل مبلغ خرید نمی‌تواند منفی باشد.',
            'max_uses.integer' => 'حداکثر استفاده باید عدد صحیح باشد.',
            'max_uses.min' => 'حداکثر استفاده باید حداقل ۱ باشد.',
            'expires_at.after_or_equal' => 'تاریخ انقضا باید بعد از تاریخ شروع باشد.',
        ]);
    }
}
