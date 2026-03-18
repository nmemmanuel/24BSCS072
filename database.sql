-- ============================================================
--  KASOZI HOME FURNITURE - Complete Database Schema
--  Import via phpMyAdmin or: mysql -u root -p < database.sql
-- ============================================================

CREATE DATABASE IF NOT EXISTS kasozi_furniture CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE kasozi_furniture;

-- Users Table
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    phone VARCHAR(20),
    address TEXT,
    district VARCHAR(100),
    role ENUM('customer','admin') DEFAULT 'customer',
    reset_token VARCHAR(100) NULL,
    reset_expires DATETIME NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Categories Table
CREATE TABLE categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    slug VARCHAR(120) NOT NULL UNIQUE,
    description TEXT,
    image VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Products Table
CREATE TABLE products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    category_id INT NOT NULL,
    name VARCHAR(200) NOT NULL,
    slug VARCHAR(220) NOT NULL UNIQUE,
    description TEXT,
    short_description VARCHAR(300),
    price DECIMAL(12,2) NOT NULL,
    discount_price DECIMAL(12,2) DEFAULT NULL,
    stock INT DEFAULT 0,
    material VARCHAR(100),
    dimensions VARCHAR(150),
    weight DECIMAL(6,2),
    featured TINYINT(1) DEFAULT 0,
    new_arrival TINYINT(1) DEFAULT 0,
    status ENUM('active','inactive') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE CASCADE
);

-- Product Images
CREATE TABLE product_images (
    id INT AUTO_INCREMENT PRIMARY KEY,
    product_id INT NOT NULL,
    image_path VARCHAR(255) NOT NULL,
    is_primary TINYINT(1) DEFAULT 0,
    sort_order INT DEFAULT 0,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
);

-- Product Variants (color, size, material)
CREATE TABLE product_variants (
    id INT AUTO_INCREMENT PRIMARY KEY,
    product_id INT NOT NULL,
    variant_type ENUM('color','size','material') NOT NULL,
    variant_value VARCHAR(100) NOT NULL,
    price_adjustment DECIMAL(10,2) DEFAULT 0.00,
    stock INT DEFAULT 0,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
);

-- Delivery Zones
CREATE TABLE delivery_zones (
    id INT AUTO_INCREMENT PRIMARY KEY,
    district VARCHAR(100) NOT NULL,
    zone_name VARCHAR(100),
    fee DECIMAL(10,2) NOT NULL,
    estimated_days INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Orders
CREATE TABLE orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NULL,
    order_number VARCHAR(50) NOT NULL UNIQUE,
    guest_name VARCHAR(100),
    guest_email VARCHAR(150),
    guest_phone VARCHAR(20),
    delivery_address TEXT NOT NULL,
    district VARCHAR(100) NOT NULL,
    delivery_fee DECIMAL(10,2) DEFAULT 0,
    subtotal DECIMAL(12,2) NOT NULL,
    total DECIMAL(12,2) NOT NULL,
    payment_method VARCHAR(50),
    payment_status ENUM('pending','paid','failed') DEFAULT 'pending',
    order_status ENUM('pending','processing','shipped','delivered','cancelled') DEFAULT 'pending',
    flutterwave_ref VARCHAR(200),
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
);

-- Order Items
CREATE TABLE order_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    product_id INT NOT NULL,
    product_name VARCHAR(200),
    variant_info VARCHAR(200),
    quantity INT NOT NULL,
    unit_price DECIMAL(12,2) NOT NULL,
    subtotal DECIMAL(12,2) NOT NULL,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE RESTRICT
);

-- Cart (DB-based, linked to session or user)
CREATE TABLE carts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    session_id VARCHAR(100),
    user_id INT NULL,
    product_id INT NOT NULL,
    variant_info VARCHAR(200),
    quantity INT DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
);

-- Wishlist
CREATE TABLE wishlist (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    product_id INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY unique_wishlist (user_id, product_id),
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
);

-- Reviews
CREATE TABLE reviews (
    id INT AUTO_INCREMENT PRIMARY KEY,
    product_id INT NOT NULL,
    user_id INT NOT NULL,
    rating TINYINT NOT NULL CHECK (rating BETWEEN 1 AND 5),
    comment TEXT,
    approved TINYINT(1) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Custom Order Requests
CREATE TABLE custom_orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    product_id INT NULL,
    user_id INT NULL,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL,
    phone VARCHAR(20),
    specifications TEXT NOT NULL,
    budget_range VARCHAR(100),
    status ENUM('pending','reviewed','quoted','confirmed','completed') DEFAULT 'pending',
    admin_notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE SET NULL,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
);

-- Blog Posts
CREATE TABLE blog_posts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(200) NOT NULL,
    slug VARCHAR(220) NOT NULL UNIQUE,
    content LONGTEXT,
    excerpt TEXT,
    image VARCHAR(255),
    author_id INT,
    published TINYINT(1) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (author_id) REFERENCES users(id) ON DELETE SET NULL
);

-- ============================================================
-- SAMPLE DATA
-- ============================================================

-- Admin user (password: Admin@1234)
INSERT INTO users (name, email, password, phone, role) VALUES
('Admin Kasozi', 'admin@kasozifurniture.ug', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '+256700000000', 'admin');

-- Test customer (password: Test@1234)
INSERT INTO users (name, email, password, phone, address, district) VALUES
('John Mukasa', 'john@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '+256701234567', 'Plot 12, Nakasero Road', 'Kampala');

-- Categories
INSERT INTO categories (name, slug, description, image) VALUES
('Living Room', 'living-room', 'Elegant sofas, coffee tables and living room sets', 'living-room.jpg'),
('Bedroom', 'bedroom', 'Luxurious beds, wardrobes and bedroom furniture', 'bedroom.jpg'),
('Dining Room', 'dining-room', 'Dining tables, chairs and sideboards', 'dining-room.jpg'),
('Office', 'office', 'Executive desks, office chairs and storage', 'office.jpg'),
('Outdoor', 'outdoor', 'Patio sets, garden furniture and outdoor decor', 'outdoor.jpg'),
('Kitchen', 'kitchen', 'Kitchen islands, bar stools and breakfast sets', 'kitchen.jpg');

-- Products
INSERT INTO products (category_id, name, slug, description, short_description, price, discount_price, stock, material, dimensions, featured, new_arrival) VALUES
(1, 'Milano Sectional Sofa', 'milano-sectional-sofa', 'A stunning L-shaped sectional sofa crafted from premium fabric upholstery with solid hardwood legs. Perfect for modern living rooms, it combines comfort with contemporary style. The removable cushion covers make cleaning effortless.', 'Premium L-shaped sectional with hardwood legs and removable cushion covers.', 2850000, 2499000, 5, 'Fabric, Hardwood', '280cm x 180cm x 85cm', 1, 1),
(1, 'Oslo Coffee Table', 'oslo-coffee-table', 'Minimalist Scandinavian-inspired coffee table with a walnut veneer top and solid oak legs. Features a lower shelf for magazines and remotes. The perfect centerpiece for any living room.', 'Walnut veneer top with solid oak legs and lower shelf.', 680000, NULL, 12, 'Walnut, Oak', '120cm x 60cm x 45cm', 0, 1),
(2, 'Serene King Bed', 'serene-king-bed', 'A majestic king-size bed frame with an upholstered headboard in dove-grey linen. Built on a sturdy solid mahogany base with under-bed storage drawers. Brings hotel-level luxury to your bedroom.', 'King-size with upholstered headboard and under-bed storage.', 3200000, 2800000, 3, 'Mahogany, Linen', '210cm x 195cm x 140cm (headboard)', 1, 0),
(3, 'Cape Town Dining Set', 'cape-town-dining-set', 'A bold 6-seater dining table crafted from solid acacia wood with a live-edge finish, paired with 6 matching chairs upholstered in premium leather. Each piece is unique due to the natural wood grain.', 'Live-edge acacia table with 6 leather chairs.', 4500000, NULL, 2, 'Acacia Wood, Leather', 'Table: 200cm x 95cm x 78cm', 1, 0),
(4, 'Executive Walnut Desk', 'executive-walnut-desk', 'A premium executive desk in solid walnut with cable management ports, three deep drawers and a modesty panel. Designed for the modern professional who values both function and aesthetics.', 'Solid walnut desk with cable management and 3 drawers.', 1950000, 1750000, 8, 'Solid Walnut', '180cm x 80cm x 76cm', 0, 1),
(1, 'Velvet Accent Chair', 'velvet-accent-chair', 'A bold statement piece in deep emerald velvet with gold-tipped legs. The high back design and plush cushioning make it as comfortable as it is stylish.', 'Deep emerald velvet with gold-tipped legs.', 890000, NULL, 15, 'Velvet, Metal', '75cm x 80cm x 105cm', 0, 1),
(2, 'Nairobi Wardrobe', 'nairobi-wardrobe', 'A spacious 4-door sliding wardrobe with mirrored doors, internal shelving, a hanging rail, and two deep drawers. The mirror doors create the illusion of a larger room.', '4-door sliding wardrobe with mirrored doors and internal organiser.', 2100000, NULL, 6, 'MDF, Mirror Glass', '200cm x 60cm x 220cm', 0, 0),
(5, 'Sundown Patio Set', 'sundown-patio-set', 'A durable 4-seater outdoor rattan conversation set with UV-resistant cushions. Includes 1 sofa, 2 armchairs, and a tempered glass coffee table. Perfect for Ugandan gardens and verandas.', 'UV-resistant rattan set with tempered glass table.', 1650000, 1400000, 4, 'Rattan, Tempered Glass', 'Various', 1, 0);

-- Product Images (placeholders - will use Unsplash URLs in PHP)
INSERT INTO product_images (product_id, image_path, is_primary, sort_order) VALUES
(1, 'sofa1_main.jpg', 1, 1),(1, 'sofa1_side.jpg', 0, 2),(1, 'sofa1_detail.jpg', 0, 3),
(2, 'coffee_table_main.jpg', 1, 1),(2, 'coffee_table_side.jpg', 0, 2),
(3, 'bed_main.jpg', 1, 1),(3, 'bed_storage.jpg', 0, 2),
(4, 'dining_main.jpg', 1, 1),(4, 'dining_chairs.jpg', 0, 2),
(5, 'desk_main.jpg', 1, 1),(5, 'desk_detail.jpg', 0, 2),
(6, 'accent_chair.jpg', 1, 1),
(7, 'wardrobe_main.jpg', 1, 1),
(8, 'patio_main.jpg', 1, 1),(8, 'patio_detail.jpg', 0, 2);

-- Product Variants
INSERT INTO product_variants (product_id, variant_type, variant_value, price_adjustment, stock) VALUES
(1, 'color', 'Charcoal Grey', 0, 2),(1, 'color', 'Beige', 50000, 2),(1, 'color', 'Navy Blue', 50000, 1),
(1, 'size', '3-Seater', -400000, 5),(1, 'size', 'L-Shape Large', 200000, 3),
(3, 'color', 'Dove Grey', 0, 1),(3, 'color', 'Midnight Blue', 100000, 1),(3, 'color', 'Cream', 0, 1),
(6, 'color', 'Emerald Green', 0, 5),(6, 'color', 'Burnt Orange', 0, 5),(6, 'color', 'Dusty Pink', 0, 5);

-- Delivery Zones
INSERT INTO delivery_zones (district, zone_name, fee, estimated_days) VALUES
('Kampala Central', 'Kampala Central', 10000, 1),
('Kampala Suburbs', 'Makindye, Rubaga, Nakawa, Kawempe', 15000, 1),
('Wakiso', 'Entebbe, Nansana, Gayaza, Kira', 20000, 2),
('Mukono', 'Mukono', 25000, 2),
('Jinja', 'Jinja', 50000, 3),
('Mbarara', 'Mbarara', 80000, 4),
('Gulu', 'Gulu', 100000, 5),
('Mbale', 'Mbale', 90000, 5),
('Fort Portal', 'Fort Portal', 90000, 5),
('Kabale', 'Kabale', 100000, 6),
('Lira', 'Lira', 100000, 5),
('Soroti', 'Soroti', 95000, 5),
('Masaka', 'Masaka', 70000, 3),
('Tororo', 'Tororo', 85000, 4),
('Upcountry (Other)', 'Other Districts', 120000, 7);

-- Sample approved review
INSERT INTO reviews (product_id, user_id, rating, comment, approved) VALUES
(1, 2, 5, 'Absolutely love this sofa! Delivery was prompt and the quality exceeded my expectations. The charcoal grey colour is perfect for our living room.', 1),
(3, 2, 4, 'Beautiful bed, solid construction. Took 2 days to deliver to Kampala. Would highly recommend.', 1);
