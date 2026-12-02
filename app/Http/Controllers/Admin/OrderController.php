<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class OrderController extends Controller
{
    private const STATUSES = [
        'pending',
        'paid',
        'processing',
        'shipped',
        'delivered',
        'cancelled',
        'refunded',
    ];

    private const TRANSITIONS = [
        'pending' => ['paid', 'cancelled'],
        'paid' => ['processing', 'cancelled', 'refunded'],
        'processing' => ['shipped', 'cancelled', 'refunded'],
        'shipped' => ['delivered', 'refunded'],
        'delivered' => ['refunded'],
        'cancelled' => [],
        'refunded' => [],
    ];

    public function index(Request $request)
    {
        $filters = $request->validate([
            'q' => 'nullable|string|max:100',
            'status' => ['nullable', Rule::in(self::STATUSES)],
            'payment_review'    => ['nullable', Rule::in(['1'])],
        ]);

        $query = Order::with('user')->latest();

        $search = trim($filters['q'] ?? '');

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('order_number', 'like', "%{$search}%")
                    ->orWhere('receiver_name', 'like', "%{$search}%")
                    ->orWhere('receiver_phone', 'like', "%{$search}%");
            });
        }

        if (!empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        if (($filters['payment_review'] ?? null) === '1') {
            $query->where('status', 'pending')
                ->where('payment_gateway', 'hesabpay')
                ->whereNotNull('payment_expires_at')
                ->where('payment_expires_at', '<=', now());
        } 

        $orders = $query->paginate(15)->withQueryString();

        $stats = [
            'pending' => Order::where('status', 'pending')->count(),
            'processing' => Order::where('status', 'processing')->count(),
            'shipped' => Order::where('status', 'shipped')->count(),
            'delivered' => Order::where('status', 'delivered')->count(),
        ];

        $needsReviewCount = Order::where('status', 'pending')
            ->where('payment_gateway', 'hesabpay')
            ->whereNotNull('payment_expires_at')
            ->where('payment_expires_at', '<=', now())
            ->count();

        return view('admin.orders.index', 
            compact(
                'orders', 
                'stats',
                'needsReviewCount',
                ));
    }

    public function show(Order $order)
    {
        $order->load(['items.product', 'user', 'coupon']);

        return view('admin.orders.show', compact('order'));
    }

    public function updateStatus(Request $request, Order $order)
    {
        $validated = $request->validate([
            'status' => ['required', Rule::in(self::STATUSES)],
        ]);

        DB::transaction(function () use ($order, $validated) {
            $lockedOrder = Order::whereKey($order->id)
                ->lockForUpdate()
                ->firstOrFail();

            $newStatus = $validated['status'];
            $oldStatus = $lockedOrder->status;

            if ($newStatus === $oldStatus) {
                return;
            }

            $allowedTransitions = self::TRANSITIONS[$oldStatus] ?? [];

            if (!in_array($newStatus, $allowedTransitions, true)) {
                throw ValidationException::withMessages([
                    'status' => 'تغییر وضعیت سفارش به این حالت مجاز نیست.',
                ]);
            }

            // هنگام لغو سفارش، موجودی محصولات به انبار برمی‌گردد.
            if ($newStatus === 'cancelled') {
                $items = $lockedOrder->items()->get();

                foreach ($items as $item) {
                    if (!$item->product_id) {
                        continue;
                    }

                    $product = Product::withTrashed()
                        ->whereKey($item->product_id)
                        ->lockForUpdate()
                        ->first();

                    if ($product) {
                        $product->increment('stock', $item->quantity);
                    }
                }
                if($lockedOrder->coupon_id) {
                    DB::table('coupons')
                        ->where('id', $lockedOrder->coupon_id)
                        ->where('used_count', '>', 0)
                        ->decrement('used_count');
                }
            }

            $lockedOrder->status = $newStatus;

            if ($newStatus === 'paid' && !$lockedOrder->paid_at) {
                $lockedOrder->paid_at = now();
            }

            $lockedOrder->save();
        });

        return back()->with(
            'success',
            'وضعیت سفارش با موفقیت به‌روزرسانی شد.'
        );
    }
}
