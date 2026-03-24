<?php
require_once '../includes/config.php';
require_once '../includes/db.php';
require_once '../includes/functions.php';
require_once '../includes/session.php';

if (!isAdmin()) {
    redirect('../index.php');
}

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Сохраняем настройки в файл config.php (в реальном проекте лучше в БД)
    $configContent = "<?php\n";
    $configContent .= "// Настройки сайта\n";
    $configContent .= "define('SITE_NAME', '" . addslashes($_POST['site_name']) . "');\n";
    $configContent .= "define('SITE_URL', '" . addslashes($_POST['site_url']) . "');\n";
    $configContent .= "define('SITE_EMAIL', '" . addslashes($_POST['site_email']) . "');\n\n";
    
    $configContent .= "// Настройки базы данных\n";
    $configContent .= "define('DB_HOST', '" . DB_HOST . "');\n";
    $configContent .= "define('DB_USER', '" . DB_USER . "');\n";
    $configContent .= "define('DB_PASS', '" . DB_PASS . "');\n";
    $configContent .= "define('DB_NAME', '" . DB_NAME . "');\n\n";
    
    $configContent .= "// Остальные настройки\n";
    $configContent .= "define('SESSION_NAME', 'clothing_store_session');\n";
    $configContent .= "define('SESSION_LIFETIME', 7 * 24 * 60 * 60);\n";
    $configContent .= "define('CART_MAX_ITEMS', 50);\n";
    $configContent .= "define('ORDER_PREFIX', '" . addslashes($_POST['order_prefix']) . "');\n";
    
    file_put_contents('../includes/config.php', $configContent);
    $message = 'Настройки сохранены';
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Настройки сайта - Админ-панель</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <header>
        <div class="header-container">
            <a href="index.php" class="logo">ADMIN<span>.</span></a>
            <nav>
                <ul>
                    <li><a href="index.php">Дашборд</a></li>
                    <li><a href="../index.php" target="_blank">На сайт</a></li>
                    <li><a href="../logout.php">Выйти</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <main>
        <h1>Настройки сайта</h1>
        
        <?php if ($message): ?>
            <div class="alert success"><?= $message ?></div>
        <?php endif; ?>
        
        <div class="product-form">
            <form method="POST">
                <h2>Основные настройки</h2>
                
                <div class="form-group">
                    <label>Название сайта</label>
                    <input type="text" name="site_name" value="<?= SITE_NAME ?>" required>
                </div>
                
                <div class="form-group">
                    <label>URL сайта</label>
                    <input type="url" name="site_url" value="<?= SITE_URL ?>" required>
                </div>
                
                <div class="form-group">
                    <label>Email для уведомлений</label>
                    <input type="email" name="site_email" value="<?= SITE_EMAIL ?>" required>
                </div>
                
                <h2>Настройки заказов</h2>
                
                <div class="form-group">
                    <label>Префикс номера заказа</label>
                    <input type="text" name="order_prefix" value="<?= ORDER_PREFIX ?>" required>
                </div>
                
                <h2>Статистика</h2>
                
                <div class="stats-grid" style="grid-template-columns: repeat(2, 1fr);">
                    <div class="stat-card">
                        <h3>Всего заказов</h3>
                        <div class="stat-value"><?= db()->fetchOne("SELECT COUNT(*) as count FROM orders")['count'] ?></div>
                    </div>
                    <div class="stat-card">
                        <h3>Всего пользователей</h3>
                        <div class="stat-value"><?= db()->fetchOne("SELECT COUNT(*) as count FROM users")['count'] ?></div>
                    </div>
                    <div class="stat-card">
                        <h3>Всего товаров</h3>
                        <div class="stat-value"><?= db()->fetchOne("SELECT COUNT(*) as count FROM products")['count'] ?></div>
                    </div>
                    <div class="stat-card">
                        <h3>Общая выручка</h3>
                        <div class="stat-value"><?= formatPrice(db()->fetchOne("SELECT SUM(total_amount) as total FROM orders WHERE order_status != 'cancelled'")['total'] ?? 0) ?></div>
                    </div>
                </div>
                
                <button type="submit" class="btn">Сохранить настройки</button>
            </form>
        </div>
    </main>
</body>
</html>