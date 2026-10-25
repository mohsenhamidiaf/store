@extends('layouts.admin')

@section('title', 'داشبورد مدیریت')
@section('page_title', 'داشبورد')

@push('styles')
    {{-- Chart.js --}}
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
    <link rel="stylesheet" href="{{ asset('css/admin/dashboard.css') }}">
@endpush

@section('content')

    {{-- ================= Quick Actions ================= --}}
    <div class="quick-actions-grid">
        <a href="#" class="quick-action-card">
            <div class="quick-action-icon" style="background:#e0e7ff; color:#4338ca;"><i class="fa-solid fa-plus"></i></div>
            <div class="quick-action-text">افزودن محصول جدید</div>
        </a>
        <a href="{{ route('admin.orders.index', ['status' => 'pending']) }}" class="quick-action-card">
            <div class="quick-action-icon" style="background:#dcfce7; color:#15803d;"><i class="fa-solid fa-cart-plus"></i></div>
            <div class="quick-action-text">سفارش‌های جدید</div>
        </a>
        <a href="{{ route('admin.coupons.create') }}" class="quick-action-card">
            <div class="quick-action-icon" style="background:#fef3c7; color:#b45309;"><i class="fa-solid fa-ticket"></i></div>
            <div class="quick-action-text">ساخت کد تخفیف</div>
        </a>
        <a href="{{ route('admin.users.index') }}" class="quick-action-card">
            <div class="quick-action-icon" style="background:#f3e8ff; color:#7e22ce;"><i class="fa-solid fa-users"></i></div>
            <div class="quick-action-text">مدیریت کاربران</div>
        </a>
    </div>

    {{-- ================= Stats Cards ================= --}}
    <div class="admin-stats-grid">
        <div class="admin-stat-card">
            <div class="admin-stat-icon green"><i class="fa-solid fa-money-bill-trend-up"></i></div>
            <div class="admin-stat-info">
                <div class="admin-stat-value">{{ number_format($stats['total_sales']) }} <span style="font-size:14px;font-weight:500">؋</span></div>
                <div class="admin-stat-label">فروش کل</div>
                @if($stats['sales_growth'] > 0)
                    <div class="admin-stat-trend trend-up"><i class="fa-solid fa-arrow-trend-up"></i> {{ $stats['sales_growth'] }}٪ رشد نسبت به ماه قبل</div>
                @elseif($stats['sales_growth'] < 0)
                    <div class="admin-stat-trend trend-down"><i class="fa-solid fa-arrow-trend-down"></i> {{ abs($stats['sales_growth']) }}٪ کاهش نسبت به ماه قبل</div>
                @else
                    <div class="admin-stat-trend"><i class="fa-solid fa-minus"></i> بدون تغییر</div>
                @endif
            </div>
        </div>

        <div class="admin-stat-card">
            <div class="admin-stat-icon blue"><i class="fa-solid fa-cart-shopping"></i></div>
            <div class="admin-stat-info">
                <div class="admin-stat-value">{{ number_format($stats['total_orders']) }}</div>
                <div class="admin-stat-label">کل سفارش‌ها</div>
                @if($stats['pending_orders'] > 0)
                    <div class="admin-stat-trend trend-down"><i class="fa-solid fa-clock"></i> {{ $stats['pending_orders'] }} سفارش در انتظار</div>
                @else
                    <div class="admin-stat-trend trend-up"><i class="fa-solid fa-check"></i> بدون سفارش معطل</div>
                @endif
            </div>
        </div>

        <div class="admin-stat-card">
            <div class="admin-stat-icon orange"><i class="fa-solid fa-box"></i></div>
            <div class="admin-stat-info">
                <div class="admin-stat-value">{{ number_format($stats['total_products']) }}</div>
                <div class="admin-stat-label">محصولات فعال</div>
                <div class="admin-stat-trend"><a href="#" style="color:var(--primary)">مدیریت محصولات ←</a></div>
            </div>
        </div>

        <div class="admin-stat-card">
            <div class="admin-stat-icon purple"><i class="fa-solid fa-users"></i></div>
            <div class="admin-stat-info">
                <div class="admin-stat-value">{{ number_format($stats['total_users']) }}</div>
                <div class="admin-stat-label">کاربران</div>
                <div class="admin-stat-trend"><a href="#" style="color:var(--primary)">مشاهده کاربران ←</a></div>
            </div>
        </div>
    </div>

    {{-- ================= Charts Row ================= --}}
    <div class="admin-grid-2" style="grid-template-columns: 2fr 1fr; margin-bottom: 24px;">
        
        {{-- Sales Chart --}}
        <div class="admin-widget">
            <div class="admin-widget-header">
                <h2 class="admin-widget-title"><i class="fa-solid fa-chart-line"></i> روند فروش (۷ روز اخیر)</h2>
            </div>
            <div class="chart-container">
                <canvas id="salesChart"></canvas>
            </div>
        </div>

        {{-- Orders Doughnut Chart --}}
        <div class="admin-widget">
            <div class="admin-widget-header">
                <h2 class="admin-widget-title"><i class="fa-solid fa-chart-pie"></i> وضعیت سفارش‌ها</h2>
            </div>
            <div class="chart-container">
                <canvas id="statusChart"></canvas>
            </div>
        </div>
    </div>

    {{-- ================= Tables Row ================= --}}
    <div class="admin-grid-2">
        
        {{-- Recent Orders --}}
        <div class="admin-widget">
            <div class="admin-widget-header">
                <h2 class="admin-widget-title"><i class="fa-solid fa-clock-rotate-left"></i> آخرین سفارش‌ها</h2>
                <a href="{{ route('admin.orders.index') }}" 
                    style="font-size:12px; font-weight:600; color:var(--primary);">مشاهده همه</a>
            </div>
            <div class="admin-table-wrap">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>شماره سفارش</th>
                            <th>مشتری</th>
                            <th>مبلغ</th>
                            <th>وضعیت</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recentOrders as $order)
                            <tr>
                                <td style="font-family: monospace; font-weight: 700;">{{ $order->order_number }}</td>
                                <td>
                                    <div style="font-weight: 600;">{{ $order->receiver_name }}</div>
                                    <div style="font-size: 11px; color: var(--gray-500);">{{ $order->created_at->diffForHumans() }}</div>
                                </td>
                                <td style="font-weight: 700;">{{ number_format($order->total) }} ؋</td>
                                <td>
                                    <span class="order-status {{ $order->status }}" style="font-size: 10px;">
                                        {{ $order->status_label }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" style="text-align: center; padding: 40px; color: var(--gray-400);">
                                    هنوز سفارشی ثبت نشده است.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Top Products --}}
        <div class="admin-widget">
            <div class="admin-widget-header">
                <h2 class="admin-widget-title"><i class="fa-solid fa-trophy" style="color: var(--warning);"></i> پرفروش‌ترین محصولات</h2>
            </div>
            <div>
                @forelse($topProducts as $index => $item)
                    <div class="top-product-item">
                        <div class="top-product-rank">{{ $index + 1 }}</div>
                        <div class="top-product-info">
                            <div class="top-product-name">{{ $item->product_name }}</div>
                            <div class="top-product-sold">{{ $item->total_sold }} عدد فروش</div>
                        </div>
                        <div class="top-product-revenue">{{ number_format($item->total_revenue) }} ؋</div>
                    </div>
                @empty
                    <div style="text-align: center; padding: 40px; color: var(--gray-400); font-size: 13px;">
                        هنوز فروشی ثبت نشده است.
                    </div>
                @endforelse
            </div>
        </div>

    </div>

    {{-- ================= Low Stock ================= --}}
    <div class="admin-widget" style="margin-top: 24px;">
        <div class="admin-widget-header">
            <h2 class="admin-widget-title"><i class="fa-solid fa-triangle-exclamation" style="color: var(--danger);"></i> هشدار موجودی کم</h2>
        </div>
        <div class="admin-table-wrap">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>محصول</th>
                        <th>موجودی فعلی</th>
                        <th>وضعیت</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($lowStockProducts as $product)
                        <tr>
                            <td style="font-weight: 600;">{{ $product->name }}</td>
                            <td><span class="stock-badge low">{{ $product->stock }} عدد</span></td>
                            <td><a href="#" style="color: var(--primary); font-size: 12px;">شارژ موجودی</a></td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" style="text-align: center; padding: 30px; color: var(--gray-400);">
                                موجودی همه محصولات کافی است.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // تنظیمات فونت و رنگ‌ها
        Chart.defaults.font.family = 'Vazirmatn, sans-serif';
        Chart.defaults.color = '#6b7280';

        // ۱. نمودار فروش
        const salesCtx = document.getElementById('salesChart').getContext('2d');
        const salesGradient = salesCtx.createLinearGradient(0, 0, 0, 300);
        salesGradient.addColorStop(0, 'rgba(79, 70, 229, 0.2)');
        salesGradient.addColorStop(1, 'rgba(79, 70, 229, 0)');

        new Chart(salesCtx, {
            type: 'line',
            data: {
                labels: @json($salesChart['labels']),
                datasets: [{
                    label: 'فروش (افغانی)',
                    data: @json($salesChart['sales']),
                    borderColor: '#4f46e5',
                    backgroundColor: salesGradient,
                    borderWidth: 3,
                    pointBackgroundColor: '#fff',
                    pointBorderColor: '#4f46e5',
                    pointBorderWidth: 2,
                    pointRadius: 4,
                    pointHoverRadius: 6,
                    fill: true,
                    tension: 0.4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        backgroundColor: '#1f2937',
                        padding: 12,
                        cornerRadius: 8,
                        titleFont: { size: 13, weight: 'bold' },
                        bodyFont: { size: 12 },
                        rtl: true,
                        callbacks: {
                            label: function(context) {
                                return 'فروش: ' + context.parsed.y.toLocaleString() + ' ؋';
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: { color: '#f3f4f6' },
                        ticks: {
                            callback: function(value) {
                                if (value >= 1000) return (value / 1000) + 'k';
                                return value;
                            }
                        }
                    },
                    x: {
                        grid: { display: false }
                    }
                }
            }
        });

        // ۲. نمودار وضعیت سفارش‌ها
        const statusCtx = document.getElementById('statusChart').getContext('2d');
        new Chart(statusCtx, {
            type: 'doughnut',
            data: {
                labels: ['در انتظار', 'در حال پردازش', 'ارسال شده', 'تحویل شده', 'لغو شده'],
                datasets: [{
                    data: @json(array_values($orderStatusChart)),
                    backgroundColor: [
                        '#f59e0b', // pending
                        '#6366f1', // processing
                        '#06b6d4', // shipped
                        '#10b981', // delivered
                        '#ef4444'  // cancelled
                    ],
                    borderWidth: 0,
                    hoverOffset: 6
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '70%',
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            padding: 16,
                            usePointStyle: true,
                            pointStyle: 'circle',
                            font: { size: 11 }
                        }
                    },
                    tooltip: {
                        backgroundColor: '#1f2937',
                        padding: 10,
                        cornerRadius: 8,
                        rtl: true,
                    }
                }
            }
        });
    });
</script>
@endpush