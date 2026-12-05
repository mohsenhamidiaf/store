<?php

namespace App\Console\Commands;

use App\Models\Order;
use App\Models\Product;
use App\Models\Coupon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class ExpireHesabPayOrders extends Command
{
    protected $signature = 'hesabpay:expire-orders';

    protected $description = 'Expire unpaid HesabPay orders and restore reserved stock';

    public function handle(): int
    {
        Order::where('status', 'pending')
            ->where('payment_gateway', 'hesabpay')
            ->whereNotNull('payment_expires_at')
            ->where('payment_expires_at', '<=', now())
            ->select('id')
            ->chunkById(100, function ($orders) {
                foreach ($orders as $orderItem) {
                    DB::transaction(function () use ($orderItem) {
                        $order = Order::whereKey($orderItem->id)
                            ->lockForUpdate()
                            ->first();

                        if (
                            !$order ||
                            $order->status !== 'pending' ||
                            !$order->payment_expires_at ||
                            $order->payment_expires_at->isFuture()
                        ) {
                            return;
                        }

                        $order->load('items');

                        foreach ($order->items as $item) {
                            if ($item->product_id) {
                                Product::withTrashed()
                                    ->whereKey($item->product_id)
                                    ->increment('stock', $item->quantity);
                            }
                        }

                        if ($order->coupon_id) {
                            Coupon::whereKey($order->coupon_id)
                                ->where('used_count', '>', 0)
                                ->decrement('used_count');
                        }

                        $order->paymentAttempts()
                            ->where('status', 'pending')
                            ->update(['status' => 'expired']);

                        $order->update([
                            'status' => 'cancelled',
                        ]);
                    });
                }
            });

        $this->info('Expired HesabPay orders processed.');

        return self::SUCCESS;
    }
}