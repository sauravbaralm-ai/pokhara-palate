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

// Handle quantity updates
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['update_quantity'])) {
        $item_id = (int)$_POST['item_id'];
        $action = $_POST['action'];
        
        if (isset($_SESSION['tab_' . $tab_id . '_cart'][$item_id])) {
            if ($action == 'increase') {
                $_SESSION['tab_' . $tab_id . '_cart'][$item_id]['quantity']++;
            } elseif ($action == 'decrease') {
                $_SESSION['tab_' . $tab_id . '_cart'][$item_id]['quantity']--;
                if ($_SESSION['tab_' . $tab_id . '_cart'][$item_id]['quantity'] <= 0) {
                    unset($_SESSION['tab_' . $tab_id . '_cart'][$item_id]);
                }
            }
        }
    } elseif (isset($_POST['remove_item'])) {
        $item_id = (int)$_POST['item_id'];
        unset($_SESSION['tab_' . $tab_id . '_cart'][$item_id]);
    } elseif (isset($_POST['clear_cart'])) {
        unset($_SESSION['tab_' . $tab_id . '_cart']);
    }
}

// Calculate totals
$subtotal = 0;
$discount_amount = 0;
$vat_amount = 0;
$total = 0;

if (isset($_SESSION['tab_' . $tab_id . '_cart']) && !empty($_SESSION['tab_' . $tab_id . '_cart'])) {
    foreach ($_SESSION['tab_' . $tab_id . '_cart'] as $item) {
        $subtotal += $item['price'] * $item['quantity'];
    }
    
    // Apply 10% discount if subtotal > NPR 1500
    if ($subtotal > 1500) {
        $discount_amount = $subtotal * 0.10;
    }
    
    // Calculate amount after discount
    $amount_after_discount = $subtotal - $discount_amount;
    
    // Apply 13% VAT
    $vat_amount = $amount_after_discount * 0.13;
    
    // Calculate final total
    $total = $amount_after_discount + $vat_amount;
}

$user_full_name = $_SESSION['tab_' . $tab_id . '_full_name'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shopping Cart - Pokhara Palate</title>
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
                <li><a href="cart.php" class="active">🛒 Cart</a></li>
                <li><a href="my-orders.php">📋 My Orders</a></li>
                <li><a href="#">👤 <?php echo htmlspecialchars($user_full_name); ?></a></li>
                <li><a href="logout.php">Logout</a></li>
            </ul>
        </div>
    </nav>

    <!-- Cart Header -->
    <section class="page-header">
        <div class="container">
            <h1>Your Shopping Cart</h1>
            <p>Review your items before checkout</p>
        </div>
    </section>

    <!-- Cart Content -->
    <section class="cart-section">
        <div class="container">
            <?php if (!isset($_SESSION['tab_' . $tab_id . '_cart']) || empty($_SESSION['tab_' . $tab_id . '_cart'])): ?>
                <div class="empty-cart">
                    <h2>Your cart is empty</h2>
                    <p>Add some delicious items from our menu!</p>
                    <a href="menu.php" class="btn btn-primary">Browse Menu</a>
                </div>
            <?php else: ?>
                <div class="cart-layout">
                    <!-- Cart Items -->
                    <div class="cart-items">
                        <h2>Cart Items (<?php echo count($_SESSION['tab_' . $tab_id . '_cart']); ?>)</h2>
                        
                        <?php foreach ($_SESSION['tab_' . $tab_id . '_cart'] as $item): ?>
                            <div class="cart-item">
                                <div class="cart-item-info">
                                    <h3><?php echo htmlspecialchars($item['item_name']); ?></h3>
                                    <p class="cart-item-price">NPR <?php echo number_format($item['price'], 2); ?> each</p>
                                </div>
                                
                                <div class="cart-item-controls">
                                    <div class="quantity-control">
                                        <form method="POST" style="display: inline;">
                                            <input type="hidden" name="item_id" value="<?php echo $item['item_id']; ?>">
                                            <input type="hidden" name="action" value="decrease">
                                            <button type="submit" name="update_quantity" class="qty-btn">-</button>
                                        </form>
                                        
                                        <span class="quantity"><?php echo $item['quantity']; ?></span>
                                        
                                        <form method="POST" style="display: inline;">
                                            <input type="hidden" name="item_id" value="<?php echo $item['item_id']; ?>">
                                            <input type="hidden" name="action" value="increase">
                                            <button type="submit" name="update_quantity" class="qty-btn">+</button>
                                        </form>
                                    </div>
                                    
                                    <p class="item-total">NPR <?php echo number_format($item['price'] * $item['quantity'], 2); ?></p>
                                    
                                    <form method="POST" style="display: inline;">
                                        <input type="hidden" name="item_id" value="<?php echo $item['item_id']; ?>">
                                        <button type="submit" name="remove_item" class="btn-remove">Remove</button>
                                    </form>
                                </div>
                            </div>
                        <?php endforeach; ?>
                        
                        <form method="POST" style="margin-top: 20px;">
                            <button type="submit" name="clear_cart" class="btn btn-secondary" 
                                    onclick="return confirm('Clear entire cart?')">Clear Cart</button>
                        </form>
                    </div>
                    
                    <!-- Order Summary -->
                    <div class="order-summary">
                        <h2>Order Summary</h2>
                        
                        <div class="summary-row">
                            <span>Subtotal:</span>
                            <span>NPR <?php echo number_format($subtotal, 2); ?></span>
                        </div>
                        
                        <?php if ($discount_amount > 0): ?>
                            <div class="summary-row discount">
                                <span>Discount (10%):</span>
                                <span>- NPR <?php echo number_format($discount_amount, 2); ?></span>
                            </div>
                            <div class="discount-message">
                                🎉 You saved NPR <?php echo number_format($discount_amount, 2); ?>!
                            </div>
                        <?php else: ?>
                            <div class="discount-message info">
                                💡 Add NPR <?php echo number_format(1500 - $subtotal, 2); ?> more to get 10% discount!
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
                        
                        <a href="checkout.php" class="btn btn-primary btn-full">Proceed to Checkout</a>
                        <a href="menu.php" class="btn btn-secondary btn-full">Continue Shopping</a>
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
                        <li><a href="cart.php">Cart</a></li>
                        <li><a href="logout.php">Logout</a></li>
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