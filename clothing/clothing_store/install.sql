-- Создание базы данных
CREATE DATABASE IF NOT EXISTS clothing_store 
CHARACTER SET utf8mb4 
COLLATE utf8mb4_unicode_ci;

USE clothing_store;

-- Таблица пользователей
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    full_name VARCHAR(100),
    phone VARCHAR(20),
    address TEXT,
    role ENUM('user', 'admin') DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Таблица категорий
CREATE TABLE IF NOT EXISTS categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(50) NOT NULL,
    slug VARCHAR(50) UNIQUE NOT NULL,
    icon VARCHAR(50),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Таблица товаров
CREATE TABLE IF NOT EXISTS products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    category_id INT,
    name VARCHAR(200) NOT NULL,
    slug VARCHAR(200) UNIQUE NOT NULL,
    description TEXT,
    price DECIMAL(10, 2) NOT NULL,
    old_price DECIMAL(10, 2),
    image VARCHAR(500),
    stock INT DEFAULT 0,
    featured BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL
);

-- Таблица корзины
CREATE TABLE IF NOT EXISTS cart (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    session_id VARCHAR(255),
    product_id INT NOT NULL,
    quantity INT DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE,
    UNIQUE KEY unique_cart_item (user_id, product_id)
);

-- Таблица заказов
CREATE TABLE IF NOT EXISTS orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_number VARCHAR(50) UNIQUE NOT NULL,
    user_id INT,
    guest_email VARCHAR(100),
    guest_name VARCHAR(100),
    guest_phone VARCHAR(20),
    guest_address TEXT,
    total_amount DECIMAL(10, 2) NOT NULL,
    payment_method ENUM('cash', 'card') DEFAULT 'cash',
    payment_status ENUM('pending', 'paid', 'failed') DEFAULT 'pending',
    order_status ENUM('pending', 'processing', 'shipped', 'delivered', 'cancelled') DEFAULT 'pending',
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
);

-- Таблица деталей заказа
CREATE TABLE IF NOT EXISTS order_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    product_id INT,
    product_name VARCHAR(200) NOT NULL,
    product_price DECIMAL(10, 2) NOT NULL,
    quantity INT NOT NULL,
    total_price DECIMAL(10, 2) NOT NULL,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE SET NULL
);

-- Вставка категорий
INSERT INTO categories (name, slug, icon) VALUES
('Футболки', 't-shirts', '👕'),
('Рубашки', 'shirts', '👔'),
('Обувь', 'shoes', '👟');

-- Вставка товаров
INSERT INTO products (category_id, name, slug, description, price, image, stock, featured) VALUES
(1, 'Белая футболка', 'white-tshirt', 'Классическая белая футболка из 100% хлопка', 1990, 'https://images.unsplash.com/photo-1521572163474-6864f9cf17ab?w=500', 50, TRUE),
(1, 'Черная футболка', 'black-tshirt', 'Базовая черная футболка оверсайз', 1990, 'https://images.unsplash.com/photo-1618354691373-d851c5c3a990?w=500', 45, TRUE),
(1, 'Футболка с принтом', 'printed-tshirt', 'Футболка с оригинальным принтом', 2290, 'https://images.unsplash.com/photo-1503341504253-dff4815485f1?w=500', 30, FALSE),
(2, 'Льняная рубашка', 'linen-shirt', 'Легкая льняная рубашка для лета', 3490, 'https://images.unsplash.com/photo-1598033121414-5e17d4741ce0?w=500', 25, TRUE),
(2, 'Джинсовая рубашка', 'denim-shirt', 'Стильная джинсовая рубашка', 3990, 'https://images.unsplash.com/photo-1604695573705-6c23c90f6c77?w=500', 20, FALSE),
(2, 'Рубашка оверсайз', 'oversize-shirt', 'Свободная рубашка оверсайз', 3790, 'https://images.unsplash.com/photo-1598033121414-5e17d4741ce0?w=500', 15, FALSE),
(3, 'Кеды белые', 'white-sneakers', 'Белые кеды на толстой подошве', 4990, 'https://images.unsplash.com/photo-1549298916-b41d501d3772?w=500', 40, TRUE),
(3, 'Кроссовки', 'sneakers', 'Удобные кроссовки для повседневной носки', 6990, 'https://images.unsplash.com/photo-1606107557195-0e29a4b5b4aa?w=500', 35, TRUE);

-- Создание тестового администратора (пароль: admin123)
INSERT INTO users (username, email, password, full_name, role) VALUES
('admin', 'admin@clothingstore.com', '$2y$10$YourHashHere', 'Администратор', 'admin');

-- Создание тестового пользователя (пароль: user123)
INSERT INTO users (username, email, password, full_name, role) VALUES
('user', 'user@example.com', '$2y$10$YourHashHere', 'Иван Петров', 'user');