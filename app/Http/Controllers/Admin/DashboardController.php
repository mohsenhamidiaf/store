<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        // ۱. آمار کلی
        $stats = [
            'total_sales'    => Order::whereIn('status', ['paid', 'processing', 'shipped', 'delivered'])->sum('total'),
            'total_orders'   => Order::count(),
            'total_products' => Product::count(),
            'total_users'    => User::where('role', 'customer')->count(),
            'pending_orders' => Order::where('status', 'pending')->count(),
            
            // مقایسه با ماه قبل (برای درصد رشد)
            'sales_last_month' => Order::whereIn('status', ['paid', 'processing', 'shipped', 'delivered'])
                                        ->whereMonth('created_at', Carbon::now()->subMonth()->month)
                                        ->sum('total'),
        ];

        // محاسبه درصد رشد فروش
        $stats['sales_growth'] = 0;
        if ($stats['sales_last_month'] > 0) {
            $stats['sales_growth'] = round((($stats['total_sales'] - $stats['sales_last_month']) / $stats['sales_last_month']) * 100, 1);
        }

        // ۲. دیتای نمودار فروش (۷ روز اخیر)
        $salesChart = $this->getSalesChartData();

        // ۳. دیتای نمودار وضعیت سفارش‌ها
        $orderStatusChart = [
            'pending'    => Order::where('status', 'pending')->count(),
            'processing' => Order::where('status', 'processing')->count(),
            'shipped'    => Order::where('status', 'shipped')->count(),
            'delivered'  => Order::where('status', 'delivered')->count(),
            'cancelled'  => Order::where('status', 'cancelled')->count(),
        ];

        // ۴. پرفروش‌ترین محصولات
        $topProducts = OrderItem::select('product_id', 'product_name', DB::raw('SUM(quantity) as total_sold'), DB::raw('SUM(total) as total_revenue'))
            ->groupBy('product_id', 'product_name')
            ->orderByDesc('total_sold')
            ->take(5)
            ->get();

        // ۵. آخرین سفارش‌ها
        $recentOrders = Order::latest()->take(6)->get();

        // ۶. محصولات با موجودی کم
        $lowStockProducts = Product::where('stock', '<', 5)
            ->where('is_active', true)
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

    private function getSalesChartData()
    {
        $days = [];
        $sales = [];
        $orders = [];

        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::now()->subDays($i);
            $days[] = $date->format('m/d'); // مثلاً 10/24
            
            $dailyOrders = Order::whereDate('created_at', $date)
                                ->whereIn('status', ['paid', 'processing', 'shipped', 'delivered']);
            
            $sales[] = $dailyOrders->sum('total');
            $orders[] = $dailyOrders->count();
        }

        return [
            'labels' => $days,
            'sales'  => $sales,
            'orders' => $orders,
        ];
    }
}