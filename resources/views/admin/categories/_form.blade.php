@csrf

@if ($errors->any())
<div style="background:#fee2e2; color: #991b1b; padding: 15px; border-radius: 8px; 
            margin-bottom: 16px;">
    <strong>دسته بندی ذخیره نشد</strong> 
    <ul style="margin: 8px 0 0; padding-right: 20px;">
        @foreach ($errors->all() as $error)
        <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif

<div class="admin-form-grid">
    
    {{-- ستون اصلی --}}
    <div>
        <div class="admin-form-card">
            <h2 class="admin-form-card-title"><i class="fa-solid fa-circle-info"></i> اطلاعات دسته‌بندی</h2>
            
            <div class="form-field" style="margin-bottom: 16px;">
                <label>نام دسته‌بندی <span class="required">*</span></label>
                <input type="text" name="name" value="{{ old('name', $category->name ?? '') }}" required placeholder="مثلاً: لوازم خانگی">
                @error('name') <span style="color:var(--danger); font-size:12px; margin-top:4px; display:block;">{{ $message }}</span> @enderror
            </div>

            <div class="form-field" style="margin-bottom: 16px;">
                <label>دسته والد (اختیاری)</label>
                <select name="parent_id">
                    <option value="">بدون والد (دسته اصلی)</option>
                    @foreach($parents as $parent)
                        <option value="{{ $parent->id }}" {{ old('parent_id', $category->parent_id ?? '') == $parent->id ? 'selected' : '' }}>
                            {{ $parent->name }}
                        </option>
                    @endforeach
                </select>
                <span style="font-size: 11px; color: var(--gray-500); margin-top: 4px;">اگر می‌خواهید این یک زیردسته باشد، والد آن را انتخاب کنید.</span>
            </div>

            <div class="form-field">
                <label>توضیحات (اختیاری)</label>
                <textarea name="description" style="min-height: 100px;">{{ old('description', $category->description ?? '') }}</textarea>
            </div>
        </div>
    </div>

    {{-- ستون کناری --}}
    <div>
        <div class="admin-form-card">
            <h2 class="admin-form-card-title"><i class="fa-solid fa-sliders"></i> تنظیمات</h2>
            
            <div class="form-field" style="margin-bottom: 16px;">
                <label>ترتیب نمایش</label>
                <input type="number" name="sort_order" value="{{ old('sort_order', $category->sort_order ?? 0) }}" min="0">
                <span style="font-size: 11px; color: var(--gray-500); margin-top: 4px;">اعداد کوچک‌تر زودتر نمایش داده می‌شوند.</span>
            </div>

            <label style="display: flex; align-items: center; gap: 10px; cursor: pointer; font-size: 13.5px; font-weight: 600;">
                <input type="checkbox" name="is_active" value="1" {{ old('is_active', $category->is_active ?? true) ? 'checked' : '' }} style="width: 18px; height: 18px; accent-color: var(--primary);">
                نمایش در سایت (فعال)
            </label>
        </div>
    </div>
</div>

<div style="display: flex; gap: 10px; margin-top: 24px;">
    <button type="submit" class="btn btn-primary" style="padding: 12px 32px; font-size: 14px;">
        <i class="fa-solid fa-check"></i> ذخیره دسته‌بندی
    </button>
    <a href="{{ route('admin.categories.index') }}" class="btn btn-ghost" style="padding: 12px 24px; font-size: 14px;">
        انصراف
    </a>
</div>