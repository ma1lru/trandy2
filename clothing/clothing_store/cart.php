<?php
require_once 'includes/config.php';
require_once 'includes/db.php';
require_once 'includes/functions.php';
require_once 'includes/session.php';

$cartItems = getCart();
$cartTotal = getCartTotal();
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= SITE_NAME ?> - Корзина</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <header>
        <div class="header-container">
            <a href="index.php" class="logo">TRENDY<span>.</span></a>
            <nav>
                <ul>
                    <li><a href="index.php">Главная</a></li>
                    <li><a href="catalog.php">Каталог</a></li>
                    <li><a href="about.php">О нас</a></li>
                    <?php if (isLoggedIn()): ?>
                        <li><a href="profile.php"><?= $_SESSION['user_name'] ?></a></li>
                        <li><a href="logout.php">Выйти</a></li>
                    <?php else: ?>
                        <li><a href="auth.php">Вход</a></li>
                    <?php endif; ?>
                    <li>
                        <a href="cart.php" class="cart-icon active">
                            <i class="fas fa-shopping-bag"></i>
                            <span class="cart-count"><?= $cartTotal['count'] ?></span>
                        </a>
                    </li>
                </ul>
            </nav>
        </div>
    </header>

    <main>
        <h1>Корзина</h1>

        <?php if (empty($cartItems)): ?>
            <div class="empty-cart">
                <i class="fas fa-shopping-bag fa-4x"></i>
                <h2>Корзина пуста</h2>
                <p>Добавьте товары из каталога</p>
                <a href="catalog.php" class="btn">Перейти в каталог</a>
            </div>
        <?php else: ?>
            <div class="cart-container">
                <div class="cart-items">
                    <?php foreach ($cartItems as $item): ?>
                        <div class="cart-item" data-id="<?= $item['product_id'] ?>">
                            <div class="cart-item-image">
                                <img src="<?= $item['image'] ?>" alt="<?= $item['name'] ?>">
                            </div>
                            <div class="cart-item-details">
                                <h3 class="cart-item-title"><?= $item['name'] ?></h3>
                                <div class="cart-item-price"><?= formatPrice($item['price']) ?></div>
                                <div class="cart-item-quantity">
                                    <button class="quantity-btn minus" data-id="<?= $item['product_id'] ?>">-</button>
                                    <input type="number" class="quantity-input" value="<?= $item['quantity'] ?>" 
                                           min="1" max="<?= $item['stock'] ?>" data-id="<?= $item['product_id'] ?>">
                                    <button class="quantity-btn plus" data-id="<?= $item['product_id'] ?>">+</button>
                                </div>
                            </div>
                            <div class="cart-item-total">
                                <?= formatPrice($item['price'] * $item['quantity']) ?>
                            </div>
                            <button class="cart-item-remove" data-id="<?= $item['product_id'] ?>">
                                <i class="fas fa-trash"></i>
                            </button>
                        </div>
                    <?php endforeach; ?>
                </div>

                <div class="cart-summary">
                    <h3>Ваш заказ</h3>
                    <div class="summary-row">
                        <span>Товары:</span>
                        <span><?= $cartTotal['count'] ?> шт.</span>
                    </div>
                    <div class="summary-row">
                        <span>Сумма:</span>
                        <span><?= formatPrice($cartTotal['total']) ?></span>
                    </div>
                    <div class="summary-row">
                        <span>Доставка:</span>
                        <span>Бесплатно</span>
                    </div>
                    <div class="summary-row summary-total">
                        <span>Итого:</span>
                        <span><?= formatPrice($cartTotal['total']) ?></span>
                    </div>
                    
                    <?php if (isLoggedIn()): ?>
                        <a href="checkout.php" class="checkout-btn">Оформить заказ</a>
                    <?php else: ?>
                        <p class="checkout-info">Для оформления заказа <a href="auth.php">войдите</a> или <a href="auth.php?register">зарегистрируйтесь</a></p>
                    <?php endif; ?>
                </div>
            </div>
        <?php endif; ?>
    </main>

    <footer>
        <p>© 2026 <?= SITE_NAME ?>. Все права защищены.</p>
    </footer>

    <script src="assets/js/script.js"></script>
</body>
</html>