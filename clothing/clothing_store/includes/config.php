<?php
// Настройки сайта
define('SITE_NAME', 'Trendy Clothes');
define('SITE_URL', 'http://localhost/clothing-store');
define('SITE_EMAIL', 'info@trendyclothes.com');

// Настройки базы данных
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'clothing_store');

// Настройки сессии
define('SESSION_NAME', 'clothing_store_session');
define('SESSION_LIFETIME', 7 * 24 * 60 * 60); // 7 дней

// Настройки корзины
define('CART_MAX_ITEMS', 50);
define('CART_SESSION_NAME', 'shopping_cart');

// Настройки заказов
define('ORDER_PREFIX', 'ORD-');
define('ORDER_STATUSES', [
    'pending' => 'Ожидает обработки',
    'processing' => 'В обработке',
    'shipped' => 'Отправлен',
    'delivered' => 'Доставлен',
    'cancelled' => 'Отменен'
]);

// Настройки оплаты
define('PAYMENT_METHODS', [
    'cash' => 'Наличными при получении',
    'card' => 'Банковской картой'
]);

// Пути к файлам
define('ROOT_PATH', dirname(__DIR__) . '/');
define('INCLUDES_PATH', ROOT_PATH . 'includes/');
define('ASSETS_PATH', ROOT_PATH . 'assets/');
define('UPLOADS_PATH', ROOT_PATH . 'uploads/');

// Ошибки (включить отладку в разработке)
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Временная зона
date_default_timezone_set('Europe/Moscow');

// Сессия
session_name(SESSION_NAME);
session_start();
?>