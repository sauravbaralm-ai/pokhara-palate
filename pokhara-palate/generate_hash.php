<?php
$password_to_hash = 'NewPokharaAdmin2025'; // Replace this with your chosen password!
$hashed_password = password_hash($password_to_hash, PASSWORD_DEFAULT);
echo "<h1>Your New Admin Hash:</h1>";
echo "<p style='font-size: 1.1em; color: red;'><strong>" . $hashed_password . "</strong></p>";
?>