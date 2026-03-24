<?php
require_once 'includes/config.php';
require_once 'includes/db.php';
require_once 'includes/functions.php';
require_once 'includes/session.php';

$cartTotal = getCartTotal();
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= SITE_NAME ?> - О нас</title>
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
                    <li><a href="about.php" class="active">О нас</a></li>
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
        <h1>О нас</h1>
        
        <div class="about-content">
            <div class="about-text">
                <p><strong><?= SITE_NAME ?></strong> — это больше, чем просто магазин одежды. Мы создаем пространство, где каждый может выразить свою индивидуальность через стиль.</p>
                <p>Наша миссия — делать качественную, стильную и доступную одежду, которая подчеркивает твою уникальность. Мы следим за мировыми трендами, но добавляем в них частичку души.</p>
                <p>С 2020 года мы радуем наших клиентов качественной одеждой и отличным сервисом. За это время мы выросли из небольшого магазина в любимый бренд тысяч покупателей по всей России.</p>
            </div>
            
            <div class="features">
                <div class="feature">
                    <i class="fas fa-truck"></i>
                    <h3>Быстрая доставка</h3>
                    <p>Доставляем по всей России от 2 дней</p>
                </div>
                <div class="feature">
                    <i class="fas fa-undo-alt"></i>
                    <h3>Легкий возврат</h3>
                    <p>30 дней на возврат товара</p>
                </div>
                <div class="feature">
                    <i class="fas fa-tshirt"></i>
                    <h3>Качественные ткани</h3>
                    <p>Используем только лучшие материалы</p>
                </div>
            </div>
            
            <div class="team">
                <h2>Наша команда</h2>
                <div class="team-grid">
                    <div class="team-member">
                        <i class="fas fa-user-circle"></i>
                        <h3>Анна Смирнова</h3>
                        <p>Основатель и креативный директор</p>
                    </div>
                    <div class="team-member">
                        <i class="fas fa-user-circle"></i>
                        <h3>Иван Петров</h3>
                        <p>Глава отдела закупок</p>
                    </div>
                    <div class="team-member">
                        <i class="fas fa-user-circle"></i>
                        <h3>Екатерина Логинова</h3>
                        <p>Стилист</p>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <footer>
        <p>© 2026 <?= SITE_NAME ?>. Все права защищены.</p>
    </footer>

    <script src="assets/js/script.js"></script>
</body>
</html>