<div x-data="toast" @toast.window="show($event.detail)" class="toast-container">
    <template x-for="t in toasts" :key="t.id">
        <div class="toast" :class="'toast-' + t.type" x-transition>
            <span x-text="t.message"></span>
            <button class="toast-close" @click="remove(t.id)">×</button>
        </div>
    </template>
</div>
