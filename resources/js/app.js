import './bootstrap';
import Alpine from 'alpinejs';
import { createIcons, icons } from 'lucide';
import Swiper from 'swiper';
import { Navigation, Pagination, Autoplay } from 'swiper/modules';
import 'swiper/css';
import 'swiper/css/navigation';
import 'swiper/css/pagination';

window.Alpine = Alpine;
window.Swiper = Swiper;
window.SwiperModules = { Navigation, Pagination, Autoplay };

// Global Toast & Cart Notification Store
document.addEventListener('alpine:init', () => {
    Alpine.store('cart', {
        count: 0,
        subtotal: 0,
        drawerOpen: false,
        loading: false,

        async init() {
            await this.refresh();
        },

        async refresh() {
            try {
                const res = await fetch('/api/cart/summary');
                if (res.ok) {
                    const data = await res.json();
                    this.count = data.count || 0;
                    this.subtotal = data.subtotal || 0;
                }
            } catch (err) {
                console.error('Failed to load cart summary', err);
            }
        },

        openDrawer() {
            this.drawerOpen = true;
            window.dispatchEvent(new CustomEvent('load-cart-drawer'));
        },

        closeDrawer() {
            this.drawerOpen = false;
        },

        async add(productId, quantity = 1, variantId = null) {
            this.loading = true;
            try {
                const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
                const res = await fetch('/api/cart/add', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': token,
                        'Accept': 'application/json',
                    },
                    body: JSON.stringify({
                        product_id: productId,
                        quantity: quantity,
                        variant_id: variantId,
                    }),
                });

                const data = await res.json();
                if (res.ok && data.success) {
                    this.count = data.cart_count;
                    this.subtotal = data.cart_subtotal;
                    this.openDrawer();
                    Alpine.store('toast').show(data.message || 'Added to your cart!', 'success');
                } else {
                    Alpine.store('toast').show(data.message || 'Unable to add item', 'error');
                }
            } catch (err) {
                Alpine.store('toast').show('Network error while adding to cart', 'error');
            } finally {
                this.loading = false;
            }
        },

        async updateItem(itemId, quantity) {
            if (quantity <= 0) {
                return this.removeItem(itemId);
            }
            this.loading = true;
            try {
                const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
                const res = await fetch('/api/cart/update', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': token,
                        'Accept': 'application/json',
                    },
                    body: JSON.stringify({
                        item_id: itemId,
                        quantity: quantity,
                    }),
                });

                const data = await res.json();
                if (data.success) {
                    this.count = data.cart_count;
                    this.subtotal = data.cart_subtotal;
                    window.dispatchEvent(new CustomEvent('load-cart-drawer'));
                    Alpine.store('toast').show('Quantity updated', 'success');
                } else {
                    Alpine.store('toast').show(data.message || 'Unable to update quantity', 'error');
                }
            } catch (err) {
                console.error(err);
                Alpine.store('toast').show('Error updating quantity', 'error');
            } finally {
                this.loading = false;
            }
        },

        async removeItem(itemId) {
            this.loading = true;
            try {
                const res = await fetch(`/cart/remove/${itemId}`, {
                    headers: { 'Accept': 'application/json' }
                });
                const data = await res.json();
                if (data.success) {
                    this.count = data.cart_count;
                    this.subtotal = data.cart_subtotal;
                    window.dispatchEvent(new CustomEvent('load-cart-drawer'));
                    Alpine.store('toast').show('Item removed from basket', 'info');
                } else {
                    Alpine.store('toast').show('Unable to remove item', 'error');
                }
            } catch (err) {
                console.error(err);
                Alpine.store('toast').show('Error removing item', 'error');
            } finally {
                this.loading = false;
            }
        }
    });

    window.updateCartItemQty = function(itemId, qty) {
        if (Alpine && Alpine.store('cart')) {
            Alpine.store('cart').updateItem(itemId, qty);
        }
    };

    window.removeCartItem = function(itemId) {
        if (Alpine && Alpine.store('cart')) {
            Alpine.store('cart').removeItem(itemId);
        }
    };

    Alpine.store('toast', {
        messages: [],
        show(message, type = 'success') {
            const id = Date.now();
            this.messages.push({ id, message, type });
            setTimeout(() => {
                this.remove(id);
            }, 4000);
        },
        remove(id) {
            this.messages = this.messages.filter(m => m.id !== id);
        }
    });

    Alpine.store('wishlist', {
        async toggle(productId) {
            try {
                const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
                const res = await fetch('/api/wishlist/toggle', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': token,
                        'Accept': 'application/json',
                    },
                    body: JSON.stringify({ product_id: productId }),
                });
                const data = await res.json();
                Alpine.store('toast').show(data.message, data.status ? 'success' : 'info');
            } catch (err) {
                Alpine.store('toast').show('Error updating wishlist', 'error');
            }
        }
    });

    Alpine.store('compare', {
        count: window.initialCompareCount || 0,
        async add(productId) {
            try {
                const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
                const res = await fetch('/api/compare/add', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': token,
                        'Accept': 'application/json',
                    },
                    body: JSON.stringify({ product_id: productId }),
                });
                const data = await res.json();
                if (res.ok && data.success) {
                    this.count = data.count;
                    Alpine.store('toast').show(data.message, 'success');
                } else {
                    Alpine.store('toast').show(data.message || 'Unable to add to compare', 'error');
                }
            } catch (err) {
                Alpine.store('toast').show('Error adding to compare', 'error');
            }
        }
    });
    Alpine.store('quickView', {
        open: false,
        loading: false,
        product: null,
        quantity: 1,
        async openQuickView(id) {
            this.loading = true;
            this.open = true;
            this.product = null;
            this.quantity = 1;
            try {
                const res = await fetch(`/api/products/${id}/quick-view`);
                if (res.ok) {
                    this.product = await res.json();
                    setTimeout(() => {
                        if (window.refreshIcons) window.refreshIcons();
                    }, 50);
                }
            } catch(e) {
                console.error(e);
            } finally {
                this.loading = false;
            }
        },
        close() {
            this.open = false;
        },
        addToCart() {
            if (!this.product) return;
            Alpine.store('cart').add(this.product.id, this.quantity);
            this.open = false;
        }
    });
});

// Render Lucide Icons
function refreshIcons() {
    createIcons({ icons });
}

window.refreshIcons = refreshIcons;
document.addEventListener('DOMContentLoaded', () => {
    refreshIcons();
});

Alpine.start();
