@csrf
<div class="admin-form-grid">
    <div>
        <div class="admin-form-card">
            <h2 class="admin-form-card-title"><i class="fa-solid fa-image"></i> تصویر اسلاید</h2>
            <div class="image-upload-box">
                <input type="file" name="image" accept="image/*" onchange="previewImage(event)">
                <div id="preview-container">
                    @if(isset($slider) && $slider->image)
                        <img src="{{ asset('images/' . $slider->image) }}" class="image-preview" id="img-preview">
                    @else
                        <i class="fa-solid fa-cloud-arrow-up" id="upload-icon" style="font-size: 32px; color: var(--gray-400);"></i>
                        <div id="upload-text" style="font-size: 13px; color: var(--gray-600); font-weight: 600; margin-top: 8px;">برای آپلود کلیک کنید</div>
                        <img src="" class="image-preview" id="img-preview" style="display: none;">
                    @endif
                </div>
            </div>
        </div>
    </div>

    <div>
        <div class="admin-form-card">
            <h2 class="admin-form-card-title"><i class="fa-solid fa-circle-info"></i> اطلاعات اسلاید</h2>
            
            <div class="form-field" style="margin-bottom: 16px;">
                <label>عنوان اصلی</label>
                <input type="text" name="title" value="{{ old('title', $slider->title ?? '') }}" placeholder="مثلاً: فروش ویژه تابستان">
            </div>
            <div class="form-field" style="margin-bottom: 16px;">
                <label>توضیح کوتاه</label>
                <input type="text" name="subtitle" value="{{ old('subtitle', $slider->subtitle ?? '') }}" placeholder="مثلاً: تا ۴۰٪ تخفیف روی محصولات منتخب">
            </div>
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin-bottom: 16px;">
                <div class="form-field">
                    <label>متن دکمه</label>
                    <input type="text" name="button_text" value="{{ old('button_text', $slider->button_text ?? '') }}" placeholder="مثلاً: مشاهده محصولات">
                </div>
                <div class="form-field">
                    <label>لینک دکمه</label>
                    <input type="text" name="link" value="{{ old('link', $slider->link ?? '') }}" placeholder="/products" style="direction: ltr; text-align: right;">
                </div>
            </div>
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">
                <div class="form-field">
                    <label>ترتیب نمایش</label>
                    <input type="number" name="sort_order" value="{{ old('sort_order', $slider->sort_order ?? 0) }}">
                </div>
                <div class="form-field" style="justify-content: center; padding-top: 24px;">
                    <label style="display: flex; align-items: center; gap: 10px; cursor: pointer; font-weight: 600;">
                        <input type="checkbox" name="is_active" value="1" {{ old('is_active', $slider->is_active ?? true) ? 'checked' : '' }} style="width: 18px; height: 18px; accent-color: var(--primary);">
                        فعال باشد
                    </label>
                </div>
            </div>
        </div>
    </div>
</div>

<div style="margin-top: 24px;">
    <button type="submit" class="btn btn-primary" style="padding: 12px 32px;"><i class="fa-solid fa-check"></i> ذخیره اسلاید</button>
    <a href="{{ route('admin.sliders.index') }}" class="btn btn-ghost" style="padding: 12px 24px;">انصراف</a>
</div>

@push('scripts')
<script>
    function previewImage(event) {
        const reader = new FileReader();
        const output = document.getElementById('img-preview');
        const icon = document.getElementById('upload-icon');
        const text = document.getElementById('upload-text');
        reader.onload = function() {
            output.src = reader.result;
            output.style.display = 'block';
            if(icon) icon.style.display = 'none';
            if(text) text.style.display = 'none';
        }
        if(event.target.files[0]) reader.readAsDataURL(event.target.files[0]);
    }
</script>
@endpush