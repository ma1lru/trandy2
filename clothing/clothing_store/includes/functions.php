<?php
require_once 'db.php';

// Функции для работы с товарами
function getProducts($category = null, $featured = false, $limit = null) {
    $sql = "SELECT p.*, c.name as category_name, c.slug as category_slug 
            FROM products p 
            LEFT JOIN categories c ON p.category_id = c.id 
            WHERE 1=1";
    $params = [];
    
    if ($category) {
        $sql .= " AND c.slug = ?";
        $params[] = $category;
    }
    
    if ($featured) {
        $sql .= " AND p.featured = 1";
    }
    
    $sql .= " ORDER BY p.created_at DESC";
    
    if ($limit) {
        $sql .= " LIMIT ?";
        $params[] = $limit;
    }
    
    return db()->fetchAll($sql, $params);
}

function getProduct($id) {
    $sql = "SELECT p.*, c.name as category_name 
            FROM products p 
            LEFT JOIN categories c ON p.category_id = c.id 
            WHERE p.id = ?";
    return db()->fetchOne($sql, [$id]);
}

function getProductBySlug($slug) {
    $sql = "SELECT p.*, c.name as category_name 
            FROM products p 
            LEFT JOIN categories c ON p.category_id = c.id 
            WHERE p.slug = ?";
    return db()->fetchOne($sql, [$slug]);
}

function getCategories() {
    return db()->fetchAll("SELECT * FROM categories ORDER BY name");
}

// Функции для работы с корзиной
function getCart() {
    if (isset($_SESSION['user_id'])) {
        // Корзина авторизованного пользователя
        $sql = "SELECT c.*, p.name, p.price, p.image, p.stock 
                FROM cart c 
                JOIN products p ON c.product_id = p.id 
                WHERE c.user_id = ?";
        return db()->fetchAll($sql, [$_SESSION['user_id']]);
    } else {
        // Корзина гостя (в сессии)
        return $_SESSION[CART_SESSION_NAME] ?? [];
    }
}

function addToCart($productId, $quantity = 1) {
    $product = getProduct($productId);
    if (!$product || $product['stock'] < $quantity) {
        return false;
    }
    
    if (isset($_SESSION['user_id'])) {
        // Для авторизованных пользователей
        $existing = db()->fetchOne(
            "SELECT * FROM cart WHERE user_id = ? AND product_id = ?",
            [$_SESSION['user_id'], $productId]
        );
        
        if ($existing) {
            $newQuantity = $existing['quantity'] + $quantity;
            if ($newQuantity > $product['stock']) {
                return false;
            }
            db()->update(
                'cart',
                ['quantity' => $newQuantity],
                'user_id = ? AND product_id = ?',
                [$_SESSION['user_id'], $productId]
            );
        } else {
            db()->insert('cart', [
                'user_id' => $_SESSION['user_id'],
                'product_id' => $productId,
                'quantity' => $quantity
            ]);
        }
    } else {
        // Для гостей
        if (!isset($_SESSION[CART_SESSION_NAME])) {
            $_SESSION[CART_SESSION_NAME] = [];
        }
        
        $found = false;
        foreach ($_SESSION[CART_SESSION_NAME] as &$item) {
            if ($item['product_id'] == $productId) {
                $item['quantity'] += $quantity;
                $found = true;
                break;
            }
        }
        
        if (!$found) {
            $_SESSION[CART_SESSION_NAME][] = [
                'product_id' => $productId,
                'quantity' => $quantity,
                'name' => $product['name'],
                'price' => $product['price'],
                'image' => $product['image']
            ];
        }
    }
    
    return true;
}

function updateCartItem($productId, $quantity) {
    if ($quantity <= 0) {
        return removeFromCart($productId);
    }
    
    $product = getProduct($productId);
    if (!$product || $product['stock'] < $quantity) {
        return false;
    }
    
    if (isset($_SESSION['user_id'])) {
        db()->update(
            'cart',
            ['quantity' => $quantity],
            'user_id = ? AND product_id = ?',
            [$_SESSION['user_id'], $productId]
        );
    } else {
        foreach ($_SESSION[CART_SESSION_NAME] as &$item) {
            if ($item['product_id'] == $productId) {
                $item['quantity'] = $quantity;
                break;
            }
        }
    }
    
    return true;
}

function removeFromCart($productId) {
    if (isset($_SESSION['user_id'])) {
        db()->delete(
            'cart',
            'user_id = ? AND product_id = ?',
            [$_SESSION['user_id'], $productId]
        );
    } 
    
    return true;
}

function clearCart() {
    if (isset($_SESSION['user_id'])) {
        db()->delete('cart', 'user_id = ?', [$_SESSION['user_id']]);
    } else {
        $_SESSION[CART_SESSION_NAME] = [];
    }
}

function getCartTotal() {
    $cart = getCart();
    $total = 0;
    $count = 0;
    
    foreach ($cart as $item) {
        $price = $item['price'] ?? 0;
        $quantity = $item['quantity'] ?? 0;
        $total += $price * $quantity;
        $count += $quantity;
    }
    
    return ['total' => $total, 'count' => $count];
}

// Функции для работы с пользователями
function registerUser($data) {
    $existing = db()->fetchOne(
        "SELECT id FROM users WHERE email = ?",
        [$data['email']]
    );
    
    if ($existing) {
        return ['success' => false, 'message' => 'Email уже зарегистрирован'];
    }
    
    $data['password'] = password_hash($data['password'], PASSWORD_DEFAULT);
    
    $userId = db()->insert('users', [
        'username' => $data['username'],
        'email' => $data['email'],
        'password' => $data['password'],
        'full_name' => $data['full_name'] ?? '',
        'phone' => $data['phone'] ?? ''
    ]);
    
    if ($userId) {
        // Переносим корзину из сессии в БД
        if (isset($_SESSION[CART_SESSION_NAME])) {
            foreach ($_SESSION[CART_SESSION_NAME] as $item) {
                addToCart($item['product_id'], $item['quantity']);
            }
            unset($_SESSION[CART_SESSION_NAME]);
        }
        
        return ['success' => true, 'user_id' => $userId];
    }
    
    return ['success' => false, 'message' => 'Ошибка регистрации'];
}

function loginUser($email, $password) {
    $user = db()->fetchOne("SELECT * FROM users WHERE email = ?", [$email]);
    
    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['full_name'] ?: $user['username'];
        $_SESSION['user_role'] = $user['role'];
        
        // Переносим корзину из сессии в БД
        if (isset($_SESSION[CART_SESSION_NAME])) {
            foreach ($_SESSION[CART_SESSION_NAME] as $item) {
                addToCart($item['product_id'], $item['quantity']);
            }
            unset($_SESSION[CART_SESSION_NAME]);
        }
        
        return ['success' => true, 'user' => $user];
    }
    
    return ['success' => false, 'message' => 'Неверный email или пароль'];
}

function logoutUser() {
    unset($_SESSION['user_id']);
    unset($_SESSION['user_name']);
    unset($_SESSION['user_role']);
    session_destroy();
}

function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

function isAdmin() {
    return isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin';
}

function getUser() {
    if (!isset($_SESSION['user_id'])) {
        return null;
    }
    
    return db()->fetchOne("SELECT * FROM users WHERE id = ?", [$_SESSION['user_id']]);
}

// Функции для работы с заказами
function createOrder($data) {
    // Генерация номера заказа
    $orderNumber = ORDER_PREFIX . date('Ymd') . '-' . rand(1000, 9999);
    
    db()->getConnection()->beginTransaction();
    
    try {
        // Создание заказа
        $orderId = db()->insert('orders', [
            'order_number' => $orderNumber,
            'user_id' => $_SESSION['user_id'] ?? null,
            'guest_name' => $data['name'] ?? null,
            'guest_email' => $data['email'] ?? null,
            'guest_phone' => $data['phone'] ?? null,
            'guest_address' => $data['address'] ?? null,
            'total_amount' => $data['total'],
            'payment_method' => $data['payment_method'] ?? 'cash',
            'notes' => $data['notes'] ?? null
        ]);
        
        // Добавление товаров в заказ
        $cart = getCart();
        foreach ($cart as $item) {
            db()->insert('order_items', [
                'order_id' => $orderId,
                'product_id' => $item['product_id'],
                'product_name' => $item['name'],
                'product_price' => $item['price'],
                'quantity' => $item['quantity'],
                'total_price' => $item['price'] * $item['quantity']
            ]);
            
            // Обновление остатков
            db()->update(
                'products',
                ['stock' => $item['stock'] - $item['quantity']],
                'id = ?',
                [$item['product_id']]
            );
        }
        
        // Очистка корзины
        clearCart();
        
        db()->getConnection()->commit();
        
        return ['success' => true, 'order_id' => $orderId, 'order_number' => $orderNumber];
        
    } catch (Exception $e) {
        db()->getConnection()->rollBack();
        return ['success' => false, 'message' => $e->getMessage()];
    }
}

function getOrder($orderNumber) {
    $order = db()->fetchOne(
        "SELECT * FROM orders WHERE order_number = ?",
        [$orderNumber]
    );
    
    if ($order) {
        $order['items'] = db()->fetchAll(
            "SELECT * FROM order_items WHERE order_id = ?",
            [$order['id']]
        );
    }
    
    return $order;
}

function getUserOrders($userId) {
    return db()->fetchAll(
        "SELECT * FROM orders WHERE user_id = ? ORDER BY created_at DESC",
        [$userId]
    );
}

// Вспомогательные функции
function formatPrice($price) {
    return number_format($price, 0, '', ' ') . ' ₽';
}

function truncateText($text, $length = 100) {
    if (mb_strlen($text) <= $length) {
        return $text;
    }
    
    return mb_substr($text, 0, $length) . '...';
}

function redirect($url) {
    header("Location: $url");
    exit;
}

function asset($path) {
    return SITE_URL . '/assets/' . ltrim($path, '/');
}

function url($path = '') {
    return SITE_URL . '/' . ltrim($path, '/');
}
?>