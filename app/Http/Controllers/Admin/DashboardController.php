<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    private const SALES_STATUSES = [
        'paid',
        'processing',
        'shipped',
        'delivered',
    ];

    public function index()
    {
        $now = Carbon::now();

        $currentMonthStart = $now->copy()->startOfMonth();
        $nextMonthStart = $now->copy()->addMonth()->startOfMonth();

        $lastMonthStart = $now->copy()->subMonth()->startOfMonth();
        $currentMonthStartForPrevious = $now->copy()->startOfMonth();

        // آمار کلی
        $stats = [
            'total_sales' => Order::whereIn('status', self::SALES_STATUSES)
                ->sum('total'),

            'total_orders' => Order::count(),

            'total_products' => Product::where('is_active', true)
                ->count(),

            'total_users' => User::where('role', 'customer')
                ->count(),

            'pending_orders' => Order::where('status', 'pending')
                ->count(),

            'sales_this_month' => Order::whereIn('status', self::SALES_STATUSES)
                ->where('created_at', '>=', $currentMonthStart)
                ->where('created_at', '<', $nextMonthStart)
                ->sum('total'),

            'sales_last_month' => Order::whereIn('status', self::SALES_STATUSES)
                ->where('created_at', '>=', $lastMonthStart)
                ->where('created_at', '<', $currentMonthStartForPrevious)
                ->sum('total'),
        ];

        // محاسبه درصد رشد فروش ماه جاری نسبت به ماه قبل
        $stats['sales_growth'] = 0;

        if ($stats['sales_last_month'] > 0) {
            $stats['sales_growth'] = round(
                (
                    ($stats['sales_this_month'] - $stats['sales_last_month'])
                    / $stats['sales_last_month']
                ) * 100,
                1
            );
        }

        // نمودار فروش هفت روز اخیر
        $salesChart = $this->getSalesChartData();

        // نمودار وضعیت سفارش‌ها
        // ترتیب این مقادیر با ترتیب برچسب‌های نمودار هماهنگ است.
        $orderStatusChart = [
            'pending' => Order::where('status', 'pending')->count(),
            'processing' => Order::where('status', 'processing')->count(),
            'shipped' => Order::where('status', 'shipped')->count(),
            'delivered' => Order::where('status', 'delivered')->count(),
            'cancelled' => Order::where('status', 'cancelled')->count(),
        ];

        // پرفروش‌ترین محصولات فقط از سفارش‌های معتبر
        $topProducts = OrderItem::select(
                'product_id',
                'product_name',
                DB::raw('SUM(quantity) as total_sold'),
                DB::raw('SUM(total) as total_revenue')
            )
            ->whereHas('order', function ($query) {
                $query->whereIn('status', self::SALES_STATUSES);
            })
            ->groupBy('product_id', 'product_name')
            ->orderByDesc('total_sold')
            ->take(5)
            ->get();

        // آخرین سفارش‌ها
        $recentOrders = Order::latest()
            ->take(6)
            ->get();

        // محصولات فعال با موجودی کمتر از ۵
        $lowStockProducts = Product::where('is_active', true)
            ->where('stock', '<', 5)
            ->orderBy('stock')
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'stats',
            'salesChart',
            'orderStatusChart',
            'topProducts',
            'recentOrders',
            'lowStockProducts'
        ));
    }

    private function getSalesChartData(): array
    {
        $days = [];
        $sales = [];
        $orders = [];

        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::today()->subDays($i);

            $dailyOrders = Order::whereDate('created_at', $date)
                ->whereIn('status', self::SALES_STATUSES);

            $days[] = $date->format('m/d');
            $sales[] = (float) (clone $dailyOrders)->sum('total');
            $orders[] = (clone $dailyOrders)->count();
        }

        return [
            'labels' => $days,
            'sales' => $sales,
            'orders' => $orders,
        ];
    }
}
