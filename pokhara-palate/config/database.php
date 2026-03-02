<?php
// Database configuration for MAMP (Mac)
// Save this as: config/database.php

// MAMP MySQL can use different ports, let's try both
define('DB_HOST', 'localhost');  // Try without port first
define('DB_PORT', '21');        // MAMP default MySQL port
define('DB_USER', 'if0_41282938');        // Default MAMP username
define('DB_PASS', 'rEWZZpV10mbiS');        // Default MAMP password
define('DB_NAME', 'pokhara_palate');

// Try connecting with port first
$conn = @mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME, DB_PORT);

// If that fails, try without specifying port (uses default 3306)
if (!$conn) {
    $conn = @mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME);
}

// If still fails, show detailed error
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error() . "<br><br>" .
        "Please check:<br>" .
        "1. Is MAMP running? (Green lights)<br>" .
        "2. Is MySQL port 8889 or 3306?<br>" .
        "3. Database name is 'pokhara-palate'<br>");
}

// Set charset to utf8 for proper Nepali text support
mysqli_set_charset($conn, "utf8");

// Optional: Set timezone to Nepal
date_default_timezone_set('Asia/Kathmandu');

// Success! (optional - you can remove this after testing)
// echo "Database connected successfully!";

?>