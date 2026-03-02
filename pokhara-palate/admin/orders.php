<?php
session_start();
require_once '../config/database.php';
require_once 'auth-check.php';

// Handle status update
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_status'])) {
    $order_id = (int)$_POST['order_id'];
    $new_status = $_POST['status'];
    
    $update_query = "UPDATE orders SET order_status = ? WHERE order_id = ?";
    $stmt = mysqli_prepare($conn, $update_query);
    mysqli_stmt_bind_param($stmt, "si", $new_status, $order_id);
    mysqli_stmt_execute($stmt);
    
    $_SESSION['success_message'] = 'Order status updated successfully!';
    header('Location: orders.php');
    exit();
}

// Get all orders
$orders_query = "SELECT o.*, u.full_name, u.email 
                 FROM orders o 
                 JOIN users u ON o.user_id = u.user_id 
                 ORDER BY o.order_date DESC";
$orders_result = mysqli_query($conn, $orders_query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Orders - Admin</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <!-- Admin Navigation -->
    <nav class="navbar">
        <div class="container">
            <div class="nav-brand">
                <h1>🍽️ Pokhara Palate - Admin</h1>
            </div>
            <ul class="nav-menu">
                <li><a href="index.php">Dashboard</a></li>
                <li><a href="orders.php" class="active">Orders</a></li>
                <li><a href="customers.php">Customers</a></li>
                <li><a href="menu-items.php">Menu Items</a></li>
                <li><a href="../index.php">View Site</a></li>
                <li><a href="../logout.php">Logout</a></li>
            </ul>
        </div>
    </nav>

    <!-- Orders Header -->
    <section class="page-header">
        <div class="container">
            <h1>Manage Orders</h1>
            <p>View and update order status</p>
        </div>
    </section>

    <!-- Orders Content -->
    <section class="admin-section">
        <div class="container">
            <?php if (isset($_SESSION['success_message'])): ?>
                <div class="alert alert-success">
                    <?php 
                    echo $_SESSION['success_message']; 
                    unset($_SESSION['success_message']);
                    ?>
                </div>
            <?php endif; ?>

            <div class="admin-card">
                <div class="card-header">
                    <h2>All Orders (<?php echo mysqli_num_rows($orders_result); ?>)</h2>
                </div>
                
                <div class="table-responsive">
                    <table class="admin-table">
                        <thead>
                            <tr>
                                <th>Order ID</th>
                                <th>Customer</th>
                                <th>Date</th>
                                <th>Items</th>
                                <th>Total</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (mysqli_num_rows($orders_result) > 0): ?>
                                <?php while ($order = mysqli_fetch_assoc($orders_result)): ?>
                                    <?php
                                    // Get item count
                                    $items_query = "SELECT COUNT(*) as count FROM order_items WHERE order_id = ?";
                                    $stmt = mysqli_prepare($conn, $items_query);
                                    mysqli_stmt_bind_param($stmt, "i", $order['order_id']);
                                    mysqli_stmt_execute($stmt);
                                    $item_count = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt))['count'];
                                    ?>
                                    <tr>
                                        <td><strong>#<?php echo str_pad($order['order_id'], 6, '0', STR_PAD_LEFT); ?></strong></td>
                                        <td>
                                            <?php echo htmlspecialchars($order['full_name']); ?><br>
                                            <small><?php echo htmlspecialchars($order['email']); ?></small>
                                        </td>
                                        <td><?php echo date('M j, Y g:i A', strtotime($order['order_date'])); ?></td>
                                        <td><?php echo $item_count; ?> items</td>
                                        <td><strong>NPR <?php echo number_format($order['total_amount'], 2); ?></strong></td>
                                        <td>
                                            <form method="POST" style="display: inline;">
                                                <input type="hidden" name="order_id" value="<?php echo $order['order_id']; ?>">
                                                <select name="status" class="status-select status-<?php echo $order['order_status']; ?>" onchange="this.form.submit()">
                                                    <option value="pending" <?php echo $order['order_status'] == 'pending' ? 'selected' : ''; ?>>Pending</option>
                                                    <option value="confirmed" <?php echo $order['order_status'] == 'confirmed' ? 'selected' : ''; ?>>Confirmed</option>
                                                    <option value="preparing" <?php echo $order['order_status'] == 'preparing' ? 'selected' : ''; ?>>Preparing</option>
                                                    <option value="ready" <?php echo $order['order_status'] == 'ready' ? 'selected' : ''; ?>>Ready</option>
                                                    <option value="delivered" <?php echo $order['order_status'] == 'delivered' ? 'selected' : ''; ?>>Delivered</option>
                                                    <option value="cancelled" <?php echo $order['order_status'] == 'cancelled' ? 'selected' : ''; ?>>Cancelled</option>
                                                </select>
                                                <input type="hidden" name="update_status" value="1">
                                            </form>
                                        </td>
                                        <td>
                                            <button class="btn-link" onclick="viewOrder(<?php echo $order['order_id']; ?>)">Details</button>
                                        </td>
                                    </tr>
                                    
                                    <!-- Order Details (Hidden by default) -->
                                    <tr id="order-details-<?php echo $order['order_id']; ?>" class="order-details-row" style="display: none;">
                                        <td colspan="7">
                                            <div class="order-details-panel">
                                                <h4>Order Details</h4>
                                                <div class="details-grid">
                                                    <div>
                                                        <strong>Delivery Address:</strong><br>
                                                        <?php echo nl2br(htmlspecialchars($order['delivery_address'])); ?>
                                                    </div>
                                                    <div>
                                                        <strong>Phone:</strong><br>
                                                        <?php echo htmlspecialchars($order['phone']); ?>
                                                    </div>
                                                </div>
                                                
                                                <h4>Items Ordered:</h4>
                                                <?php
                                                $items_query = "SELECT oi.*, m.item_name 
                                                               FROM order_items oi 
                                                               JOIN menu_items m ON oi.item_id = m.item_id 
                                                               WHERE oi.order_id = ?";
                                                $stmt = mysqli_prepare($conn, $items_query);
                                                mysqli_stmt_bind_param($stmt, "i", $order['order_id']);
                                                mysqli_stmt_execute($stmt);
                                                $items = mysqli_stmt_get_result($stmt);
                                                ?>
                                                <table class="items-table">
                                                    <tr>
                                                        <th>Item</th>
                                                        <th>Quantity</th>
                                                        <th>Price</th>
                                                        <th>Total</th>
                                                    </tr>
                                                    <?php while ($item = mysqli_fetch_assoc($items)): ?>
                                                        <tr>
                                                            <td><?php echo htmlspecialchars($item['item_name']); ?></td>
                                                            <td><?php echo $item['quantity']; ?></td>
                                                            <td>NPR <?php echo number_format($item['price_at_order'], 2); ?></td>
                                                            <td>NPR <?php echo number_format($item['price_at_order'] * $item['quantity'], 2); ?></td>
                                                        </tr>
                                                    <?php endwhile; ?>
                                                </table>
                                                
                                                <div class="order-totals">
                                                    <div>Subtotal: <strong>NPR <?php echo number_format($order['subtotal'], 2); ?></strong></div>
                                                    <?php if ($order['discount_amount'] > 0): ?>
                                                        <div>Discount: <strong>- NPR <?php echo number_format($order['discount_amount'], 2); ?></strong></div>
                                                    <?php endif; ?>
                                                    <div>VAT (13%): <strong>NPR <?php echo number_format($order['vat_amount'], 2); ?></strong></div>
                                                    <div class="total">Total: <strong>NPR <?php echo number_format($order['total_amount'], 2); ?></strong></div>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="7" class="text-center">No orders yet</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </section>

    <script>
        function viewOrder(orderId) {
            const detailsRow = document.getElementById('order-details-' + orderId);
            if (detailsRow.style.display === 'none') {
                detailsRow.style.display = 'table-row';
            } else {
                detailsRow.style.display = 'none';
            }
        }
    </script>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="footer-bottom">
                <p>&copy; 2025 Pokhara Palate Admin Panel. All rights reserved.</p>
            </div>
        </div>
    </footer>
</body>
</html>