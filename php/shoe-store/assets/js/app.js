class ShoeStoreApp {
    constructor() {
        this.cart = this.getCart();
        this.init();
    }
    
    init() {
        this.bindEvents();
        this.updateCartCount();
        this.initScrollAnimations();
        this.loadProducts();
    }
    
    bindEvents() {
        // Добавление в корзину
        document.addEventListener('click', (e) => {
            if (e.target.matches('.add-to-cart')) {
                e.preventDefault();
                const productId = e.target.dataset.productId;
                const sizeBtn = e.target.closest('.product-card').querySelector('.size-btn.active');
                const size = sizeBtn ? sizeBtn.dataset.size : null;
                
                if (size) {
                    this.addToCart(productId, parseFloat(size));
                } else {
                    this.showNotification('Выберите размер!', 'error');
                }
            }
            
            // Выбор размера
            if (e.target.matches('.size-btn:not(.disabled)')) {
                e.target.closest('.size-selector').querySelectorAll('.size-btn').forEach(btn => 
                    btn.classList.remove('active')
                );
                e.target.classList.add('active');
            }
            
            // Фильтры
            document.querySelectorAll('.filter-select, #search').forEach(el => {
                el.addEventListener('change', () => this.debounce(this.applyFilters, 300));
                el.addEventListener('input', () => this.debounce(this.applyFilters, 500));
            });
        });
        
        // Smooth scroll для ссылок
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                document.querySelector(this.getAttribute('href')).scrollIntoView({
                    behavior: 'smooth'
                });
            });
        });
    }
    
    debounce(func, wait) {
        let timeout;
        return function executedFunction(...args) {
            const later = () => {
                clearTimeout(timeout);
                func(...args);
            };
            clearTimeout(timeout);
            timeout = setTimeout(later, wait);
        };
    }
    
    initScrollAnimations() {
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.style.opacity = '1';
                    entry.target.style.transform = 'translateY(0)';
                }
            });
        }, { threshold: 0.1 });
        
        document.querySelectorAll('.product-card, .filters').forEach(el => {
            el.style.opacity = '0';
            el.style.transform = 'translateY(50px)';
            el.style.transition = 'all 0.6s cubic-bezier(0.4, 0, 0.2, 1)';
            observer.observe(el);
        });
    }
    
    getCart() {
        const cart = localStorage.getItem('shoe_cart');
        return cart ? JSON.parse(cart) : {
            cart_id: this.generateId(),
            items: []
        };
    }
    
    saveCart(cart) {
    localStorage.setItem('shoe_cart', JSON.stringify(cart));
    this.cart = cart;
    this.updateCartCount();
    this.syncCartWithServer(); // всегда синхронизируем
}

async syncCartWithServer() {
    try {
        await fetch('api/cart.php', {           // БЕЗ начального /
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({
                action: 'sync',
                items: this.cart.items
            })
        });
    } catch (e) {
        console.warn('Ошибка синхронизации корзины', e);
    }
}



    
    generateId() {
        return 'xxxxxxxx-xxxx-4xxx-yxxx-xxxxxxxxxxxx'.replace(/[xy]/g, c => {
            const r = Math.random() * 16 | 0;
            const v = c == 'x' ? r : (r & 0x3 | 0x8);
            return v.toString(16);
        });
    }
    
    isLoggedIn() {
        return !!document.body.dataset.userId;
    }
    
    async addToCart(productId, size, quantity = 1) {
        const itemIndex = this.cart.items.findIndex(item => 
            item.product_id == productId && item.size == size
        );
        
        if (itemIndex > -1) {
            this.cart.items[itemIndex].quantity += quantity;
        } else {
            this.cart.items.push({ product_id: productId, size, quantity });
        }
        
        this.saveCart(this.cart);
        
        this.showNotification('Товар добавлен в корзину! 🛒', 'success');
        
        // Анимация кнопки
        const btn = event.target.closest('.add-to-cart');
        btn.innerHTML = '<div class="loading"></div> Добавлено!';
        btn.style.background = 'linear-gradient(135deg, #48bb78, #38a169)';
        setTimeout(() => {
            btn.innerHTML = '<i class="fas fa-shopping-bag"></i> В корзину';
            btn.style.background = '';
        }, 1500);
    }
    
    updateCartCount() {
    const el = document.querySelector('.cart-count');
    if (!el) return;
    el.classList.remove('bounce');
    void el.offsetWidth; // перезапуск анимации
    el.classList.add('bounce');
}

    
    async loadProducts(filters = {}) {
    const grid = document.getElementById('product-grid');
    if (!grid) return;

    grid.innerHTML = `
        <div style="grid-column: 1/-1; text-align: center; padding: 4rem;">
            <div class="loading" style="width: 60px; height: 60px; margin: 0 auto 2rem;"></div>
            <p>Загружаем лучшие модели...</p>
        </div>
    `;

    const params = new URLSearchParams(filters);

    // ВАЖНО: путь без начального / если сайт в подпапке
    const response = await fetch('api/products.php?' + params.toString());

    // Если сервер ответил не 200 – покажем ошибку
    if (!response.ok) {
        grid.innerHTML = `
            <div style="grid-column: 1/-1; text-align: center; padding: 4rem; color: var(--text-light);">
                <i class="fas fa-exclamation-triangle" style="font-size: 4rem; margin-bottom: 1rem;"></i>
                <h3>Ошибка загрузки товаров (код ${response.status})</h3>
                <p>Попробуйте обновить страницу</p>
            </div>
        `;
        return;
    }

    // Если JSON корректен, ошибки быть не должно
    const products = await response.json();
    this.renderProducts(products);
}

    
    applyFilters() {
        const filters = {
            category: document.querySelector('#category')?.value || '',
            brand: document.querySelector('#brand')?.value || '',
            min_price: document.querySelector('#min_price')?.value || '',
            max_price: document.querySelector('#max_price')?.value || '',
            search: document.querySelector('#search')?.value || ''
        };
        
        // Убираем пустые фильтры
        Object.keys(filters).forEach(key => {
            if (!filters[key]) delete filters[key];
        });
        
        this.loadProducts(filters);
    }
    
    renderProducts(products) {
    const container = document.getElementById('product-grid');
    if (!container) return;

    if (!Array.isArray(products) || products.length === 0) {
        container.innerHTML = `
            <div style="grid-column: 1/-1; text-align: center; padding: 6rem 2rem; color: var(--text-light);">
                <i class="fas fa-search" style="font-size: 6rem; margin-bottom: 2rem; opacity: 0.5;"></i>
                <h2 style="font-size: 2.5rem; margin-bottom: 1rem;">Ничего не найдено</h2>
                <p style="font-size: 1.2rem; margin-bottom: 2rem;">Попробуйте изменить фильтры поиска</p>
            </div>
        `;
        return;
    }

    container.innerHTML = products.map(p => {
        const images = Array.isArray(p.images) ? p.images : [];
        const img = images[0] || 'assets/images/placeholder.jpg';
        const sizes = Array.isArray(p.sizes) ? p.sizes : [];
        const availableSizes = sizes.filter(s => Number(s.quantity) > 0);
        const price = Number(p.price) || 0;

        return `
            <div class="product-card">
                <div style="position: relative; overflow: hidden;">
                    <img src="${img}" class="product-image" alt="${p.name || ''}" loading="lazy">
                    <div class="product-badge">${p.category || ''}</div>
                </div>
                <div class="product-info">
                    <div class="product-title">${p.name || ''}</div>
                    <div class="product-meta">
                        <span>${p.brand || ''}</span>
                        <span>${p.color || ''}</span>
                    </div>
                    <div class="product-price">${price.toLocaleString('ru-RU')} ₽</div>
                    <div class="size-selector">
                        ${
                            availableSizes.length
                                ? availableSizes.map(s => `
                                    <button class="size-btn" data-size="${s.size}">
                                        ${s.size}<span style="font-size: .8rem; opacity:.7;"> (${s.quantity})</span>
                                    </button>
                                  `).join('')
                                : '<span style="grid-column:1/-1;color:#e53e3e;">Нет размеров в наличии</span>'
                        }
                    </div>
                    <button class="add-to-cart" data-product-id="${p.id}" ${availableSizes.length ? '' : 'disabled'}>
                        <i class="fas fa-shopping-bag"></i>
                        ${availableSizes.length ? 'Добавить в корзину' : 'Нет в наличии'}
                    </button>
                </div>
            </div>
        `;
    }).join('');
}

    
    
    
    showNotification(message, type = 'success') {
        // Создаем уведомление
        const notification = document.createElement('div');
        notification.className = `success-message ${type}`;
        notification.innerHTML = `
            <i class="fas ${type === 'success' ? 'fa-check-circle' : 'fa-exclamation-circle'}"></i>
            ${message}
        `;
        notification.style.cssText = `
            position: fixed;
            top: 100px;
            right: 20px;
            z-index: 10000;
            max-width: 400px;
            transform: translateX(400px);
            animation: slideInRight 0.4s cubic-bezier(0.4, 0, 0.2, 1) forwards;
        `;
        
        document.body.appendChild(notification);
        
        setTimeout(() => {
            notification.style.animation = 'slideOutRight 0.4s cubic-bezier(0.4, 0, 0.2, 1) forwards';
            setTimeout(() => notification.remove(), 400);
        }, 3000);
    }
}

// Глобальные стили для уведомлений
const style = document.createElement('style');
style.textContent = `
    @keyframes slideInRight {
        from { transform: translateX(400px); opacity: 0; }
        to { transform: translateX(0); opacity: 1; }
    }
    @keyframes slideOutRight {
        from { transform: translateX(0); opacity: 1; }
        to { transform: translateX(400px); opacity: 0; }
    }
`;
document.head.appendChild(style);

// Инициализация при загрузке
document.addEventListener('DOMContentLoaded', () => {
    window.app = new ShoeStoreApp();
    
    // Устанавливаем userId если авторизован
    const userMeta = document.querySelector('meta[name="user-id"]');
    if (userMeta) {
        document.body.dataset.userId = userMeta.content;
    }
});
