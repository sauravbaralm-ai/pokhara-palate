<?php
session_start();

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

// Check if form was submitted
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['item_id'])) {
    $item_id = (int)$_POST['item_id'];
    $item_name = $_POST['item_name'];
    $price = (float)$_POST['price'];
    
    // Initialize cart for THIS tab if it doesn't exist
    if (!isset($_SESSION['tab_' . $tab_id . '_cart'])) {
        $_SESSION['tab_' . $tab_id . '_cart'] = array();
    }
    
    // Check if item already exists in cart
    if (isset($_SESSION['tab_' . $tab_id . '_cart'][$item_id])) {
        // Increase quantity
        $_SESSION['tab_' . $tab_id . '_cart'][$item_id]['quantity']++;
    } else {
        // Add new item to cart
        $_SESSION['tab_' . $tab_id . '_cart'][$item_id] = array(
            'item_id' => $item_id,
            'item_name' => $item_name,
            'price' => $price,
            'quantity' => 1
        );
    }
    
    // Redirect back to menu with success message
    $_SESSION['cart_message'] = 'Item added to cart!';
    header('Location: menu.php');
    exit();
} else {
    // Invalid request
    header('Location: menu.php');
    exit();
}
?>