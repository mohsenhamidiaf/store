@extends('layouts.app')

@section('title', __('products.page_title'))

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/products/index.css') }}">
@endpush

@section('content')
<div class="container shop-page" x-data="{ filtersOpen: false }">

    {{-- Breadcrumb --}}
    <nav class="shop-breadcrumb" aria-label="{{ __('products.breadcrumb_home') }}">
        <a href="{{ url('/') }}">{{ __('products.breadcrumb_home') }}</a>
        <i class="fa-solid fa-chevron-left fa-xs" aria-hidden="true"></i>
        <span>{{ __('products.title')}}</span>
    </nav>

    {{-- Categories: separate, compact section --}}
    <section class="category-panel" aria-label="دسته‌بندی محصولات">
        <div class="category-panel-heading">
            <div>
                <h2>{{ __('products.category_heading') }}</h2>
                <p>{{ __('products.category_hint') }}</p>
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
                <span>{{ __('products.all') }}</span>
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
                    <span>{{ 
                            data_get($cat->name, app()->getLocale())
                                ?: data_get($cat->name, 'fa')
                                ?: data_get($cat->name, 'en') 
                            }}
                    </span>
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
                        <span>
                            {{ 
                                data_get($child->name, app()->getLocale())
                                    ?: data_get($child->name, 'fa')
                                    ?: data_get($child->name, 'en');
                            }}
                        </span>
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
                <span>{{ __('products.filter') }}</span>
                <i
                    class="fa-solid fa-chevron-down filter-toggle-arrow"
                    :class="{ 'rotated': filtersOpen }"
                    aria-hidden="true"
                ></i>
            </button>

            <span class="result-count">
                <b>{{ number_format($products->total()) }}</b>
                {{ __('products.result_count') }}
            </span>
        </div>

        <form method="GET" action="{{ url('/products') }}" class="sort-form">
            @foreach(request()->except('sort', 'page') as $key => $val)
                @if(is_scalar($val) && filled($val))
                    <input type="hidden" name="{{ $key }}" value="{{ $val }}">
                @endif
            @endforeach

            <label for="productSort" class="sort-label">{{ __('products.sort')}}</label>

            <select id="productSort" name="sort" class="sort-select"
                    onchange="this.form.submit()">
                <option value="newest" {{ request('sort', 'newest') === 'newest' ? 'selected' : '' }}>
                    {{ __('products.newest') }}
                </option>
                <option value="price_asc" {{ request('sort') === 'price_asc' ? 'selected' : '' }}>
                    {{ __('products.cheapest') }}
                </option>
                <option value="price_desc" {{ request('sort') === 'price_desc' ? 'selected' : '' }}>
                    {{ __('products.most_expensive') }}
                </option>
                <option value="popular" {{ request('sort') === 'popular' ? 'selected' : '' }}>
                    {{ __('products.most_popular') }}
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
                    <h2>{{ __('products.filter')}}</h2>
                    <p>{{ __('products.filter_hint') }}</p>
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
                        {{ __('products.price_range') }}
                    </h3>

                    <div class="price-inputs">
                        <label class="price-field">
                            <span>{{ __('products.min_price') }}</span>
                            <div class="price-input-wrap">
                                <input
                                    type="number"
                                    name="min_price"
                                    min="0"
                                    step="any"
                                    inputmode="decimal"
                                    placeholder="{{ __('products.minimum') }}"
                                    value="{{ request('min_price') }}"
                                >
                                <span>{{ __('products.currency') }}</span>
                            </div>
                        </label>

                        <label class="price-field">
                            <span>{{ __('products.max_price') }}</span>
                            <div class="price-input-wrap">
                                <input
                                    type="number"
                                    name="max_price"
                                    min="0"
                                    step="any"
                                    inputmode="decimal"
                                    placeholder="{{ __('maximum')}}"
                                    value="{{ request('max_price') }}"
                                >
                                <span>{{ __('products.currency')}}</span>
                            </div>
                        </label>
                    </div>
                </section>

                {{-- Availability and featured --}}
                <section class="filter-section">
                    <h3 class="filter-section-title">
                        <i class="fa-solid fa-list-check" aria-hidden="true"></i>
                        {{ __('products.availability') }}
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
                        <span class="filter-option-text">{{ __('products.featured_poducts') }}</span>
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
                        <span class="filter-option-text">{{ __('products.in_stock_only') }}</span>
                    </label>
                </section>

                {{-- Actions --}}
                <div class="filter-actions">
                    <button type="submit" class="filter-apply-btn">
                        <i class="fa-solid fa-filter" aria-hidden="true"></i>
                        {{ __('products.apply_filters') }}
                    </button>

                    <a
                        href="{{ url('/products' . (request('q') ? '?' . http_build_query(['q' => request('q')]) : '')) }}"
                        class="filter-reset-btn"
                        aria-label="{{ __('products.clear_filters')}}"
                        title="{{ __('products.clear_filters')}}"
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
                    <h3>{{ __('products.not_found') }}</h3>
                    <p>{{ __('products.no_matching_products') }}</p>

                    <a
                        href="{{ url('/products' . (request('q') ? '?' . http_build_query(['q' => request('q')]) : '')) }}"
                        class="empty-state-btn"
                    >
                        <i class="fa-solid fa-rotate-left" aria-hidden="true"></i>
                        {{ __('products.clear_filters')}}
                    </a>
                </div>
            @endif
        </main>

    </div>
</div>
@endsection
