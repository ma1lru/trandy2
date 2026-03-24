// Обновление корзины через AJAX
document.addEventListener('DOMContentLoaded', function() {
    updateCartCount();
    
    // Добавление в корзину
    document.querySelectorAll('.add-to-cart').forEach(btn => {
        btn.addEventListener('click', addToCart);
    });
    
    // Управление количеством в корзине
    document.querySelectorAll('.quantity-btn').forEach(btn => {
        btn.addEventListener('click', updateQuantity);
    });
    
    document.querySelectorAll('.quantity-input').forEach(input => {
        input.addEventListener('change', updateQuantityInput);
    });
    
    // Удаление из корзины
    document.querySelectorAll('.cart-item-remove').forEach(btn => {
        btn.addEventListener('click', removeFromCart);
    });
    
    // Переключение вкладок авторизации
    const loginTab = document.getElementById('loginTab');
    const registerTab = document.getElementById('registerTab');
    const loginForm = document.getElementById('loginForm');
    const registerForm = document.getElementById('registerForm');
    
    if (loginTab && registerTab) {
        loginTab.addEventListener('click', () => {
            loginTab.classList.add('active-auth-tab');
            registerTab.classList.remove('active-auth-tab');
            loginForm.classList.add('active-form');
            registerForm.classList.remove('active-form');
        });
        
        registerTab.addEventListener('click', () => {
            registerTab.classList.add('active-auth-tab');
            loginTab.classList.remove('active-auth-tab');
            registerForm.classList.add('active-form');
            loginForm.classList.remove('active-form');
        });
    }
});

// Добавление товара в корзину
function addToCart(e) {
    const btn = e.target;
    const productId = btn.dataset.id;
    
    // Отключаем кнопку на время запроса
    btn.disabled = true;
    const originalText = btn.textContent;
    btn.textContent = 'Добавление...';
    
    fetch('api/cart.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: `action=add&product_id=${productId}`
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Обновляем счетчик корзины
            document.querySelector('.cart-count').textContent = data.count;
            
            // Показываем сообщение
            btn.textContent = 'Добавлено!';
            setTimeout(() => {
                btn.textContent = originalText;
                btn.disabled = false;
            }, 1000);
        } else {
            btn.textContent = originalText;
            btn.disabled = false;
            alert(data.message || 'Ошибка добавления в корзину');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        btn.textContent = originalText;
        btn.disabled = false;
        alert('Ошибка соединения');
    });
}

// Обновление количества
function updateQuantity(e) {
    const btn = e.target;
    const productId = btn.dataset.id;
    const input = document.querySelector(`.quantity-input[data-id="${productId}"]`);
    let quantity = parseInt(input.value);
    
    if (btn.classList.contains('plus')) {
        quantity++;
    } else if (btn.classList.contains('minus')) {
        quantity--;
    }
    
    if (quantity < 1) {
        removeFromCartWithId(productId);
        return;
    }
    
    updateCartItem(productId, quantity);
}

function updateQuantityInput(e) {
    const input = e.target;
    const productId = input.dataset.id;
    const quantity = parseInt(input.value);
    
    if (quantity < 1) {
        removeFromCartWithId(productId);
        return;
    }
    
    updateCartItem(productId, quantity);
}

function updateCartItem(productId, quantity) {
    fetch('api/cart.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: `action=update&product_id=${productId}&quantity=${quantity}`
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Обновляем счетчик
            document.querySelector('.cart-count').textContent = data.count;
            
            // Обновляем сумму товара
            const item = document.querySelector(`.cart-item[data-id="${productId}"]`);
            if (item) {
                const totalElement = item.querySelector('.cart-item-total');
                if (totalElement) {
                    totalElement.textContent = formatPrice(data.total);
                }
            }
            
            // Перезагружаем страницу для обновления общей суммы
            location.reload();
        }
    })
    .catch(error => console.error('Error:', error));
}

// Удаление из корзины
function removeFromCart(e) {
    const btn = e.target.closest('.cart-item-remove');
    if (!btn) return;
    
    const productId = btn.dataset.id;
    removeFromCartWithId(productId);
}

function removeFromCartWithId(productId) {
    if (!confirm('Удалить товар из корзины?')) return;
    
    fetch('api/cart.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: `action=remove&product_id=${productId}`
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            document.querySelector('.cart-count').textContent = data.count;
            location.reload();
        }
    })
    .catch(error => console.error('Error:', error));
}

// Обновление счетчика корзины
function updateCartCount() {
    fetch('api/cart.php?action=get')
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                document.querySelector('.cart-count').textContent = data.count;
            }
        })
        .catch(error => console.error('Error:', error));
}

// Форматирование цены
function formatPrice(price) {
    return new Intl.NumberFormat('ru-RU', {
        style: 'currency',
        currency: 'RUB',
        minimumFractionDigits: 0
    }).format(price);
}