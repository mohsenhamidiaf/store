@props(['product'])

<article class="product-card">
    <a href="{{ url('/products/' . $product->slug) }}" class="product-image">
        @if($product->main_image)
            <img src="{{ asset('storage/' . $product->main_image) }}" alt="{{ $product->name }}" loading="lazy">
        @else
            <div class="product-image-placeholder">
                <svg width="60" height="60" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                    <rect x="3" y="3" width="18" height="18" rx="2"/>
                    <circle cx="9" cy="9" r="2"/>
                    <path d="M21 15l-5-5L5 21"/>
                </svg>
            </div>
        @endif

        @if($product->has_discount)
            <span class="badge badge-sale">{{ $product->discount_percent }}٪</span>
        @elseif($product->stock === 0)
            <span class="badge badge-out">ناموجود</span>
        @endif
    </a>

    <div class="product-body">
        @if($product->category)
            <span class="product-category">{{ $product->category->name }}</span>
        @endif

        <a href="{{ url('/products/' . $product->slug) }}" class="product-title">
            {{ $product->name }}
        </a>

        <div class="product-footer">
            <div class="price">
                @if($product->has_discount)
                    <span class="price-old">{{ number_format($product->price) }} ؋</span>
                    <span class="price-current price-sale">{{ number_format($product->sale_price) }} <span class="currency">؋</span></span>
                @else
                    <span class="price-current">{{ number_format($product->price) }} <span class="currency">؋</span></span>
                @endif
            </div>

            <button
                class="add-btn"
                @click="$store.cart.add({{ $product->id }})"
                @if($product->stock === 0) disabled @endif
                aria-label="افزودن به سبد"
            >
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round">
                    <line x1="12" y1="5" x2="12" y2="19"/>
                    <line x1="5" y1="12" x2="19" y2="12"/>
                </svg>
            </button>
        </div>
    </div>
</article>

