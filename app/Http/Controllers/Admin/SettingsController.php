<?php
// app/Http/Controllers/Admin/SettingsController.php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;

class SettingsController extends Controller
{
    // عرض صفحة الإعدادات
    public function index()
    {
        $settings = Setting::all()->pluck('value', 'key')->toArray();
        
        // القيم الافتراضية
        $defaults = [
            'app_name' => 'سلفني',
            'app_description' => 'منصة المقايضة في غزة',
            'app_about' => '<p>سلفني هي منصة إلكترونية تهدف إلى تمكين أهالي غزة من تبادل السلع والخدمات بدون استخدام النقود، من خلال نظام المقايضة الذكي. نؤمن بأن التكافل الاجتماعي هو أقوى سلاح لمواجهة التحديات الاقتصادية.</p>',
            'app_footer_text' => 'منصة إنسانية لأهل غزة - معاً نتبادل ونتكافل',
            
            'facebook_url' => '#',
            'twitter_url' => '#',
            'instagram_url' => '#',
            'whatsapp_url' => '#',
            
            'contact_email' => 'admin@salefni.com',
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
        
        foreach ($defaults as $key => $default) {
            if (!isset($settings[$key])) {
                $settings[$key] = $default;
            }
        }
        
        return view('admin.settings.index', compact('settings'));
    }
    
    // تحديث الإعدادات العامة (يشمل الصور والنصوص)
    public function updateGeneral(Request $request)
    {
        try {
            // التحقق من صحة البيانات مع زيادة حجم الفافيكون
            $request->validate([
                'app_name' => 'required|string|max:100',
                'app_description' => 'required|string|max:255',
                'app_about' => 'nullable|string',
                'app_footer_text' => 'nullable|string|max:255',
                'contact_email' => 'required|email',
                'contact_phone' => 'required|string|max:20',
                'facebook_url' => 'nullable|url|max:255',
                'twitter_url' => 'nullable|url|max:255',
                'instagram_url' => 'nullable|url|max:255',
                'whatsapp_url' => 'nullable|url|max:255',
                'maintenance_mode' => 'boolean',
                // زيادة حجم الصور إلى 5 ميجابايت
                'app_logo' => 'nullable|image|mimes:jpg,jpeg,png,gif|max:5120',
                'app_favicon' => 'nullable|image|mimes:png,ico,jpg,jpeg|max:2048', // زيادة إلى 2 ميجابايت
                'hero_image' => 'nullable|image|mimes:jpg,jpeg,png,gif|max:5120',
            ]);
            
            // حفظ الشعار
            if ($request->hasFile('app_logo')) {
                $this->deleteOldFile('app_logo');
                $file = $request->file('app_logo');
                $filename = 'logo_' . time() . '.' . $file->getClientOriginalExtension();
                $path = $file->storeAs('settings', $filename, 'public');
                $this->updateSetting('app_logo', $path);
                Log::info('تم حفظ الشعار: ' . $path);
            }
            
            // حفظ الفافيكون
            if ($request->hasFile('app_favicon')) {
                $this->deleteOldFile('app_favicon');
                $file = $request->file('app_favicon');
                $filename = 'favicon_' . time() . '.' . $file->getClientOriginalExtension();
                $path = $file->storeAs('settings', $filename, 'public');
                $this->updateSetting('app_favicon', $path);
                Log::info('تم حفظ الفافيكون: ' . $path);
            }
            
            // حفظ صورة الهيرو
            if ($request->hasFile('hero_image')) {
                $this->deleteOldFile('hero_image');
                $file = $request->file('hero_image');
                $filename = 'hero_' . time() . '.' . $file->getClientOriginalExtension();
                $path = $file->storeAs('settings', $filename, 'public');
                $this->updateSetting('hero_image', $path);
                Log::info('تم حفظ صورة الهيرو: ' . $path);
            }
            
            // حفظ النصوص
            $this->updateSetting('app_name', $request->app_name);
            $this->updateSetting('app_description', $request->app_description);
            $this->updateSetting('app_about', $request->app_about);
            $this->updateSetting('app_footer_text', $request->app_footer_text);
            $this->updateSetting('contact_email', $request->contact_email);
            $this->updateSetting('contact_phone', $request->contact_phone);
            $this->updateSetting('facebook_url', $request->facebook_url ?? '#');
            $this->updateSetting('twitter_url', $request->twitter_url ?? '#');
            $this->updateSetting('instagram_url', $request->instagram_url ?? '#');
            $this->updateSetting('whatsapp_url', $request->whatsapp_url ?? '#');
            $this->updateSetting('maintenance_mode', $request->maintenance_mode ? true : false);
            
            return redirect()->route('admin.settings.index')
                ->with('success', 'تم تحديث الإعدادات العامة بنجاح');
                
        } catch (\Illuminate\Validation\ValidationException $e) {
            return back()->withErrors($e->errors())->withInput();
        } catch (\Exception $e) {
            Log::error('خطأ في حفظ الإعدادات: ' . $e->getMessage());
            return back()->with('error', 'حدث خطأ: ' . $e->getMessage());
        }
    }
    
    // تحديث إعدادات النقاط
    public function updatePoints(Request $request)
    {
        $request->validate([
            'welcome_points' => 'required|integer|min:0|max:10000',
            'points_to_currency_rate' => 'required|integer|min:1',
            'verification_points_bonus' => 'required|integer|min:0|max:10000',
        ]);
        
        $this->updateSetting('welcome_points', (int) $request->welcome_points);
        $this->updateSetting('points_to_currency_rate', (int) $request->points_to_currency_rate);
        $this->updateSetting('verification_points_bonus', (int) $request->verification_points_bonus);
        
        return redirect()->route('admin.settings.index')
            ->with('success', 'تم تحديث إعدادات النقاط بنجاح');
    }
    
    // تحديث إعدادات العروض والسلع
    public function updateOffers(Request $request)
    {
        $request->validate([
            'offer_expiry_days' => 'required|integer|min:1|max:365',
            'max_offer_items' => 'required|integer|min:1|max:50',
            'max_item_images' => 'required|integer|min:1|max:10',
            'max_image_size_mb' => 'required|integer|min:1|max:10',
            'require_verification' => 'boolean',
        ]);
        
        $this->updateSetting('offer_expiry_days', (int) $request->offer_expiry_days);
        $this->updateSetting('max_offer_items', (int) $request->max_offer_items);
        $this->updateSetting('max_item_images', (int) $request->max_item_images);
        $this->updateSetting('max_image_size_mb', (int) $request->max_image_size_mb);
        $this->updateSetting('require_verification', $request->require_verification ? true : false);
        
        return redirect()->route('admin.settings.index')
            ->with('success', 'تم تحديث إعدادات العروض والسلع بنجاح');
    }
    
    // إعادة ضبط الإعدادات إلى الافتراضية
    public function reset()
    {
        // حذف الملفات القديمة
        $this->deleteOldFile('app_logo');
        $this->deleteOldFile('app_favicon');
        $this->deleteOldFile('hero_image');
        
        $defaults = [
            'app_name' => 'سلفني',
            'app_description' => 'منصة المقايضة في غزة',
            'app_about' => '<p>سلفني هي منصة إلكترونية تهدف إلى تمكين أهالي غزة من تبادل السلع والخدمات بدون استخدام النقود، من خلال نظام المقايضة الذكي. نؤمن بأن التكافل الاجتماعي هو أقوى سلاح لمواجهة التحديات الاقتصادية.</p>',
            'app_footer_text' => 'منصة إنسانية لأهل غزة - معاً نتبادل ونتكافل',
            'facebook_url' => '#',
            'twitter_url' => '#',
            'instagram_url' => '#',
            'whatsapp_url' => '#',
            'contact_email' => 'admin@salefni.com',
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
        
        foreach ($defaults as $key => $value) {
            $this->updateSetting($key, $value);
        }
        
        return redirect()->route('admin.settings.index')
            ->with('success', 'تم إعادة ضبط جميع الإعدادات إلى القيم الافتراضية');
    }
    
    // حذف الملف القديم
    private function deleteOldFile($key)
    {
        $oldSetting = Setting::where('key', $key)->first();
        if ($oldSetting && $oldSetting->value && Storage::disk('public')->exists($oldSetting->value)) {
            Storage::disk('public')->delete($oldSetting->value);
            Log::info('تم حذف الملف القديم: ' . $oldSetting->value);
        }
    }
    
    // دالة مساعدة لتحديث الإعدادات
    private function updateSetting($key, $value)
    {
        Setting::updateOrCreate(
            ['key' => $key],
            [
                'value' => $value,
                'type' => $this->getValueType($value)
            ]
        );
    }
    
    // تحديد نوع القيمة
    private function getValueType($value)
    {
        if (is_bool($value)) return 'boolean';
        if (is_int($value)) return 'integer';
        if (is_array($value)) return 'json';
        return 'string';
    }
}