@extends('layouts.app')
@section('title', 'آدرس‌های من')

@push('head')
    <link rel="stylesheet" href="{{ asset('css/profile.css') }}">
@endpush

@section('content')
<div class="container" x-data="addressManager(@js($addresses))">
    <nav style="display:flex; align-items:center; gap:8px; padding:20px 0 0; font-size:13px; color:var(--gray-500);">
        <a href="{{ route('profile.index') }}" style="color:var(--gray-600);">پنل کاربری</a>
        <i class="fa-solid fa-chevron-left fa-xs"></i>
        <span>آدرس‌های من</span>
    </nav>

    <div class="profile-layout">
        @include('profile._sidebar')

        <div class="profile-content">
            <div class="panel-header">
                <h1 class="panel-title">آدرس‌های من</h1>
                <p class="panel-subtitle">آدرس‌های خود را مدیریت کنید</p>
            </div>

            <div class="addresses-grid">
                <template x-for="addr in addresses" :key="addr.id">
                    <div class="address-card" :class="{ 'is-default': addr.is_default }">
                        <template x-if="addr.is_default">
                            <div class="address-badge">
                                <i class="fa-solid fa-check"></i> پیش‌فرض
                            </div>
                        </template>
                        <div class="address-title" x-text="addr.title"></div>
                        <div class="address-name"><i class="fa-solid fa-user" style="font-size:10px; color:var(--gray-400)"></i> <span x-text="addr.receiver_name"></span></div>
                        <div class="address-phone"><i class="fa-solid fa-phone" style="font-size:10px; color:var(--gray-400)"></i> <span x-text="addr.receiver_phone"></span></div>
                        <div class="address-text"><span x-text="addr.province + '، ' + addr.city + '، ' + addr.address"></span></div>
                        <div class="address-actions">
                            <template x-if="!addr.is_default">
                                <button type="button" class="address-btn primary" @click="setDefault(addr.id)">
                                    <i class="fa-solid fa-check"></i> پیش‌فرض
                                </button>
                            </template>
                            <button type="button" class="address-btn" @click="edit(addr)">
                                <i class="fa-solid fa-pen"></i> ویرایش
                            </button>
                            <button type="button" class="address-btn danger" @click="remove(addr.id)">
                                <i class="fa-solid fa-trash"></i> حذف
                            </button>
                        </div>
                    </div>
                </template>

                <button type="button" class="add-address-card" @click="openNew">
                    <i class="fa-solid fa-plus"></i>
                    <span>افزودن آدرس جدید</span>
                </button>
            </div>
        </div>
    </div>

    {{-- Modal --}}
    <div class="modal-backdrop" x-show="showModal" x-transition style="display:none" @click.self="closeModal">
        <div class="modal-card">
            <div class="modal-header">
                <h3 class="modal-title" x-text="form.id ? 'ویرایش آدرس' : 'آدرس جدید'"></h3>
                <button type="button" class="modal-close" @click="closeModal">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>

            <form @submit.prevent="save" novalidate>
                <div class="form-grid">
                    <div class="form-field">
                        <label>عنوان (مثلاً خانه، محل کار) <span class="required">*</span></label>
                        <input type="text" x-model="form.title" placeholder="خانه">
                    </div>
                    <div class="form-field">
                        <label>نام گیرنده <span class="required">*</span></label>
                        <input type="text" x-model="form.receiver_name">
                    </div>
                    <div class="form-field">
                        <label>شماره تماس <span class="required">*</span></label>
                        <input type="tel" x-model="form.receiver_phone" placeholder="۰۷۰۰۰۰۰۰۰۰">
                    </div>
                    <div class="form-field">
                        <label>ولایت <span class="required">*</span></label>
                        <select x-model="form.province">
                            <option value="">انتخاب کنید</option>
                            <option value="کابل">کابل</option>
                            <option value="هرات">هرات</option>
                            <option value="بلخ">بلخ</option>
                            <option value="قندهار">قندهار</option>
                            <option value="ننگرهار">ننگرهار</option>
                            <option value="کندز">کندز</option>
                            <option value="تخار">تخار</option>
                            <option value="بغلان">بغلان</option>
                            <option value="غزنی">غزنی</option>
                            <option value="بادغیس">بادغیس</option>
                            <option value="بامیان">بامیان</option>
                            <option value="پروان">پروان</option>
                            <option value="پکتیا">پکتیا</option>
                            <option value="پکتیکا">پکتیکا</option>
                            <option value="سمنگان">سمنگان</option>
                            <option value="سرپل">سرپل</option>
                            <option value="فراه">فراه</option>
                            <option value="فاریاب">فاریاب</option>
                            <option value="لغمان">لغمان</option>
                            <option value="لوگر">لوگر</option>
                            <option value="میدان وردک">میدان وردک</option>
                            <option value="نیمروز">نیمروز</option>
                            <option value="نورستان">نورستان</option>
                            <option value="هلمند">هلمند</option>
                            <option value="جوزجان">جوزجان</option>
                            <option value="ارزگان">ارزگان</option>
                            <option value="زابل">زابل</option>
                            <option value="کنر">کنر</option>
                            <option value="کاپیسا">کاپیسا</option>
                            <option value="خوست">خوست</option>
                            <option value="دایکندی">دایکندی</option>
                            <option value="بدخشان">بدخشان</option>
                            <option value="غور">غور</option>
                            <option value="پنجشیر">پنجشیر</option>
                        </select>
                    </div>
                    <div class="form-field">
                        <label>شهر / ولسوالی <span class="required">*</span></label>
                        <input type="text" x-model="form.city">
                    </div>
                    <div class="form-field full">
                        <label>آدرس دقیق <span class="required">*</span></label>
                        <textarea x-model="form.address" placeholder="خیابان، کوچه، شماره..."></textarea>
                    </div>
                    <div class="form-field full" style="flex-direction:row; align-items:center; gap:10px; padding-top:8px;">
                        <input type="checkbox" x-model="form.is_default" style="width:18px; height:18px; accent-color:var(--primary)">
                        <label style="margin:0; cursor:pointer;">این آدرس پیش‌فرض باشد</label>
                    </div>
                </div>

                <div class="form-actions">
                    <button type="button" class="btn btn-ghost" @click="closeModal">لغو</button>
                    <button type="submit" class="btn-save" :disabled="saving">
                        <i class="fa-solid fa-check" x-show="!saving"></i>
                        <i class="fa-solid fa-spinner fa-spin" x-show="saving"></i>
                        <span x-text="saving ? 'در حال ذخیره...' : 'ذخیره'"></span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function addressManager(initial) {
    return {
        addresses: initial,
        showModal: false,
        saving: false,
        form: {},

        openNew() {
            this.form = {
                id: null, title: 'خانه', receiver_name: @js(auth()->user()->name),
                receiver_phone: @js(auth()->user()->phone ?? ''),
                province: '', city: '', address: '', is_default: false,
            };
            this.showModal = true;
        },

        edit(addr) {
            this.form = { ...addr };
            this.showModal = true;
        },

        closeModal() { this.showModal = false; },

        async save() {
            this.saving = true;
            const id = this.form.id;
            const url = id
                ? '/profile/addresses/' + id
                : '{{ route('profile.addresses.store') }}';

            try {
                const res = await fetch(url, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': window.__CSRF__,
                    },
                    body: JSON.stringify(this.form),
                });
                const data = await res.json();
                if (data.success) {
                    toast(data.message, 'success');
                    this.closeModal();
                    setTimeout(() => window.location.reload(), 400);
                } else if (data.errors) {
                    const first = Object.values(data.errors)[0];
                    toast(first[0] || 'خطا در اعتبارسنجی', 'error');
                } else {
                    toast(data.message || 'خطا', 'error');
                }
            } catch (e) {
                toast('خطا', 'error');
            } finally {
                this.saving = false;
            }
        },

        async remove(id) {
            if (!confirm('این آدرس حذف شود؟')) return;
            try {
                const res = await fetch('/profile/addresses/' + id + '/delete', {
                    method: 'POST',
                    headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': window.__CSRF__ },
                });
                const data = await res.json();
                if (data.success) {
                    this.addresses = this.addresses.filter(a => a.id !== id);
                    toast(data.message, 'success');
                }
            } catch (e) { toast('خطا', 'error'); }
        },

        async setDefault(id) {
            try {
                const res = await fetch('/profile/addresses/' + id + '/default', {
                    method: 'POST',
                    headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': window.__CSRF__ },
                });
                const data = await res.json();
                if (data.success) {
                    this.addresses = this.addresses.map(a => ({ ...a, is_default: a.id === id }));
                    toast(data.message, 'success');
                }
            } catch (e) { toast('خطا', 'error'); }
        },
    };
}

function toast(msg, type) {
    window.dispatchEvent(new CustomEvent('toast', { detail: { message: msg, type: type } }));
}
</script>
@endpush    