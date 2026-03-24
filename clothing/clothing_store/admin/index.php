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

// Добавление/редактирование товара
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action'])) {
        if ($_POST['action'] === 'add' || $_POST['action'] === 'edit') {
            $data = [
                'category_id' => $_POST['category_id'],
                'name' => $_POST['name'],
                'slug' => slugify($_POST['name']),
                'description' => $_POST['description'],
                'price' => $_POST['price'],
                'old_price' => $_POST['old_price'] ?: null,
                'image' => $_POST['image'],
                'stock' => $_POST['stock'],
                'featured' => isset($_POST['featured']) ? 1 : 0
            ];
            
            if ($_POST['action'] === 'add') {
                db()->insert('products', $data);
                $message = 'Товар успешно добавлен';
            } else {
                db()->update('products', $data, 'id = ?', [$_POST['id']]);
                $message = 'Товар успешно обновлен';
            }
        } elseif ($_POST['action'] === 'delete') {
            db()->delete('products', 'id = ?', [$_POST['id']]);
            $message = 'Товар удален';
        }
    }
}

// Получение списка товаров
$products = db()->fetchAll(
    "SELECT p.*, c.name as category_name 
     FROM products p 
     LEFT JOIN categories c ON p.category_id = c.id 
     ORDER BY p.created_at DESC"
);

$categories = db()->fetchAll("SELECT * FROM categories ORDER BY name");

// Функция для создания slug
function slugify($text) {
    $text = mb_strtolower($text, 'UTF-8');
    $text = str_replace(
        ['а', 'б', 'в', 'г', 'д', 'е', 'ё', 'ж', 'з', 'и', 'й', 'к', 'л', 'м', 'н', 'о', 'п', 'р', 'с', 'т', 'у', 'ф', 'х', 'ц', 'ч', 'ш', 'щ', 'ъ', 'ы', 'ь', 'э', 'ю', 'я'],
        ['a', 'b', 'v', 'g', 'd', 'e', 'e', 'zh', 'z', 'i', 'y', 'k', 'l', 'm', 'n', 'o', 'p', 'r', 's', 't', 'u', 'f', 'h', 'ts', 'ch', 'sh', 'sch', '', 'y', '', 'e', 'yu', 'ya'],
        $text
    );
    $text = preg_replace('/[^a-z0-9-]/', '-', $text);
    $text = preg_replace('/-+/', '-', $text);
    return trim($text, '-');
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Управление товарами - Админ-панель</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        .product-form {
            background: white;
            border-radius: 20px;
            padding: 2rem;
            margin-bottom: 2rem;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
        }
        
        .form-row {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1rem;
        }
        
        .checkbox-group {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            margin-top: 0.5rem;
        }
        
        .product-image-preview {
            width: 100px;
            height: 100px;
            object-fit: cover;
            border-radius: 8px;
            margin-top: 0.5rem;
        }
        
        .edit-product {
            cursor: pointer;
            color: #6c5ce7;
            margin-right: 0.5rem;
        }
        
        .delete-product {
            cursor: pointer;
            color: #ff6b6b;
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
                    <li><a href="../index.php" target="_blank">На сайт</a></li>
                    <li><a href="../logout.php">Выйти</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <main>
        <h1>Управление товарами</h1>
        
        <?php if ($message): ?>
            <div class="alert success"><?= $message ?></div>
        <?php endif; ?>
        
        <?php if ($error): ?>
            <div class="alert error"><?= $error ?></div>
        <?php endif; ?>
        
        <button class="btn" id="showAddForm">➕ Добавить товар</button>
        
        <div class="product-form" id="addForm" style="display: none;">
            <h2>Добавление товара</h2>
            <form method="POST">
                <input type="hidden" name="action" value="add">
                
                <div class="form-group">
                    <label>Категория *</label>
                    <select name="category_id" required>
                        <option value="">Выберите категорию</option>
                        <?php foreach ($categories as $cat): ?>
                            <option value="<?= $cat['id'] ?>"><?= $cat['name'] ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                
                <div class="form-group">
                    <label>Название товара *</label>
                    <input type="text" name="name" required>
                </div>
                
                <div class="form-group">
                    <label>Описание</label>
                    <textarea name="description" rows="5"></textarea>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label>Цена *</label>
                        <input type="number" name="price" step="0.01" min="0" required>
                    </div>
                    
                    <div class="form-group">
                        <label>Старая цена</label>
                        <input type="number" name="old_price" step="0.01" min="0">
                    </div>
                    
                    <div class="form-group">
                        <label>Количество *</label>
                        <input type="number" name="stock" min="0" value="0" required>
                    </div>
                </div>
                
                <div class="form-group">
                    <label>URL изображения</label>
                    <input type="url" name="image" placeholder="https://...">
                </div>
                
                <div class="checkbox-group">
                    <input type="checkbox" name="featured" id="featured">
                    <label for="featured">Рекомендуемый товар</label>
                </div>
                
                <button type="submit" class="btn">Сохранить</button>
                <button type="button" class="btn" onclick="document.getElementById('addForm').style.display='none'">Отмена</button>
            </form>
        </div>
        
        <div class="recent-orders">
            <h2>Список товаров</h2>
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Изображение</th>
                        <th>Название</th>
                        <th>Категория</th>
                        <th>Цена</th>
                        <th>В наличии</th>
                        <th>Реком.</th>
                        <th>Действия</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($products as $product): ?>
                        <tr>
                            <td>#<?= $product['id'] ?></td>
                            <td>
                                <?php if ($product['image']): ?>
                                    <img src="<?= $product['image'] ?>" alt="" style="width: 50px; height: 50px; object-fit: cover; border-radius: 4px;">
                                <?php else: ?>
                                    Нет фото
                                <?php endif; ?>
                            </td>
                            <td><?= htmlspecialchars($product['name']) ?></td>
                            <td><?= $product['category_name'] ?? 'Без категории' ?></td>
                            <td><?= formatPrice($product['price']) ?></td>
                            <td><?= $product['stock'] ?> шт.</td>
                            <td><?= $product['featured'] ? '✓' : '✗' ?></td>
                            <td>
                                <a href="#" class="edit-product" onclick="editProduct(<?= htmlspecialchars(json_encode($product)) ?>)">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form method="POST" style="display: inline;" onsubmit="return confirm('Удалить товар?')">
                                    <input type="hidden" name="action" value="delete">
                                    <input type="hidden" name="id" value="<?= $product['id'] ?>">
                                    <button type="submit" class="delete-product" style="border: none; background: none;">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </main>

    <script>
        document.getElementById('showAddForm').addEventListener('click', function() {
            document.getElementById('addForm').style.display = 'block';
        });
        
        function editProduct(product) {
            const form = document.createElement('div');
            form.className = 'product-form';
            form.innerHTML = `
                <h2>Редактирование товара</h2>
                <form method="POST">
                    <input type="hidden" name="action" value="edit">
                    <input type="hidden" name="id" value="${product.id}">
                    
                    <div class="form-group">
                        <label>Категория *</label>
                        <select name="category_id" required>
                            <?php foreach ($categories as $cat): ?>
                                <option value="<?= $cat['id'] ?>" ${product.category_id == <?= $cat['id'] ?> ? 'selected' : ''}>
                                    <?= $cat['name'] ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label>Название товара *</label>
                        <input type="text" name="name" value="${product.name}" required>
                    </div>
                    
                    <div class="form-group">
                        <label>Описание</label>
                        <textarea name="description" rows="5">${product.description || ''}</textarea>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label>Цена *</label>
                            <input type="number" name="price" step="0.01" min="0" value="${product.price}" required>
                        </div>
                        
                        <div class="form-group">
                            <label>Старая цена</label>
                            <input type="number" name="old_price" step="0.01" min="0" value="${product.old_price || ''}">
                        </div>
                        
                        <div class="form-group">
                            <label>Количество *</label>
                            <input type="number" name="stock" min="0" value="${product.stock}" required>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label>URL изображения</label>
                        <input type="url" name="image" value="${product.image || ''}" placeholder="https://...">
                        ${product.image ? `<img src="${product.image}" class="product-image-preview">` : ''}
                    </div>
                    
                    <div class="checkbox-group">
                        <input type="checkbox" name="featured" id="featured_edit" ${product.featured ? 'checked' : ''}>
                        <label for="featured_edit">Рекомендуемый товар</label>
                    </div>
                    
                    <button type="submit" class="btn">Сохранить</button>
                    <button type="button" class="btn" onclick="this.closest('.product-form').remove()">Отмена</button>
                </form>
            `;
            
            document.querySelector('main').insertBefore(form, document.querySelector('.recent-orders'));
        }
    </script>
</body>
</html>