<?php
session_start();
require_once 'config/database.php';

// Generate tab ID if it doesn't exist
if (!isset($_SESSION['tab_id'])) {
    $_SESSION['tab_id'] = uniqid('tab_', true);
}

$tab_id = $_SESSION['tab_id'];

// Check if user is logged in for THIS tab
if (!isset($_SESSION['tab_' . $tab_id . '_user_id'])) {
    header('Location: login.php');
    exit();
}

$user_id = $_SESSION['tab_' . $tab_id . '_user_id'];
$user_full_name = $_SESSION['tab_' . $tab_id . '_full_name'];

// Get all orders for this user
$orders_query = "SELECT * FROM orders WHERE user_id = ? ORDER BY order_date DESC";
$stmt = mysqli_prepare($conn, $orders_query);
mysqli_stmt_bind_param($stmt, "i", $user_id);
mysqli_stmt_execute($stmt);
$orders_result = mysqli_stmt_get_result($stmt);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Orders - Pokhara Palate</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <!-- Navigation Bar -->
    <nav class="navbar">
        <div class="container">
            <div class="nav-brand">
                <h1>🍽️ Pokhara Palate</h1>
            </div>
            <ul class="nav-menu">
                <li><a href="index.php">Home</a></li>
                <li><a href="menu.php">Menu</a></li>
                <li><a href="cart.php">🛒 Cart</a></li>
                <li><a href="my-orders.php" class="active">My Orders</a></li>
                <li><a href="#">👤 <?php echo htmlspecialchars($user_full_name); ?></a></li>
                <li><a href="logout.php">Logout</a></li>
            </ul>
        </div>
    </nav>

    <!-- Orders Header -->
    <section class="page-header">
        <div class="container">
            <h1>My Orders</h1>
            <p>View your order history</p>
        </div>
    </section>

    <!-- Orders Content -->
    <section class="orders-section">
        <div class="container">
            <?php if (mysqli_num_rows($orders_result) == 0): ?>
                <div class="empty-orders">
                    <h2>No Orders Yet</h2>
                    <p>You haven't placed any orders. Start ordering now!</p>
                    <a href="menu.php" class="btn btn-primary">Browse Menu</a>
                </div>
            <?php else: ?>
                <div class="orders-list">
                    <?php while ($order = mysqli_fetch_assoc($orders_result)): ?>
                        <?php
                        // Get items for this order
                        $items_query = "SELECT oi.*, m.item_name 
                                       FROM order_items oi 
                                       JOIN menu_items m ON oi.item_id = m.item_id 
                                       WHERE oi.order_id = ?";
                        $items_stmt = mysqli_prepare($conn, $items_query);
                        mysqli_stmt_bind_param($items_stmt, "i", $order['order_id']);
                        mysqli_stmt_execute($items_stmt);
                        $items_result = mysqli_stmt_get_result($items_stmt);
                        ?>
                        
                        <div class="order-card">
                            <div class="order-header">
                                <div class="order-info">
                                    <h3>Order #<?php echo str_pad($order['order_id'], 6, '0', STR_PAD_LEFT); ?></h3>
                                    <p class="order-date"><?php echo date('F j, Y, g:i a', strtotime($order['order_date'])); ?></p>
                                </div>
                                <div class="order-status">
                                    <span class="status-badge status-<?php echo $order['order_status']; ?>">
                                        <?php echo ucfirst($order['order_status']); ?>
                                    </span>
                                </div>
                            </div>
                            
                            <div class="order-items">
                                <?php while ($item = mysqli_fetch_assoc($items_result)): ?>
                                    <div class="order-item">
                                        <span class="item-name"><?php echo htmlspecialchars($item['item_name']); ?> × <?php echo $item['quantity']; ?></span>
                                        <span class="item-price">NPR <?php echo number_format($item['price_at_order'] * $item['quantity'], 2); ?></span>
                                    </div>
                                <?php endwhile; ?>
                            </div>
                            
                            <div class="order-footer">
                                <div class="order-address">
                                    <strong>Delivery:</strong> <?php echo htmlspecialchars($order['delivery_address']); ?>
                                </div>
                                <div class="order-total">
                                    <strong>Total: NPR <?php echo number_format($order['total_amount'], 2); ?></strong>
                                </div>
                            </div>
                        </div>
                    <?php endwhile; ?>
                </div>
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
                        <li><a href="my-orders.php">My Orders</a></li>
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
</body>
</html>