CREATE TABLE users (
    user_id INT PRIMARY KEY AUTO_INCREMENT,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    phone VARCHAR(10) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    user_type ENUM('customer', 'admin') DEFAULT 'customer',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE categories (
    category_id INT PRIMARY KEY AUTO_INCREMENT,
    category_name VARCHAR(100) NOT NULL,
    display_order INT DEFAULT 0
);

CREATE TABLE menu_items (
    item_id INT PRIMARY KEY AUTO_INCREMENT,
    category_id INT NOT NULL,
    item_name VARCHAR(150) NOT NULL,
    price DECIMAL(8, 2) NOT NULL,
    description TEXT,
    is_available BOOLEAN DEFAULT TRUE,
    FOREIGN KEY (category_id) REFERENCES categories(category_id)
);

CREATE TABLE orders (
    order_id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    order_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    total_amount DECIMAL(10, 2) NOT NULL,
    subtotal DECIMAL(10, 2) NOT NULL,
    discount_amount DECIMAL(10, 2) DEFAULT 0,
    vat_amount DECIMAL(10, 2) NOT NULL,
    order_status VARCHAR(20) DEFAULT 'pending',
    delivery_address TEXT NOT NULL,
    phone VARCHAR(10) NOT NULL,
    FOREIGN KEY (user_id) REFERENCES users(user_id)
);

CREATE TABLE order_items (
    order_item_id INT PRIMARY KEY AUTO_INCREMENT,
    order_id INT NOT NULL,
    item_id INT NOT NULL,
    quantity INT NOT NULL,
    price_at_order DECIMAL(8, 2) NOT NULL,
    FOREIGN KEY (order_id) REFERENCES orders(order_id),
    FOREIGN KEY (item_id) REFERENCES menu_items(item_id)
);

INSERT INTO categories (category_name, display_order) VALUES
('Appetizers', 1),
('Main Course', 2),
('Breads', 3),
('Desserts', 4),
('Beverages', 5);

INSERT INTO menu_items (category_id, item_name, price, description, is_available) VALUES
(1, 'Momo', 250.00, 'Dumplings', TRUE),
(1, 'Samosa', 150.00, 'Fried pastry', TRUE),
(2, 'Chicken Curry', 350.00, 'Spiced chicken', TRUE),
(2, 'Dal Bhat', 220.00, 'Lentils with rice', TRUE),
(3, 'Naan', 80.00, 'Indian bread', TRUE),
(4, 'Gulab Jamun', 140.00, 'Sweet dumplings', TRUE),
(5, 'Mango Lassi', 180.00, 'Yogurt drink', TRUE);