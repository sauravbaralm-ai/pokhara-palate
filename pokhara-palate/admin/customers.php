<?php
session_start();
require_once '../config/database.php';
require_once 'auth-check.php';

// Get all customers with their order counts
$customers_query = "SELECT u.*, 
                    COUNT(DISTINCT o.order_id) as total_orders,
                    COALESCE(SUM(o.total_amount), 0) as total_spent
                    FROM users u
                    LEFT JOIN orders o ON u.user_id = o.user_id
                    WHERE u.user_type = 'customer'
                    GROUP BY u.user_id
                    ORDER BY u.created_at DESC";
$customers_result = mysqli_query($conn, $customers_query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Customers - Admin</title>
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
                <li><a href="orders.php">Orders</a></li>
                <li><a href="customers.php" class="active">Customers</a></li>
                <li><a href="menu-items.php">Menu Items</a></li>
                <li><a href="../index.php">View Site</a></li>
                <li><a href="../logout.php">Logout</a></li>
            </ul>
        </div>
    </nav>

    <!-- Customers Header -->
    <section class="page-header">
        <div class="container">
            <h1>Customers</h1>
            <p>View all registered customers</p>
        </div>
    </section>

    <!-- Customers Content -->
    <section class="admin-section">
        <div class="container">
            <div class="admin-card">
                <div class="card-header">
                    <h2>All Customers (<?php echo mysqli_num_rows($customers_result); ?>)</h2>
                </div>
                
                <div class="table-responsive">
                    <table class="admin-table">
                        <thead>
                            <tr>
                                <th>Customer ID</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Phone</th>
                                <th>Joined</th>
                                <th>Orders</th>
                                <th>Total Spent</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (mysqli_num_rows($customers_result) > 0): ?>
                                <?php while ($customer = mysqli_fetch_assoc($customers_result)): ?>
                                    <tr>
                                        <td><strong>#<?php echo str_pad($customer['user_id'], 4, '0', STR_PAD_LEFT); ?></strong></td>
                                        <td><?php echo htmlspecialchars($customer['full_name']); ?></td>
                                        <td><?php echo htmlspecialchars($customer['email']); ?></td>
                                        <td><?php echo htmlspecialchars($customer['phone'] ?: 'N/A'); ?></td>
                                        <td><?php echo date('M j, Y', strtotime($customer['created_at'])); ?></td>
                                        <td><?php echo $customer['total_orders']; ?></td>
                                        <td><strong>NPR <?php echo number_format($customer['total_spent'], 2); ?></strong></td>
                                    </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="7" class="text-center">No customers yet</td>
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