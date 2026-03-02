<?php
session_start();

// NOTE: Adjust the path to your database configuration as needed for the admin directory
require_once '../config/database.php';

// Generate a unique tab ID if it doesn't exist
if (!isset($_SESSION['tab_id'])) {
    $_SESSION['tab_id'] = uniqid('tab_', true);
}

$tab_id = $_SESSION['tab_id'];
$error = '';

// Check if user is already logged in as admin in THIS tab
if (isset($_SESSION['tab_' . $tab_id . '_user_id']) && $_SESSION['tab_' . $tab_id . '_user_type'] == 'admin') {
    header('Location: index.php'); // Redirect to admin dashboard
    exit();
}

// Handle logout for THIS tab only
if (isset($_GET['logout']) && $_GET['logout'] === 'true') {
    // Remove only this tab's session data
    unset($_SESSION['tab_' . $tab_id . '_user_id']);
    unset($_SESSION['tab_' . $tab_id . '_full_name']);
    unset($_SESSION['tab_' . $tab_id . '_email']);
    unset($_SESSION['tab_' . $tab_id . '_user_type']);
    
    // Don't redirect immediately, let the page load normally
    $error = 'You have been logged out!';
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    
    // Validation
    if (empty($email) || empty($password)) {
        $error = 'Please enter both email and password!';
    } else {
        // Check if user exists AND is an admin
        $query = "SELECT user_id, full_name, email, password, user_type FROM users WHERE email = ? AND user_type = 'admin'";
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
                
                // Redirect to admin dashboard
                header('Location: index.php');
                exit();
            } else {
                $error = 'Incorrect password!';
            }
        } else {
            // This error covers both 'No account found' or 'Account found but not an admin'
            $error = 'Invalid credentials for admin access!';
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
    <title>Admin Login - Pokhara Palate</title>
    <link rel="stylesheet" href="../css/style.css">
    <style>
        .tab-info {
            position: fixed;
            top: 10px;
            right: 10px;
            background: white;
            padding: 8px 12px;
            border-radius: 5px;
            font-size: 11px;
            color: #666;
            border: 1px solid #ddd;
            z-index: 1000;
        }
    </style>
</head>
<body>
    <div class="tab-info">
        Tab ID: <?php echo substr($tab_id, 0, 8); ?>...
    </div>

    <nav class="navbar">
        <div class="container">
            <div class="nav-brand">
                <h1>🔐 Admin Panel Login</h1>
            </div>
        </div>
    </nav>

    <section class="auth-section">
        <div class="container">
            <div class="auth-container">
                <div class="auth-card">
                    <h2>Admin Access Required</h2>
                    <p class="auth-subtitle">Log in to the Pokhara Palate Admin Dashboard</p>
                    
                    <?php if ($error): ?>
                        <div class="alert alert-error">
                            <?php echo htmlspecialchars($error); ?>
                        </div>
                    <?php endif; ?>
                    
                    <form method="POST" action="" class="auth-form">
                        <div class="form-group">
                            <label for="email">Email Address</label>
                            <input type="email" id="email" name="email" 
                            placeholder="Admin Email" required>
                        </div>
                        <div class="form-group">
                            <label for="password">Password</label>
                            <input type="password" id="password" name="password" 
                            placeholder="Admin Password" required>
                        </div>
                        <button type="submit" class="btn btn-primary btn-full">Login</button>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <script>
        // Store tab ID in localStorage to maintain it across page reloads
        localStorage.setItem('adminTabId', '<?php echo $tab_id; ?>');
    </script>
</body>
</html>