<?php
// Session is already started in the main page
// Get tab ID from session
if (!isset($_SESSION['tab_id'])) {
    $_SESSION['tab_id'] = uniqid('tab_', true);
}
$tab_id = $_SESSION['tab_id'];
$admin_name = $_SESSION['tab_' . $tab_id . '_full_name'] ?? 'Admin';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Navigation</title>
    <style>
        .navbar {
            background-color: #333;
            overflow: hidden;
            padding: 0 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        }

        .navbar .logo {
            color: white;
            font-size: 24px;
            font-weight: bold;
            text-decoration: none;
        }

        .navbar a, .navbar button {
            color: white;
            text-align: center;
            padding: 14px 20px;
            text-decoration: none;
            font-size: 16px;
            background-color: transparent;
            border: none;
            cursor: pointer;
            transition: background-color 0.3s;
        }

        .navbar a:hover, .navbar button:hover {
            background-color: #ddd;
            color: black;
        }

        .navbar-left {
            display: flex;
            gap: 0;
        }

        .navbar-right {
            display: flex;
            gap: 0;
            align-items: center;
        }

        .logout-btn {
            background-color: #dc3545 !important;
        }

        .logout-btn:hover {
            background-color: #c82333 !important;
            color: white !important;
        }

        .admin-info {
            color: white;
            padding: 14px 20px;
            font-size: 14px;
        }
    </style>
</head>
<body>

    <div class="navbar">
        <div class="navbar-left">
            <a href="index.php" class="logo">🔐 Admin Panel</a>
            <a href="index.php">Dashboard</a>
            <a href="orders.php">Orders</a>
            <a href="customers.php">Customers</a>
            <a href="menu-items.php">Menu Items</a>
        </div>
        <div class="navbar-right">
            <span class="admin-info">Welcome, <?php echo htmlspecialchars($admin_name); ?></span>
            <a href="logout.php" class="logout-btn">Logout</a>
        </div>
    </div>

</body>
</html>