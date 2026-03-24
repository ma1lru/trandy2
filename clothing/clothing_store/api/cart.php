<?php
header('Content-Type: application/json');
require_once '../includes/config.php';
require_once '../includes/db.php';
require_once '../includes/functions.php';
require_once '../includes/session.php';

$action = $_POST['action'] ?? $_GET['action'] ?? 'get';

switch ($action) {
    case 'get':
        $cart = getCart();
        $total = getCartTotal();
        echo json_encode([
            'success' => true,
            'items' => $cart,
            'total' => $total['total'],
            'count' => $total['count']
        ]);
        break;
        
    case 'add':
        $productId = $_POST['product_id'] ?? 0;
        $quantity = $_POST['quantity'] ?? 1;
        
        if ($productId && addToCart($productId, $quantity)) {
            $total = getCartTotal();
            echo json_encode([
                'success' => true,
                'message' => 'Товар добавлен в корзину',
                'count' => $total['count']
            ]);
        } else {
            echo json_encode([
                'success' => false,
                'message' => 'Ошибка добавления товара'
            ]);
        }
        break;
        
    case 'update':
        $productId = $_POST['product_id'] ?? 0;
        $quantity = $_POST['quantity'] ?? 1;
        
        if (updateCartItem($productId, $quantity)) {
            $total = getCartTotal();
            echo json_encode([
                'success' => true,
                'message' => 'Корзина обновлена',
                'count' => $total['count'],
                'total' => $total['total']
            ]);
        } else {
            echo json_encode([
                'success' => false,
                'message' => 'Ошибка обновления корзины'
            ]);
        }
        break;
        
    case 'remove':
        $productId = $_POST['product_id'] ?? 0;
        
        if (removeFromCart($productId)) {
            $total = getCartTotal();
            echo json_encode([
                'success' => true,
                'message' => 'Товар удален из корзины',
                'count' => $total['count']
            ]);
        } else {
            echo json_encode([
                'success' => false,
                'message' => 'Ошибка удаления товара'
            ]);
        }
        break;
        
    default:
        echo json_encode(['success' => false, 'message' => 'Неизвестное действие']);
}
?>