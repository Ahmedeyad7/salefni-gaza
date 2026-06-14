<?php

use App\Models\Setting;
use Illuminate\Support\Facades\Cache;

if (!function_exists('setting')) {

    function setting($key, $default = null)
    {
        $cacheKey = 'setting_' . $key;

        // من الكاش
        if (Cache::has($cacheKey)) {
            return Cache::get($cacheKey);
        }

        // من قاعدة البيانات
        try {
            $setting = Setting::where('key', $key)->first();

            if ($setting) {
                Cache::put($cacheKey, $setting->value, now()->addHour());

                return $setting->value;
            }
        } catch (\Exception $e) {
            // تجاهل الخطأ
        }

        // من config/app.php
        $configValue = config('app.settings.' . $key);

        if ($configValue !== null) {
            Cache::put($cacheKey, $configValue, now()->addHour());

            return $configValue;
        }

        // القيم الافتراضية
        $defaults = [
            'app_name' => 'سلفني',
            'app_description' => 'منصة المقايضة الإنسانية لأهل غزة',
            'app_about' => '<p>سلفني هي منصة إلكترونية تهدف إلى تمكين أهالي غزة من تبادل السلع والخدمات بدون استخدام النقود.</p>',
            'app_footer_text' => 'منصة إنسانية لأهل غزة - معاً نتبادل ونتكافل',

            'facebook_url' => '#',
            'twitter_url' => '#',
            'instagram_url' => '#',
            'whatsapp_url' => '#',

            'contact_email' => 'info@salefni.com',
            'contact_phone' => '0599000000',

            'welcome_points' => 50,
            'points_to_currency_rate' => 100,
            'verification_points_bonus' => 100,

            'offer_expiry_days' => 7,
            'max_offer_items' => 10,
            'max_item_images' => 5,
            'max_image_size_mb' => 2,

            'require_verification' => true,
            'maintenance_mode' => false,

            'app_logo' => null,
            'app_favicon' => null,
            'hero_image' => null,
        ];

        return $defaults[$key] ?? $default;
    }
}