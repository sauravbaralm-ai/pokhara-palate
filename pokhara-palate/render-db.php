<?php
// For Render.com - database connection
$servername = getenv('DB_HOST') ?: 'localhost';
$db_username = getenv('DB_USER') ?: 'root';
$db_password = getenv('DB_PASS') ?: '';
$dbname = getenv('DB_NAME') ?: 'pokhara_palate';

$conn = new mysqli($servername, $db_username, $db_password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

mysqli_set_charset($conn, "utf8");
date_default_timezone_set('Asia/Kathmandu');
?>