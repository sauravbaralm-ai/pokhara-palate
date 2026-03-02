<?php
// Session is already started in the main page
// No need to call session_start() here
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Navigation Bar</title>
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
        }

        .logout-btn {
            background-color: #dc3545 !important;
        }

        .logout-btn:hover {
            background-color: #c82333 !important;
            color: white !important;
        }
    </style>
</head>
<body>

<div class="navbar">
    <div class="navbar-left">
        <a href="menu.php" class="logo">🛒 Shop</a>
        <a href="menu.php">Menu</a>
        <!-- ALWAYS SHOW THESE LINKS -->
        <a href="cart.php">🛒 My Cart</a>
        <a href="my-orders.php">📋 My Orders</a>
    </div>
    <div class="navbar-right">
        <a href="logout.php" class="logout-btn">Logout</a>
    </div>
</div>

</body>
</html>