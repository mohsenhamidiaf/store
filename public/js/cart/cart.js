document.addEventListener('alpine:init', () => {
    Alpine.data('cartPage', (initialItems, initialCoupon, shippingCost) => ({
        items: Array.isArray(initialItems) ? initialItems : [],
        coupon: initialCoupon || null,
        shippingCost: Number(shippingCost) || 0,
        updating: {},
        couponInput: '',
        couponLoading: false,
        clearing: false,

        get subtotal() {
            return this.items.reduce((sum, item) => {
                return sum + (Number(item.price) || 0) * (Number(item.qty) || 0);
            }, 0);
        },

        get count() {
            return this.items.reduce((sum, item) => {
                return sum + (Number(item.qty) || 0);
            }, 0);
        },

        get discount() {
            if (!this.coupon) return 0;
            const value = Number(this.coupon.value) || 0;
            if (this.coupon.type === 'percent') {
                return Math.min(this.subtotal, Math.floor(this.subtotal * value / 100));
            }
            return Math.min(value, this.subtotal);
        },

        get total() {
            return Math.max(0, this.subtotal + this.shippingCost - this.discount);
        },

        formatPrice(price) {
            return new Intl.NumberFormat('en-US', {
                maximumFractionDigits: 2
            }).format(Number(price) || 0);
        },

        toast(message, type = 'info') {
            window.dispatchEvent(
                new CustomEvent('toast', {
                    detail: { message, type }
                })
            );
        },

        updateCartStore(count) {
            if (window.Alpine && typeof window.Alpine.store === 'function') {
                const store = window.Alpine.store('cart');
                if (store) {
                    store.count = Number(count) || 0;
                }
            }
        },

        async sendRequest(url, body = null) {
            const headers = { 'Accept': 'application/json' };
            const csrfToken = window.__CSRF__ || document.querySelector('meta[name="csrf-token"]')?.content || '';
            if (csrfToken) {
                headers['X-CSRF-TOKEN'] = csrfToken;
            }
            const options = { method: 'POST', headers };
            if (body !== null) {
                headers['Content-Type'] = 'application/json';
                options.body = JSON.stringify(body);
            }
            const response = await fetch(url, options);
            let data;
            try {
                data = await response.json();
            } catch {
                throw new Error('پاسخ سرور قابل خواندن نیست. وضعیت HTTP: ' + response.status);
            }
            if (!response.ok) {
                throw new Error(data.message || 'خطای سرور: ' + response.status);
            }
            return data;
        },

        async updateQty(item, newQty) {
            newQty = Number(newQty);
            if (!Number.isInteger(newQty) || newQty < 1) return;
            if (newQty > Number(item.stock)) {
                this.toast('موجودی کافی نیست. حداکثر: ' + item.stock, 'error');
                return;
            }
            if (this.updating[item.id]) return;
            this.updating[item.id] = true;
            try {
                const data = await this.sendRequest('/cart/update', {
                    product_id: item.id,
                    quantity: newQty
                });
                if (!data.success) {
                    this.toast(data.message || 'تغییر تعداد انجام نشد.', 'error');
                    return;
                }
                item.qty = newQty;
                this.updateCartStore(data.count !== undefined ? data.count : this.count);
                this.toast(data.message || 'تعداد محصول به‌روز شد.', 'success');
            } catch (error) {
                this.toast(error.message || 'خطا در ارتباط با سرور.', 'error');
            } finally {
                this.updating[item.id] = false;
            }
        },

        async removeItem(item) {
            if (this.updating[item.id]) return;
            if (!window.confirm('این محصول از سبد حذف شود؟')) return;
            this.updating[item.id] = true;
            try {
                const data = await this.sendRequest('/cart/remove', { product_id: item.id });
                if (!data.success) {
                    this.toast(data.message || 'حذف محصول انجام نشد.', 'error');
                    return;
                }
                this.items = this.items.filter(current => current.id !== item.id);
                this.updateCartStore(data.count !== undefined ? data.count : this.count);
                this.toast(data.message || 'محصول از سبد حذف شد.', 'success');
            } catch (error) {
                this.toast(error.message || 'خطا در ارتباط با سرور.', 'error');
            } finally {
                this.updating[item.id] = false;
            }
        },

        async clearCart() {
            if (this.clearing) return;
            if (!window.confirm('سبد خرید کامل خالی شود؟')) return;
            this.clearing = true;
            try {
                const data = await this.sendRequest('/cart/clear');
                if (!data.success) {
                    this.toast(data.message || 'خالی‌کردن سبد انجام نشد.', 'error');
                    return;
                }
                this.items = [];
                this.coupon = null;
                this.couponInput = '';
                this.updateCartStore(0);
                this.toast(data.message || 'سبد خرید خالی شد.', 'success');
            } catch (error) {
                this.toast(error.message || 'خطا در ارتباط با سرور.', 'error');
            } finally {
                this.clearing = false;
            }
        },

        async applyCoupon() {
            const code = this.couponInput.trim();
            if (!code || this.couponLoading) return;
            this.couponLoading = true;
            try {
                const data = await this.sendRequest('/cart/coupon', { code: code });
                if (!data.success) {
                    this.toast(data.message || 'کد تخفیف نامعتبر است.', 'error');
                    return;
                }
                this.coupon = data.coupon || null;
                this.couponInput = '';
                this.toast(data.message || 'کد تخفیف اعمال شد.', 'success');
            } catch (error) {
                this.toast(error.message || 'خطا در ارتباط با سرور.', 'error');
            } finally {
                this.couponLoading = false;
            }
        },

        async removeCoupon() {
            try {
                const data = await this.sendRequest('/cart/coupon/remove');
                if (data.success === false) {
                    this.toast(data.message || 'حذف کد تخفیف انجام نشد.', 'error');
                    return;
                }
                this.coupon = null;
                this.toast(data.message || 'کد تخفیف حذف شد.', 'info');
            } catch (error) {
                this.toast(error.message || 'خطا در ارتباط با سرور.', 'error');
            }
        }
    }));
});
