<?php
session_start();
require_once 'config/database.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

// Check if order was placed
if (!isset($_SESSION['order_success']) || !isset($_SESSION['order_id'])) {
    header('Location: menu.php');
    exit();
}

$order_id = $_SESSION['order_id'];

// Get order details
$order_query = "SELECT o.*, u.full_name, u.email 
                FROM orders o 
                JOIN users u ON o.user_id = u.user_id 
                WHERE o.order_id = ?";
$stmt = mysqli_prepare($conn, $order_query);
mysqli_stmt_bind_param($stmt, "i", $order_id);
mysqli_stmt_execute($stmt);
$order = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

// Get order items
$items_query = "SELECT oi.*, m.item_name 
                FROM order_items oi 
                JOIN menu_items m ON oi.item_id = m.item_id 
                WHERE oi.order_id = ?";
$stmt = mysqli_prepare($conn, $items_query);
mysqli_stmt_bind_param($stmt, "i", $order_id);
mysqli_stmt_execute($stmt);
$items_result = mysqli_stmt_get_result($stmt);

// Clear the success flag
unset($_SESSION['order_success']);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Confirmed - Pokhara Palate</title>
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
                <li><a href="my-orders.php">My Orders</a></li>
                <li><a href="#">👤 <?php echo htmlspecialchars($_SESSION['full_name']); ?></a></li>
                <li><a href="logout.php">Logout</a></li>
            </ul>
        </div>
    </nav>

    <!-- Confirmation Content -->
    <section class="confirmation-section">
        <div class="container">
            <div class="confirmation-card">
                <div class="success-icon">✅</div>
                <h1>Order Placed Successfully!</h1>
                <p class="confirmation-message">Thank you for your order. Your food will be delivered soon!</p>
                
                <div class="order-details-box">
                    <h2>Order Details</h2>
                    <div class="detail-row">
                        <span>Order ID:</span>
                        <strong>#<?php echo str_pad($order['order_id'], 6, '0', STR_PAD_LEFT); ?></strong>
                    </div>
                    <div class="detail-row">
                        <span>Order Date:</span>
                        <strong><?php echo date('F j, Y, g:i a', strtotime($order['order_date'])); ?></strong>
                    </div>
                    <div class="detail-row">
                        <span>Status:</span>
                        <strong class="status-pending">Pending</strong>
                    </div>
                    <div class="detail-row">
                        <span>Delivery Address:</span>
                        <strong><?php echo htmlspecialchars($order['delivery_address']); ?></strong>
                    </div>
                </div>
                
                <div class="order-items-box">
                    <h3>Ordered Items</h3>
                    <?php while ($item = mysqli_fetch_assoc($items_result)): ?>
                        <div class="confirmation-item">
                            <span><?php echo htmlspecialchars($item['item_name']); ?> × <?php echo $item['quantity']; ?></span>
                            <span>NPR <?php echo number_format($item['price_at_order'] * $item['quantity'], 2); ?></span>
                        </div>
                    <?php endwhile; ?>
                </div>
                
                <div class="order-total-box">
                    <div class="total-row">
                        <span>Subtotal:</span>
                        <span>NPR <?php echo number_format($order['subtotal'], 2); ?></span>
                    </div>
                    <?php if ($order['discount_amount'] > 0): ?>
                        <div class="total-row discount">
                            <span>Discount (10%):</span>
                            <span>- NPR <?php echo number_format($order['discount_amount'], 2); ?></span>
                        </div>
                    <?php endif; ?>
                    <div class="total-row">
                        <span>VAT (13%):</span>
                        <span>NPR <?php echo number_format($order['vat_amount'], 2); ?></span>
                    </div>
                    <div class="total-row final">
                        <span>Total Paid:</span>
                        <span>NPR <?php echo number_format($order['total_amount'], 2); ?></span>
                    </div>
                </div>
                
                <div class="confirmation-actions">
                    <a href="my-orders.php" class="btn btn-primary">View All Orders</a>
                    <a href="menu.php" class="btn btn-secondary">Continue Shopping</a>
                </div>
            </div>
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