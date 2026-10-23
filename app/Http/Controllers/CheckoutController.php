<?php

namespace App\Http\Controllers;

use App\Models\Coupon;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CheckoutController extends Controller
{
    public function index()
    {
        [$items, $subtotal] = $this->buildItems();

        if (empty($items)) {
            return redirect()->route('cart.index')
                ->with('error', 'سبد خرید شما خالی است');
        }

        // کوپن
        $couponData = session()->get('coupon');
        $discount = 0;
        if ($couponData) {
            $coupon = Coupon::where('code', $couponData['code'])->first();
            if ($coupon && $coupon->isValidFor($subtotal)) {
                $discount = $coupon->calculateDiscount($subtotal);
                $couponData = [
                    'code'  => $coupon->code,
                    'type'  => $coupon->type,
                    'value' => (float) $coupon->value,
                ];
            } else {
                session()->forget('coupon');
                $couponData = null;
            }
        }

        $shippingCost = 0;
        $total = max(0, $subtotal + $shippingCost - $discount);

        // آدرس پیش‌فرض کاربر
        $defaultAddress = null;
        if (auth()->check()) {
            $defaultAddress = auth()->user()->addresses()
                ->orderByDesc('is_default')
                ->first();
        }

        return view('checkout.index', compact(
            'items', 'subtotal', 'discount', 'shippingCost', 'total',
            'couponData', 'defaultAddress'
        ));
    }

    public function store(Request $request)
    {
        [$items, $subtotal] = $this->buildItems();

        if (empty($items)) {
            return response()->json([
                'success' => false,
                'message' => 'سبد خرید خالی است',
            ], 422);
        }

        // اعتبارسنجی
        $validated = $request->validate([
            'receiver_name'  => 'required|string|max:100',
            'receiver_phone' => 'required|string|max:15',
            'province'       => 'required|string|max:50',
            'city'           => 'required|string|max:50',
            'address'        => 'required|string|min:10|max:500',
            'note'           => 'nullable|string|max:500',
            'payment_method' => 'required|in:online,cod',
        ]);

        // کوپن
        $couponData = session()->get('coupon');
        $discount = 0;
        $couponId = null;
        if ($couponData) {
            $coupon = Coupon::where('code', $couponData['code'])->first();
            if ($coupon && $coupon->isValidFor($subtotal)) {
                $discount = $coupon->calculateDiscount($subtotal);
                $couponId = $coupon->id;
            }
        }

        $shippingCost = 0;
        $total = max(0, $subtotal + $shippingCost - $discount);

        DB::beginTransaction();
        try {
            // ساخت آدرس کامل
            $fullAddress = sprintf(
                '%s، %s، %s',
                $validated['province'],
                $validated['city'],
                $validated['address']
            );

            // ساخت سفارش
            $order = Order::create([
                'user_id'          => auth()->id(),
                'receiver_name'    => $validated['receiver_name'],
                'receiver_phone'   => $validated['receiver_phone'],
                'shipping_address' => $fullAddress,
                'subtotal'         => $subtotal,
                'discount'         => $discount,
                'shipping_cost'    => $shippingCost,
                'total'            => $total,
                'coupon_id'        => $couponId,
                'status'           => $validated['payment_method'] === 'online' ? 'pending' : 'processing',
                'payment_method'   => $validated['payment_method'],
                'note'             => $validated['note'] ?? null,
            ]);

            // اقلام سفارش
            foreach ($items as $item) {
                OrderItem::create([
                    'order_id'     => $order->id,
                    'product_id'   => $item['product']->id,
                    'product_name' => $item['product']->name,
                    'price'        => $item['price'],
                    'quantity'     => $item['qty'],
                    'total'        => $item['line_total'],
                ]);

                // کاهش موجودی
                $item['product']->decrement('stock', $item['qty']);
            }

            // افزایش شمارنده کوپن
            if ($couponId) {
                Coupon::where('id', $couponId)->increment('used_count');
            }

            // ذخیره آدرس کاربر اگه لاگین بود
            if (auth()->check()) {
                auth()->user()->addresses()->create([
                    'title'          => 'آدرس سفارش ' . $order->order_number,
                    'receiver_name'  => $validated['receiver_name'],
                    'receiver_phone' => $validated['receiver_phone'],
                    'province'       => $validated['province'],
                    'city'           => $validated['city'],
                    'address'        => $validated['address'],
                    'is_default'     => false,
                ]);
            }

            DB::commit();

            // پاک کردن سبد
            session()->forget(['cart', 'coupon']);

            // TODO: اتصال به درگاه پرداخت
            // فعلاً پیام موفقیت برمی‌گردانیم
            return response()->json([
                'success'      => true,
                'order_number' => $order->order_number,
                'redirect'     => route('checkout.success', $order->order_number),
                'message'      => 'سفارش شما با موفقیت ثبت شد',
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'خطا در ثبت سفارش: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function success(string $orderNumber)
    {
        $order = Order::where('order_number', $orderNumber)
            ->with('items')
            ->firstOrFail();

        return view('checkout.success', compact('order'));
    }

    private function buildItems(): array
    {
        $cart = session()->get('cart', []);
        $items = [];
        $subtotal = 0;

        if (empty($cart)) return [$items, $subtotal];

        $products = Product::whereIn('id', array_keys($cart))
            ->with('category')
            ->get()
            ->keyBy('id');

        foreach ($cart as $productId => $qty) {
            $product = $products[$productId] ?? null;
            if (!$product) continue;

            $qty = min($qty, $product->stock);
            if ($qty < 1) continue;

            $price = $product->final_price;
            $lineTotal = $price * $qty;

            $items[] = [
                'product'    => $product,
                'qty'        => $qty,
                'price'      => $price,
                'line_total' => $lineTotal,
            ];

            $subtotal += $lineTotal;
        }

        return [$items, $subtotal];
    }
}