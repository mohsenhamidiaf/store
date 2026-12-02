/* ============================================================
   Alpine stores و کامپوننت‌ها
   ============================================================ */
document.addEventListener('alpine:init', () => {

  // ------- سبد خرید -------
  Alpine.store('cart', {
    count: window.__INITIAL_CART_COUNT__ ?? 0,

    async add(productId, quantity = 1) {
      try {
        const res = await fetch('/cart/add', {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json',
            'Accept': 'application/json',
            'X-CSRF-TOKEN': window.__CSRF__,
          },
          body: JSON.stringify({ product_id: productId, quantity }),
        });
        const data = await res.json();
        if (data.success) {
          this.count = data.count;
          this.notify(data.message || 'به سبد خرید اضافه شد', 'success');
        } else {
          this.notify(data.message || 'خطا در افزودن', 'error');
        }
      } catch (e) {
        this.notify('خطا در ارتباط با سرور', 'error');
      }
    },

    notify(message, type = 'info') {
      if(typeof window.showToast === 'function') {
        window.showToast('message', type);
      }
    }
  });

  // ------- کامپوننت Toast -------
  Alpine.data('toast', () => ({
    toasts: [],
    _id: 0,
    show({ message, type = 'info' }) {
      const id = ++this._id;
      this.toasts.push({ id, message, type });
      setTimeout(() => this.remove(id), 3500);
    },
    remove(id) {
      this.toasts = this.toasts.filter(t => t.id !== id);
    }
  }));

});
