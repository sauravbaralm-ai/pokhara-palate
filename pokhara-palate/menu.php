<?php
// Start session
session_start();

// Generate a unique tab ID if it doesn't exist
if (!isset($_SESSION['tab_id'])) {
    $_SESSION['tab_id'] = uniqid('tab_', true);
}

$tab_id = $_SESSION['tab_id'];

// Include database connection
require_once 'config/database.php';

// Get all categories
$categories_query = "SELECT * FROM categories ORDER BY display_order";
$categories_result = mysqli_query($conn, $categories_query);

// Get all menu items
$menu_query = "SELECT m.*, c.category_name 
FROM menu_items m 
JOIN categories c ON m.category_id = c.category_id 
WHERE m.is_available = TRUE 
ORDER BY c.display_order, m.item_name";
$menu_result = mysqli_query($conn, $menu_query);

// Organize items by category
$menu_by_category = [];
while ($item = mysqli_fetch_assoc($menu_result)) {
    $menu_by_category[$item['category_name']][] = $item;
}

// Check if user is logged in for THIS tab
$is_logged_in = isset($_SESSION['tab_' . $tab_id . '_user_id']);
$user_full_name = $is_logged_in ? $_SESSION['tab_' . $tab_id . '_full_name'] : '';

// Check for cart message
$cart_message = '';
if (isset($_SESSION['cart_message'])) {
    $cart_message = $_SESSION['cart_message'];
    unset($_SESSION['cart_message']);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Menu - Pokhara Palate</title>
    <link rel="stylesheet" href="css/style.css">
    <style>
        .notification {
            position: fixed;
            top: 20px;
            right: 20px;
            background-color: #4CAF50;
            color: white;
            padding: 16px 24px;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
            z-index: 9999;
            animation: slideIn 0.3s ease-in-out;
            max-width: 300px;
        }

        @keyframes slideIn {
            from {
                transform: translateX(400px);
                opacity: 0;
            }
            to {
                transform: translateX(0);
                opacity: 1;
            }
        }

        @keyframes slideOut {
            from {
                transform: translateX(0);
                opacity: 1;
            }
            to {
                transform: translateX(400px);
                opacity: 0;
            }
        }

        .notification.hide {
            animation: slideOut 0.3s ease-in-out forwards;
        }

        .notification-icon {
            display: inline-block;
            margin-right: 10px;
            font-size: 20px;
        }

        .notification-text {
            display: inline-block;
            font-weight: 500;
            font-size: 14px;
        }
    </style>
</head>
<body>
    <!-- Notification -->
    <?php if ($cart_message): ?>
        <div class="notification" id="cartNotification">
            <span class="notification-icon">✅</span>
            <span class="notification-text"><?php echo htmlspecialchars($cart_message); ?></span>
        </div>
    <?php endif; ?>

    <!-- Navigation Bar -->
    <nav class="navbar">
        <div class="container">
            <div class="nav-brand">
                <h1>🍽️ Pokhara Palate</h1>
            </div>
            <ul class="nav-menu">
                <li><a href="index.php">Home</a></li>
                <li><a href="menu.php" class="active">Menu</a></li>
                <?php if ($is_logged_in): ?>
                    <li><a href="cart.php">🛒 Cart</a></li>
                    <li><a href="my-orders.php">📋 My Orders</a></li>
                    <li><a href="#">👤 <?php echo htmlspecialchars($user_full_name); ?></a></li>
                    <li><a href="logout.php">Logout</a></li>
                <?php else: ?>
                    <li><a href="login.php">Login</a></li>
                    <li><a href="signup.php">Sign Up</a></li>
                <?php endif; ?>
            </ul>
        </div>
    </nav>

    <!-- Menu Header -->
    <section class="page-header">
        <div class="container">
            <h1>Our Menu</h1>
            <p>Discover the authentic taste of Nepal</p>
        </div>
    </section>

    <!-- Menu Items -->
    <section class="menu-section">
        <div class="container">
            <?php if (empty($menu_by_category)): ?>
                <div class="no-items">
                    <p>No menu items available at the moment. Please check back later!</p>
                </div>
            <?php else: ?>
                <?php foreach ($menu_by_category as $category_name => $items): ?>
                    <div class="category-section">
                        <h2 class="category-title"><?php echo htmlspecialchars($category_name); ?></h2>
                        <div class="menu-grid">
                            <?php foreach ($items as $item): ?>
                                <div class="menu-card">
                                    <div class="menu-card-image">
                                        <?php if (!empty($item['image_url']) && file_exists($item['image_url'])): ?>
                                            <img src="<?php echo htmlspecialchars($item['image_url']); ?>" 
                                                 alt="<?php echo htmlspecialchars($item['item_name']); ?>"
                                                 onerror="this.parentElement.innerHTML='<div class=\'no-image\'><span>🍽️</span></div>'">
                                        <?php else: ?>
                                            <div class="no-image">
                                                <span>🍽️</span>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                    <div class="menu-card-content">
                                        <h3><?php echo htmlspecialchars($item['item_name']); ?></h3>
                                        <p class="menu-description">
                                            <?php echo htmlspecialchars($item['description']); ?>
                                        </p>
                                        <div class="menu-card-footer">
                                            <span class="price">NPR <?php echo number_format($item['price'], 2); ?></span>
                                            <?php if ($is_logged_in): ?>
                                                <form method="POST" action="add-to-cart.php" style="margin: 0;">
                                                    <input type="hidden" name="item_id" value="<?php echo $item['item_id']; ?>">
                                                    <input type="hidden" name="item_name" value="<?php echo htmlspecialchars($item['item_name']); ?>">
                                                    <input type="hidden" name="price" value="<?php echo $item['price']; ?>">
                                                    <button type="submit" class="btn btn-add-cart">Add to Cart</button>
                                                </form>
                                            <?php else: ?>
                                                <a href="login.php" class="btn btn-add-cart">Login to Order</a>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="footer-content">
                <div class="footer-section">
                    <h3>Pokhara Palate</h3>
                    <p>Authentic Nepali Cuisine</p>
                    <p>Lakeside, Pokhara, Nepal</p>
                </div>
                <div class="footer-section">
                    <h3>Quick Links</h3>
                    <ul>
                        <li><a href="index.php">Home</a></li>
                        <li><a href="menu.php">Menu</a></li>
                        <li><a href="login.php">Login</a></li>
                        <li><a href="signup.php">Sign Up</a></li>
                    </ul>
                </div>
                <div class="footer-section">
                    <h3>Contact Us</h3>
                    <p>📞 Phone: 061-123456</p>
                    <p>📧 Email: info@pokhrapalate.com</p>
                    <p>⏰ Open: 10 AM - 10 PM Daily</p>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; 2025 Pokhara Palate. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <script>
        // Auto-hide notification after 3 seconds
        const notification = document.getElementById('cartNotification');
        if (notification) {
            setTimeout(() => {
                notification.classList.add('hide');
            }, 3000);
        }

        // Generate or retrieve tab ID from localStorage
        let tabId = localStorage.getItem('tabId');
        if (!tabId) {
            tabId = 'tab_' + Math.random().toString(36).substr(2, 9) + '_' + Date.now();
            localStorage.setItem('tabId', tabId);
        }
    </script>
</body>
</html>