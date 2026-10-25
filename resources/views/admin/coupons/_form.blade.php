@csrf

<div class="admin-form-grid">
    
    {{-- ستون اصلی --}}
    <div>
        <div class="admin-form-card">
            <h2 class="admin-form-card-title"><i class="fa-solid fa-ticket"></i> اطلاعات کد تخفیف</h2>
            
            <div class="form-field" style="margin-bottom: 16px;">
                <label>کد تخفیف <span class="required">*</span></label>
                <input type="text" name="code" value="{{ old('code', $coupon->code ?? '') }}" required placeholder="مثلاً: WELCOME10" style="font-family: monospace; font-weight: bold; text-transform: uppercase; letter-spacing: 1px;">
                <span style="font-size: 11px; color: var(--gray-500); margin-top: 4px;">کاربران این کد را در سبد خرید وارد می‌کنند.</span>
                @error('code') <span style="color:var(--danger); font-size:12px; margin-top:4px; display:block;">{{ $message }}</span> @enderror
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin-bottom: 16px;">
                <div class="form-field">
                    <label>نوع تخفیف <span class="required">*</span></label>
                    <select name="type">
                        <option value="percent" {{ old('type', $coupon->type ?? '') === 'percent' ? 'selected' : '' }}>درصدی (٪)</option>
                        <option value="fixed" {{ old('type', $coupon->type ?? '') === 'fixed' ? 'selected' : '' }}>مبلغ ثابت (؋)</option>
                    </select>
                </div>
                <div class="form-field">
                    <label>مقدار تخفیف <span class="required">*</span></label>
                    <input type="number" name="value" value="{{ old('value', $coupon->value ?? '') }}" required min="1" placeholder="مثلاً: 10">
                    @error('value') <span style="color:var(--danger); font-size:12px; margin-top:4px; display:block;">{{ $message }}</span> @enderror
                </div>
            </div>

            <div class="form-field">
                <label>حداقل مبلغ خرید (اختیاری)</label>
                <input type="number" name="min_order_amount" value="{{ old('min_order_amount', $coupon->min_order_amount ?? '') }}" min="0" placeholder="خالی بگذارید اگر محدودیتی ندارد">
                @error('min_order_amount') <span style="color:var(--danger); font-size:12px; margin-top:4px; display:block;">{{ $message }}</span> @enderror
            </div>
        </div>
    </div>

    {{-- ستون کناری --}}
    <div>
        <div class="admin-form-card">
            <h2 class="admin-form-card-title"><i class="fa-solid fa-sliders"></i> محدودیت‌ها و زمان‌بندی</h2>
            
            <div class="form-field" style="margin-bottom: 16px;">
                <label>حداکثر تعداد استفاده (اختیاری)</label>
                <input type="number" name="max_uses" value="{{ old('max_uses', $coupon->max_uses ?? '') }}" min="1" placeholder="بدون محدودیت">
            </div>

            <div class="form-field" style="margin-bottom: 16px;">
                <label>تاریخ و زمان شروع</label>
                <input type="datetime-local" name="starts_at" value="{{ old('starts_at', isset($coupon) && $coupon->starts_at ? $coupon->starts_at->format('Y-m-d\TH:i') : '') }}" style="padding: 9px 12px; font-family: inherit;">
            </div>

            <div class="form-field">
                <label>تاریخ و زمان انقضا</label>
                <input type="datetime-local" name="expires_at" value="{{ old('expires_at', isset($coupon) && $coupon->expires_at ? $coupon->expires_at->format('Y-m-d\TH:i') : '') }}" style="padding: 9px 12px; font-family: inherit;">
                @error('expires_at') <span style="color:var(--danger); font-size:12px; margin-top:4px; display:block;">{{ $message }}</span> @enderror
            </div>
        </div>

        <div class="admin-form-card">
            <h2 class="admin-form-card-title"><i class="fa-solid fa-toggle-on"></i> وضعیت</h2>
            
            <label style="display: flex; align-items: center; gap: 10px; cursor: pointer; font-size: 13.5px; font-weight: 600;">
                <input type="checkbox" name="is_active" value="1" {{ old('is_active', $coupon->is_active ?? true) ? 'checked' : '' }} style="width: 18px; height: 18px; accent-color: var(--primary);">
                کد تخفیف فعال باشد
            </label>
        </div>
    </div>
</div>

<div style="display: flex; gap: 10px; margin-top: 24px;">
    <button type="submit" class="btn btn-primary" style="padding: 12px 32px; font-size: 14px;">
        <i class="fa-solid fa-check"></i> ذخیره کد تخفیف
    </button>
    <a href="{{ route('admin.coupons.index') }}" class="btn btn-ghost" style="padding: 12px 24px; font-size: 14px;">
        انصراف
    </a>
</div>