<?php
header('Content-Type: application/json');
require_once '../includes/config.php';
require_once '../includes/db.php';
require_once '../includes/functions.php';

$action = $_GET['action'] ?? 'list';

switch ($action) {
    case 'list':
        $category = $_GET['category'] ?? null;
        $products = getProducts($category);
        echo json_encode(['success' => true, 'products' => $products]);
        break;
        
    case 'get':
        $id = $_GET['id'] ?? 0;
        $product = getProduct($id);
        if ($product) {
            echo json_encode(['success' => true, 'product' => $product]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Товар не найден']);
        }
        break;
        
    default:
        echo json_encode(['success' => false, 'message' => 'Неизвестное действие']);
}
?>