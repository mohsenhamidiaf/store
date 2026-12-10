<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Product extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'category_id', 
        'name', 
        'slug', 
        'sku',
        'short_description', 
        'description',
        'price', 
        'sale_price', 
        'stock',
        'main_image', 
        'is_active', 
        'is_featured', 
        'views',
    ];

    protected $casts = [
        'name'          => 'array',
        'short_description' => 'array',
        'description'   => 'array',
        'price'         => 'decimal:0',
        'sale_price'    => 'decimal:0',
        'stock'         => 'integer',
        'is_active'     => 'boolean',
        'is_featured'   => 'boolean',
        'views'         => 'integer',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function images()
    {
        return $this->hasMany(ProductImage::class)->orderBy('sort_order');
    }

    public function reviews()
    {
        return $this->hasMany(Review::class);
    }

    public function approvedReviews()
    {
        return $this->hasMany(Review::class)->where('is_approved', true);
    }

    // قیمت نهایی (با تخفیف اگه بود)
    public function getFinalPriceAttribute(): int
    {
        return (int) ($this->sale_price ?? $this->price);
    }

    public function getHasDiscountAttribute(): bool
    {
        return $this->sale_price !== null && $this->sale_price < $this->price;
    }

    // درصد تخفیف
    public function getDiscountPercentAttribute(): int
    {
        if (!$this->has_discount || $this->price <= 0){
            return 0;    
        } 
        return (int) round((($this->price - $this->sale_price) / $this->price) * 100);
    }

    public function getIsInStockAttribute(): bool
    {
        return $this->stock > 0;
    }

    public function getRouteKeyName(): string
    {
        return 'slug'; // /products/my-product
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true)->where('is_active', true);
    }

    public function scopeInStock($query)
    {
        return $query->where('stock', '>', 0);
    }

    protected static function booted()
    {
        static::creating(function ($product) {
            if (empty($product->slug)) {
                $name = $product->name['fa'] ?? $product->name['en'] ?? 'product';
                $product->slug = Str::slug($name) . '-' . uniqid();
                $product->slug = Str::slug($product->name) . '-' . uniqid();
            }
        });
    }

    public function getAverageRatingAttribute(): float {
        return (float) $this->approvedReviews()->avg('rating') ?? 0;
    }

    public function getApprovedReviewsCountAttribute(): int {
        return $this->approvedReviews()->count();
    }
}