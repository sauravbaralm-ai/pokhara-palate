<?php
// cart-functions.php - Add this file to handle all cart operations

session_start();
include 'db.php';

// Function to add item to persistent cart
function addToCart($user_id, $item_id, $quantity = 1) {
    global $conn;
    
    // Check if item already in cart
    $check = mysqli_query($conn, "SELECT * FROM cart WHERE user_id = $user_id AND item_id = $item_id");
    
    if (mysqli_num_rows($check) > 0) {
        // Update quantity
        $cart = mysqli_fetch_assoc($check);
        $new_quantity = $cart['quantity'] + $quantity;
        mysqli_query($conn, "UPDATE cart SET quantity = $new_quantity WHERE user_id = $user_id AND item_id = $item_id");
    } else {
        // Insert new item
        mysqli_query($conn, "INSERT INTO cart (user_id, item_id, quantity) VALUES ($user_id, $item_id, $quantity)");
    }
    
    return true;
}

// Function to get cart items
function getCartItems($user_id) {
    global $conn;
    
    $query = "SELECT cart.id, cart.user_id, cart.item_id, cart.quantity, menu_items.name, menu_items.price, menu_items.image 
              FROM cart 
              JOIN menu_items ON cart.item_id = menu_items.id 
              WHERE cart.user_id = $user_id";
    
    return mysqli_query($conn, $query);
}

// Function to update cart quantity
function updateCartQuantity($user_id, $item_id, $quantity) {
    global $conn;
    
    if ($quantity <= 0) {
        removeFromCart($user_id, $item_id);
    } else {
        mysqli_query($conn, "UPDATE cart SET quantity = $quantity WHERE user_id = $user_id AND item_id = $item_id");
    }
    
    return true;
}

// Function to remove item from cart
function removeFromCart($user_id, $item_id) {
    global $conn;
    
    mysqli_query($conn, "DELETE FROM cart WHERE user_id = $user_id AND item_id = $item_id");
    return true;
}

// Function to clear cart
function clearCart($user_id) {
    global $conn;
    
    mysqli_query($conn, "DELETE FROM cart WHERE user_id = $user_id");
    return true;
}

// Function to get cart total
function getCartTotal($user_id) {
    global $conn;
    
    $result = mysqli_query($conn, "SELECT SUM(menu_items.price * cart.quantity) as total 
                                   FROM cart 
                                   JOIN menu_items ON cart.item_id = menu_items.id 
                                   WHERE cart.user_id = $user_id");
    
    $row = mysqli_fetch_assoc($result);
    return $row['total'] ?? 0;
}

// Function to get cart count
function getCartCount($user_id) {
    global $conn;
    
    $result = mysqli_query($conn, "SELECT SUM(quantity) as count FROM cart WHERE user_id = $user_id");
    $row = mysqli_fetch_assoc($result);
    return $row['count'] ?? 0;
}
?>