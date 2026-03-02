-- Run this SQL in phpMyAdmin to add cart table
-- This allows cart to persist across sessions

CREATE TABLE IF NOT EXISTS cart (
    cart_id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    item_id INT NOT NULL,
    quantity INT NOT NULL DEFAULT 1,
    added_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE,
    FOREIGN KEY (item_id) REFERENCES menu_items(item_id) ON DELETE CASCADE,
    UNIQUE KEY unique_user_item (user_id, item_id)
);

-- This table structure ensures:
-- 1. Each user can have multiple cart items
-- 2. Each item can only appear once per user (unique_user_item)
-- 3. Cart items are automatically deleted when user or item is deleted
-- 4. We track when items were added