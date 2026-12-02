
<div id="toast-container" class="toast-container"></div>

<style>
.toast-container {
    position: fixed;
    top: 50%;
    left: 50%;
    right: auto;
    transform: translate(-50%, -50%);
    z-index: 999999;
    width: min(390px, calc(100% - 30px));
    display: flex;
    flex-direction: column;
    gap: 12px;
    pointer-events: none;
}

.toast {
    --toast-color: #6366f1;
    position: relative;
    display: flex;
    align-items: center;
    gap: 13px;
    padding: 16px;
    overflow: hidden;
    border-radius: 17px;
    background: rgba(255,255,255,.96);
    color: #1f2937;
    box-shadow: 0 12px 35px rgba(0,0,0,.16);
    border: 1px solid rgba(255,255,255,.7);
    pointer-events: auto;
    animation: toastIn .45s cubic-bezier(.2,.8,.2,1);
    backdrop-filter: blur(15px);
    box-shadow: 1px 12px 14px rgba(0,0,0,0.3);
}

.toast.success { --toast-color: #10b981; }
.toast.error   { --toast-color: #ef4444; }
.toast.warning { --toast-color: #f59e0b; }
.toast.info    { --toast-color: #3b82f6; }

.toast-icon {
    width: 43px;
    height: 43px;
    flex-shrink: 0;
    display: grid;
    place-items: center;
    border-radius: 14px;
    color: white;
    background: linear-gradient(135deg, var(--toast-color), #8b5cf6);
    font-size: 23px;
    font-weight: bold;
    box-shadow: 0 5px 14px color-mix(in srgb, var(--toast-color) 35%, transparent);
}

.toast-body {
    flex: 1;
    min-width: 0;
}

.toast-title {
    font-size: 14px;
    font-weight: 800;
    margin-bottom: 4px;
}

.toast-message {
    font-size: 13px;
    line-height: 1.7;
    overflow-wrap: anywhere;
}

.toast-close {
    border: none;
    background: transparent;
    color: #9ca3af;
    font-size: 23px;
    cursor: pointer;
    padding: 0 3px;
}

.toast-close:hover { color: #111827; }

.toast-progress {
    position: absolute;
    bottom: 0;
    right: 0;
    height: 3px;
    width: 100%;
    background: var(--toast-color);
    transform-origin: right;
    animation: toastProgress var(--toast-duration) linear forwards;
}

.toast.removing {
    animation: toastOut .3s ease forwards;
}

@keyframes toastIn {
    from { opacity: 0; transform: translateX(45px) scale(.94); }
    to { opacity: 1; transform: translateX(0) scale(1); }
}

@keyframes toastOut {
    to { opacity: 0; transform: translateX(45px) scale(.94); }
}

@keyframes toastProgress {
    to { transform: scaleX(0); }
}

@media (max-width: 480px) {
    .toast-container {
        top: 50%;
        left: 50%;
        right: auto;
        transform: translate(-50%, -50%);
        width: calc(100% - 30px);
    }
}
</style>

<script>
(function () {
    if (window.showToast) return;

    const container = document.getElementById('toast-container');

    const settings = {
        success: { title: 'عملیات موفق', icon: '✓' },
        error:   { title: 'خطا!', icon: '✕' },
        warning: { title: 'توجه!', icon: '!' },
        info:    { title: 'اطلاع‌رسانی', icon: 'i' }
    };

    window.showToast = function (message, type = 'info', duration = 5000) {
        if (!container) return;

        type = settings[type] ? type : 'info';

        const toast = document.createElement('div');
        toast.className = 'toast ' + type;
        toast.style.setProperty('--toast-duration', duration + 'ms');

        const icon = document.createElement('div');
        icon.className = 'toast-icon';
        icon.textContent = settings[type].icon;

        const body = document.createElement('div');
        body.className = 'toast-body';

        const title = document.createElement('div');
        title.className = 'toast-title';
        title.textContent = settings[type].title;

        const text = document.createElement('div');
        text.className = 'toast-message';
        text.textContent = String(message);

        body.append(title, text);

        const close = document.createElement('button');
        close.className = 'toast-close';
        close.type = 'button';
        close.textContent = '×';
        close.setAttribute('aria-label', 'بستن اعلان');

        const progress = document.createElement('div');
        progress.className = 'toast-progress';

        toast.append(icon, body, close, progress);
        container.appendChild(toast);

        let timer;

        function removeToast() {
            if (toast.classList.contains('removing')) return;
            clearTimeout(timer);
            toast.classList.add('removing');
            setTimeout(() => toast.remove(), 300);
        }

        close.addEventListener('click', removeToast);
        timer = setTimeout(removeToast, duration);

        return toast;
    };
})();
</script>

@if(session('success'))
    <script>
        showToast(@json(session('success')), 'success');
    </script>
@endif

@if(session('error'))
    <script>
        showToast(@json(session('error')), 'error');
    </script>
@endif

@if(session('warning'))
    <script>
        showToast(@json(session('warning')), 'warning');
    </script>
@endif

@if(session('info'))
    <script>
        showToast(@json(session('info')), 'info');
    </script>
@endif
