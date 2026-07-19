
-- ============================================================
-- 1. TABEL USERS
-- ============================================================
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    username VARCHAR(50) NOT NULL UNIQUE,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'user') NOT NULL DEFAULT 'user',
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ============================================================
-- 2. TABEL PRODUCTS
-- ============================================================
CREATE TABLE IF NOT EXISTS products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(150) NOT NULL,
    description TEXT,
    price DECIMAL(12,2) NOT NULL DEFAULT 0,
    category VARCHAR(50) NOT NULL,
    image VARCHAR(255) NOT NULL,
    rating DECIMAL(2,1) NOT NULL DEFAULT 4.5,
    stock INT NOT NULL DEFAULT 10,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ============================================================
-- 3. TABEL ORDERS
-- ============================================================
CREATE TABLE IF NOT EXISTS orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    order_number VARCHAR(50) NOT NULL UNIQUE,
    total_amount DECIMAL(12,2) NOT NULL DEFAULT 0,
    status ENUM('pending','paid','shipped','completed','cancelled') NOT NULL DEFAULT 'pending',
    payment_method VARCHAR(50) NOT NULL,
    shipping_address TEXT NOT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ============================================================
-- 4. TABEL ORDER_ITEMS
-- ============================================================
CREATE TABLE IF NOT EXISTS order_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT NOT NULL DEFAULT 1,
    price DECIMAL(12,2) NOT NULL,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ============================================================
-- 5. TABEL NOTIFICATIONS (dipakai classes/Observer.php)
-- ============================================================
CREATE TABLE IF NOT EXISTS notifications (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    order_id INT NOT NULL,
    type ENUM('email','sms') NOT NULL,
    message TEXT NOT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ============================================================
-- 6. TABEL CONTACT_MESSAGES (dipakai contact.php - contoh CRUD Prosedural)
-- ============================================================
CREATE TABLE IF NOT EXISTS contact_messages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    subject VARCHAR(150) NOT NULL,
    comment TEXT NOT NULL,
    status ENUM('unread','read') NOT NULL DEFAULT 'unread',
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ============================================================
-- DATA CONTOH (SEED DATA)
-- Password disimpan plaintext HANYA untuk 3 akun demo di bawah ini supaya cocok
-- dengan kredensial demo yang ditampilkan di halaman login.php. login.php sudah
-- mendukung password_verify() untuk hash + fallback plaintext untuk akun demo ini.
-- Akun baru lewat register.php otomatis tersimpan sebagai hash (password_hash()).
-- ============================================================
INSERT INTO users (nama, username, email, password, role) VALUES
('Administrator', 'admin', 'admin@diorist.com', 'admin123', 'admin'),
('Member Silver', 'member', 'member@diorist.com', 'member123', 'user'),
('Regular User', 'user', 'user@diorist.com', 'user123', 'user');

INSERT INTO products (name, description, price, category, image, rating, stock) VALUES
('Lady Dior Bag', 'Elegant quilted leather handbag with iconic charm details.', 45000000, 'Bags', 'assets/img/shop_01.jpg', 4.8, 5),
('Dior Saddle Bag', 'Iconic saddle-shaped bag crafted from premium calfskin.', 38000000, 'Bags', 'assets/img/shop_02.jpg', 4.7, 8),
('Dior D-Sneaker', 'Modern sneaker with heritage Dior Oblique canvas.', 15000000, 'Shoes', 'assets/img/shop_03.jpg', 4.5, 12),
('J''Adior Slingback Pump', 'Signature slingback pump with satin bow.', 18000000, 'Shoes', 'assets/img/shop_04.jpg', 4.6, 6),
('30 Montaigne Sunglasses', 'Statement sunglasses with signature CD frame.', 8500000, 'Accessories', 'assets/img/shop_05.jpg', 4.4, 15),
('Dior Oblique Scarf', 'Silk twill scarf with iconic Oblique motif.', 6500000, 'Accessories', 'assets/img/shop_06.jpg', 4.3, 20),
('Bar Jacket', 'Tailored jacket reinterpreting the iconic New Look silhouette.', 55000000, 'Clothing', 'assets/img/category_img_01.jpg', 4.9, 3),
('Dior Essential Tee', 'Cotton t-shirt with embroidered Dior signature.', 9500000, 'Clothing', 'assets/img/category_img_02.jpg', 4.2, 25);

-- Data contoh contact_messages (untuk demo halaman admin/contact_messages.php - CRUD Prosedural)
INSERT INTO contact_messages (name, email, subject, comment, status) VALUES
('Siti Aminah', 'siti.aminah@example.com', 'Tanya Ukuran Tas', 'Apakah Lady Dior Bag tersedia dalam ukuran mini?', 'unread'),
('Budi Santoso', 'budi.santoso@example.com', 'Komplain Pengiriman', 'Paket saya belum sampai padahal sudah 5 hari.', 'read');
