<?php
session_start();
require_once 'config/database.php';

// Generate a unique tab ID if it doesn't exist
if (!isset($_SESSION['tab_id'])) {
    $_SESSION['tab_id'] = uniqid('tab_', true);
}

$tab_id = $_SESSION['tab_id'];
$error = '';

// Check if user is already logged in for THIS tab
if (isset($_SESSION['tab_' . $tab_id . '_user_id'])) {
    header('Location: menu.php');
    exit();
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    
    // Validation
    if (empty($email) || empty($password)) {
        $error = 'Please enter both email and password!';
    } else {
        // Check if user exists
        $query = "SELECT user_id, full_name, email, password, user_type FROM users WHERE email = ?";
        $stmt = mysqli_prepare($conn, $query);
        mysqli_stmt_bind_param($stmt, "s", $email);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        
        if ($user = mysqli_fetch_assoc($result)) {
            // Verify password
            if (password_verify($password, $user['password'])) {
                // Password correct - create session for THIS tab only
                $_SESSION['tab_' . $tab_id . '_user_id'] = $user['user_id'];
                $_SESSION['tab_' . $tab_id . '_full_name'] = $user['full_name'];
                $_SESSION['tab_' . $tab_id . '_email'] = $user['email'];
                $_SESSION['tab_' . $tab_id . '_user_type'] = $user['user_type'];
                
                // Redirect based on user type
                if ($user['user_type'] == 'admin') {
                    header('Location: admin/index.php');
                } else {
                    header('Location: menu.php');
                }
                exit();
            } else {
                $error = 'Incorrect password!';
            }
        } else {
            $error = 'No account found with that email!';
        }
        mysqli_stmt_close($stmt);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Pokhara Palate</title>
    <link rel="stylesheet" href="css/style.css">

</head>
<body>
    <div class="tab-info">
        Tab ID: <?php echo substr($tab_id, 0, 8); ?>...
    </div>

    <!-- Navigation Bar -->
    <nav class="navbar">
        <div class="container">
            <div class="nav-brand">
                <h1>🍽️ Pokhara Palate</h1>
            </div>
            <ul class="nav-menu">
                <li><a href="index.php">Home</a></li>
                <li><a href="menu.php">Menu</a></li>
                <li><a href="login.php" class="active">Login</a></li>
                <li><a href="signup.php">Sign Up</a></li>
            </ul>
        </div>
    </nav>

    <!-- Login Form Section -->
    <section class="auth-section">
        <div class="container">
            <div class="auth-container">
                <div class="auth-card">
                    <h2>Welcome Back!</h2>
                    <p class="auth-subtitle">Login to your account</p>
                    
                    <?php if ($error): ?>
                        <div class="alert alert-error">
                            <?php echo htmlspecialchars($error); ?>
                        </div>
                    <?php endif; ?>
                    
                    <form method="POST" action="" class="auth-form">
                        <div class="form-group">
                            <label for="email">Email Address</label>
                            <input type="email" id="email" name="email" 
                                   placeholder="your.email@example.com"
                                   value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>"
                                   required>
                        </div>
                        
                        <div class="form-group">
                            <label for="password">Password</label>
                            <input type="password" id="password" name="password" 
                                   placeholder="Enter your password" required>
                        </div>
                        
                        <button type="submit" class="btn btn-primary btn-full">Login</button>
                    </form>
                    
                    <div class="auth-footer">
                        Don't have an account? <a href="signup.php">Sign up here</a>
                    </div>
                    
                    <div class="demo-credentials">
                        <p><strong>Test Account:</strong></p>
                        <p>Email: ram@gmail.com</p>
                        <p>Password: customer123</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="footer-content">
                <div class="footer-section">
                    <h3>Pokhara Palate</h3>
                    <p>Authentic Nepali Cuisine</p>
                    <p>Lakeside, Pokhara, Nepal</p>
                </div>
                <div class="footer-section">
                    <h3>Quick Links</h3>
                    <ul>
                        <li><a href="index.php">Home</a></li>
                        <li><a href="menu.php">Menu</a></li>
                        <li><a href="login.php">Login</a></li>
                        <li><a href="signup.php">Sign Up</a></li>
                    </ul>
                </div>
                <div class="footer-section">
                    <h3>Contact Us</h3>
                    <p>📞 Phone: 061-123456</p>
                    <p>📧 Email: info@pokhrapalate.com</p>
                    <p>⏰ Open: 10 AM - 10 PM Daily</p>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; 2025 Pokhara Palate. All rights reserved.</p>
            </div>
        </div>
    </section>

    <script>
        // Store tab ID in localStorage to maintain it across page reloads
        localStorage.setItem('customerTabId', '<?php echo $tab_id; ?>');
    </script>
</body>
</html>