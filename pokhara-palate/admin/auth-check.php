<?php
// Start session only if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Generate a unique tab ID if it doesn't exist
if (!isset($_SESSION['tab_id'])) {
    $_SESSION['tab_id'] = uniqid('tab_', true);
}

$tab_id = $_SESSION['tab_id'];

// Check if user is logged in for THIS tab
if (!isset($_SESSION['tab_' . $tab_id . '_user_id'])) {
    header('Location: ../login.php');
    exit();
}

// Check if user is admin for THIS tab
if ($_SESSION['tab_' . $tab_id . '_user_type'] !== 'admin') {
    header('Location: ../index.php');
    exit();
}

// For convenience, you can also access the user data like this:
// $current_user_id = $_SESSION['tab_' . $tab_id . '_user_id'];
// $current_full_name = $_SESSION['tab_' . $tab_id . '_full_name'];
// $current_email = $_SESSION['tab_' . $tab_id . '_email'];
?>