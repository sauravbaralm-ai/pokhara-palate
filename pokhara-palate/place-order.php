<?php
session_start();
require_once 'config/database.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

// Check if cart is empty
if (!isset($_SESSION['cart']) || empty($_SESSION['cart'])) {
    header('Location: menu.php');
    exit();
}

// Check if form was submitted
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $user_id = $_SESSION['user_id'];
    $phone = trim($_POST['phone']);
    $delivery_address = trim($_POST['delivery_address']);
    $subtotal = (float)$_POST['subtotal'];
    $discount_amount = (float)$_POST['discount_amount'];
    $vat_amount = (float)$_POST['vat_amount'];
    $total = (float)$_POST['total'];
    
    // Start transaction
    mysqli_begin_transaction($conn);
    
    try {
        // Insert into orders table
        $order_query = "INSERT INTO orders (user_id, subtotal, discount_amount, vat_amount, total_amount, order_status, delivery_address, phone) 
                        VALUES (?, ?, ?, ?, ?, 'pending', ?, ?)";
        $stmt = mysqli_prepare($conn, $order_query);
        mysqli_stmt_bind_param($stmt, "iddddss", $user_id, $subtotal, $discount_amount, $vat_amount, $total, $delivery_address, $phone);
        mysqli_stmt_execute($stmt);
        
        // Get the order ID
        $order_id = mysqli_insert_id($conn);
        
        // Insert order items
        $item_query = "INSERT INTO order_items (order_id, item_id, quantity, price_at_order) VALUES (?, ?, ?, ?)";
        $stmt = mysqli_prepare($conn, $item_query);
        
        foreach ($_SESSION['cart'] as $item) {
            mysqli_stmt_bind_param($stmt, "iiid", $order_id, $item['item_id'], $item['quantity'], $item['price']);
            mysqli_stmt_execute($stmt);
        }
        
        // Commit transaction
        mysqli_commit($conn);
        
        // Clear the cart
        unset($_SESSION['cart']);
        
        // Redirect to order confirmation
        $_SESSION['order_success'] = true;
        $_SESSION['order_id'] = $order_id;
        header('Location: order-confirmation.php');
        exit();
        
    } catch (Exception $e) {
        // Rollback transaction on error
        mysqli_rollback($conn);
        $_SESSION['order_error'] = 'Failed to place order. Please try again.';
        header('Location: checkout.php');
        exit();
    }
} else {
    header('Location: checkout.php');
    exit();
}
?>