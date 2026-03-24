<?php
require_once 'includes/config.php';
require_once 'includes/db.php';
require_once 'includes/functions.php';
require_once 'includes/session.php';

$category = $_GET['category'] ?? null;
$products = getProducts($category);
$categories = getCategories();
$cartTotal = getCartTotal();
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= SITE_NAME ?> - Каталог</title>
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
                    <li><a href="catalog.php" class="active">Каталог</a></li>
                    <li><a href="about.php">О нас</a></li>
                    <?php if (isLoggedIn()): ?>
                        <li><a href="profile.php"><?= $_SESSION['user_name'] ?></a></li>
                        <li><a href="logout.php">Выйти</a></li>
                    <?php else: ?>
                        <li><a href="auth.php">Вход</a></li>
                    <?php endif; ?>
                    <li>
                        <a href="cart.php" class="cart-icon">
                            <i class="fas fa-shopping-bag"></i>
                            <span class="cart-count"><?= $cartTotal['count'] ?></span>
                        </a>
                    </li>
                </ul>
            </nav>
        </div>
    </header>

    <main>
        <h1>Каталог</h1>
        
        <div class="filter-bar">
            <div class="filter-buttons">
                <a href="catalog.php" class="filter-btn <?= !$category ? 'active-filter' : '' ?>">Все</a>
                <?php foreach ($categories as $cat): ?>
                    <a href="catalog.php?category=<?= $cat['slug'] ?>" 
                       class="filter-btn <?= $category == $cat['slug'] ? 'active-filter' : '' ?>">
                        <?= $cat['name'] ?>
                    </a>
                <?php endforeach; ?>
            </div>
        </div>

        <?php if (empty($products)): ?>
            <div class="empty-catalog">
                <p>Товары не найдены</p>
            </div>
        <?php else: ?>
            <div class="product-grid">
                <?php foreach ($products as $product): ?>
                    <div class="product-card">
                        <a href="product.php?id=<?= $product['id'] ?>" class="product-image">
                            <img src="<?= $product['image'] ?>" alt="<?= $product['name'] ?>">
                        </a>
                        <div class="product-info">
                            <h3 class="product-title">
                                <a href="product.php?id=<?= $product['id'] ?>"><?= $product['name'] ?></a>
                            </h3>
                            <div class="product-price"><?= formatPrice($product['price']) ?></div>
                            <?php if ($product['old_price']): ?>
                                <div class="product-old-price"><?= formatPrice($product['old_price']) ?></div>
                            <?php endif; ?>
                            <button class="add-to-cart" data-id="<?= $product['id'] ?>">
                                В корзину
                            </button>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </main>

    <footer>
        <p>© 2026 <?= SITE_NAME ?>. Все права защищены.</p>
    </footer>

    <script src="assets/js/script.js"></script>
</body>
</html>