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
$error = '';
$success = '';

// Get user's phone and last delivery address for auto-fill
$user_query = "SELECT phone FROM users WHERE user_id = ?";
$user_stmt = mysqli_prepare($conn, $user_query);
mysqli_stmt_bind_param($user_stmt, "i", $user_id);
mysqli_stmt_execute($user_stmt);
$user_data = mysqli_fetch_assoc(mysqli_stmt_get_result($user_stmt));
$user_phone = $user_data['phone'] ?? '';

// Get last delivery address
$last_address_query = "SELECT delivery_address FROM orders WHERE user_id = ? ORDER BY order_date DESC LIMIT 1";
$last_addr_stmt = mysqli_prepare($conn, $last_address_query);
mysqli_stmt_bind_param($last_addr_stmt, "i", $user_id);
mysqli_stmt_execute($last_addr_stmt);
$last_addr_data = mysqli_fetch_assoc(mysqli_stmt_get_result($last_addr_stmt));
$last_delivery_address = $last_addr_data['delivery_address'] ?? '';

// Handle checkout form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $delivery_address = trim($_POST['delivery_address']);
    $phone = trim($_POST['phone']);
    
    // Validation
    if (empty($delivery_address) || empty($phone)) {
        $error = 'Please fill in all fields!';
    } elseif (!isset($_SESSION['tab_' . $tab_id . '_cart']) || empty($_SESSION['tab_' . $tab_id . '_cart'])) {
        $error = 'Your cart is empty!';
    } else {
        // Calculate total
        $subtotal = 0;
        foreach ($_SESSION['tab_' . $tab_id . '_cart'] as $item) {
            $subtotal += $item['price'] * $item['quantity'];
        }
        
        $discount_amount = 0;
        if ($subtotal > 1500) {
            $discount_amount = $subtotal * 0.10;
        }
        
        $amount_after_discount = $subtotal - $discount_amount;
        $vat_amount = $amount_after_discount * 0.13;
        $total_amount = $amount_after_discount + $vat_amount;
        
        // Start transaction
        mysqli_begin_transaction($conn);
        
        try {
            // Insert order
            $order_query = "INSERT INTO orders (user_id, order_date, total_amount, order_status, delivery_address, phone, subtotal, discount_amount, vat_amount) 
            VALUES (?, NOW(), ?, 'pending', ?, ?, ?, ?, ?)";
            $order_stmt = mysqli_prepare($conn, $order_query);
            mysqli_stmt_bind_param($order_stmt, "idssddd", $user_id, $total_amount, $delivery_address, $phone, $subtotal, $discount_amount, $vat_amount);
            mysqli_stmt_execute($order_stmt);
            $order_id = mysqli_insert_id($conn);
            
            // Insert order items
            $item_query = "INSERT INTO order_items (order_id, item_id, quantity, price_at_order) 
            VALUES (?, ?, ?, ?)";
            $item_stmt = mysqli_prepare($conn, $item_query);
            
            foreach ($_SESSION['tab_' . $tab_id . '_cart'] as $item) {
                mysqli_stmt_bind_param($item_stmt, "iiid", $order_id, $item['item_id'], $item['quantity'], $item['price']);
                mysqli_stmt_execute($item_stmt);
            }
            
            // Update user's phone number
            $update_phone_query = "UPDATE users SET phone = ? WHERE user_id = ?";
            $update_stmt = mysqli_prepare($conn, $update_phone_query);
            mysqli_stmt_bind_param($update_stmt, "si", $phone, $user_id);
            mysqli_stmt_execute($update_stmt);
            
            // Commit transaction
            mysqli_commit($conn);
            
            // Clear cart for THIS tab only
            unset($_SESSION['tab_' . $tab_id . '_cart']);
            
            // Set success session and redirect to confirmation
            $_SESSION['order_success'] = true;
            $_SESSION['order_id'] = $order_id;
            
            header('Location: order-confirmation.php');
            exit();
            
        } catch (Exception $e) {
            // Rollback transaction
            mysqli_rollback($conn);
            $error = 'Error placing order: ' . $e->getMessage();
        }
        
        // Also check for mysqli errors
        if (mysqli_error($conn)) {
            $error = 'Database error: ' . mysqli_error($conn);
        }
    }
}

// Calculate cart totals
$subtotal = 0;
$discount_amount = 0;
$vat_amount = 0;
$total = 0;

if (isset($_SESSION['tab_' . $tab_id . '_cart']) && !empty($_SESSION['tab_' . $tab_id . '_cart'])) {
    foreach ($_SESSION['tab_' . $tab_id . '_cart'] as $item) {
        $subtotal += $item['price'] * $item['quantity'];
    }
    
    if ($subtotal > 1500) {
        $discount_amount = $subtotal * 0.10;
    }
    
    $amount_after_discount = $subtotal - $discount_amount;
    $vat_amount = $amount_after_discount * 0.13;
    $total = $amount_after_discount + $vat_amount;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout - Pokhara Palate</title>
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
                <li><a href="my-orders.php">📋 My Orders</a></li>
                <li><a href="#">👤 <?php echo htmlspecialchars($user_full_name); ?></a></li>
                <li><a href="logout.php">Logout</a></li>
            </ul>
        </div>
    </nav>

    <!-- Checkout Header -->
    <section class="page-header">
        <div class="container">
            <h1>Checkout</h1>
            <p>Complete your order</p>
        </div>
    </section>

    <!-- Checkout Content -->
    <section class="checkout-section">
        <div class="container">
            <?php if (!isset($_SESSION['tab_' . $tab_id . '_cart']) || empty($_SESSION['tab_' . $tab_id . '_cart'])): ?>
                <div class="empty-cart">
                    <h2>Your cart is empty</h2>
                    <p>Add items before checkout!</p>
                    <a href="menu.php" class="btn btn-primary">Browse Menu</a>
                </div>
            <?php else: ?>
                <div class="checkout-layout">
                    <!-- Checkout Form -->
                    <div class="checkout-form-section">
                        <h2>Delivery Information</h2>
                        
                        <?php if ($error): ?>
                            <div class="alert alert-error">
                                <?php echo htmlspecialchars($error); ?>
                            </div>
                        <?php endif; ?>
                        
                        <form method="POST" class="checkout-form">
                            <div class="form-group">
                                <label for="delivery_address">Delivery Address</label>
                                <textarea id="delivery_address" name="delivery_address" 
                                         placeholder="Enter your delivery address" 
                                         required><?php echo isset($_POST['delivery_address']) ? htmlspecialchars($_POST['delivery_address']) : htmlspecialchars($last_delivery_address); ?></textarea>
                            </div>
                            
                            <div class="form-group">
                                <label for="phone">Phone Number</label>
                                <input type="tel" id="phone" name="phone" 
                                      placeholder="Enter your phone number" 
                                      value="<?php echo isset($_POST['phone']) ? htmlspecialchars($_POST['phone']) : htmlspecialchars($user_phone); ?>"
                                      required>
                            </div>
                            
                            <button type="submit" class="btn btn-primary btn-full">Place Order</button>
                        </form>
                    </div>
                    
                    <!-- Order Summary -->
                    <div class="order-summary-section">
                        <h2>Order Summary</h2>
                        
                        <div class="summary-items">
                            <?php foreach ($_SESSION['tab_' . $tab_id . '_cart'] as $item): ?>
                                <div class="summary-item">
                                    <span><?php echo htmlspecialchars($item['item_name']); ?> × <?php echo $item['quantity']; ?></span>
                                    <span>NPR <?php echo number_format($item['price'] * $item['quantity'], 2); ?></span>
                                </div>
                            <?php endforeach; ?>
                        </div>
                        
                        <div class="summary-row">
                            <span>Subtotal:</span>
                            <span>NPR <?php echo number_format($subtotal, 2); ?></span>
                        </div>
                        
                        <?php if ($discount_amount > 0): ?>
                            <div class="summary-row discount">
                                <span>Discount (10%):</span>
                                <span>- NPR <?php echo number_format($discount_amount, 2); ?></span>
                            </div>
                        <?php endif; ?>
                        
                        <div class="summary-row">
                            <span>VAT (13%):</span>
                            <span>NPR <?php echo number_format($vat_amount, 2); ?></span>
                        </div>
                        
                        <div class="summary-row total">
                            <span>Total:</span>
                            <span>NPR <?php echo number_format($total, 2); ?></span>
                        </div>
                        
                        <a href="cart.php" class="btn btn-secondary btn-full">Back to Cart</a>
                    </div>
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