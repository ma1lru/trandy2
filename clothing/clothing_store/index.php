<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Trendy Clothes - Магазин одежды</title>
    
    <!-- Bootstrap 5 CSS (легкий фреймворк) -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome для иконок -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    
    <style>
        /* Дополнительные кастомные стили поверх Bootstrap */
        .navbar-brand {
            font-weight: 700;
            font-size: 1.8rem;
        }
        
        .navbar-brand span {
            color: #6c5ce7;
        }
        
        .hero {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 20px;
            padding: 4rem 2rem;
            margin-bottom: 3rem;
        }
        
        .product-card {
            transition: transform 0.3s, box-shadow 0.3s;
            border: none;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
        }
        
        .product-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(108, 92, 231, 0.15);
        }
        
        .product-image {
            height: 280px;
            overflow: hidden;
            border-radius: 12px 12px 0 0;
        }
        
        .product-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.3s;
        }
        
        .product-card:hover .product-image img {
            transform: scale(1.05);
        }
        
        .product-price {
            color: #6c5ce7;
            font-size: 1.3rem;
            font-weight: 700;
        }
        
        .cart-item-image {
            width: 80px;
            height: 80px;
            object-fit: cover;
            border-radius: 8px;
        }
        
        .quantity-input {
            width: 70px;
            text-align: center;
        }
        
        .category-card {
            text-decoration: none;
            color: inherit;
            transition: transform 0.3s;
            background: white;
            border-radius: 12px;
            padding: 2rem;
            text-align: center;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
        }
        
        .category-card:hover {
            transform: translateY(-5px);
            color: #6c5ce7;
        }
        
        .category-card i {
            font-size: 3rem;
            color: #6c5ce7;
            margin-bottom: 1rem;
        }
        
        .footer {
            background-color: #212529;
            color: #adb5bd;
            padding: 2rem;
            margin-top: 3rem;
        }
        
        .badge-cart {
            position: absolute;
            top: -8px;
            right: -8px;
            background-color: #6c5ce7;
            color: white;
            border-radius: 50%;
            padding: 0.25rem 0.5rem;
            font-size: 0.75rem;
        }
        
        .cart-icon {
            position: relative;
        }
        
        .auth-tab {
            cursor: pointer;
            padding: 0.75rem;
            border: none;
            background: none;
            font-weight: 600;
            transition: all 0.3s;
        }
        
        .auth-tab.active {
            background-color: #6c5ce7;
            color: white;
            border-radius: 8px;
        }
        
        .auth-form {
            display: none;
        }
        
        .auth-form.active {
            display: block;
        }
        
        .team-member i {
            font-size: 4rem;
            color: #6c5ce7;
        }
        
        .btn-primary {
            background-color: #6c5ce7;
            border-color: #6c5ce7;
        }
        
        .btn-primary:hover {
            background-color: #5a4ad1;
            border-color: #5a4ad1;
        }
        
        .btn-outline-primary {
            border-color: #6c5ce7;
            color: #6c5ce7;
        }
        
        .btn-outline-primary:hover {
            background-color: #6c5ce7;
            border-color: #6c5ce7;
        }
    </style>
</head>
<body>

    <!-- Навигация -->
    <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm sticky-top">
        <div class="container">
            <a class="navbar-brand" href="#" data-page="home">TRENDY<span>.</span></a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link" href="#" data-page="home">Главная</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#" data-page="catalog">Каталог</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#" data-page="about">О нас</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#" data-page="auth">Вход</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link cart-icon position-relative" href="#" data-page="cart">
                            <i class="fas fa-shopping-bag"></i>
                            <span class="badge-cart position-absolute top-0 start-100 translate-middle" id="cartCount">0</span>
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Основной контент -->
    <main class="container my-5">
        <!-- Главная страница -->
        <div id="home" class="page active-page">
            <div class="hero text-white text-center">
                <h1 class="display-4 fw-bold">Новая коллекция 2026</h1>
                <p class="lead">Открой для себя стиль, который говорит за тебя. Свежие поступления уже ждут.</p>
                <a href="#" class="btn btn-light btn-lg" data-page="catalog">Перейти в каталог</a>
            </div>
            
            <h2 class="text-center mb-4">Популярные категории</h2>
            <div class="row g-4">
                <div class="col-md-4">
                    <a href="#" class="category-card d-block" data-category="футболки">
                        <i class="fas fa-tshirt"></i>
                        <h3>Футболки</h3>
                        <p class="text-muted">Базовые и принтованные модели</p>
                    </a>
                </div>
                <div class="col-md-4">
                    <a href="#" class="category-card d-block" data-category="рубашки">
                        <i class="fas fa-user-tie"></i>
                        <h3>Рубашки</h3>
                        <p class="text-muted">Классика и оверсайз</p>
                    </a>
                </div>
                <div class="col-md-4">
                    <a href="#" class="category-card d-block" data-category="обувь">
                        <i class="fas fa-shoe-prints"></i>
                        <h3>Обувь</h3>
                        <p class="text-muted">Кеды, кроссовки, ботинки</p>
                    </a>
                </div>
            </div>
        </div>

        <!-- Каталог -->
        <div id="catalog" class="page">
            <h1 class="mb-4">Каталог</h1>
            
            <div class="mb-4">
                <div class="btn-group" role="group">
                    <button class="btn btn-outline-primary filter-btn active" data-filter="all">Все</button>
                    <button class="btn btn-outline-primary filter-btn" data-filter="футболки">Футболки</button>
                    <button class="btn btn-outline-primary filter-btn" data-filter="рубашки">Рубашки</button>
                    <button class="btn btn-outline-primary filter-btn" data-filter="обувь">Обувь</button>
                </div>
            </div>
            
            <div class="row g-4" id="productGrid">
                <!-- Товары будут загружены через JS -->
            </div>
        </div>

        <!-- О нас -->
        <div id="about" class="page">
            <h1 class="mb-4">О нас</h1>
            <div class="card shadow-sm">
                <div class="card-body p-5">
                    <p><strong>TRENDY</strong> — это больше, чем просто магазин одежды. Мы создаем пространство, где каждый может выразить свою индивидуальность через стиль.</p>
                    <p>Наша миссия — делать качественную, стильную и доступную одежду, которая подчеркивает твою уникальность. Мы следим за мировыми трендами, но добавляем в них частичку души.</p>
                    
                    <div class="row mt-5">
                        <div class="col-md-4 text-center">
                            <i class="fas fa-truck fa-3x text-primary mb-3"></i>
                            <h4>Быстрая доставка</h4>
                            <p class="text-muted">По всей России от 2 дней</p>
                        </div>
                        <div class="col-md-4 text-center">
                            <i class="fas fa-undo-alt fa-3x text-primary mb-3"></i>
                            <h4>Легкий возврат</h4>
                            <p class="text-muted">30 дней на возврат товара</p>
                        </div>
                        <div class="col-md-4 text-center">
                            <i class="fas fa-tshirt fa-3x text-primary mb-3"></i>
                            <h4>Качественные ткани</h4>
                            <p class="text-muted">Только лучшие материалы</p>
                        </div>
                    </div>
                    
                    <h3 class="text-center mt-5 mb-4">Наша команда</h3>
                    <div class="row">
                        <div class="col-md-4 text-center team-member">
                            <i class="fas fa-user-circle"></i>
                            <h4>Анна Смирнова</h4>
                            <p class="text-muted">Основатель и креативный директор</p>
                        </div>
                        <div class="col-md-4 text-center team-member">
                            <i class="fas fa-user-circle"></i>
                            <h4>Иван Петров</h4>
                            <p class="text-muted">Глава отдела закупок</p>
                        </div>
                        <div class="col-md-4 text-center team-member">
                            <i class="fas fa-user-circle"></i>
                            <h4>Екатерина Логинова</h4>
                            <p class="text-muted">Стилист</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Корзина -->
        <div id="cart" class="page">
            <h1 class="mb-4">Корзина</h1>
            <div id="cartContainer">
                <!-- Содержимое корзины будет отрисовано JS -->
            </div>
        </div>

        <!-- Вход / Регистрация -->
        <div id="auth" class="page">
            <div class="row justify-content-center">
                <div class="col-md-6">
                    <div class="card shadow-sm">
                        <div class="card-body p-5">
                            <div class="d-flex gap-2 mb-4">
                                <button class="auth-tab flex-grow-1 active" id="loginTab">Вход</button>
                                <button class="auth-tab flex-grow-1" id="registerTab">Регистрация</button>
                            </div>
                            
                            <div id="loginForm" class="auth-form active">
                                <div class="mb-3">
                                    <label class="form-label">Email</label>
                                    <input type="email" class="form-control" placeholder="example@mail.com">
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Пароль</label>
                                    <input type="password" class="form-control" placeholder="********">
                                </div>
                                <button class="btn btn-primary w-100">Войти</button>
                            </div>
                            
                            <div id="registerForm" class="auth-form">
                                <div class="mb-3">
                                    <label class="form-label">Имя пользователя</label>
                                    <input type="text" class="form-control" placeholder="username">
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Email</label>
                                    <input type="email" class="form-control" placeholder="example@mail.com">
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Пароль</label>
                                    <input type="password" class="form-control" placeholder="********">
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Подтверждение пароля</label>
                                    <input type="password" class="form-control" placeholder="********">
                                </div>
                                <button class="btn btn-primary w-100">Зарегистрироваться</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <footer class="footer text-center">
        <p class="mb-0">© 2026 TRENDY. Все права защищены. Магазин стильной одежды.</p>
    </footer>

    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        // ========== ДАННЫЕ ==========
        const products = [
            { id: 1, name: 'Белая футболка', price: 1990, category: 'футболки', image: 'https://images.unsplash.com/photo-1521572163474-6864f9cf17ab?w=400&h=400&fit=crop' },
            { id: 2, name: 'Черная футболка', price: 1990, category: 'футболки', image: 'https://images.unsplash.com/photo-1618354691373-d851c5c3a990?w=400&h=400&fit=crop' },
            { id: 3, name: 'Льняная рубашка', price: 3490, category: 'рубашки', image: 'https://images.unsplash.com/photo-1598033121414-5e17d4741ce0?w=400&h=400&fit=crop' },
            { id: 4, name: 'Джинсовая рубашка', price: 3990, category: 'рубашки', image: 'https://images.unsplash.com/photo-1604695573705-6c23c90f6c77?w=400&h=400&fit=crop' },
            { id: 5, name: 'Кеды белые', price: 4990, category: 'обувь', image: 'https://images.unsplash.com/photo-1549298916-b41d501d3772?w=400&h=400&fit=crop' },
            { id: 6, name: 'Кроссовки', price: 6990, category: 'обувь', image: 'https://images.unsplash.com/photo-1606107557195-0e29a4b5b4aa?w=400&h=400&fit=crop' },
            { id: 7, name: 'Футболка с принтом', price: 2290, category: 'футболки', image: 'https://images.unsplash.com/photo-1503341504253-dff4815485f1?w=400&h=400&fit=crop' },
            { id: 8, name: 'Рубашка оверсайз', price: 3790, category: 'рубашки', image: 'https://images.unsplash.com/photo-1598033121414-5e17d4741ce0?w=400&h=400&fit=crop' }
        ];

        let cart = JSON.parse(localStorage.getItem('trendyCart')) || [];

        // ========== НАВИГАЦИЯ ==========
        function switchPage(pageId) {
            document.querySelectorAll('.page').forEach(page => page.classList.remove('active-page'));
            document.getElementById(pageId).classList.add('active-page');
            
            document.querySelectorAll('.nav-link').forEach(link => {
                link.classList.remove('active');
                if (link.dataset.page === pageId) {
                    link.classList.add('active', 'fw-bold');
                }
            });
            
            if (pageId === 'cart') renderCart();
        }

        document.querySelectorAll('.nav-link, [data-page="catalog"]').forEach(link => {
            link.addEventListener('click', (e) => {
                e.preventDefault();
                const pageId = link.dataset.page;
                if (pageId) switchPage(pageId);
            });
        });

        // Категории на главной
        document.querySelectorAll('.category-card').forEach(card => {
            card.addEventListener('click', (e) => {
                e.preventDefault();
                const category = card.dataset.category;
                switchPage('catalog');
                setTimeout(() => {
                    document.querySelector(`.filter-btn[data-filter="${category}"]`).click();
                }, 100);
            });
        });

        // ========== КАТАЛОГ ==========
        function renderProducts(filter = 'all') {
            const productGrid = document.getElementById('productGrid');
            const filtered = filter === 'all' ? products : products.filter(p => p.category === filter);
            
            productGrid.innerHTML = filtered.map(prod => `
                <div class="col-md-3">
                    <div class="card product-card h-100">
                        <div class="product-image">
                            <img src="${prod.image}" class="card-img-top" alt="${prod.name}">
                        </div>
                        <div class="card-body">
                            <h5 class="card-title">${prod.name}</h5>
                            <p class="product-price mb-3">${prod.price.toLocaleString()} ₽</p>
                            <button class="btn btn-primary w-100 add-to-cart" data-id="${prod.id}" data-name="${prod.name}" data-price="${prod.price}" data-image="${prod.image}">
                                В корзину
                            </button>
                        </div>
                    </div>
                </div>
            `).join('');
            
            document.querySelectorAll('.add-to-cart').forEach(btn => {
                btn.addEventListener('click', addToCart);
            });
        }

        document.querySelectorAll('.filter-btn').forEach(btn => {
            btn.addEventListener('click', () => {
                document.querySelectorAll('.filter-btn').forEach(b => b.classList.remove('active'));
                btn.classList.add('active');
                renderProducts(btn.dataset.filter);
            });
        });

        // ========== КОРЗИНА ==========
        function addToCart(e) {
            const id = e.target.dataset.id;
            const name = e.target.dataset.name;
            const price = parseInt(e.target.dataset.price);
            const image = e.target.dataset.image;
            
            const existing = cart.find(item => item.id == id);
            if (existing) {
                existing.quantity += 1;
            } else {
                cart.push({ id, name, price, image, quantity: 1 });
            }
            
            e.target.textContent = 'Добавлено!';
            setTimeout(() => e.target.textContent = 'В корзину', 1000);
            
            updateCartCount();
            saveCart();
        }

        function removeFromCart(id) {
            cart = cart.filter(item => item.id != id);
            updateCartCount();
            saveCart();
            renderCart();
        }

        function updateCartCount() {
            const total = cart.reduce((sum, item) => sum + item.quantity, 0);
            document.getElementById('cartCount').textContent = total;
        }

        function saveCart() {
            localStorage.setItem('trendyCart', JSON.stringify(cart));
        }

        function renderCart() {
            const cartContainer = document.getElementById('cartContainer');
            
            if (cart.length === 0) {
                cartContainer.innerHTML = `
                    <div class="text-center py-5">
                        <i class="fas fa-shopping-bag fa-4x text-muted mb-3"></i>
                        <h3>Корзина пуста</h3>
                        <p class="text-muted">Добавьте товары из каталога</p>
                        <a href="#" class="btn btn-primary" data-page="catalog">Перейти в каталог</a>
                    </div>
                `;
                document.querySelector('[data-page="catalog"]')?.addEventListener('click', (e) => {
                    e.preventDefault();
                    switchPage('catalog');
                });
                return;
            }
            
            let totalPrice = 0;
            let itemsHtml = '<div class="table-responsive"><table class="table"><thead><tr><th>Товар</th><th>Цена</th><th>Количество</th><th>Сумма</th><th></th></tr></thead><tbody>';
            
            cart.forEach(item => {
                const itemTotal = item.price * item.quantity;
                totalPrice += itemTotal;
                itemsHtml += `
                    <tr>
                        <td>
                            <div class="d-flex align-items-center gap-3">
                                <img src="${item.image}" class="cart-item-image" alt="${item.name}">
                                <span class="fw-bold">${item.name}</span>
                            </div>
                        </td>
                        <td>${item.price.toLocaleString()} ₽</td>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <button class="btn btn-sm btn-outline-secondary quantity-minus" data-id="${item.id}">-</button>
                                <span class="mx-2">${item.quantity}</span>
                                <button class="btn btn-sm btn-outline-secondary quantity-plus" data-id="${item.id}">+</button>
                            </div>
                        </td>
                        <td class="fw-bold">${itemTotal.toLocaleString()} ₽</td>
                        <td><button class="btn btn-sm btn-danger remove-item" data-id="${item.id}"><i class="fas fa-trash"></i></button></td>
                    </tr>
                `;
            });
            
            itemsHtml += `</tbody></table></div>`;
            
            const summaryHtml = `
                <div class="card shadow-sm mt-4">
                    <div class="card-body">
                        <h4 class="card-title">Ваш заказ</h4>
                        <div class="d-flex justify-content-between py-2">
                            <span>Товары:</span>
                            <span>${cart.reduce((sum, i) => sum + i.quantity, 0)} шт.</span>
                        </div>
                        <div class="d-flex justify-content-between py-2 border-top mt-2 pt-2">
                            <span class="h5 mb-0">Итого:</span>
                            <span class="h5 mb-0 text-primary">${totalPrice.toLocaleString()} ₽</span>
                        </div>
                        <button class="btn btn-primary w-100 mt-3 checkout-btn">Оформить заказ</button>
                    </div>
                </div>
            `;
            
            cartContainer.innerHTML = itemsHtml + summaryHtml;
            
            // Обработчики
            document.querySelectorAll('.quantity-minus').forEach(btn => {
                btn.addEventListener('click', (e) => {
                    const id = btn.dataset.id;
                    const item = cart.find(i => i.id == id);
                    if (item && item.quantity > 1) {
                        item.quantity--;
                        saveCart();
                        renderCart();
                        updateCartCount();
                    } else if (item && item.quantity === 1) {
                        removeFromCart(id);
                    }
                });
            });
            
            document.querySelectorAll('.quantity-plus').forEach(btn => {
                btn.addEventListener('click', (e) => {
                    const id = btn.dataset.id;
                    const item = cart.find(i => i.id == id);
                    if (item) {
                        item.quantity++;
                        saveCart();
                        renderCart();
                        updateCartCount();
                    }
                });
            });
            
            document.querySelectorAll('.remove-item').forEach(btn => {
                btn.addEventListener('click', (e) => {
                    removeFromCart(btn.dataset.id);
                });
            });
            
            document.querySelector('.checkout-btn')?.addEventListener('click', () => {
                alert('Спасибо за заказ! (Демо-режим)');
            });
        }

        // ========== АУТЕНТИФИКАЦИЯ ==========
        document.getElementById('loginTab')?.addEventListener('click', () => {
            document.getElementById('loginTab').classList.add('active');
            document.getElementById('registerTab').classList.remove('active');
            document.getElementById('loginForm').classList.add('active');
            document.getElementById('registerForm').classList.remove('active');
        });
        
        document.getElementById('registerTab')?.addEventListener('click', () => {
            document.getElementById('registerTab').classList.add('active');
            document.getElementById('loginTab').classList.remove('active');
            document.getElementById('registerForm').classList.add('active');
            document.getElementById('loginForm').classList.remove('active');
        });
        
        document.querySelectorAll('.auth-submit, .auth-form .btn-primary').forEach(btn => {
            btn?.addEventListener('click', (e) => {
                e.preventDefault();
                alert('Демо-режим: вход/регистрация не реализованы.');
            });
        });
        
        // ========== ИНИЦИАЛИЗАЦИЯ ==========
        renderProducts('all');
        updateCartCount();
        
        if (document.getElementById('cart').classList.contains('active-page')) {
            renderCart();
        }
    </script>
</body>
</html>