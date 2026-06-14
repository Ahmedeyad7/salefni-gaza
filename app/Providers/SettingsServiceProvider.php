<?php
// app/Providers/SettingsServiceProvider.php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Models\Setting;
use Illuminate\Support\Facades\View;

class SettingsServiceProvider extends ServiceProvider
{
    public function boot()
    {
        // مشاركة الإعدادات مع جميع الـ Views
        View::composer('*', function ($view) {
            $settings = Setting::all()->pluck('value', 'key')->toArray();
            $view->with('siteSettings', $settings);
        });
    }

    public function register()
    {
        //
    }
}