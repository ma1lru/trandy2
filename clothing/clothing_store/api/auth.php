<?php
require_once 'includes/config.php';
require_once 'includes/db.php';
require_once 'includes/functions.php';
require_once 'includes/session.php';

$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['login'])) {
        // Вход
        $result = loginUser($_POST['email'], $_POST['password']);
        if ($result['success']) {
            redirect('index.php');
        } else {
            $error = $result['message'];
        }
    } elseif (isset($_POST['register'])) {
        // Регистрация
        if ($_POST['password'] !== $_POST['password_confirm']) {
            $error = 'Пароли не совпадают';
        } else {
            $result = registerUser([
                'username' => $_POST['username'],
                'email' => $_POST['email'],
                'password' => $_POST['password'],
                'full_name' => $_POST['full_name'],
                'phone' => $_POST['phone']
            ]);
            
            if ($result['success']) {
                $message = 'Регистрация успешна! Теперь вы можете войти';
            } else {
                $error = $result['message'];
            }
        }
    }
}

$cartTotal = getCartTotal();
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= SITE_NAME ?> - Вход</title>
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
                    <li><a href="auth.php" class="active">Вход</a></li>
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
        <div class="auth-container">
            <?php if ($message): ?>
                <div class="alert success"><?= $message ?></div>
            <?php endif; ?>
            
            <?php if ($error): ?>
                <div class="alert error"><?= $error ?></div>
            <?php endif; ?>

            <div class="auth-tabs">
                <button class="auth-tab <?= !isset($_GET['register']) ? 'active-auth-tab' : '' ?>" id="loginTab">Вход</button>
                <button class="auth-tab <?= isset($_GET['register']) ? 'active-auth-tab' : '' ?>" id="registerTab">Регистрация</button>
            </div>

            <form id="loginForm" class="auth-form <?= !isset($_GET['register']) ? 'active-form' : '' ?>" method="POST">
                <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
                
                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="email" placeholder="example@mail.com" required>
                </div>
                
                <div class="form-group">
                    <label>Пароль</label>
                    <input type="password" name="password" placeholder="********" required>
                </div>
                
                <button type="submit" name="login" class="auth-submit">Войти</button>
            </form>

            <form id="registerForm" class="auth-form <?= isset($_GET['register']) ? 'active-form' : '' ?>" method="POST">
                <input type="hidden" name="csrf_token" value="<?= csrf_token() ?>">
                
                <div class="form-group">
                    <label>Имя пользователя</label>
                    <input type="text" name="username" placeholder="username" required>
                </div>
                
                <div class="form-group">
                    <label>Полное имя</label>
                    <input type="text" name="full_name" placeholder="Иван Петров">
                </div>
                
                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="email" placeholder="example@mail.com" required>
                </div>
                
                <div class="form-group">
                    <label>Телефон</label>
                    <input type="tel" name="phone" placeholder="+7 (999) 123-45-67">
                </div>
                
                <div class="form-group">
                    <label>Пароль</label>
                    <input type="password" name="password" placeholder="********" required>
                </div>
                
                <div class="form-group">
                    <label>Подтверждение пароля</label>
                    <input type="password" name="password_confirm" placeholder="********" required>
                </div>
                
                <button type="submit" name="register" class="auth-submit">Зарегистрироваться</button>
            </form>
        </div>
    </main>

    <footer>
        <p>© 2026 <?= SITE_NAME ?>. Все права защищены.</p>
    </footer>

    <script src="assets/js/script.js"></script>
</body>
</html>