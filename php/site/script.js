// script.js - Фронтенд логика

// Добавление в корзину
function addToCart(productId) {
    const size = document.getElementById(`size-${productId}`).value.split(' ')[0]; // Берём размер
    fetch('api.php?action=add_to_cart', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ product_id: productId, size: size, quantity: 1 })
    }).then(() => alert('Добавлено!'));
}

// Обновление количества в корзине
function updateQuantity(itemId, quantity) {
    fetch('api.php?action=update_cart', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ item_id: itemId, quantity: quantity })
    });
}

// Удаление из корзины
function removeFromCart(itemId) {
    fetch('api.php?action=remove_from_cart', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ item_id: itemId })
    }).then(() => location.reload());
}

// Оформление заказа (заглушка)
function checkout() {
    alert('Заказ оформлен!');
}