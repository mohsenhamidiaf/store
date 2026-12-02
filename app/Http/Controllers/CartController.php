<?php

namespace App\Http\Controllers;

use App\Models\Coupon;
use App\Models\Product;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index()
    {
        [$items, $subtotal] = $this->buildItems();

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

        // اطلاعات آماده برای JavaScript
        $itemsData = collect($items)->map(fn ($item) => [
            'id'       => $item['product']->id,
            'name'     => $item['product']->name,
            'slug'     => $item['product']->slug,
            'image'    => $item['product']->main_image
                ? asset('images/' . $item['product']->main_image)
                : null,
            'category' => $item['product']->category?->name,
            'price'    => (int) $item['price'],
            'qty'      => (int) $item['qty'],
            'stock'    => (int) $item['product']->stock,
        ])->values()->all();

        return view('cart.index', [
            'itemsData'    => $itemsData,
            'couponData'   => $couponData,
            'shippingCost' => $shippingCost,
        ]);
    }

    public function add(Request $request)
    {
        $request->validate([
            'product_id' => 'required|integer',
            'quantity'   => 'nullable|integer|min:1',
        ]);

        // فقط محصولات فعال و حذف‌نشده
        $product = Product::where('is_active', true)
            ->findOrFail($request->product_id);

        $qty = (int) ($request->quantity ?? 1);

        $cart = session()->get('cart', []);

        if (!is_array($cart)) {
            $cart = [];
        }

        $current = (int) ($cart[$product->id] ?? 0);

        if ($product->stock < 1 || ($current + $qty) > $product->stock) {
            return response()->json([
                'success' => false,
                'message' => 'موجودی کافی نیست. حداکثر موجودی: ' . $product->stock,
            ], 422);
        }

        $cart[$product->id] = $current + $qty;

        session()->put('cart', $cart);

        return response()->json([
            'success' => true,
            'count'   => array_sum($cart),
            'message' => 'محصول به سبد خرید اضافه شد',
        ]);
    }

    public function count()
    {
        $this->buildItems();

        $cart = session()->get('cart', []);

        return response()->json([
            'count' => is_array($cart) ? array_sum($cart) : 0,
        ]);
    }

    public function update(Request $request)
    {
        $request->validate([
            'product_id' => 'required|integer',
            'quantity'   => 'required|integer|min:1',
        ]);

        $cart = session()->get('cart', []);

        if (!is_array($cart)) {
            $cart = [];
        }

        $id = (int) $request->product_id;

        if (!isset($cart[$id])) {
            return response()->json([
                'success' => false,
                'message' => 'محصول در سبد خرید وجود ندارد',
            ], 404);
        }

        $product = Product::where('is_active', true)->find($id);

        if (!$product) {
            unset($cart[$id]);
            session()->put('cart', $cart);

            return response()->json([
                'success' => false,
                'message' => 'محصول دیگر موجود یا فعال نیست',
            ], 404);
        }

        $qty = (int) $request->quantity;

        if ($qty > $product->stock) {
            return response()->json([
                'success' => false,
                'message' => 'موجودی کافی نیست. حداکثر موجودی: ' . $product->stock,
            ], 422);
        }

        $cart[$id] = $qty;

        session()->put('cart', $cart);

        return response()->json([
            'success'    => true,
            'count'      => array_sum($cart),
            'line_total' => $product->final_price * $qty,
            'message'    => 'سبد خرید به‌روزرسانی شد',
        ]);
    }

    public function remove(Request $request)
    {
        $request->validate([
            'product_id' => 'required|integer',
        ]);

        $cart = session()->get('cart', []);

        if (!is_array($cart)) {
            $cart = [];
        }

        unset($cart[(int) $request->product_id]);

        session()->put('cart', $cart);

        return response()->json([
            'success' => true,
            'count'   => array_sum($cart),
            'message' => 'محصول از سبد خرید حذف شد',
        ]);
    }

    public function clear()
    {
        session()->forget(['cart', 'coupon']);

        return response()->json([
            'success' => true,
            'count'   => 0,
            'message' => 'سبد خرید خالی شد',
        ]);
    }

    public function applyCoupon(Request $request)
    {
        $request->merge([
            'code' => strtoupper(trim((string) $request->input('code'))),
        ]);

        $request->validate([
            'code' => 'required|string|max:50',
        ]);

        [, $subtotal] = $this->buildItems();

        if ($subtotal <= 0) {
            return response()->json([
                'success' => false,
                'message' => 'سبد خرید خالی است',
            ], 422);
        }

        $coupon = Coupon::where('code', $request->code)->first();

        if (!$coupon || !$coupon->isValidFor($subtotal)) {
            return response()->json([
                'success' => false,
                'message' => 'کد تخفیف نامعتبر، غیرفعال یا منقضی شده است',
            ], 422);
        }

        $discount = $coupon->calculateDiscount($subtotal);

        session()->put('coupon', [
            'code' => $coupon->code,
        ]);

        return response()->json([
            'success' => true,
            'coupon' => [
                'code'  => $coupon->code,
                'type'  => $coupon->type,
                'value' => (float) $coupon->value,
            ],
            'discount' => $discount,
            'message'  => 'کد تخفیف اعمال شد؛ ' .
                number_format($discount) . ' افغانی تخفیف',
        ]);
    }

    public function removeCoupon()
    {
        session()->forget('coupon');

        return response()->json([
            'success' => true,
            'message' => 'کد تخفیف حذف شد',
        ]);
    }

    /**
     * ساخت آرایه محصولات و محاسبه مجموع سبد خرید
     */
    private function buildItems(): array
    {
        $cart = session()->get('cart', []);

        $items = [];
        $subtotal = 0;

        if (!is_array($cart) || empty($cart)) {
            session()->put('cart', []);

            return [$items, $subtotal];
        }

        $productIds = array_map('intval', array_keys($cart));

        $products = Product::whereIn('id', $productIds)
            ->where('is_active', true)
            ->with('category')
            ->get()
            ->keyBy('id');

        $cartChanged = false;

        foreach ($cart as $productId => $qty) {

            $product = $products->get((int) $productId);

            $qty = filter_var($qty, FILTER_VALIDATE_INT);

            // حذف محصولات ناموجود، غیرفعال یا با تعداد نامعتبر
            if (
                !$product ||
                $qty === false ||
                $qty < 1 ||
                $product->stock < 1
            ) {
                unset($cart[$productId]);
                $cartChanged = true;
                continue;
            }

            // هماهنگ‌سازی تعداد با موجودی واقعی
            if ($qty > $product->stock) {
                $qty = $product->stock;
                $cart[$productId] = $qty;
                $cartChanged = true;
            }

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

        if ($cartChanged) {
            session()->put('cart', $cart);
        }

        return [$items, $subtotal];
    }
}
