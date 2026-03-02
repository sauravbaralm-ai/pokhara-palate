<?php
session_start();

// Get the tab ID
if (!isset($_SESSION['tab_id'])) {
    $_SESSION['tab_id'] = uniqid('tab_', true);
}

$tab_id = $_SESSION['tab_id'];

// Remove ONLY this tab's session data
unset($_SESSION['tab_' . $tab_id . '_user_id']);
unset($_SESSION['tab_' . $tab_id . '_full_name']);
unset($_SESSION['tab_' . $tab_id . '_email']);
unset($_SESSION['tab_' . $tab_id . '_user_type']);
unset($_SESSION['tab_' . $tab_id . '_current_page']);
unset($_SESSION['tab_' . $tab_id . '_cart']);

// Redirect to homepage
header('Location: index.php');
exit();
?>