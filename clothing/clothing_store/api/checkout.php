<?php
require_once 'includes/config.php';
require_once 'includes/db.php';
require_once 'includes/functions.php';
require_once 'includes/session.php';

// Проверка авторизации
if (!isLoggedIn()) {
    set_flash_message('error', 'Для оформления заказа необходимо войти');
    redirect('auth.php');
}

$cartItems = getCart();
$cartTotal = getCartTotal();
$user = getUser();

if (empty($cartItems)) {
    set_flash_message('error', 'Корзина пуста');
    redirect('catalog.php');
}

$orderSuccess = false;
$orderNumber = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf($_POST['csrf_token'])) {
        $error = 'Ошибка безопасности';
    } else {
        $result = createOrder([
            'name' => $_POST['name'] ?? $user['full_name'],
            'email' => $_POST['email'] ?? $user['email'],
            'phone' => $_POST['phone'] ?? $user['phone'],
            'address' => $_POST['address'],
            'payment_method' => $_POST['payment_method'],
            'notes' => $_POST['notes'],
            'total' => $cartTotal['total']
        ]);
        
        if ($result['success']) {
            $orderSuccess = true;
            $orderNumber = $result['order_number'];
        } else {
            $error = $result['message'];
        }
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= SITE_NAME ?> - Оформление заказа</title>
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
                    <li><a href="profile.php"><?= $_SESSION['user_name'] ?></a></li>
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
        <h1>Оформление заказа</h1>

        <?php if ($orderSuccess): ?>
            <div class="order-success">
                <i class="fas fa-check-circle"></i>
                <h2>Заказ успешно оформлен!</h2>
                <p>Номер вашего заказа: <strong><?= $orderNumber ?></strong></p>
                <p>Мы отправили подтверждение на вашу почту</p>
                <a href="catalog.php" class="btn">Продолжить покупки</a>
            </div>
        <?php else: ?>
            <?php if (isset($error)): ?>
                <div class="alert error"><?= $error ?></div>
            <?php endif; ?>

            <div class="checkout-container">
                <form method="POST" class="checkout-form">
                    <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
                    
                    <h2>Контактные данные</h2>
                    
                    <div class="form-group">
                        <label>Полное имя *</label>
                        <input type="text" name="name" value="<?= htmlspecialchars($user['full_name'] ?? '') ?>" required>
                    </div>
                    
                    <div class="form-group">
                        <label>Email *</label>
                        <input type="email" name="email" value="<?= htmlspecialchars($user['email']) ?>" required>
                    </div>
                    
                    <div class="form-group">
                        <label>Телефон *</label>
                        <input type="tel" name="phone" value="<?= htmlspecialchars($user['phone'] ?? '') ?>" required>
                    </div>
                    
                    <div class="form-group">
                        <label>Адрес доставки *</label>
                        <textarea name="address" rows="3" required><?= htmlspecialchars($user['address'] ?? '') ?></textarea>
                    </div>
                    
                    <h2>Способ оплаты</h2>
                    
                    <div class="payment-methods">
                        <?php foreach (PAYMENT_METHODS as $value => $label): ?>
                            <label class="payment-method">
                                <input type="radio" name="payment_method" value="<?= $value ?>" <?= $value === 'cash' ? 'checked' : '' ?>>
                                <span><?= $label ?></span>
                            </label>
                        <?php endforeach; ?>
                    </div>
                    
                    <div class="form-group">
                        <label>Комментарий к заказу</label>
                        <textarea name="notes" rows="3" placeholder="Пожелания по доставке, размеру и т.д."></textarea>
                    </div>
                    
                    <div class="checkout-summary">
                        <h3>Ваш заказ</h3>
                        
                        <?php foreach ($cartItems as $item): ?>
                            <div class="checkout-item">
                                <span><?= $item['name'] ?> x <?= $item['quantity'] ?></span>
                                <span><?= formatPrice($item['price'] * $item['quantity']) ?></span>
                            </div>
                        <?php endforeach; ?>
                        
                        <div class="checkout-total">
                            <span>Итого:</span>
                            <span><?= formatPrice($cartTotal['total']) ?></span>
                        </div>
                    </div>
                    
                    <button type="submit" class="checkout-submit">Подтвердить заказ</button>
                </form>
            </div>
        <?php endif; ?>
    </main>

    <footer>
        <p>© 2026 <?= SITE_NAME ?>. Все права защищены.</p>
    </footer>

    <script src="assets/js/script.js"></script>
</body>
</html>