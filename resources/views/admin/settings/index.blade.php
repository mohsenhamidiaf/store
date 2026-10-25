@extends('layouts.admin')

@section('title', 'تنظیمات سایت')
@section('page_title', 'تنظیمات')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/admin/settings/index.css') }}">
@endpush

@section('content')

    <div class="admin-page-header">
        <div>
            <h1 class="admin-page-title">تنظیمات عمومی سایت</h1>
            <p class="admin-page-subtitle">اطلاعات تماس و شبکه‌های اجتماعی فروشگاه خود را مدیریت کنید</p>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            <i class="fa-solid fa-circle-check"></i> {{ session('success') }}
        </div>
    @endif

    <form action="{{ route('admin.settings.update') }}" method="POST" enctype="multipart/form-data">
        @csrf
        
        <div class="admin-form-grid">
            {{-- ستون اصلی --}}
            <div>
                <div class="admin-form-card">
                    <h2 class="admin-form-card-title"><i class="fa-solid fa-shop"></i> اطلاعات فروشگاه</h2>
                    
                    <div class="form-field" style="margin-bottom: 16px;">
                        <label>نام فروشگاه <span class="required">*</span></label>
                        <input type="text" name="site_name" value="{{ \App\Models\Setting::get('site_name', 'فروشگاه من') }}" required>
                    </div>

                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin-bottom: 16px;">
                        <div class="form-field">
                            <label>شماره تماس <span class="required">*</span></label>
                            <input type="text" name="site_phone" value="{{ \App\Models\Setting::get('site_phone', '0700000000') }}" required style="direction: ltr; text-align: right;">
                        </div>
                        <div class="form-field">
                            <label>ایمیل</label>
                            <input type="email" name="site_email" value="{{ \App\Models\Setting::get('site_email', 'info@shop.com') }}" style="direction: ltr; text-align: right;">
                        </div>
                    </div>

                    <div class="form-field">
                        <label>آدرس فیزیکی <span class="required">*</span></label>
                        <input type="text" name="site_address" value="{{ \App\Models\Setting::get('site_address', 'کابل، افغانستان') }}" required>
                    </div>
                </div>

                <div class="admin-form-card">
                    <h2 class="admin-form-card-title"><i class="fa-brands fa-whatsapp"></i> ارتباط مستقیم و اجتماعی</h2>
                    
                    <div class="form-field" style="margin-bottom: 16px;">
                        <label>شماره واتساپ (برای دکمه شناور)</label>
                        <input type="text" name="whatsapp_number" value="{{ \App\Models\Setting::get('whatsapp_number') }}" placeholder="مثلاً: 93700000000" style="direction: ltr; text-align: right;">
                        <span style="font-size: 11px; color: var(--gray-500); margin-top: 4px;">بدون علامت + و بدون صفر اول (مثلاً 93700000000)</span>
                    </div>

                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">
                        <div class="form-field">
                            <label>لینک اینستاگرام</label>
                            <input type="url" name="instagram_url" value="{{ \App\Models\Setting::get('instagram_url') }}" placeholder="https://instagram.com/..." style="direction: ltr; text-align: right;">
                        </div>
                        <div class="form-field">
                            <label>لینک تلگرام</label>
                            <input type="url" name="telegram_url" value="{{ \App\Models\Setting::get('telegram_url') }}" placeholder="https://t.me/..." style="direction: ltr; text-align: right;">
                        </div>
                    </div>
                </div>
            </div>

            {{-- ستون کناری --}}
            <div>
                <div class="admin-form-card">
                    <h2 class="admin-form-card-title"><i class="fa-solid fa-image"></i> لوگوی سایت</h2>
                    
                    <div class="image-upload-box">
                        <input type="file" name="site_logo" accept="image/*" onchange="previewLogo(event)">
                        <div id="logo-preview-container">
                            @php $logo = \App\Models\Setting::get('site_logo'); @endphp
                            @if($logo && file_exists(public_path($logo)))
                                <img src="{{ asset($logo) }}" class="image-preview" id="logo-preview">
                            @else
                                <i class="fa-solid fa-cloud-arrow-up" style="font-size: 32px; color: var(--gray-400); margin-bottom: 12px;"></i>
                                <div style="font-size: 13px; color: var(--gray-600); font-weight: 600;">برای آپلود کلیک کنید</div>
                                <img src="" class="image-preview" id="logo-preview" style="display: none;">
                            @endif
                        </div>
                    </div>
                    <span style="font-size: 11px; color: var(--gray-500); display: block; margin-top: 8px;">فرمت PNG با پس‌زمینه شفاف پیشنهاد می‌شود.</span>
                </div>
            </div>
        </div>

        <div style="display: flex; gap: 10px; margin-top: 24px;">
            <button type="submit" class="btn btn-primary" style="padding: 12px 32px; font-size: 14px;">
                <i class="fa-solid fa-check"></i> ذخیره تنظیمات
            </button>
        </div>
    </form>

@endsection

@push('scripts')
<script>
    function previewLogo(event) {
        const reader = new FileReader();
        const output = document.getElementById('logo-preview');
        const icon = document.querySelector('.image-upload-box i');
        
        reader.onload = function() {
            output.src = reader.result;
            output.style.display = 'block';
            if(icon) icon.style.display = 'none';
        }
        if(event.target.files[0]) {
            reader.readAsDataURL(event.target.files[0]);
        }
    }
</script>
@endpush
