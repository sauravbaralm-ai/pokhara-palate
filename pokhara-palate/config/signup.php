<?php
session_start();
require_once 'config/database.php';

$error = '';
$success = '';
$step = isset($_POST['step']) ? $_POST['step'] : 1;

// Check if user is already logged in
if (isset($_SESSION['user_id'])) {
    header('Location: menu.php');
    exit();
}

// STEP 1: Initial form submission - Generate and send OTP
if ($_SERVER['REQUEST_METHOD'] == 'POST' && $step == 1) {
    $full_name = trim($_POST['full_name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    
    // Validation
    if (empty($full_name) || empty($email) || empty($phone) || empty($password) || empty($confirm_password)) {
        $error = 'All fields are required!';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Invalid email format!';
    } elseif (!preg_match('/^[0-9]{10}$/', $phone)) {
        $error = 'Phone number must be exactly 10 digits!';
    } elseif (strlen($password) < 6) {
        $error = 'Password must be at least 6 characters!';
    } elseif ($password !== $confirm_password) {
        $error = 'Passwords do not match!';
    } else {
        // Check if email already exists
        $check_email = "SELECT user_id FROM users WHERE email = ?";
        $stmt = mysqli_prepare($conn, $check_email);
        mysqli_stmt_bind_param($stmt, "s", $email);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_store_result($stmt);
        
        if (mysqli_stmt_num_rows($stmt) > 0) {
            $error = 'Email already registered! Please login instead.';
        } else {
            // Check if phone already exists
            $check_phone = "SELECT user_id FROM users WHERE phone = ?";
            $stmt = mysqli_prepare($conn, $check_phone);
            mysqli_stmt_bind_param($stmt, "s", $phone);
            mysqli_stmt_execute($stmt);
            mysqli_stmt_store_result($stmt);
            
            if (mysqli_stmt_num_rows($stmt) > 0) {
                $error = 'Phone number already registered!';
            } else {
                // Generate 6-digit OTP
                $otp = rand(100000, 999999);
                
                // Store data in session for verification
                $_SESSION['signup_data'] = [
                    'full_name' => $full_name,
                    'email' => $email,
                    'phone' => $phone,
                    'password' => $password,
                    'otp' => $otp,
                    'otp_time' => time()
                ];
                
                // In a real application, send OTP via SMS
                // For demo purposes, we'll display it
                $success = "OTP sent to your phone: <strong>$otp</strong> (In production, this would be sent via SMS)";
                $step = 2;
            }
        }
        mysqli_stmt_close($stmt);
    }
}

// STEP 2: OTP Verification
if ($_SERVER['REQUEST_METHOD'] == 'POST' && $step == 2) {
    $entered_otp = isset($_POST['otp']) ? trim($_POST['otp']) : '';
    
    if (!isset($_SESSION['signup_data'])) {
        $error = 'Session expired. Please start again.';
        $step = 1;
    } elseif (empty($entered_otp)) {
        $error = 'Please enter the OTP!';
    } else {
        $stored_otp = $_SESSION['signup_data']['otp'];
        $otp_time = $_SESSION['signup_data']['otp_time'];
        
        // Check if OTP expired (5 minutes)
        if (time() - $otp_time > 300) {
            $error = 'OTP expired! Please request a new one.';
            unset($_SESSION['signup_data']);
            $step = 1;
        } elseif ($entered_otp != $stored_otp) {
            $error = 'Invalid OTP! Please try again.';
        } else {
            // OTP verified! Create account
            $data = $_SESSION['signup_data'];
            $hashed_password = password_hash($data['password'], PASSWORD_DEFAULT);
            
            $insert_query = "INSERT INTO users (full_name, email, phone, password, user_type) VALUES (?, ?, ?, ?, 'customer')";
            $stmt = mysqli_prepare($conn, $insert_query);
            mysqli_stmt_bind_param($stmt, "ssss", $data['full_name'], $data['email'], $data['phone'], $hashed_password);
            
            if (mysqli_stmt_execute($stmt)) {
                $success = 'Account created successfully! Phone verified. You can now login.';
                unset($_SESSION['signup_data']);
                $step = 3; // Success step
            } else {
                $error = 'Registration failed. Please try again.';
            }
            mysqli_stmt_close($stmt);
        }
    }
}

// Handle resend OTP
if (isset($_POST['resend_otp'])) {
    if (isset($_SESSION['signup_data'])) {
        $new_otp = rand(100000, 999999);
        $_SESSION['signup_data']['otp'] = $new_otp;
        $_SESSION['signup_data']['otp_time'] = time();
        $success = "New OTP sent: <strong>$new_otp</strong>";
        $step = 2;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up - Pokhara Palate</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <!-- Navigation Bar -->
    <nav class="navbar">
        <div class="container">
            <div class="nav-brand">
                <h1>🍽️ Pokhara Palate</h1>
            </div>
            <ul class="nav-menu">
                <li><a href="index.php">Home</a></li>
                <li><a href="menu.php">Menu</a></li>
                <li><a href="login.php">Login</a></li>
                <li><a href="signup.php" class="active">Sign Up</a></li>
            </ul>
        </div>
    </nav>

    <!-- Signup Form Section -->
    <section class="auth-section">
        <div class="container">
            <div class="auth-container">
                <div class="auth-card">
                    <?php if ($step == 1): ?>
                        <!-- STEP 1: Registration Form -->
                        <h2>Create Account</h2>
                        <p class="auth-subtitle">Join Pokhara Palate and start ordering!</p>
                        
                        <?php if ($error): ?>
                            <div class="alert alert-error">
                                <?php echo htmlspecialchars($error); ?>
                            </div>
                        <?php endif; ?>
                        
                        <form method="POST" action="" class="auth-form">
                            <input type="hidden" name="step" value="1">
                            
                            <div class="form-group">
                                <label for="full_name">Full Name</label>
                                <input type="text" id="full_name" name="full_name" 
                                       placeholder="Enter your full name" 
                                       value="<?php echo isset($_POST['full_name']) ? htmlspecialchars($_POST['full_name']) : ''; ?>"
                                       required>
                            </div>
                            
                            <div class="form-group">
                                <label for="email">Email Address</label>
                                <input type="email" id="email" name="email" 
                                       placeholder="your.email@example.com"
                                       value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>"
                                       required>
                            </div>
                            
                            <div class="form-group">
                                <label for="phone">Phone Number (10 digits)</label>
                                <input type="tel" id="phone" name="phone" 
                                       placeholder="9841234567"
                                       pattern="[0-9]{10}"
                                       maxlength="10"
                                       value="<?php echo isset($_POST['phone']) ? htmlspecialchars($_POST['phone']) : ''; ?>"
                                       required>
                                <small>We'll send you an OTP to verify your number</small>
                            </div>
                            
                            <div class="form-group">
                                <label for="password">Password</label>
                                <input type="password" id="password" name="password" 
                                       placeholder="At least 6 characters" required>
                            </div>
                            
                            <div class="form-group">
                                <label for="confirm_password">Confirm Password</label>
                                <input type="password" id="confirm_password" name="confirm_password" 
                                       placeholder="Re-enter your password" required>
                            </div>
                            
                            <button type="submit" class="btn btn-primary btn-full">Send OTP</button>
                        </form>
                        
                    <?php elseif ($step == 2): ?>
                        <!-- STEP 2: OTP Verification -->
                        <h2>Verify Your Phone</h2>
                        <p class="auth-subtitle">Enter the 6-digit code sent to <?php echo htmlspecialchars($_SESSION['signup_data']['phone']); ?></p>
                        
                        <?php if ($error): ?>
                            <div class="alert alert-error">
                                <?php echo htmlspecialchars($error); ?>
                            </div>
                        <?php endif; ?>
                        
                        <?php if ($success): ?>
                            <div class="alert alert-success">
                                <?php echo $success; ?>
                            </div>
                        <?php endif; ?>
                        
                        <form method="POST" action="" class="auth-form">
                            <input type="hidden" name="step" value="2">
                            
                            <div class="form-group">
                                <label for="otp">Enter OTP</label>
                                <input type="text" id="otp" name="otp" 
                                       placeholder="123456"
                                       maxlength="6"
                                       pattern="[0-9]{6}"
                                       style="font-size: 24px; text-align: center; letter-spacing: 5px;"
                                       required autofocus>
                            </div>
                            
                            <button type="submit" class="btn btn-primary btn-full">Verify & Create Account</button>
                        </form>
                        
                        <form method="POST" action="" style="margin-top: 15px;">
                            <button type="submit" name="resend_otp" class="btn btn-secondary btn-full">Resend OTP</button>
                        </form>
                        
                        <div class="auth-footer" style="margin-top: 20px;">
                            <a href="signup.php">← Start over</a>
                        </div>
                        
                    <?php elseif ($step == 3): ?>
                        <!-- STEP 3: Success -->
                        <div style="text-align: center; padding: 20px;">
                            <div style="font-size: 60px; color: #27ae60; margin-bottom: 20px;">✅</div>
                            <h2 style="color: #27ae60;">Account Created Successfully!</h2>
                            <p class="auth-subtitle">Your phone number has been verified.</p>
                            
                            <div class="alert alert-success" style="margin: 20px 0;">
                                <?php echo $success; ?>
                            </div>
                            
                            <a href="login.php" class="btn btn-primary btn-full">Login Now</a>
                        </div>
                    <?php endif; ?>
                    
                    <?php if ($step != 3): ?>
                        <div class="auth-footer">
                            Already have an account? <a href="login.php">Login here</a>
                        </div>
                    <?php endif; ?>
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
    </footer>
</body>
</html>