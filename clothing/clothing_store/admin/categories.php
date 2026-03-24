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

// Добавление/редактирование категории
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action'])) {
        if ($_POST['action'] === 'add') {
            db()->insert('categories', [
                'name' => $_POST['name'],
                'slug' => slugify($_POST['name']),
                'icon' => $_POST['icon']
            ]);
            $message = 'Категория добавлена';
        } elseif ($_POST['action'] === 'edit') {
            db()->update('categories', [
                'name' => $_POST['name'],
                'slug' => slugify($_POST['name']),
                'icon' => $_POST['icon']
            ], 'id = ?', [$_POST['id']]);
            $message = 'Категория обновлена';
        } elseif ($_POST['action'] === 'delete') {
            // Проверяем, есть ли товары в категории
            $products = db()->fetchOne("SELECT COUNT(*) as count FROM products WHERE category_id = ?", [$_POST['id']]);
            if ($products['count'] > 0) {
                $error = 'Нельзя удалить категорию, в которой есть товары';
            } else {
                db()->delete('categories', 'id = ?', [$_POST['id']]);
                $message = 'Категория удалена';
            }
        }
    }
}

$categories = db()->fetchAll("SELECT * FROM categories ORDER BY name");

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
    <title>Управление категориями - Админ-панель</title>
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
        <h1>Управление категориями</h1>
        
        <?php if ($message): ?>
            <div class="alert success"><?= $message ?></div>
        <?php endif; ?>
        
        <?php if ($error): ?>
            <div class="alert error"><?= $error ?></div>
        <?php endif; ?>
        
        <button class="btn" id="showAddForm">➕ Добавить категорию</button>
        
        <div class="product-form" id="addForm" style="display: none;">
            <h2>Добавление категории</h2>
            <form method="POST">
                <input type="hidden" name="action" value="add">
                
                <div class="form-group">
                    <label>Название категории *</label>
                    <input type="text" name="name" required>
                </div>
                
                <div class="form-group">
                    <label>Иконка (Font Awesome класс)</label>
                    <input type="text" name="icon" placeholder="fa-tshirt">
                    <small>Например: fa-tshirt, fa-user-tie, fa-shoe-prints</small>
                </div>
                
                <button type="submit" class="btn">Сохранить</button>
                <button type="button" class="btn" onclick="document.getElementById('addForm').style.display='none'">Отмена</button>
            </form>
        </div>
        
        <div class="recent-orders">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Название</th>
                        <th>Slug</th>
                        <th>Иконка</th>
                        <th>Товаров</th>
                        <th>Действия</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($categories as $category): ?>
                        <?php $productsCount = db()->fetchOne("SELECT COUNT(*) as count FROM products WHERE category_id = ?", [$category['id']])['count']; ?>
                        <tr>
                            <td>#<?= $category['id'] ?></td>
                            <td><?= htmlspecialchars($category['name']) ?></td>
                            <td><?= $category['slug'] ?></td>
                            <td><i class="fas <?= $category['icon'] ?>"></i> <?= $category['icon'] ?></td>
                            <td><?= $productsCount ?></td>
                            <td>
                                <a href="#" class="edit-product" onclick="editCategory(<?= htmlspecialchars(json_encode($category)) ?>)">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form method="POST" style="display: inline;" onsubmit="return confirm('Удалить категорию?')">
                                    <input type="hidden" name="action" value="delete">
                                    <input type="hidden" name="id" value="<?= $category['id'] ?>">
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
        
        function editCategory(category) {
            const form = document.createElement('div');
            form.className = 'product-form';
            form.innerHTML = `
                <h2>Редактирование категории</h2>
                <form method="POST">
                    <input type="hidden" name="action" value="edit">
                    <input type="hidden" name="id" value="${category.id}">
                    
                    <div class="form-group">
                        <label>Название категории *</label>
                        <input type="text" name="name" value="${category.name}" required>
                    </div>
                    
                    <div class="form-group">
                        <label>Иконка (Font Awesome класс)</label>
                        <input type="text" name="icon" value="${category.icon || ''}" placeholder="fa-tshirt">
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