<?php

namespace Database\Seeders;

use App\Models\Address;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Category;
use App\Models\Coupon;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\Review;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;

class DatabaseSeeder extends Seeder
{
    // ===================================================
    // ۱. کاربران — اینجا اضافه/ویرایش کن
    // ===================================================
    protected array $users = [
        ['name' => 'مدیر سایت', 'email' => 'admin@shop.com', 'password' => 'password', 'role' => 'admin', 'phone' => '0700000000'],
        ['name' => 'احمد رضایی', 'email' => 'ahmad@example.com', 'password' => 'password', 'role' => 'customer', 'phone' => '0700111111'],
        // 👇 کاربر جدید اینجا
    ];

    // ===================================================
    // ۲. دسته‌بندی‌ها — اینجا اضافه/ویرایش کن
    // children = زیردسته‌ها
    // ===================================================
    protected array $categories = [
        ['name' => 'موبایل و تبلت', 'children' => ['گوشی موبایل', 'تبلت', 'لوازم جانبی موبایل']],
        ['name' => 'لپ‌تاپ و کامپیوتر', 'children' => ['لپ‌تاپ', 'کامپیوتر رومیزی', 'مانیتور']],
        ['name' => 'صوتی و تصویری', 'children' => ['هدفون', 'اسپیکر', 'تلویزیون']],
        ['name' => 'لوازم خانگی', 'children' => []],
        // 👇 دسته جدید اینجا
    ];

    // ===================================================
    // ۳. محصولات — اینجا اضافه/ویرایش کن
    // category = نام دسته (باید بالا وجود داشته باشه)
    // ===================================================
    protected array $products = [
        [
            'name' => 'آیفون ۱۵ پرو مکس',
            'category' => 'گوشی موبایل',
            'sku' => 'IPH15PM',
            'short_description' => 'پرچمدار اپل با دوربین ۴۸ مگاپیکسل',
            'description' => 'آیفون ۱۵ پرو مکس با تراشه A17 Pro و صفحه‌نمایش ۶.۷ اینچی.',
            'price' => 95000,
            'sale_price' => 89900,
            'stock' => 15,
            'is_featured' => true,
        ],
        [
            'name' => 'سامسونگ گلکسی S24 اولترا',
            'category' => 'گوشی موبایل',
            'sku' => 'SAMS24U',
            'short_description' => 'پرچمدار سامسونگ با قلم S Pen',
            'price' => 88000,
            'stock' => 8,
            'is_featured' => true,
        ],
        ['name' => 'شیائومی ۱۴', 'category' => 'گوشی موبایل', 'price' => 45000, 'stock' => 20],
        ['name' => 'مک‌بوک ایر M3', 'category' => 'لپ‌تاپ', 'price' => 120000, 'stock' => 5, 'is_featured' => true],
        ['name' => 'هدفون سونی WH-1000XM5', 'category' => 'هدفون', 'price' => 25000, 'sale_price' => 22000, 'stock' => 30],
        ['name' => 'مانیتور ال‌جی ۲۷ اینچ', 'category' => 'مانیتور', 'price' => 18000, 'stock' => 12],
        ['name' => 'یخچال سامسونگ', 'category' => 'لوازم خانگی', 'price' => 65000, 'stock' => 3],
        // 👇 محصول جدید اینجا
    ];

    // ===================================================
    // ۴. کدهای تخفیف — اینجا اضافه/ویرایش کن
    // type: 'percent' یا 'fixed'
    // ===================================================
    protected array $coupons = [
        ['code' => 'WELCOME10', 'type' => 'percent', 'value' => 10, 'min_order_amount' => 5000, 'max_uses' => 100],
        ['code' => 'SAVE5000', 'type' => 'fixed', 'value' => 5000, 'min_order_amount' => 30000],
        // 👇 کوپن جدید اینجا
    ];

    // ===================================================
    // اجرا — به این بخش دست نزن
    // ===================================================
    public function run(): void
    {
        $this->command->info('🧹 پاک کردن دیتابیس...');
        $this->cleanDatabase();

        $this->command->info('👤 ایجاد کاربران...');
        $this->seedUsers();

        $this->command->info('📁 ایجاد دسته‌بندی‌ها...');
        $this->seedCategories();

        $this->command->info('📦 ایجاد محصولات...');
        $this->seedProducts();

        $this->command->info('🎟️ ایجاد کدهای تخفیف...');
        $this->seedCoupons();

        $this->command->newLine();
        $this->command->info('✅ همه چیز آماده شد!');
        $this->command->table(
            ['جدول', 'تعداد'],
            [
                ['کاربران', User::count()],
                ['دسته‌بندی‌ها', Category::count()],
                ['محصولات', Product::count()],
                ['کدهای تخفیف', Coupon::count()],
            ]
        );
    }

    // ===================================================
    // متدها — معمولاً نیازی به تغییر نیست
    // ===================================================
    protected function cleanDatabase(): void
    {
        Schema::disableForeignKeyConstraints();

        OrderItem::truncate();
        Order::truncate();
        CartItem::truncate();
        Cart::truncate();
        Review::truncate();
        Address::truncate();
        Coupon::truncate();
        ProductImage::truncate();
        Product::truncate();
        Category::truncate();
        User::truncate();

        Schema::enableForeignKeyConstraints();
    }

    protected function seedUsers(): void
    {
        foreach ($this->users as $user) {
            User::create([
                'name' => $user['name'],
                'email' => $user['email'],
                'password' => Hash::make($user['password']),
                'role' => $user['role'],
                'phone' => $user['phone'] ?? null,
                'is_active' => true,
            ]);
        }
    }

    protected function seedCategories(): void
    {
        foreach ($this->categories as $i => $cat) {
            $parent = Category::create([
                'name' => $cat['name'],
                'is_active' => true,
                'sort_order' => $i,
            ]);

            foreach ($cat['children'] ?? [] as $j => $childName) {
                Category::create([
                    'name' => $childName,
                    'parent_id' => $parent->id,
                    'is_active' => true,
                    'sort_order' => $j,
                ]);
            }
        }
    }

    protected function seedProducts(): void
    {
        $categoryMap = Category::pluck('id', 'name')->toArray();

        foreach ($this->products as $data) {
            $categoryId = isset($data['category'])
                ? ($categoryMap[$data['category']] ?? null)
                : null;

            $product = Product::create([
                'category_id' => $categoryId,
                'name' => $data['name'],
                'sku' => $data['sku'] ?? 'SKU-' . strtoupper(uniqid()),
                'short_description' => $data['short_description'] ?? null,
                'description' => $data['description'] ?? null,
                'price' => $data['price'],
                'sale_price' => $data['sale_price'] ?? null,
                'stock' => $data['stock'] ?? 0,
                'main_image' => $data['main_image'] ?? null,
                'is_active' => $data['is_active'] ?? true,
                'is_featured' => $data['is_featured'] ?? false,
            ]);

            foreach ($data['images'] ?? [] as $k => $path) {
                ProductImage::create([
                    'product_id' => $product->id,
                    'path' => $path,
                    'alt' => $product->name,
                    'sort_order' => $k,
                ]);
            }
        }
    }

    protected function seedCoupons(): void
    {
        foreach ($this->coupons as $data) {
            Coupon::create([
                'code' => $data['code'],
                'type' => $data['type'],
                'value' => $data['value'],
                'min_order_amount' => $data['min_order_amount'] ?? null,
                'max_uses' => $data['max_uses'] ?? null,
                'starts_at' => $data['starts_at'] ?? now(),
                'expires_at' => $data['expires_at'] ?? now()->addMonths(3),
                'is_active' => true,
            ]);
        }
    }
}