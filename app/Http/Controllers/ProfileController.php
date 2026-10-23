<?php

namespace App\Http\Controllers;

use App\Models\Address;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class ProfileController extends Controller
{
    // ============ داشبورد ============
    public function index()
    {
        $user = Auth::user();

        $stats = [
            'total_orders'  => $user->orders()->count(),
            'pending_orders'=> $user->orders()->whereIn('status', ['pending', 'paid', 'processing', 'shipped'])->count(),
            'total_spent'   => $user->orders()->whereIn('status', ['paid', 'delivered'])->sum('total'),
            'addresses'     => $user->addresses()->count(),
        ];

        $recentOrders = $user->orders()->latest()->take(3)->get();

        return view('profile.index', compact('user', 'stats', 'recentOrders'));
    }

    // ============ ویرایش اطلاعات ============
    public function updateInfo(Request $request)
    {
        $user = Auth::user();

        $data = $request->validate([
            'name'  => 'required|string|min:3|max:100',
            'email' => ['required', 'email', Rule::unique('users')->ignore($user->id)],
            'phone' => 'nullable|string|max:15',
        ], [
            'name.required'  => 'نام الزامی است',
            'email.required' => 'ایمیل الزامی است',
            'email.unique'   => 'این ایمیل قبلاً استفاده شده',
        ]);

        $user->update($data);

        return response()->json([
            'success' => true,
            'message' => 'اطلاعات با موفقیت به‌روزرسانی شد',
        ]);
    }

    // ============ تغییر رمز ============
    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required|string',
            'password'         => 'required|string|min:6|confirmed',
        ], [
            'current_password.required' => 'رمز فعلی الزامی است',
            'password.required'         => 'رمز جدید الزامی است',
            'password.min'              => 'رمز جدید باید حداقل ۶ کاراکتر باشد',
            'password.confirmed'        => 'تکرار رمز مطابقت ندارد',
        ]);

        $user = Auth::user();

        if (!Hash::check($request->current_password, $user->password)) {
            return response()->json([
                'success' => false,
                'message' => 'رمز فعلی اشتباه است',
            ], 422);
        }

        $user->update(['password' => Hash::make($request->password)]);

        return response()->json([
            'success' => true,
            'message' => 'رمز عبور با موفقیت تغییر کرد',
        ]);
    }

    // ============ سفارش‌ها ============
    public function orders(Request $request)
    {
        $query = Auth::user()->orders()->with('items')->latest();

        if ($status = $request->input('status')) {
            $query->where('status', $status);
        }

        $orders = $query->paginate(10)->withQueryString();

        return view('profile.orders', compact('orders'));
    }

    public function showOrder(string $orderNumber)
    {
        $order = Auth::user()->orders()
            ->where('order_number', $orderNumber)
            ->with(['items.product', 'coupon'])
            ->firstOrFail();

        return view('profile.order-show', compact('order'));
    }

    // ============ آدرس‌ها ============
    public function addresses()
    {
        $addresses = Auth::user()->addresses()->orderByDesc('is_default')->latest()->get();
        return view('profile.addresses', compact('addresses'));
    }

    public function storeAddress(Request $request)
    {
        $data = $this->validateAddress($request);

        $data['user_id'] = Auth::id();

        // اگه اولین آدرسه، پیش‌فرض بشه
        if (Auth::user()->addresses()->count() === 0) {
            $data['is_default'] = true;
        }

        // اگه is_default انتخاب شد، بقیه رو غیرپیش‌فرض کن
        if (!empty($data['is_default'])) {
            Auth::user()->addresses()->update(['is_default' => false]);
        }

        $address = Address::create($data);

        return response()->json([
            'success' => true,
            'message' => 'آدرس اضافه شد',
            'address' => $address,
        ]);
    }

    public function updateAddress(Request $request, Address $address)
    {
        $this->authorizeAddress($address);

        $data = $this->validateAddress($request);

        if (!empty($data['is_default'])) {
            Auth::user()->addresses()->where('id', '!=', $address->id)->update(['is_default' => false]);
        }

        $address->update($data);

        return response()->json([
            'success' => true,
            'message' => 'آدرس به‌روزرسانی شد',
        ]);
    }

    public function deleteAddress(Address $address)
    {
        $this->authorizeAddress($address);
        $address->delete();

        return response()->json([
            'success' => true,
            'message' => 'آدرس حذف شد',
        ]);
    }

    public function setDefaultAddress(Address $address)
    {
        $this->authorizeAddress($address);

        Auth::user()->addresses()->update(['is_default' => false]);
        $address->update(['is_default' => true]);

        return response()->json([
            'success' => true,
            'message' => 'آدرس پیش‌فرض تعیین شد',
        ]);
    }

    // ============ کمکی ============
    private function validateAddress(Request $request): array
    {
        return $request->validate([
            'title'          => 'required|string|max:50',
            'receiver_name'  => 'required|string|max:100',
            'receiver_phone' => 'required|string|max:15',
            'province'       => 'required|string|max:50',
            'city'           => 'required|string|max:50',
            'address'        => 'required|string|min:10|max:500',
            'is_default'     => 'boolean',
        ], [
            'title.required'          => 'عنوان آدرس الزامی است',
            'receiver_name.required'  => 'نام گیرنده الزامی است',
            'receiver_phone.required' => 'شماره تماس الزامی است',
            'province.required'       => 'ولایت را انتخاب کنید',
            'city.required'           => 'شهر الزامی است',
            'address.required'        => 'آدرس الزامی است',
            'address.min'             => 'آدرس باید حداقل ۱۰ کاراکتر باشد',
        ]);
    }

    private function authorizeAddress(Address $address): void
    {
        abort_unless($address->user_id === Auth::id(), 403);
    }
}