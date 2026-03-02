<?php
session_start();
require_once '../config/database.php';
require_once 'auth-check.php';

// Get the tab_id from auth-check.php
$tab_id = $_SESSION['tab_id'];

// Get statistics
$total_orders_query = "SELECT COUNT(*) as total FROM orders";
$total_orders = mysqli_fetch_assoc(mysqli_query($conn, $total_orders_query))['total'];

$total_revenue_query = "SELECT SUM(total_amount) as revenue FROM orders WHERE order_status != 'cancelled'";
$total_revenue = mysqli_fetch_assoc(mysqli_query($conn, $total_revenue_query))['revenue'] ?? 0;

$pending_orders_query = "SELECT COUNT(*) as pending FROM orders WHERE order_status = 'pending'";
$pending_orders = mysqli_fetch_assoc(mysqli_query($conn, $pending_orders_query))['pending'];

$total_customers_query = "SELECT COUNT(*) as customers FROM users WHERE user_type = 'customer'";
$total_customers = mysqli_fetch_assoc(mysqli_query($conn, $total_customers_query))['customers'];

// Get recent orders
$recent_orders_query = "SELECT o.*, u.full_name 
                        FROM orders o 
                        JOIN users u ON o.user_id = u.user_id 
                        ORDER BY o.order_date DESC 
                        LIMIT 5";
$recent_orders = mysqli_query($conn, $recent_orders_query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Pokhara Palate</title>
    <link rel="stylesheet" href="../css/style.css">
    <style>
        .tab-info {
            position: fixed;
            top: 10px;
            right: 10px;
            background: white;
            padding: 8px 12px;
            border-radius: 5px;
            font-size: 11px;
            color: #666;
            border: 1px solid #ddd;
            z-index: 1000;
        }
    </style>
</head>
<body>
    <div class="tab-info">
        Tab ID: <?php echo substr($tab_id, 0, 8); ?>...
    </div>

    <!-- Admin Navigation -->
    <nav class="navbar">
        <div class="container">
            <div class="nav-brand">
                <h1>🍽️ Pokhara Palate - Admin</h1>
            </div>
            <ul class="nav-menu">
                <li><a href="index.php" class="active">Dashboard</a></li>
                <li><a href="orders.php">Orders</a></li>
                <li><a href="customers.php">Customers</a></li>
                <li><a href="menu-items.php">Menu Items</a></li>
                <li><a href="../index.php">View Site</a></li>
                <li><a href="logout.php">Logout</a></li>
            </ul>
        </div>
    </nav>

    <!-- Dashboard Header -->
    <section class="page-header">
        <div class="container">
            <h1>Dashboard</h1>
            <p>Welcome back, <?php echo htmlspecialchars($_SESSION['tab_' . $tab_id . '_full_name']); ?>!</p>
        </div>
    </section>

    <!-- Dashboard Content -->
    <section class="admin-section">
        <div class="container">
            <!-- Statistics Cards -->
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon">📦</div>
                    <div class="stat-details">
                        <h3><?php echo $total_orders; ?></h3>
                        <p>Total Orders</p>
                    </div>
                </div>
                
                <div class="stat-card">
                    <div class="stat-icon">💰</div>
                    <div class="stat-details">
                        <h3>NPR <?php echo number_format($total_revenue, 2); ?></h3>
                        <p>Total Revenue</p>
                    </div>
                </div>
                
                <div class="stat-card">
                    <div class="stat-icon">⏳</div>
                    <div class="stat-details">
                        <h3><?php echo $pending_orders; ?></h3>
                        <p>Pending Orders</p>
                    </div>
                </div>
                
                <div class="stat-card">
                    <div class="stat-icon">👥</div>
                    <div class="stat-details">
                        <h3><?php echo $total_customers; ?></h3>
                        <p>Total Customers</p>
                    </div>
                </div>
            </div>

            <!-- Recent Orders -->
            <div class="admin-card">
                <div class="card-header">
                    <h2>Recent Orders</h2>
                    <a href="orders.php" class="btn btn-primary">View All</a>
                </div>
                
                <div class="table-responsive">
                    <table class="admin-table">
                        <thead>
                            <tr>
                                <th>Order ID</th>
                                <th>Customer</th>
                                <th>Date</th>
                                <th>Total</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (mysqli_num_rows($recent_orders) > 0): ?>
                                <?php while ($order = mysqli_fetch_assoc($recent_orders)): ?>
                                    <tr>
                                        <td>#<?php echo str_pad($order['order_id'], 6, '0', STR_PAD_LEFT); ?></td>
                                        <td><?php echo htmlspecialchars($order['full_name']); ?></td>
                                        <td><?php echo date('M j, Y', strtotime($order['order_date'])); ?></td>
                                        <td>NPR <?php echo number_format($order['total_amount'], 2); ?></td>
                                        <td>
                                            <span class="status-badge status-<?php echo $order['order_status']; ?>">
                                                <?php echo ucfirst($order['order_status']); ?>
                                            </span>
                                        </td>
                                        <td>
                                            <a href="orders.php?id=<?php echo $order['order_id']; ?>" class="btn-link">View</a>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="6" class="text-center">No orders yet</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </section>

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