<?php
require_once '../includes/config.php';
require_once '../includes/db.php';
require_once '../includes/functions.php';
require_once '../includes/session.php';

if (!isAdmin()) {
    redirect('../index.php');
}

$message = '';
$error = '';

// Обновление статуса заказа
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_status'])) {
    db()->update(
        'orders',
        ['order_status' => $_POST['status']],
        'id = ?',
        [$_POST['order_id']]
    );
    $message = 'Статус заказа обновлен';
}

// Получение списка заказов
$statusFilter = $_GET['status'] ?? 'all';
$sql = "SELECT o.*, u.full_name as user_name, u.email as user_email 
        FROM orders o 
        LEFT JOIN users u ON o.user_id = u.id";
$params = [];

if ($statusFilter !== 'all') {
    $sql .= " WHERE o.order_status = ?";
    $params[] = $statusFilter;
}

$sql .= " ORDER BY o.created_at DESC";
$orders = db()->fetchAll($sql, $params);
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Управление заказами - Админ-панель</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="css/style.css">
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
        <h1>Управление заказами</h1>
        
        <?php if ($message): ?>
            <div class="alert success"><?= $message ?></div>
        <?php endif; ?>
        
        <div class="filter-bar">
            <div class="filter-buttons">
                <a href="?status=all" class="filter-btn <?= $statusFilter === 'all' ? 'active-filter' : '' ?>">Все</a>
                <a href="?status=pending" class="filter-btn <?= $statusFilter === 'pending' ? 'active-filter' : '' ?>">Ожидают</a>
                <a href="?status=processing" class="filter-btn <?= $statusFilter === 'processing' ? 'active-filter' : '' ?>">В обработке</a>
                <a href="?status=shipped" class="filter-btn <?= $statusFilter === 'shipped' ? 'active-filter' : '' ?>">Отправлены</a>
                <a href="?status=delivered" class="filter-btn <?= $statusFilter === 'delivered' ? 'active-filter' : '' ?>">Доставлены</a>
                <a href="?status=cancelled" class="filter-btn <?= $statusFilter === 'cancelled' ? 'active-filter' : '' ?>">Отменены</a>
            </div>
        </div>
        
        <div class="recent-orders">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>№ заказа</th>
                        <th>Покупатель</th>
                        <th>Email</th>
                        <th>Телефон</th>
                        <th>Сумма</th>
                        <th>Статус</th>
                        <th>Дата</th>
                        <th>Действия</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($orders as $order): ?>
                        <tr>
                            <td>#<?= $order['order_number'] ?></td>
                            <td><?= htmlspecialchars($order['user_name'] ?? $order['guest_name'] ?? 'Гость') ?></td>
                            <td><?= htmlspecialchars($order['user_email'] ?? $order['guest_email'] ?? '-') ?></td>
                            <td><?= htmlspecialchars($order['guest_phone'] ?? '-') ?></td>
                            <td><?= formatPrice($order['total_amount']) ?></td>
                            <td>
                                <form method="POST" style="display: inline;">
                                    <input type="hidden" name="order_id" value="<?= $order['id'] ?>">
                                    <select name="status" onchange="this.form.submit()">
                                        <?php foreach (ORDER_STATUSES as $value => $label): ?>
                                            
                                                <?= $label ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                    <input type="hidden" name="update_status" value="1">
                                </form>
                            </td>
                            <td><?= date('d.m.Y H:i', strtotime($order['created_at'])) ?></td>
                            <td>
                                <a href="order-detail.php?id=<?= $order['id'] ?>" class="btn-small">Детали</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </main>
</body>
</html>