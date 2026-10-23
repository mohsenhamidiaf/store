@extends('layouts.app')

@section('title', 'همه محصولات')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/products/index.css') }}">
@endpush

@section('content')
<div class="container shop-page" x-data="{ filtersOpen: false }">

    {{-- Breadcrumb --}}
    <nav class="shop-breadcrumb" aria-label="مسیر صفحه">
        <a href="{{ url('/') }}">خانه</a>
        <i class="fa-solid fa-chevron-left fa-xs" aria-hidden="true"></i>
        <span>محصولات</span>
    </nav>

    {{-- Categories: separate, compact section --}}
    <section class="category-panel" aria-label="دسته‌بندی محصولات">
        <div class="category-panel-heading">
            <div>
                <h2>دسته‌بندی محصولات</h2>
                <p>محصول موردنظرت را آسان‌تر پیدا کن</p>
            </div>
            <i class="fa-solid fa-layer-group category-panel-icon" aria-hidden="true"></i>
        </div>

        <div class="category-chips">
            <a
                href="{{ url('/products' . (request('q') ? '?' . http_build_query(['q' => request('q')]) : '')) }}"
                class="category-chip {{ !request('category') ? 'active' : '' }}"
                @if(!request('category')) aria-current="page" @endif
            >
                <i class="fa-solid fa-border-all" aria-hidden="true"></i>
                <span>همه محصولات</span>
            </a>

            @foreach($categories as $cat)
                <a
                    href="{{ url('/products?' . http_build_query(array_filter([
                        'category' => $cat->slug,
                        'q' => request('q'),
                    ], fn ($value) => $value !== null && $value !== '')) ) }}"
                    class="category-chip {{ request('category') === $cat->slug ? 'active' : '' }}"
                    @if(request('category') === $cat->slug) aria-current="page" @endif
                >
                    <i class="fa-solid fa-tag" aria-hidden="true"></i>
                    <span>{{ $cat->name }}</span>
                </a>

                @foreach($cat->children as $child)
                    <a
                        href="{{ url('/products?' . http_build_query(array_filter([
                            'category' => $child->slug,
                            'q' => request('q'),
                        ], fn ($value) => $value !== null && $value !== '')) ) }}"
                        class="category-chip category-chip-child {{ request('category') === $child->slug ? 'active' : '' }}"
                        @if(request('category') === $child->slug) aria-current="page" @endif
                    >
                        <i class="fa-solid fa-angle-left" aria-hidden="true"></i>
                        <span>{{ $child->name }}</span>
                    </a>
                @endforeach
            @endforeach
        </div>
    </section>

    {{-- Toolbar: filter button is above the filter panel on mobile --}}
    <div class="shop-toolbar">
        <div class="shop-toolbar-info">
            <button
                type="button"
                class="filter-toggle-mobile"
                @click="filtersOpen = !filtersOpen"
                :aria-expanded="filtersOpen.toString()"
                aria-controls="productFilters"
            >
                <i class="fa-solid fa-sliders" aria-hidden="true"></i>
                <span>فیلتر محصولات</span>
                <i
                    class="fa-solid fa-chevron-down filter-toggle-arrow"
                    :class="{ 'rotated': filtersOpen }"
                    aria-hidden="true"
                ></i>
            </button>

            <span class="result-count">
                <b>{{ number_format($products->total()) }}</b>
                محصول یافت شد
            </span>
        </div>

        <form method="GET" action="{{ url('/products') }}" class="sort-form">
            @foreach(request()->except('sort', 'page') as $key => $val)
                @if(is_scalar($val) && filled($val))
                    <input type="hidden" name="{{ $key }}" value="{{ $val }}">
                @endif
            @endforeach

            <label for="productSort" class="sort-label">مرتب‌سازی</label>

            <select id="productSort" name="sort" class="sort-select"
                    onchange="this.form.submit()">
                <option value="newest" {{ request('sort', 'newest') === 'newest' ? 'selected' : '' }}>
                    جدیدترین
                </option>
                <option value="price_asc" {{ request('sort') === 'price_asc' ? 'selected' : '' }}>
                    ارزان‌ترین
                </option>
                <option value="price_desc" {{ request('sort') === 'price_desc' ? 'selected' : '' }}>
                    گران‌ترین
                </option>
                <option value="popular" {{ request('sort') === 'popular' ? 'selected' : '' }}>
                    محبوب‌ترین
                </option>
            </select>
        </form>
    </div>

    {{-- Main layout --}}
    <div class="shop-layout">

        {{-- Filters: independent from categories --}}
        <aside
            id="productFilters"
            class="filters"
            :class="{ 'open': filtersOpen }"
        >
            <div class="filters-heading">
                <div>
                    <h2>فیلتر محصولات</h2>
                    <p>نتایج را دقیق‌تر کن</p>
                </div>
                <i class="fa-solid fa-sliders" aria-hidden="true"></i>
            </div>

            <form id="filterForm" method="GET" action="{{ url('/products') }}">

                {{-- Preserve search, sorting and category --}}
                @foreach(['q', 'sort', 'category'] as $param)
                    @if(request()->filled($param))
                        <input type="hidden" name="{{ $param }}" value="{{ request($param) }}">
                    @endif
                @endforeach

                {{-- Price range --}}
                <section class="filter-section">
                    <h3 class="filter-section-title">
                        <i class="fa-solid fa-money-bill-wave" aria-hidden="true"></i>
                        محدوده قیمت
                    </h3>

                    <div class="price-inputs">
                        <label class="price-field">
                            <span>از قیمت</span>
                            <div class="price-input-wrap">
                                <input
                                    type="number"
                                    name="min_price"
                                    min="0"
                                    step="any"
                                    inputmode="decimal"
                                    placeholder="حداقل"
                                    value="{{ request('min_price') }}"
                                >
                                <span>؋</span>
                            </div>
                        </label>

                        <label class="price-field">
                            <span>تا قیمت</span>
                            <div class="price-input-wrap">
                                <input
                                    type="number"
                                    name="max_price"
                                    min="0"
                                    step="any"
                                    inputmode="decimal"
                                    placeholder="حداکثر"
                                    value="{{ request('max_price') }}"
                                >
                                <span>؋</span>
                            </div>
                        </label>
                    </div>
                </section>

                {{-- Availability and featured --}}
                <section class="filter-section">
                    <h3 class="filter-section-title">
                        <i class="fa-solid fa-list-check" aria-hidden="true"></i>
                        وضعیت محصول
                    </h3>

                    <label class="filter-option">
                        <input
                            type="checkbox"
                            name="featured"
                            value="1"
                            {{ request('featured') ? 'checked' : '' }}
                        >
                        <span class="filter-checkmark">
                            <i class="fa-solid fa-check" aria-hidden="true"></i>
                        </span>
                        <span class="filter-option-text">محصولات ویژه</span>
                    </label>

                    <label class="filter-option">
                        <input
                            type="checkbox"
                            name="in_stock"
                            value="1"
                            {{ request('in_stock') ? 'checked' : '' }}
                        >
                        <span class="filter-checkmark">
                            <i class="fa-solid fa-check" aria-hidden="true"></i>
                        </span>
                        <span class="filter-option-text">فقط محصولات موجود</span>
                    </label>
                </section>

                {{-- Actions --}}
                <div class="filter-actions">
                    <button type="submit" class="filter-apply-btn">
                        <i class="fa-solid fa-filter" aria-hidden="true"></i>
                        اعمال فیلترها
                    </button>

                    <a
                        href="{{ url('/products' . (request('q') ? '?' . http_build_query(['q' => request('q')]) : '')) }}"
                        class="filter-reset-btn"
                        aria-label="پاک کردن فیلترها"
                        title="پاک کردن فیلترها"
                    >
                        <i class="fa-solid fa-rotate-left" aria-hidden="true"></i>
                    </a>
                </div>
            </form>
        </aside>

        {{-- Products --}}
        <main class="shop-results">
            @if($products->count() > 0)
                <div class="product-grid">
                    @foreach($products as $product)
                        @include('partials.product-card', ['product' => $product])
                    @endforeach
                </div>

                {{ $products->links('partials.pagination') }}
            @else
                <div class="empty-state">
                    <i class="fa-solid fa-box-open" aria-hidden="true"></i>
                    <h3>محصولی یافت نشد</h3>
                    <p>محصولی با این مشخصات پیدا نشد. فیلترها را تغییر بده یا دوباره تلاش کن.</p>

                    <a
                        href="{{ url('/products' . (request('q') ? '?' . http_build_query(['q' => request('q')]) : '')) }}"
                        class="empty-state-btn"
                    >
                        <i class="fa-solid fa-rotate-left" aria-hidden="true"></i>
                        پاک کردن فیلترها
                    </a>
                </div>
            @endif
        </main>

    </div>
</div>
@endsection
