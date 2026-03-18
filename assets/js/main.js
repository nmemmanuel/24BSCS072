/* ============================================================
   assets/js/main.js  –  Kasozi Home Furniture
   ============================================================ */

const SITE_URL = document.querySelector('meta[name="csrf-token"]') ? 
    window.location.origin + window.location.pathname.split('/').slice(0, -1).join('/') : '';

// ---- CSRF Token ----
function getCsrf() {
    return document.querySelector('meta[name="csrf-token"]')?.content || '';
}

// ---- Toast Notification ----
function showToast(message, type = 'success') {
    let toast = document.getElementById('toast');
    if (!toast) {
        toast = document.createElement('div');
        toast.id = 'toast';
        toast.className = 'fixed bottom-6 right-6 z-50';
        document.body.appendChild(toast);
    }
    const icon = type === 'success' ? '✓' : type === 'error' ? '✗' : 'ℹ';
    const colors = {
        success: 'bg-green-500',
        error: 'bg-red-500',
        info: 'bg-blue-500'
    };
    toast.innerHTML = `
        <div class="flex items-center gap-3 ${colors[type] || 'bg-gray-800'} text-white px-5 py-4 rounded-xl shadow-2xl min-w-[280px]">
            <span class="text-lg font-bold">${icon}</span>
            <span class="text-sm font-medium">${message}</span>
        </div>`;
    toast.classList.add('show');
    setTimeout(() => toast.classList.remove('show'), 3500);
}

// ---- Update Cart Count Badge ----
function updateCartBadge(count) {
    const badge = document.getElementById('cartCount');
    if (badge) {
        badge.textContent = count;
        badge.style.transform = 'scale(1.4)';
        setTimeout(() => badge.style.transform = 'scale(1)', 300);
    }
}

// ---- Add to Cart (AJAX) ----
function addToCart(productId, variantInfo = '', quantity = 1) {
    const btn = document.querySelector(`[data-product-id="${productId}"] .add-to-cart-btn`) 
             || document.getElementById('mainAddToCart');
    if (btn) {
        btn.disabled = true;
        btn.innerHTML = `<span class="spinner"></span> Adding...`;
    }

    fetch(getSiteBase() + '/api/cart.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-Token': getCsrf()
        },
        body: JSON.stringify({ 
            action: 'add', 
            product_id: productId,
            variant_info: variantInfo,
            quantity: quantity
        })
    })
    .then(r => r.json())
    .then(data => {
        if (data.success) {
            showToast('Added to cart! 🛍️', 'success');
            updateCartBadge(data.cart_count);
        } else {
            showToast(data.message || 'Could not add to cart.', 'error');
        }
    })
    .catch(() => showToast('Network error. Try again.', 'error'))
    .finally(() => {
        if (btn) {
            btn.disabled = false;
            btn.innerHTML = `<i class="fas fa-shopping-bag"></i> Add to Cart`;
        }
    });
}

// ---- Update Cart Quantity ----
function updateCartQty(cartId, qty) {
    fetch(getSiteBase() + '/api/cart.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', 'X-CSRF-Token': getCsrf() },
        body: JSON.stringify({ action: 'update', cart_id: cartId, quantity: qty })
    })
    .then(r => r.json())
    .then(data => {
        if (data.success) {
            updateCartBadge(data.cart_count);
            // Update subtotal displays
            if (data.item_subtotal !== undefined) {
                const itemEl = document.getElementById(`item-subtotal-${cartId}`);
                if (itemEl) itemEl.textContent = 'USh ' + data.item_subtotal.toLocaleString();
            }
            if (data.cart_total !== undefined) {
                const totalEl = document.getElementById('cartTotal');
                if (totalEl) totalEl.textContent = 'USh ' + data.cart_total.toLocaleString();
                updateOrderTotal();
            }
        }
    });
}

// ---- Remove from Cart ----
function removeFromCart(cartId) {
    fetch(getSiteBase() + '/api/cart.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', 'X-CSRF-Token': getCsrf() },
        body: JSON.stringify({ action: 'remove', cart_id: cartId })
    })
    .then(r => r.json())
    .then(data => {
        if (data.success) {
            const row = document.getElementById(`cart-item-${cartId}`);
            if (row) {
                row.style.opacity = '0';
                row.style.transform = 'translateX(30px)';
                setTimeout(() => { row.remove(); checkEmptyCart(); }, 300);
            }
            updateCartBadge(data.cart_count);
            const totalEl = document.getElementById('cartTotal');
            if (totalEl) totalEl.textContent = 'USh ' + data.cart_total.toLocaleString();
            showToast('Item removed from cart.', 'info');
        }
    });
}

function checkEmptyCart() {
    const items = document.querySelectorAll('.cart-item');
    if (items.length === 0) {
        const container = document.getElementById('cartItemsContainer');
        if (container) container.innerHTML = `
            <div class="text-center py-20">
                <i class="fas fa-shopping-bag text-5xl text-gray-200 mb-4"></i>
                <h3 class="text-xl font-display text-gray-400">Your cart is empty</h3>
                <a href="/furniture_site/shop.php" class="btn-gold mt-6">Shop Now</a>
            </div>`;
    }
}

// ---- Wishlist Toggle ----
function toggleWishlist(productId, btn) {
    fetch(getSiteBase() + '/api/wishlist.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', 'X-CSRF-Token': getCsrf() },
        body: JSON.stringify({ action: 'toggle', product_id: productId })
    })
    .then(r => r.json())
    .then(data => {
        if (data.success) {
            const icon = btn.querySelector('i');
            if (data.in_wishlist) {
                icon.classList.remove('far');
                icon.classList.add('fas', 'text-red-500');
                showToast('Added to wishlist ❤️', 'success');
            } else {
                icon.classList.remove('fas', 'text-red-500');
                icon.classList.add('far');
                showToast('Removed from wishlist', 'info');
            }
        } else {
            showToast(data.message || 'Please login first.', 'error');
        }
    });
}

// ---- Delivery Fee Calculator ----
function updateDeliveryFee() {
    const district = document.getElementById('districtSelect')?.value;
    const deliveryFeeEl = document.getElementById('deliveryFeeDisplay');
    const deliveryDaysEl = document.getElementById('deliveryDaysDisplay');
    const hiddenFee = document.getElementById('deliveryFeeHidden');

    if (!district) return;

    fetch(getSiteBase() + '/api/delivery.php?district=' + encodeURIComponent(district))
    .then(r => r.json())
    .then(data => {
        if (data.success) {
            if (deliveryFeeEl) deliveryFeeEl.textContent = 'USh ' + data.fee.toLocaleString();
            if (deliveryDaysEl) deliveryDaysEl.textContent = data.days + ' day(s)';
            if (hiddenFee) hiddenFee.value = data.fee;
            updateOrderTotal();
        }
    });
}

function updateOrderTotal() {
    const subtotalEl = document.getElementById('checkoutSubtotal');
    const feeEl = document.getElementById('deliveryFeeHidden');
    const grandEl = document.getElementById('grandTotal');
    if (!subtotalEl || !grandEl) return;

    const subtotal = parseFloat(subtotalEl.dataset.value || 0);
    const fee = parseFloat(feeEl?.value || 0);
    grandEl.textContent = 'USh ' + (subtotal + fee).toLocaleString();
}

// ---- Hero Slider ----
function initSlider() {
    const slides = document.querySelectorAll('.hero-slide');
    const dots = document.querySelectorAll('.slider-dot');
    if (!slides.length) return;

    let current = 0;
    const total = slides.length;

    function goTo(n) {
        slides[current].classList.remove('active');
        if (dots[current]) dots[current].classList.remove('bg-gold', 'w-6');
        current = (n + total) % total;
        slides[current].classList.add('active');
        if (dots[current]) { dots[current].classList.add('bg-gold', 'w-6'); }
    }

    // Auto-play
    let timer = setInterval(() => goTo(current + 1), 5000);

    // Dot navigation
    dots.forEach((dot, i) => dot.addEventListener('click', () => {
        clearInterval(timer);
        goTo(i);
        timer = setInterval(() => goTo(current + 1), 5000);
    }));

    // Arrow navigation
    document.getElementById('sliderPrev')?.addEventListener('click', () => {
        clearInterval(timer);
        goTo(current - 1);
        timer = setInterval(() => goTo(current + 1), 5000);
    });
    document.getElementById('sliderNext')?.addEventListener('click', () => {
        clearInterval(timer);
        goTo(current + 1);
        timer = setInterval(() => goTo(current + 1), 5000);
    });
}

// ---- Product Image Gallery ----
function initGallery() {
    const thumbs = document.querySelectorAll('.product-thumb');
    const mainImg = document.getElementById('mainProductImg');
    if (!thumbs.length || !mainImg) return;

    thumbs.forEach(thumb => {
        thumb.addEventListener('click', () => {
            mainImg.style.opacity = '0';
            setTimeout(() => {
                mainImg.src = thumb.dataset.full;
                mainImg.style.opacity = '1';
            }, 200);
            thumbs.forEach(t => t.classList.remove('ring-2', 'ring-gold'));
            thumb.classList.add('ring-2', 'ring-gold');
        });
    });
}

// ---- Shop Filters (no-reload) ----
function initFilters() {
    const form = document.getElementById('filterForm');
    if (!form) return;

    const inputs = form.querySelectorAll('input, select');
    inputs.forEach(input => {
        input.addEventListener('change', () => {
            // Debounce
            clearTimeout(window._filterTimer);
            window._filterTimer = setTimeout(() => {
                const params = new URLSearchParams(new FormData(form));
                window.location.search = params.toString();
            }, 400);
        });
    });

    // Price slider display
    const priceMin = document.getElementById('priceMin');
    const priceMax = document.getElementById('priceMax');
    const priceMinDisplay = document.getElementById('priceMinDisplay');
    const priceMaxDisplay = document.getElementById('priceMaxDisplay');

    priceMin?.addEventListener('input', () => {
        priceMinDisplay.textContent = 'USh ' + parseInt(priceMin.value).toLocaleString();
    });
    priceMax?.addEventListener('input', () => {
        priceMaxDisplay.textContent = 'USh ' + parseInt(priceMax.value).toLocaleString();
    });
}

// ---- Variant Selection ----
function initVariants() {
    const variantBtns = document.querySelectorAll('[data-variant-id]');
    const selectedDisplay = document.getElementById('selectedVariants');
    const addCartBtn = document.getElementById('mainAddToCart');
    let selectedVariants = {};

    variantBtns.forEach(btn => {
        btn.addEventListener('click', () => {
            const type = btn.dataset.variantType;
            const id = btn.dataset.variantId;
            const value = btn.dataset.variantValue;
            const adj = parseFloat(btn.dataset.priceAdj || 0);

            // Toggle selection
            document.querySelectorAll(`[data-variant-type="${type}"]`).forEach(b => {
                b.classList.remove('ring-2', 'ring-gold', 'bg-gold/10');
            });
            btn.classList.add('ring-2', 'ring-gold', 'bg-gold/10');
            selectedVariants[type] = { id, value, adj };

            // Update price display
            updateDisplayPrice();
            if (selectedDisplay) {
                selectedDisplay.textContent = Object.entries(selectedVariants)
                    .map(([k, v]) => `${k}: ${v.value}`).join(' | ');
            }
        });
    });

    function updateDisplayPrice() {
        const baseEl = document.getElementById('productBasePrice');
        const displayEl = document.getElementById('productDisplayPrice');
        if (!baseEl || !displayEl) return;
        const base = parseFloat(baseEl.dataset.price || 0);
        const adj = Object.values(selectedVariants).reduce((sum, v) => sum + v.adj, 0);
        displayEl.textContent = 'USh ' + (base + adj).toLocaleString();
    }

    // Attach variant info to add to cart
    if (addCartBtn) {
        addCartBtn.addEventListener('click', () => {
            const variantStr = Object.entries(selectedVariants)
                .map(([k, v]) => `${k}:${v.value}`).join(',');
            const productId = addCartBtn.dataset.productId;
            const qty = parseInt(document.getElementById('qtyInput')?.value || 1);
            addToCart(productId, variantStr, qty);
        });
    }
}

// ---- Scroll Animations ----
function initScrollAnimations() {
    const observer = new IntersectionObserver(entries => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('visible');
                observer.unobserve(entry.target);
            }
        });
    }, { threshold: 0.1 });

    document.querySelectorAll('.fade-up').forEach(el => observer.observe(el));
}

// ---- Mobile Menu & Search ----
function initNav() {
    document.getElementById('mobileMenuBtn')?.addEventListener('click', () => {
        document.getElementById('mobileMenu')?.classList.toggle('hidden');
    });
    document.getElementById('searchToggle')?.addEventListener('click', () => {
        document.getElementById('searchBar')?.classList.toggle('hidden');
    });
}

// ---- Star Rating Input ----
function initStarRating() {
    const stars = document.querySelectorAll('.star-rating i');
    const input = document.getElementById('ratingInput');
    if (!stars.length) return;

    stars.forEach((star, i) => {
        star.addEventListener('mouseenter', () => {
            stars.forEach((s, j) => s.classList.toggle('hover', j <= i));
        });
        star.addEventListener('click', () => {
            const rating = i + 1;
            if (input) input.value = rating;
            stars.forEach((s, j) => {
                s.classList.toggle('active', j < rating);
                s.classList.remove('hover');
            });
        });
    });
    document.querySelector('.star-rating')?.addEventListener('mouseleave', () => {
        stars.forEach(s => s.classList.remove('hover'));
    });
}

// ---- Room Visualizer ----
function initVisualizer() {
    const canvas = document.getElementById('visualizerCanvas');
    if (!canvas) return;
    const ctx = canvas.getContext('2d');
    let roomImg = null;
    let furnitureImg = null;
    let furniturePos = { x: 100, y: 100 };
    let dragging = false;
    let offset = { x: 0, y: 0 };

    document.getElementById('roomUpload')?.addEventListener('change', e => {
        const file = e.target.files[0];
        if (!file) return;
        const reader = new FileReader();
        reader.onload = ev => {
            const img = new Image();
            img.onload = () => { roomImg = img; draw(); };
            img.src = ev.target.result;
        };
        reader.readAsDataURL(file);
    });

    document.getElementById('furnitureSelect')?.addEventListener('change', e => {
        const src = e.target.value;
        if (!src) return;
        const img = new Image();
        img.crossOrigin = 'anonymous';
        img.onload = () => { furnitureImg = img; draw(); };
        img.src = src;
    });

    function draw() {
        ctx.clearRect(0, 0, canvas.width, canvas.height);
        if (roomImg) ctx.drawImage(roomImg, 0, 0, canvas.width, canvas.height);
        if (furnitureImg) {
            ctx.globalAlpha = 0.85;
            ctx.drawImage(furnitureImg, furniturePos.x, furniturePos.y, 200, 150);
            ctx.globalAlpha = 1;
        }
    }

    canvas.addEventListener('mousedown', e => {
        const rect = canvas.getBoundingClientRect();
        const mx = e.clientX - rect.left;
        const my = e.clientY - rect.top;
        if (furnitureImg && mx >= furniturePos.x && mx <= furniturePos.x + 200
            && my >= furniturePos.y && my <= furniturePos.y + 150) {
            dragging = true;
            offset = { x: mx - furniturePos.x, y: my - furniturePos.y };
        }
    });
    canvas.addEventListener('mousemove', e => {
        if (!dragging) return;
        const rect = canvas.getBoundingClientRect();
        furniturePos.x = e.clientX - rect.left - offset.x;
        furniturePos.y = e.clientY - rect.top - offset.y;
        draw();
    });
    canvas.addEventListener('mouseup', () => dragging = false);

    document.getElementById('downloadViz')?.addEventListener('click', () => {
        const link = document.createElement('a');
        link.download = 'my-room-design.png';
        link.href = canvas.toDataURL();
        link.click();
    });
}

// ---- Helpers ----
function getSiteBase() {
    const base = document.body.dataset.siteUrl || '';
    return base || '';
}

// ---- Init All ----
document.addEventListener('DOMContentLoaded', () => {
    initSlider();
    initGallery();
    initFilters();
    initVariants();
    initScrollAnimations();
    initNav();
    initStarRating();
    initVisualizer();

    // Sticky nav shadow
    window.addEventListener('scroll', () => {
        const nav = document.getElementById('mainNav');
        if (nav) nav.classList.toggle('shadow-lg', window.scrollY > 10);
    });

    // Set site base for API calls
    document.body.dataset.siteUrl = document.querySelector('link[rel="canonical"]')?.href?.replace(/\/$/, '') || '';
});
