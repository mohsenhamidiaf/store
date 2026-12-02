<?php

namespace App\Http\Controllers;

use App\Models\Address;
use App\Models\Order;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class ProfileController extends Controller
{
    // داشبورد حساب کاربری
    public function index()
    {
        $user = Auth::user();

        $stats = [
            'total_orders' => $user->orders()->count(),

            'pending_orders' => $user->orders()
                ->whereIn('status', [
                    'pending',
                    'paid',
                    'processing',
                    'shipped',
                ])
                ->count(),

            'total_spent' => $user->orders()
                ->whereIn('status', [
                    'paid',
                    'processing',
                    'shipped',
                    'delivered',
                ])
                ->sum('total'),

            'addresses' => $user->addresses()->count(),
        ];

        $recentOrders = $user->orders()
            ->with('items')
            ->latest()
            ->take(3)
            ->get();

        if ($user->isAdmin()) {
            return view('admin.profile.index', compact('user', 'stats', 'recentOrders'));
        }

        return view('profile.index', compact(
            'user',
            'stats',
            'recentOrders'
        ));
    }

    // ویرایش اطلاعات کاربری
    public function updateInfo(Request $request)
    {
        $user = Auth::user();

        $data = $request->validate([
            'name' => 'required|string|min:3|max:100',

            'email' => [
                'required',
                'email',
                'max:150',
                Rule::unique('users')->ignore($user->id),
            ],

            'phone' => 'nullable|string|max:15',
        ], [
            'name.required' => 'نام الزامی است',
            'name.min' => 'نام باید حداقل ۳ کاراکتر باشد',
            'name.max' => 'نام بیش از حد طولانی است',

            'email.required' => 'ایمیل الزامی است',
            'email.email' => 'ایمیل معتبر نیست',
            'email.unique' => 'این ایمیل قبلاً استفاده شده',

            'phone.max' => 'شماره تماس بیش از حد طولانی است',
        ]);

        $user->update($data);

        return response()->json([
            'success' => true,
            'message' => 'اطلاعات با موفقیت به‌روزرسانی شد',
        ]);
    }

    // تغییر رمز عبور
    public function updatePassword(Request $request)
    {
        $data = $request->validate([
            'current_password' => 'required|string',
            'password' => 'required|string|min:6|confirmed',
        ], [
            'current_password.required' => 'رمز فعلی الزامی است',

            'password.required' => 'رمز جدید الزامی است',
            'password.min' => 'رمز جدید باید حداقل ۶ کاراکتر باشد',
            'password.confirmed' => 'تکرار رمز مطابقت ندارد',
        ]);

        $user = Auth::user();

        if (!Hash::check($data['current_password'], $user->password)) {
            return response()->json([
                'success' => false,
                'message' => 'رمز فعلی اشتباه است',
            ], 422);
        }

        // مدل User خودش رمز عبور را هش می‌کند.
        $user->password = $data['password'];
        $user->save();

        return response()->json([
            'success' => true,
            'message' => 'رمز عبور با موفقیت تغییر کرد',
        ]);
    }

    // فهرست سفارش‌ها
    public function orders(Request $request)
    {
        $data = $request->validate([
            'status' => [
                'nullable',
                Rule::in([
                    'pending',
                    'paid',
                    'processing',
                    'shipped',
                    'delivered',
                    'cancelled',
                    'refunded',
                ]),
            ],
        ]);

        $query = Auth::user()
            ->orders()
            ->with('items')
            ->latest();

        if (!empty($data['status'])) {
            $query->where('status', $data['status']);
        }

        $orders = $query->paginate(10)->withQueryString();

        return view('profile.orders', compact('orders'));
    }

    // نمایش جزئیات سفارش
    public function showOrder(string $orderNumber)
    {
        $order = Auth::user()
            ->orders()
            ->where('order_number', $orderNumber)
            ->with([
                'items.product',
                'coupon',
            ])
            ->firstOrFail();

        return view('profile.order-show', compact('order'));
    }

    // فهرست آدرس‌ها
    public function addresses()
    {
        $addresses = Auth::user()
            ->addresses()
            ->orderByDesc('is_default')
            ->latest()
            ->get();

        return view('profile.addresses', compact('addresses'));
    }

    // ثبت آدرس جدید
    public function storeAddress(Request $request)
    {
        $data = $this->validateAddress($request);

        $address = DB::transaction(function () use ($data) {

            $user = User::whereKey(Auth::id())
                ->lockForUpdate()
                ->firstOrFail();

            $hasAddress = $user->addresses()->exists();

            if (!$hasAddress || !empty($data['is_default'])) {

                $user->addresses()->update([
                    'is_default' => false,
                ]);

                $data['is_default'] = true;
            } else {
                $data['is_default'] = false;
            }

            return $user->addresses()->create($data);
        });

        return response()->json([
            'success' => true,
            'message' => 'آدرس با موفقیت اضافه شد',
            'address' => $address,
        ]);
    }

    // ویرایش آدرس
    public function updateAddress(Request $request, Address $address)
    {
        $this->authorizeAddress($address);

        $data = $this->validateAddress($request);

        DB::transaction(function () use ($data, $address) {

            $user = User::whereKey(Auth::id())
                ->lockForUpdate()
                ->firstOrFail();

            if (!empty($data['is_default'])) {
                $user->addresses()
                    ->where('id', '!=', $address->id)
                    ->update([
                        'is_default' => false,
                    ]);
            }

            $address->update($data);
        });

        return response()->json([
            'success' => true,
            'message' => 'آدرس با موفقیت به‌روزرسانی شد',
        ]);
    }

    // حذف آدرس
    public function deleteAddress(Address $address)
    {
        $this->authorizeAddress($address);

        DB::transaction(function () use ($address) {

            $user = User::whereKey(Auth::id())
                ->lockForUpdate()
                ->firstOrFail();

            $wasDefault = $address->is_default;

            $address->delete();

            // اگر آدرس پیش‌فرض حذف شد،
            // یک آدرس دیگر را پیش‌فرض می‌کنیم.
            if ($wasDefault) {

                $nextAddress = $user->addresses()
                    ->latest()
                    ->first();

                if ($nextAddress) {
                    $nextAddress->update([
                        'is_default' => true,
                    ]);
                }
            }
        });

        return response()->json([
            'success' => true,
            'message' => 'آدرس با موفقیت حذف شد',
        ]);
    }

    // تعیین آدرس پیش‌فرض
    public function setDefaultAddress(Address $address)
    {
        $this->authorizeAddress($address);

        DB::transaction(function () use ($address) {

            $user = User::whereKey(Auth::id())
                ->lockForUpdate()
                ->firstOrFail();

            $user->addresses()->update([
                'is_default' => false,
            ]);

            $address->update([
                'is_default' => true,
            ]);
        });

        return response()->json([
            'success' => true,
            'message' => 'آدرس پیش‌فرض با موفقیت تعیین شد',
        ]);
    }

    // اعتبارسنجی اطلاعات آدرس
    private function validateAddress(Request $request): array
    {
        return $request->validate([
            'title' => 'required|string|max:50',

            'receiver_name' => 'required|string|max:100',

            'receiver_phone' => 'required|string|max:15',

            'province' => 'required|string|max:50',

            'city' => 'required|string|max:50',

            'address' => 'required|string|min:10|max:500',

            'is_default' => 'sometimes|boolean',
        ], [
            'title.required' => 'عنوان آدرس الزامی است',

            'receiver_name.required' => 'نام گیرنده الزامی است',

            'receiver_phone.required' => 'شماره تماس الزامی است',

            'province.required' => 'ولایت را انتخاب کنید',

            'city.required' => 'شهر الزامی است',

            'address.required' => 'آدرس الزامی است',

            'address.min' => 'آدرس باید حداقل ۱۰ کاراکتر باشد',

            'address.max' => 'آدرس بیش از حد طولانی است',
        ]);
    }

    // بررسی مالکیت آدرس
    private function authorizeAddress(Address $address): void
    {
        abort_unless(
            (int) $address->user_id === (int) Auth::id(),
            403
        );
    }
}
