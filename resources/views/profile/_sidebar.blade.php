<aside class="profile-sidebar">
    <div class="profile-user-card">
        <div class="profile-avatar">
            <i class="fa-solid fa-user"></i>
        </div>
        <div class="profile-user-name">{{ auth()->user()->name }}</div>
        <div class="profile-user-email">{{ auth()->user()->email }}</div>
    </div>

    <ul class="profile-menu">
        <li>
            <a href="{{ route('profile.index') }}" class="{{ request()->routeIs('profile.index') ? 'active' : '' }}">
                <i class="fa-solid fa-gauge"></i> داشبورد
            </a>
        </li>
        <li>
            <a href="{{ route('profile.orders') }}" class="{{ request()->routeIs('profile.orders*') ? 'active' : '' }}">
                <i class="fa-solid fa-box"></i> سفارش‌های من
            </a>
        </li>
        <li>
            <a href="{{ route('profile.addresses') }}" class="{{ request()->routeIs('profile.addresses*') ? 'active' : '' }}">
                <i class="fa-solid fa-location-dot"></i> آدرس‌های من
            </a>
        </li>
        <li>
            <a href="{{ route('profile.index') }}#account" class="">
                <i class="fa-solid fa-user-pen"></i> اطلاعات حساب
            </a>
        </li>

        @if(auth()->user()->isAdmin())
            <div class="profile-menu-divider"></div>
            <li>
                <a href="{{ url('/admin') }}" style="color:var(--primary); font-weight:700;">
                    <i class="fa-solid fa-shield-halved"></i> پنل مدیریت
                </a>
            </li>
        @endif

        <div class="profile-menu-divider"></div>
        <li>
            <button type="button" class="logout" onclick="logoutFromProfile()">
                <i class="fa-solid fa-right-from-bracket"></i> خروج
            </button>
        </li>
    </ul>
</aside>

@push('scripts')
<script>
async function logoutFromProfile() {
    if (!confirm('از حساب خود خارج می‌شوید؟')) return;
    try {
        const res = await fetch('{{ route('logout') }}', {
            method: 'POST',
            headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': window.__CSRF__ },
        });
        const data = await res.json();
        if (data.success) {
            window.location.href = data.redirect;
        }
    } catch (e) {}
}
</script>
@endpush

