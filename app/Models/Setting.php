<?php

namespace App\Models;

use Illuminate\Support\Facades\Cache;
use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    protected $fillable = ['key', 'value'];

    public static function get($key, $default = null) {
        $setting = self::where('key', $key)->first();
        return $setting ? $setting->value : $default;
    }

    public static function set($key, $value) {
        $setting = self::updateOrCreate(
            ['key'      => $key],
            ['value'    => $value]
        );
        Cache::forget('site_settings');
        return $setting;
    }
}
