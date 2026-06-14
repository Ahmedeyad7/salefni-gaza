{{-- resources/views/admin/settings/index.blade.php --}}
@extends('admin.layouts.app')

@section('title', 'الإعدادات')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="bg-white rounded-xl shadow-md p-6">
        <div class="flex justify-between items-center">
            <div>
                <h2 class="text-xl font-bold">⚙️ إعدادات النظام</h2>
                <p class="text-gray-500 text-sm mt-1">إدارة إعدادات وتكوينات المنصة</p>
            </div>
            <form action="{{ route('admin.settings.reset') }}" method="POST" class="inline">
                @csrf
                <button type="submit" class="bg-red-600 text-white px-4 py-2 rounded-lg hover:bg-red-700"
                        onclick="return confirm('⚠️ هل أنت متأكد من إعادة ضبط جميع الإعدادات إلى القيم الافتراضية؟')">
                    🔄 إعادة ضبط الكل
                </button>
            </form>
        </div>
    </div>
    
    <!-- General Settings -->
    <div class="bg-white rounded-xl shadow-md overflow-hidden">
        <div class="px-6 py-4 border-b bg-gray-50">
            <h3 class="font-bold text-lg">🌐 الإعدادات العامة</h3>
        </div>
        <div class="p-6">
            <form action="{{ route('admin.settings.update-general') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    
                    <!-- الشعار -->
                    <div>
                        <label class="block text-sm font-medium mb-1">شعار الموقع</label>
                        <input type="file" name="app_logo" accept="image/*" class="w-full px-4 py-2 border rounded-lg">
                        @if(isset($settings['app_logo']) && $settings['app_logo'])
                            <div class="mt-2">
                                <img src="{{ Storage::url($settings['app_logo']) }}" class="h-16 w-auto">
                                <p class="text-xs text-gray-500 mt-1">الصورة الحالية</p>
                            </div>
                        @endif
                    </div>
                    
                    <!-- الفافيكون -->
                    <div>
                        <label class="block text-sm font-medium mb-1">أيقونة الموقع (Favicon)</label>
                        <input type="file" name="app_favicon" accept="image/png,image/x-icon" class="w-full px-4 py-2 border rounded-lg">
                        @if(isset($settings['app_favicon']) && $settings['app_favicon'])
                            <div class="mt-2">
                                <img src="{{ Storage::url($settings['app_favicon']) }}" class="h-8 w-auto">
                                <p class="text-xs text-gray-500 mt-1">الصورة الحالية</p>
                            </div>
                        @endif
                    </div>
                    
                    <!-- صورة الهيرو -->
                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium mb-1">صورة الهيرو (الرئيسية)</label>
                        <input type="file" name="hero_image" accept="image/*" class="w-full px-4 py-2 border rounded-lg">
                        @if(isset($settings['hero_image']) && $settings['hero_image'])
                            <div class="mt-2">
                                <img src="{{ Storage::url($settings['hero_image']) }}" class="h-32 w-auto object-cover rounded-lg">
                                <p class="text-xs text-gray-500 mt-1">الصورة الحالية</p>
                            </div>
                        @endif
                    </div>
                    
                    <!-- اسم التطبيق -->
                    <div>
                        <label class="block text-sm font-medium mb-1">اسم التطبيق</label>
                        <input type="text" name="app_name" value="{{ old('app_name', $settings['app_name']) }}" 
                               class="w-full px-4 py-2 border rounded-lg">
                    </div>
                    
                    <!-- الوصف -->
                    <div>
                        <label class="block text-sm font-medium mb-1">الوصف القصير</label>
                        <input type="text" name="app_description" value="{{ old('app_description', $settings['app_description']) }}" 
                               class="w-full px-4 py-2 border rounded-lg">
                    </div>
                    
                    <!-- نص الفوتر -->
                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium mb-1">نص التذييل (Footer)</label>
                        <input type="text" name="app_footer_text" value="{{ old('app_footer_text', $settings['app_footer_text']) }}" 
                               class="w-full px-4 py-2 border rounded-lg">
                    </div>
                    
                    <!-- نص عن المنصة (CKEditor) -->
                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium mb-1">عن المنصة (نص طويل)</label>
                        <textarea name="app_about" id="about-editor" rows="10">{{ old('app_about', $settings['app_about']) }}</textarea>
                    </div>
                    
                    <!-- بريد التواصل -->
                    <div>
                        <label class="block text-sm font-medium mb-1">بريد التواصل</label>
                        <input type="email" name="contact_email" value="{{ old('contact_email', $settings['contact_email']) }}" 
                               class="w-full px-4 py-2 border rounded-lg">
                    </div>
                    
                    <!-- رقم التواصل -->
                    <div>
                        <label class="block text-sm font-medium mb-1">رقم التواصل</label>
                        <input type="text" name="contact_phone" value="{{ old('contact_phone', $settings['contact_phone']) }}" 
                               class="w-full px-4 py-2 border rounded-lg">
                    </div>
                    
                    <!-- روابط التواصل الاجتماعي -->
                    <div class="md:col-span-2">
                        <h4 class="font-semibold text-gray-700 mb-3">روابط التواصل الاجتماعي</h4>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium mb-1">فيسبوك</label>
                                <input type="url" name="facebook_url" value="{{ old('facebook_url', $settings['facebook_url']) }}" 
                                       class="w-full px-4 py-2 border rounded-lg" placeholder="https://facebook.com/...">
                            </div>
                            <div>
                                <label class="block text-sm font-medium mb-1">تويتر</label>
                                <input type="url" name="twitter_url" value="{{ old('twitter_url', $settings['twitter_url']) }}" 
                                       class="w-full px-4 py-2 border rounded-lg" placeholder="https://twitter.com/...">
                            </div>
                            <div>
                                <label class="block text-sm font-medium mb-1">إنستغرام</label>
                                <input type="url" name="instagram_url" value="{{ old('instagram_url', $settings['instagram_url']) }}" 
                                       class="w-full px-4 py-2 border rounded-lg" placeholder="https://instagram.com/...">
                            </div>
                            <div>
                                <label class="block text-sm font-medium mb-1">واتساب</label>
                                <input type="url" name="whatsapp_url" value="{{ old('whatsapp_url', $settings['whatsapp_url']) }}" 
                                       class="w-full px-4 py-2 border rounded-lg" placeholder="https://wa.me/...">
                            </div>
                        </div>
                    </div>
                    
                    <!-- وضع الصيانة -->
                    <div class="md:col-span-2">
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input type="checkbox" name="maintenance_mode" value="1" 
                                   {{ $settings['maintenance_mode'] ? 'checked' : '' }} class="w-4 h-4">
                            <span>وضع الصيانة (سيتم إيقاف الموقع للمستخدمين العاديين)</span>
                        </label>
                    </div>
                </div>
                <div class="mt-6 pt-4 border-t flex justify-end">
                    <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700">
                        💾 حفظ الإعدادات العامة
                    </button>
                </div>
            </form>
        </div>
    </div>
    
    <!-- Points Settings -->
    <div class="bg-white rounded-xl shadow-md overflow-hidden">
        <div class="px-6 py-4 border-b bg-gray-50">
            <h3 class="font-bold text-lg">💰 إعدادات النقاط</h3>
        </div>
        <div class="p-6">
            <form action="{{ route('admin.settings.update-points') }}" method="POST">
                @csrf
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div>
                        <label class="block text-sm font-medium mb-1">نقاط الترحيب</label>
                        <input type="number" name="welcome_points" value="{{ old('welcome_points', $settings['welcome_points']) }}" 
                               class="w-full px-4 py-2 border rounded-lg">
                        <p class="text-xs text-gray-500 mt-1">نقاط يتحصل عليها المستخدم الجديد</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium mb-1">سعر النقطة (نقطة = دولار)</label>
                        <input type="number" name="points_to_currency_rate" value="{{ old('points_to_currency_rate', $settings['points_to_currency_rate']) }}" 
                               class="w-full px-4 py-2 border rounded-lg">
                        <p class="text-xs text-gray-500 mt-1">مثال: 100 نقطة = 1 دولار</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium mb-1">مكافأة التوثيق</label>
                        <input type="number" name="verification_points_bonus" value="{{ old('verification_points_bonus', $settings['verification_points_bonus']) }}" 
                               class="w-full px-4 py-2 border rounded-lg">
                        <p class="text-xs text-gray-500 mt-1">نقاط إضافية عند توثيق الهوية</p>
                    </div>
                </div>
                <div class="mt-6 pt-4 border-t flex justify-end">
                    <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700">
                        💾 حفظ إعدادات النقاط
                    </button>
                </div>
            </form>
        </div>
    </div>
    
    <!-- Offers & Items Settings -->
    <div class="bg-white rounded-xl shadow-md overflow-hidden">
        <div class="px-6 py-4 border-b bg-gray-50">
            <h3 class="font-bold text-lg">📦 إعدادات العروض والسلع</h3>
        </div>
        <div class="p-6">
            <form action="{{ route('admin.settings.update-offers') }}" method="POST">
                @csrf
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                    <div>
                        <label class="block text-sm font-medium mb-1">صلاحية العرض (أيام)</label>
                        <input type="number" name="offer_expiry_days" value="{{ old('offer_expiry_days', $settings['offer_expiry_days']) }}" 
                               class="w-full px-4 py-2 border rounded-lg">
                        <p class="text-xs text-gray-500 mt-1">عدد الأيام قبل انتهاء صلاحية العرض</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium mb-1">الحد الأقصى للسلع في العرض</label>
                        <input type="number" name="max_offer_items" value="{{ old('max_offer_items', $settings['max_offer_items']) }}" 
                               class="w-full px-4 py-2 border rounded-lg">
                    </div>
                    <div>
                        <label class="block text-sm font-medium mb-1">الحد الأقصى لصور السلعة</label>
                        <input type="number" name="max_item_images" value="{{ old('max_item_images', $settings['max_item_images']) }}" 
                               class="w-full px-4 py-2 border rounded-lg">
                    </div>
                    <div>
                        <label class="block text-sm font-medium mb-1">الحد الأقصى لحجم الصورة (MB)</label>
                        <input type="number" name="max_image_size_mb" value="{{ old('max_image_size_mb', $settings['max_image_size_mb']) }}" 
                               class="w-full px-4 py-2 border rounded-lg">
                    </div>
                    <div class="md:col-span-2 lg:col-span-4">
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input type="checkbox" name="require_verification" value="1" 
                                   {{ $settings['require_verification'] ? 'checked' : '' }} class="w-4 h-4">
                            <span>طلب توثيق الهوية (لن يتمكن المستخدمون غير الموثقين من إضافة سلع)</span>
                        </label>
                    </div>
                </div>
                <div class="mt-6 pt-4 border-t flex justify-end">
                    <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700">
                        💾 حفظ الإعدادات
                    </button>
                </div>
            </form>
        </div>
    </div>
    
    <!-- Info Box -->
    <div class="bg-blue-50 border border-blue-200 rounded-xl p-6">
        <h3 class="font-bold text-blue-800 mb-2 flex items-center gap-2">
            <span>ℹ️</span> معلومات مهمة
        </h3>
        <ul class="text-sm text-blue-700 space-y-1">
            <li>• تغيير إعدادات النقاط لا يؤثر على أرصدة المستخدمين الحالية</li>
            <li>• وضع الصيانة سيحول جميع المستخدمين العاديين إلى صفحة الصيانة، بينما يبقى الوصول للأدمن متاحاً</li>
            <li>• تغيير صلاحية العرض ينطبق فقط على العروض الجديدة</li>
            <li>• يمكنك استخدام محرر CKEditor لتنسيق النصوص في قسم "عن المنصة"</li>
        </ul>
    </div>
</div>
@endsection

@push('scripts')
<!-- CKEditor CDN -->
<script src="https://cdn.ckeditor.com/ckeditor5/39.0.0/classic/ckeditor.js"></script>
<script>
    // تهيئة CKEditor
    ClassicEditor
        .create(document.querySelector('#about-editor'), {
            language: 'ar',
            toolbar: {
                items: [
                    'heading', '|',
                    'bold', 'italic', 'underline', 'strikethrough', '|',
                    'bulletedList', 'numberedList', '|',
                    'alignment', '|',
                    'fontSize', 'fontFamily', 'fontColor', '|',
                    'link', 'blockQuote', '|',
                    'undo', 'redo'
                ]
            },
            fontSize: {
                options: [
                    9, 11, 13, 'default', 17, 19, 21, 27, 35
                ]
            },
            alignment: {
                options: ['left', 'center', 'right', 'justify']
            }
        })
        .then(editor => {
            console.log('CKEditor initialized');
        })
        .catch(error => {
            console.error(error);
        });
</script>
@endpush