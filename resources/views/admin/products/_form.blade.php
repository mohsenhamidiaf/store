@csrf

<div class="admin-form-grid">
    
    {{-- ستون اصلی --}}
    <div>
        <div class="admin-form-card">
            <h2 class="admin-form-card-title"><i class="fa-solid fa-circle-info"></i> اطلاعات اصلی</h2>
            
            <div class="form-field" style="margin-bottom: 16px;">
                <label>نام محصول <span class="required">*</span></label>
                <input type="text" name="name" value="{{ old('name', $product->name ?? '') }}" required placeholder="مثلاً: آیفون ۱۵ پرو مکس">
                @error('name') <span style="color:var(--danger); font-size:12px; margin-top:4px; display:block;">{{ $message }}</span> @enderror
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin-bottom: 16px;">
                <div class="form-field">
                    <label>کد محصول (SKU)</label>
                    <input type="text" name="sku" value="{{ old('sku', $product->sku ?? '') }}" placeholder="مثلاً: IPH15PM">
                    @error('sku') <span style="color:var(--danger); font-size:12px; margin-top:4px; display:block;">{{ $message }}</span> @enderror
                </div>
                <div class="form-field">
                    <label>دسته‌بندی</label>
                    <select name="category_id">
                        <option value="">انتخاب کنید...</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" {{ old('category_id', $product->category_id ?? '') == $cat->id ? 'selected' : '' }}>
                                {{ $cat->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('category_id') <span style="color:var(--danger); font-size:12px; margin-top:4px; display:block;">{{ $message }}</span> @enderror
                </div>
            </div>

            <div class="form-field" style="margin-bottom: 16px;">
                <label>توضیح کوتاه</label>
                <textarea name="short_description" style="min-height: 60px;" placeholder="ویژگی‌های کلیدی در یک خط...">{{ old('short_description', $product->short_description ?? '') }}</textarea>
                @error('short_description') <span style="color:var(--danger); font-size:12px; margin-top:4px; display:block;">{{ $message }}</span> @enderror
            </div>

            <div class="form-field">
                <label>توضیحات کامل</label>
                <textarea name="description" style="min-height: 200px;" placeholder="توضیحات کامل محصول...">{{ old('description', $product->description ?? '') }}</textarea>
                @error('description') <span style="color:var(--danger); font-size:12px; margin-top:4px; display:block;">{{ $message }}</span> @enderror
            </div>
        </div>
    </div>

    {{-- ستون کناری --}}
    <div>
        <div class="admin-form-card">
            <h2 class="admin-form-card-title"><i class="fa-solid fa-money-bill-wave"></i> قیمت و موجودی</h2>
            
            <div class="form-field" style="margin-bottom: 16px;">
                <label>قیمت اصلی (؋) <span class="required">*</span></label>
                <input type="number" name="price" value="{{ old('price', $product->price ?? '') }}" required min="0" placeholder="مثلاً: 5000">
                @error('price') <span style="color:var(--danger); font-size:12px; margin-top:4px; display:block;">{{ $message }}</span> @enderror
            </div>

            <div class="form-field" style="margin-bottom: 16px;">
                <label>قیمت با تخفیف (؋)</label>
                <input type="number" name="sale_price" value="{{ old('sale_price', $product->sale_price ?? '') }}" min="0" placeholder="خالی بگذارید اگر تخفیف ندارد">
                @error('sale_price') <span style="color:var(--danger); font-size:12px; margin-top:4px; display:block;">{{ $message }}</span> @enderror
            </div>

            <div class="form-field">
                <label>موجودی انبار <span class="required">*</span></label>
                <input type="number" name="stock" value="{{ old('stock', $product->stock ?? 0) }}" required min="0">
                @error('stock') <span style="color:var(--danger); font-size:12px; margin-top:4px; display:block;">{{ $message }}</span> @enderror
            </div>
        </div>

        {{-- تصویر اصلی --}}
        <div class="admin-form-card">
            <h2 class="admin-form-card-title"><i class="fa-solid fa-image"></i> تصویر اصلی محصول</h2>
            
            <div class="form-field">
                <div class="image-upload-box">
                    <input type="file" name="main_image" accept="image/*" onchange="previewImage(event)">
                    <div id="preview-container">
                        @if(isset($product) && $product->main_image)
                            <img src="{{ asset('images/' . $product->main_image) }}" class="image-preview" id="img-preview">
                            <div id="upload-text" style="display: none; margin-top: 12px; font-size: 13px; color: var(--gray-600); font-weight: 600;">برای تغییر عکس کلیک کنید</div>
                        @else
                            <i class="fa-solid fa-cloud-arrow-up" id="upload-icon" style="font-size: 32px; color: var(--gray-400); margin-bottom: 12px;"></i>
                            <div id="upload-text" style="font-size: 13px; color: var(--gray-600); font-weight: 600;">برای آپلود کلیک کنید</div>
                            <div id="upload-subtext" style="font-size: 11px; color: var(--gray-400); margin-top: 4px;">JPG, PNG, WEBP (حداکثر ۲MB)</div>
                            <img src="" class="image-preview" id="img-preview" style="display: none;">
                        @endif
                    </div>
                </div>
                @error('main_image') <span style="color:var(--danger); font-size:12px; display:block; margin-top:8px;">{{ $message }}</span> @enderror
            </div>
        </div>

        {{-- 🟢 بخش جدید: گالری تصاویر 🟢 --}}
        <div class="admin-form-card">
            <h2 class="admin-form-card-title"><i class="fa-solid fa-images"></i> گالری تصاویر</h2>
            
            {{-- نمایش عکس‌های قبلی در حالت ویرایش --}}
            @if(isset($product) && $product->images->count() > 0)
                <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 8px; margin-bottom: 16px;">
                    @foreach($product->images as $img)
                        <div style="position: relative; border-radius: 8px; overflow: hidden; border: 1px solid var(--gray-200); aspect-ratio: 1;">
                            <img src="{{ asset('images/' . $img->path) }}" style="width: 100%; height: 100%; object-fit: cover;">
                            
                            {{-- چک‌باکس حذف عکس --}}
                            <label style="position: absolute; top: 4px; left: 4px; background: rgba(255,255,255,0.9); border-radius: 4px; padding: 4px; cursor: pointer; display: flex; align-items: center; justify-content: center;" title="حذف این عکس">
                                <input type="checkbox" name="delete_images[]" value="{{ $img->id }}" style="width: 16px; height: 16px; accent-color: var(--danger); cursor: pointer;">
                            </label>
                        </div>
                    @endforeach
                </div>
                <span style="font-size: 11px; color: var(--danger); display: block; margin-bottom: 16px;">
                    <i class="fa-solid fa-info-circle"></i> برای حذف، تیک عکس را بزنید و ذخیره کنید.
                </span>
            @endif

            {{-- آپلود عکس‌های جدید --}}
            <div class="form-field">
                <div class="image-upload-box" style="padding: 16px;">
                    <input type="file" name="gallery[]" accept="image/*" multiple onchange="previewGallery(event)">
                    <i class="fa-solid fa-cloud-arrow-up" style="font-size: 24px; color: var(--gray-400); margin-bottom: 8px;"></i>
                    <div style="font-size: 12px; color: var(--gray-600); font-weight: 600;">برای آپلود چند عکس کلیک کنید</div>
                    <div style="font-size: 10px; color: var(--gray-400); margin-top: 4px;">می‌توانید چند فایل را همزمان انتخاب کنید</div>
                </div>
                @error('gallery.*') <span style="color:var(--danger); font-size:12px; display:block; margin-top:8px;">{{ $message }}</span> @enderror
                
                {{-- کانتینر پیش‌نمایش عکس‌های جدید --}}
                <div id="gallery-preview" style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 8px; margin-top: 12px;"></div>
            </div>
        </div>
        {{-- 🟢 پایان بخش گالری 🟢 --}}

        <div class="admin-form-card">
            <h2 class="admin-form-card-title"><i class="fa-solid fa-toggle-on"></i> وضعیت</h2>
            
            <label style="display: flex; align-items: center; gap: 10px; cursor: pointer; margin-bottom: 12px; font-size: 13.5px; font-weight: 600;">
                <input type="checkbox" name="is_active" value="1" {{ old('is_active', $product->is_active ?? true) ? 'checked' : '' }} style="width: 18px; height: 18px; accent-color: var(--primary);">
                نمایش در سایت (فعال)
            </label>

            <label style="display: flex; align-items: center; gap: 10px; cursor: pointer; font-size: 13.5px; font-weight: 600;">
                <input type="checkbox" name="is_featured" value="1" {{ old('is_featured', $product->is_featured ?? false) ? 'checked' : '' }} style="width: 18px; height: 18px; accent-color: var(--primary);">
                محصول ویژه (پیشنهاد ویژه)
            </label>
        </div>
    </div>
</div>

<div style="display: flex; gap: 10px; margin-top: 24px;">
    <button type="submit" class="btn btn-primary" style="padding: 12px 32px; font-size: 14px;">
        <i class="fa-solid fa-check"></i> ذخیره محصول
    </button>
    <a href="{{ route('admin.products.index') }}" class="btn btn-ghost" style="padding: 12px 24px; font-size: 14px;">
        انصراف
    </a>
</div>

@push('scripts')
<script>
    // پیش‌نمایش عکس اصلی
    function previewImage(event) {
        const reader = new FileReader();
        const output = document.getElementById('img-preview');
        const icon = document.getElementById('upload-icon');
        const text = document.getElementById('upload-text');
        const subtext = document.getElementById('upload-subtext');
        
        reader.onload = function() {
            output.src = reader.result;
            output.style.display = 'block';
            if(icon) icon.style.display = 'none';
            if(subtext) subtext.style.display = 'none';
            if(text) {
                text.style.display = 'block';
                text.innerText = 'برای تغییر عکس کلیک کنید';
            }
        }
        if(event.target.files[0]) {
            reader.readAsDataURL(event.target.files[0]);
        }
    }

    // پیش‌نمایش گالری عکس‌ها
    function previewGallery(event) {
        const previewContainer = document.getElementById('gallery-preview');
        previewContainer.innerHTML = ''; // پاک کردن پیش‌نمایش‌های قبلی

        const files = event.target.files;
        for (let i = 0; i < files.length; i++) {
            const file = files[i];
            const reader = new FileReader();
            
            reader.onload = function(e) {
                const imgWrapper = document.createElement('div');
                imgWrapper.style.cssText = 'border-radius: 8px; overflow: hidden; border: 1px solid var(--gray-200); aspect-ratio: 1;';
                
                const img = document.createElement('img');
                img.src = e.target.result;
                img.style.cssText = 'width: 100%; height: 100%; object-fit: cover;';
                
                imgWrapper.appendChild(img);
                previewContainer.appendChild(imgWrapper);
            }
            reader.readAsDataURL(file);
        }
    }
</script>
@endpush