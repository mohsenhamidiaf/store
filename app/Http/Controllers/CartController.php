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

        // کوپن اعمال‌شده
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

        $shippingCost = 0; // بعداً محاسبه می‌کنیم
        $total = max(0, $subtotal + $shippingCost - $discount);

        // دیتای آماده برای JS
        $itemsData = collect($items)->map(fn ($item) => [
            'id'       => $item['product']->id,
            'name'     => $item['product']->name,
            'slug'     => $item['product']->slug,
            'image'    => $item['product']->main_image
                            ? asset('storage/' . $item['product']->main_image)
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
            'product_id' => 'required|exists:products,id',
            'quantity'   => 'nullable|integer|min:1',
        ]);

        $product = Product::findOrFail($request->product_id);
        $qty = (int) ($request->quantity ?? 1);

        $cart = session()->get('cart', []);
        $current = $cart[$product->id] ?? 0;

        if (($current + $qty) > $product->stock) {
            return response()->json([
                'success' => false,
                'message' => 'موجودی کافی نیست. حداکثر: ' . $product->stock,
            ], 422);
        }

        $cart[$product->id] = $current + $qty;
        session()->put('cart', $cart);

        return response()->json([
            'success' => true,
            'count'   => array_sum($cart),
            'message' => 'به سبد خرید اضافه شد',
        ]);
    }

    public function count()
    {
        return response()->json(['count' => array_sum(session()->get('cart', []))]);
    }

    public function update(Request $request)
    {
        $request->validate([
            'product_id' => 'required|integer',
            'quantity'   => 'required|integer|min:1',
        ]);

        $cart = session()->get('cart', []);
        $id = (int) $request->product_id;

        if (!isset($cart[$id])) {
            return response()->json(['success' => false, 'message' => 'محصول در سبد نیست'], 404);
        }

        $product = Product::find($id);
        if (!$product) {
            return response()->json(['success' => false, 'message' => 'محصول یافت نشد'], 404);
        }

        $qty = (int) $request->quantity;
        if ($qty > $product->stock) {
            return response()->json([
                'success' => false,
                'message' => 'موجودی کافی نیست. حداکثر: ' . $product->stock,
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
        $request->validate(['product_id' => 'required|integer']);

        $cart = session()->get('cart', []);
        unset($cart[(int) $request->product_id]);
        session()->put('cart', $cart);

        return response()->json([
            'success' => true,
            'count'   => array_sum($cart),
            'message' => 'محصول از سبد حذف شد',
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
        $request->validate(['code' => 'required|string|max:50']);

        [, $subtotal] = $this->buildItems();

        if ($subtotal === 0) {
            return response()->json(['success' => false, 'message' => 'سبد خرید خالی است'], 422);
        }

        $coupon = Coupon::where('code', trim($request->code))->first();

        if (!$coupon || !$coupon->isValidFor($subtotal)) {
            return response()->json([
                'success' => false,
                'message' => 'کد تخفیف نامعتبر یا منقضی شده است',
            ], 422);
        }

        session()->put('coupon', ['code' => $coupon->code]);

        $discount = $coupon->calculateDiscount($subtotal);

        return response()->json([
            'success'  => true,
            'coupon'   => [
                'code'  => $coupon->code,
                'type'  => $coupon->type,
                'value' => (float) $coupon->value,
            ],
            'discount' => $discount,
            'message'  => 'کد تخفیف اعمال شد (' . number_format($discount) . ' افغانی تخفیف)',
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
     * ساخت آرایه اقلام و محاسبه زیرجمع
     */
    private function buildItems(): array
    {
        $cart = session()->get('cart', []);
        $items = [];
        $subtotal = 0;

        if (empty($cart)) {
            return [$items, $subtotal];
        }

        $products = Product::whereIn('id', array_keys($cart))
            ->with('category')
            ->get()
            ->keyBy('id');

        foreach ($cart as $productId => $qty) {
            $product = $products[$productId] ?? null;
            if (!$product) continue;

            // محدود کردن به موجودی
            if ($qty > $product->stock) {
                $qty = max(1, $product->stock);
                $cart[$productId] = $qty;
                session()->put('cart', $cart);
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

        return [$items, $subtotal];
    }
}