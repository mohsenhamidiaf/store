<?php

namespace App\Http\Controllers;

use App\Models\Coupon;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Services\HesabPayService;
use App\Models\PaymentAttempt;
use Illuminate\Support\Carbon;
use Throwable;

class CheckoutController extends Controller
{
    public function index()
    {
        [$items, $subtotal] = $this->buildItems();

        if (empty($items)) {
            return redirect()->route('cart.index')
                ->with('error', 'سبد خرید شما خالی است');
        }

        // بررسی کوپن اعمال‌شده
        $couponData = session()->get('coupon');
        $discount = 0;

        if (is_array($couponData) && !empty($couponData['code'])) {
            $coupon = Coupon::where(
                'code',
                strtoupper(trim($couponData['code']))
            )->first();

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
        } else {
            $couponData = null;
        }

        $shippingCost = 0;
        $total = max(0, $subtotal + $shippingCost - $discount);

        // آدرس پیش‌فرض کاربر
        $defaultAddress = null;

        if (auth()->check()) {
            $defaultAddress = auth()->user()
                ->addresses()
                ->orderByDesc('is_default')
                ->first();
        }

        return view('checkout.index', compact(
            'items',
            'subtotal',
            'discount',
            'shippingCost',
            'total',
            'couponData',
            'defaultAddress'
        ));
    }

    
    public function store(Request $request, HesabPayService $hesabPay)
    {
        [$items, $subtotal] = $this->buildItems();
    
        if (empty($items)) {
            return response()->json([
                'success' => false,
                'message' => 'سبد خرید خالی است',
            ], 422);
        }
    
        $validated = $request->validate([
            'receiver_name'  => 'required|string|max:100',
            'receiver_phone' => 'required|string|max:15',
            'province'       => 'required|string|max:50',
            'city'           => 'required|string|max:50',
            'address'        => 'required|string|min:10|max:500',
            'note'           => 'nullable|string|max:500',
            'payment_method' => 'required|in:online,cod',
        ]);
    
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
            if ($couponId) {
                $coupon = Coupon::whereKey($couponId)
                    ->lockForUpdate()
                    ->first();

                if (!$coupon || !$coupon->isValidFor($subtotal)) {
                    DB::rollBack();
                    return response()->json([
                        'success'   => false,
                        'message'   => 'این کد تخفیف دیگر قابل استفاده نیست. لطفا دوباره بررسی کنید.',
                    ], 422);
                }
                $discount = $coupon->calculateDiscount($subtotal);
                $total = max(0, $subtotal + $shippingCost - $discount);
            }
            foreach ($items as &$item) {
                $product = Product::whereKey($item['product']->id)
                    ->lockForUpdate()
                    ->first();

                if (
                    !$product ||
                    !$product->is_active ||
                    $product->stock < $item['qty']
                ) {
                    DB::rollBack();

                    return response()->json([
                        'success' => false,
                        'message' => 'موجودی یکی از محصولات کافی نیست. لطفاً سبد خرید خود را بررسی کنید.',
                    ], 422);
                }

                $item['product'] = $product;
            }

            unset($item);
            $fullAddress = sprintf(
                '%s، %s، %s',
                $validated['province'],
                $validated['city'],
                $validated['address']
            );
    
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
                'status'           => $validated['payment_method'] === 'online'
                    ? 'pending'
                    : 'processing',
                'payment_method'   => $validated['payment_method'],
                'payment_gateway'  => $validated['payment_method'] === 'online' 
                    ? 'hesabpay' 
                    : null,
                'note'             => $validated['note'] ?? null,
            ]);
    
            foreach ($items as $item) {
                OrderItem::create([
                    'order_id'     => $order->id,
                    'product_id'   => $item['product']->id,
                    'product_name' => $item['product']->name,
                    'price'        => $item['price'],
                    'quantity'     => $item['qty'],
                    'total'        => $item['line_total'],
                ]);
    
                $item['product']->decrement('stock', $item['qty']);
            }
    
            if ($couponId) {
                Coupon::where('id', $couponId)->increment('used_count');
            }
    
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
    
            // پرداخت در محل
            if ($validated['payment_method'] === 'cod') {
                session()->forget(['cart', 'coupon']);
    
                return response()->json([
                    'success' => true,
                    'order_number' => $order->order_number,
                    'redirect' => route('checkout.success', $order->order_number),
                    'message' => 'سفارش شما با موفقیت ثبت شد',
                ]);
            }

            
            // ایجاد نشست پرداخت HesabPay
            try {
                $payment = $hesabPay->createPaymentSession(
                    $order,
                    route('checkout.success', $order->order_number),
                    route('checkout.success', $order->order_number) . '?payment=failed'
                );
    
                $paymentExpiresAt = Carbon::now()->addMinutes(15);
                if (!empty($payment['expires_at'])) {
                    try {
                        $paymentExpiresAt = Carbon::parse($payment['expires_at']);
                    } catch (\Throwable $e) {
                        Log::warning('Invalid HesabPay expiration date; using fallback.', [
                            'order_id'  => $order->id,
                        ]);
                    }
                }

                PaymentAttempt::create([
                    'order_id'      => $order->id,
                    'gateway'       => 'hesabpay',
                    'session_id'    => $payment['session_id'],
                    'amount'        => $order->total,
                    'status'        => 'pending',
                    'payment_url'   => $payment['url'],
                    'expires_at'    => $paymentExpiresAt,
                ]);
                
                $order->update([
                    'payment_gateway'       => 'hesabpay',
                    'payment_session_id'    => $payment['session_id'],
                    'payment_expires_at'    => $paymentExpiresAt,
                ]);
    
                session()->forget(['cart', 'coupon']);
    
                return response()->json([
                    'success' => true,
                    'order_number' => $order->order_number,
                    'redirect' => $payment['url'],
                    'message' => 'در حال انتقال به درگاه پرداخت...',
                ]);
    
            } catch (\Throwable $e) {
                if ($e instanceof ConnectionException) {
                    Log::critical('HesabPay connection failed: payment status is unknown.', [
                        'order_id'      => $order->id,
                        'order_number'  => $order->order_number,
                        'exception'     => $e->getMessage(),
                    ]);
                    return response()->json([
                        'success'   => false,
                        'message'   => 'ارتباط با درگاه پرداخت قطع شد و وضعیت پرداخت مشخص نیست. لطفاً پیش از تلاش مجدد با پشتیبانی تماس بگیرید.',
                    ], 500);
                }
                // اگر نشست پرداخت ساخته شده، سفارش را لغو نکن.
                if (isset($payment['session_id'])) {
                    Log::critical('HesabPay session created but local payment persistence failed.', [
                        'order_id' => $order->id,
                        'order_number' => $order->order_number,
                        'session_id' => $payment['session_id'],
                        'exception' => $e->getMessage(),
                    ]);

                    return response()->json([
                        'success' => false,
                        'message' => 'پرداخت ایجاد شده اما ثبت اطلاعات آن با مشکل مواجه شد. لطفاً با پشتیبانی تماس بگیرید.',
                    ], 500);
                }

                // اگر ساخت نشست پرداخت شکست خورد، موجودی را برگردان.
                DB::transaction(function () use ($order) {
                    $order->load('items');

                    foreach ($order->items as $item) {
                        if ($item->product_id) {
                            Product::withTrashed()
                                ->where('id', $item->product_id)
                                ->increment('stock', $item->quantity);
                        }
                    }

                    if ($order->coupon_id) {
                        Coupon::where('id', $order->coupon_id)
                            ->where('used_count', '>', 0)
                            ->decrement('used_count');
                    }

                    $order->update(['status' => 'cancelled']);
                });

                Log::error('HesabPay payment session creation failed.', [
                    'order_id' => $order->id,
                    'exception' => $e->getMessage(),
                ]);

                return response()->json([
                    'success' => false,
                    'message' => 'ایجاد پرداخت ناموفق بود. لطفاً دوباره تلاش کنید.',
                ], 500);
            }
    
        } catch (\Throwable $e) {
            if (DB::transactionLevel() > 0) {
                DB::rollBack();
            }
    
            return response()->json([
                'success' => false,
                'message' => 'خطا در ثبت سفارش. لطفاً دوباره تلاش کنید.',
            ], 500);
        }
    }
    

    
    
    public function success(Request $request, string $orderNumber)
    {
        $order = Order::where('order_number', $orderNumber)
            ->with('items')
            ->firstOrFail();

        if ($order->status === 'paid') {
            $paymentMessage = 'پرداخت سفارش شما با موفقیت تأیید شده است.';
        } elseif ($order->status === 'cancelled') {
            $paymentMessage = 'سفارش شما لغو شده است.';
        } else {
            $paymentMessage = 'سفارش ثبت شده است؛ در انتظار تأیید نهایی پرداخت هستیم.';
        }

        // اطلاعات برگشت از HesabPay فقط برای نمایش هستند.
        // هرگز با این اطلاعات وضعیت سفارش را تغییر نمی‌دهیم.
        $rawData = $request->query('data');

        if (
            $order->status === 'pending'
            && is_string($rawData)
            && strlen($rawData) <= 8192
        ) {
            $result = json_decode($rawData, true);

            if (is_array($result)) {

                // تطبیق شناسه سفارش
                $userIdMismatch = isset($result['user_id'])
                    && (string) $result['user_id'] !== (string) $order->order_number;

                // تطبیق شناسه نشست پرداخت
                $sessionIdMismatch = isset($result['session_id'])
                    && $result['session_id'] !== null
                    && (string) $result['session_id'] !== (string) $order->payment_session_id;

                if ($userIdMismatch || $sessionIdMismatch) {
                    $paymentMessage = 'اطلاعات بازگشت پرداخت با سفارش مطابقت ندارد.';
                } elseif (($result['success'] ?? null) === false) {

                    $status = $result['status'] ?? null;

                    if ($status === 'cancelled') {
                        $paymentMessage = 'پرداخت لغو شده است؛ وضعیت نهایی سفارش از طریق سرور بررسی می‌شود.';
                    } elseif ($status === 'failed') {
                        $paymentMessage = 'درگاه پرداخت، نتیجه ناموفق گزارش کرده است؛ منتظر بررسی نهایی هستیم.';
                    } elseif ($status === 'pending') {
                        $paymentMessage = 'وضعیت پرداخت هنوز مشخص نیست؛ لطفاً کمی بعد دوباره بررسی کنید.';
                    }

                } elseif (($result['success'] ?? null) === true) {
                    $paymentMessage = 'درگاه نتیجه موفق را گزارش کرده است؛ منتظر تأیید نهایی سرور هستیم.';
                }
            }
        }

        return view('checkout.success', compact(
            'order',
            'paymentMessage'
        ));
    }

    

    /**
     * ساخت اقلام سبد خرید و محاسبه زیرجمع
     */
    private function buildItems(): array
    {
        $cart = session()->get('cart', []);

        $items = [];
        $subtotal = 0;

        if (empty($cart) || !is_array($cart)) {
            return [$items, $subtotal];
        }

        $products = Product::whereIn('id', array_keys($cart))
            ->where('is_active', true)
            ->with('category')
            ->get()
            ->keyBy('id');

        foreach ($cart as $productId => $qty) {

            $product = $products->get((int) $productId);

            if (!$product || !is_numeric($qty) || (int) $qty < 1) {
                continue;
            }

            $qty = (int) $qty;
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
