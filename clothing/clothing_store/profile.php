<?php
require_once 'includes/config.php';
require_once 'includes/db.php';
require_once 'includes/functions.php';
require_once 'includes/session.php';

if (!isLoggedIn()) {
    set_flash_message('error', 'Необходимо авторизоваться');
    redirect('auth.php');
}

$user = getUser();
$orders = getUserOrders($_SESSION['user_id']);
$cartTotal = getCartTotal();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Обновление профиля
    db()->update(
        'users',
        [
            'full_name' => $_POST['full_name'],
            'phone' => $_POST['phone'],
            'address' => $_POST['address']
        ],
        'id = ?',
        [$_SESSION['user_id']]
    );
    
    set_flash_message('success', 'Профиль обновлен');
    redirect('profile.php');
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= SITE_NAME ?> - Профиль</title>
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
                    <li><a href="profile.php" class="active"><?= $_SESSION['user_name'] ?></a></li>
                    <li><a href="logout.php">Выйти</a></li>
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
        <h1>Личный кабинет</h1>
        
        <div class="profile-container">
            <div class="profile-tabs">
                <button class="profile-tab active" data-tab="profile">Профиль</button>
                <button class="profile-tab" data-tab="orders">Мои заказы</button>
            </div>
            
            <div class="profile-content active" id="profile-tab">
                <?php if ($flash = get_flash_message('success')): ?>
                    <div class="alert success"><?= $flash ?></div>
                <?php endif; ?>
                
                <form method="POST" class="profile-form">
                    <div class="form-group">
                        <label>Имя пользователя</label>
                        <input type="text" value="<?= htmlspecialchars($user['username']) ?>" disabled>
                    </div>
                    
                    <div class="form-group">
                        <label>Email</label>
                        <input type="email" value="<?= htmlspecialchars($user['email']) ?>" disabled>
                    </div>
                    
                    <div class="form-group">
                        <label>Полное имя</label>
                        <input type="text" name="full_name" value="<?= htmlspecialchars($user['full_name'] ?? '') ?>">
                    </div>
                    
                    <div class="form-group">
                        <label>Телефон</label>
                        <input type="tel" name="phone" value="<?= htmlspecialchars($user['phone'] ?? '') ?>">
                    </div>
                    
                    <div class="form-group">
                        <label>Адрес доставки</label>
                        <textarea name="address" rows="3"><?= htmlspecialchars($user['address'] ?? '') ?></textarea>
                    </div>
                    
                    <button type="submit" class="profile-submit">Сохранить изменения</button>
                </form>
            </div>
            
            <div class="profile-content" id="orders-tab">
                <?php if (empty($orders)): ?>
                    <p>У вас пока нет заказов</p>
                    <a href="catalog.php" class="btn">Перейти в каталог</a>
                <?php else: ?>
                    <div class="orders-list">
                        <?php foreach ($orders as $order): ?>
                            <div class="order-card">
                                <div class="order-header">
                                    <span class="order-number">Заказ #<?= $order['order_number'] ?></span>
                                    <span class="order-date"><?= date('d.m.Y', strtotime($order['created_at'])) ?></span>
                                    <span class="order-status status-<?= $order['order_status'] ?>">
                                        <?= ORDER_STATUSES[$order['order_status']] ?>
                                    </span>
                                </div>
                                <div class="order-body">
                                    <div class="order-total">
                                        Сумма: <?= formatPrice($order['total_amount']) ?>
                                    </div>
                                    <a href="order.php?id=<?= $order['order_number'] ?>" class="order-details">
                                        Подробнее
                                    </a>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </main>

    <footer>
        <p>© 2026 <?= SITE_NAME ?>. Все права защищены.</p>
    </footer>

    <script>
        // Переключение вкладок в профиле
        document.querySelectorAll('.profile-tab').forEach(tab => {
            tab.addEventListener('click', () => {
                document.querySelectorAll('.profile-tab').forEach(t => t.classList.remove('active'));
                document.querySelectorAll('.profile-content').forEach(c => c.classList.remove('active'));
                
                tab.classList.add('active');
                document.getElementById(tab.dataset.tab + '-tab').classList.add('active');
            });
        });
    </script>
</body>
</html>