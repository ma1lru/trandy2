<?php
require_once '../includes/config.php';
require_once '../includes/db.php';
require_once '../includes/functions.php';
require_once '../includes/session.php';

if (!isAdmin()) {
    redirect('../index.php');
}

$orderId = $_GET['id'] ?? 0;
$order = db()->fetchOne("SELECT * FROM orders WHERE id = ?", [$orderId]);

if (!$order) {
    set_flash_message('error', 'Заказ не найден');
    redirect('orders.php');
}

$items = db()->fetchAll(
    "SELECT * FROM order_items WHERE order_id = ?",
    [$orderId]
);
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Заказ #<?= $order['order_number'] ?> - Админ-панель</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        .order-info {
            background: white;
            border-radius: 20px;
            padding: 2rem;
            margin-bottom: 2rem;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
        }
        
        .order-info-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 2rem;
        }
        
        .info-group {
            margin-bottom: 1rem;
        }
        
        .info-group label {
            font-weight: 600;
            color: #666;
            display: block;
            margin-bottom: 0.3rem;
        }
        
        .info-group .value {
            font-size: 1.1rem;
        }
    </style>
</head>
<body>
    <header>
        <div class="header-container">
            <a href="index.php" class="logo">ADMIN<span>.</span></a>
            <nav>
                <ul>
                    <li><a href="index.php">Дашборд</a></li>
                    <li><a href="orders.php">Заказы</a></li>
                    <li><a href="../index.php" target="_blank">На сайт</a></li>
                    <li><a href="../logout.php">Выйти</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <main>
        <h1>Заказ #<?= $order['order_number'] ?></h1>
        
        <div class="order-info">
            <div class="order-info-grid">
                <div>
                    <h3>Информация о заказе</h3>
                    <div class="info-group">
                        <label>Дата заказа:</label>
                        <div class="value"><?= date('d.m.Y H:i', strtotime($order['created_at'])) ?></div>
                    </div>
                    <div class="info-group">
                        <label>Статус:</label>
                        <div class="value">
                            <span class="badge badge-<?= $order['order_status'] ?>">
                                <?= ORDER_STATUSES[$order['order_status']] ?>
                            </span>
                        </div>
                    </div>
                    <div class="info-group">
                        <label>Способ оплаты:</label>
                        <div class="value"><?= PAYMENT_METHODS[$order['payment_method']] ?></div>
                    </div>
                    <div class="info-group">
                        <label>Статус оплаты:</label>
                        <div class="value"><?= ucfirst($order['payment_status']) ?></div>
                    </div>
                </div>
                
                <div>
                    <h3>Информация о покупателе</h3>
                    <?php if ($order['user_id']): ?>
                        <?php $user = db()->fetchOne("SELECT * FROM users WHERE id = ?", [$order['user_id']]); ?>
                        <div class="info-group">
                            <label>Имя:</label>
                            <div class="value"><?= htmlspecialchars($user['full_name'] ?: $user['username']) ?></div>
                        </div>
                        <div class="info-group">
                            <label>Email:</label>
                            <div class="value"><?= htmlspecialchars($user['email']) ?></div>
                        </div>
                        <div class="info-group">
                            <label>Телефон:</label>
                            <div class="value"><?= htmlspecialchars($user['phone'] ?: '-') ?></div>
                        </div>
                    <?php else: ?>
                        <div class="info-group">
                            <label>Имя:</label>
                            <div class="value"><?= htmlspecialchars($order['guest_name']) ?></div>
                        </div>
                        <div class="info-group">
                            <label>Email:</label>
                            <div class="value"><?= htmlspecialchars($order['guest_email']) ?></div>
                        </div>
                        <div class="info-group">
                            <label>Телефон:</label>
                            <div class="value"><?= htmlspecialchars($order['guest_phone']) ?></div>
                        </div>
                    <?php endif; ?>
                    
                    <div class="info-group">
                        <label>Адрес доставки:</label>
                        <div class="value"><?= nl2br(htmlspecialchars($order['guest_address'])) ?></div>
                    </div>
                    
                    <?php if ($order['notes']): ?>
                        <div class="info-group">
                            <label>Комментарий:</label>
                            <div class="value"><?= nl2br(htmlspecialchars($order['notes'])) ?></div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        
        <div class="recent-orders">
            <h2>Состав заказа</h2>
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Товар</th>
                        <th>Цена</th>
                        <th>Количество</th>
                        <th>Сумма</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($items as $item): ?>
                        <tr>
                            <td><?= htmlspecialchars($item['product_name']) ?></td>
                            <td><?= formatPrice($item['product_price']) ?></td>
                            <td><?= $item['quantity'] ?> шт.</td>
                            <td><?= formatPrice($item['total_price']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
                <tfoot>
                    <tr>
                        <th colspan="3" style="text-align: right;">Итого:</th>
                        <th><?= formatPrice($order['total_amount']) ?></th>
                    </tr>
                </tfoot>
            </table>
        </div>
        
        <div style="margin-top: 2rem;">
            <a href="orders.php" class="btn">← Назад к списку заказов</a>
        </div>
    </main>
</body>
</html>