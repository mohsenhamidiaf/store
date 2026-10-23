<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Category extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'parent_id', 'name', 'slug', 'description', 'image', 'is_active', 'sort_order', 
    ];

    protected $casts = [
        'is_active'     => 'boolean',
        'sort_order'    => 'integer',
    ];

    public function parent(){
        return $this->belongsTo(Category::class, 'parent_id');
    }
    public function children(){
        return $this->hasMany(Category::class, 'parent_id');
    }
    public function products(){
        return $this->hasMany(Product::class);
    }
    public function scopeRoot($query){
        return $query->whereNull('parent_id');
    }
    public function scopeActive($query){
        return $query->where('is_active', true);
    }
    protected static function booted(){
        static::creating(function ($category) {
            if(empty($category->slug)) {
                $category->slug = Str::slug($category->name) . '-' . uniqid();
            }
        });
    }
}
