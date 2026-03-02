<?php
// Start session (we'll use this later for login)
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pokhara Palate - Authentic Nepali Cuisine</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <!-- Navigation Bar -->
    <nav class="navbar">
        <div class="container">
            <div class="nav-brand">
                <img src="images/logo.png" alt="Pokhara Palate Logo" class="nav-logo" 
                     onerror="this.style.display='none'; this.nextElementSibling.style.display='block';">
                <h1 style="display: none;">🍽️ Pokhara Palate</h1>
            </div>
            <ul class="nav-menu">
                <li><a href="index.php" class="active">Home</a></li>
                <li><a href="menu.php">Menu</a></li>
                <?php if (isset($_SESSION['user_id'])): ?>
                    <li><a href="#">👤 <?php echo htmlspecialchars($_SESSION['full_name']); ?></a></li>
                    <li><a href="logout.php">Logout</a></li>
                <?php else: ?>
                    <li><a href="login.php">Login</a></li>
                    <li><a href="signup.php">Sign Up</a></li>
                <?php endif; ?>
            </ul>
        </div>
    </nav>

    <!-- Hero Section (Big welcome banner) -->
    <section class="hero hero-with-image" style="background: linear-gradient(rgba(0, 0, 0, 0.5), rgba(0, 0, 0, 0.5)), url('images/hero-bg.jpg'); background-size: cover; background-position: center;">
        <div class="hero-content">
            <h1>Welcome to Pokhara Palate</h1>
            <p>Experience the authentic taste of Nepal in the heart of Pokhara</p>
            <div class="hero-buttons">
                <a href="menu.php" class="btn btn-primary">View Menu</a>
                <a href="signup.php" class="btn btn-secondary">Order Now</a>
            </div>
        </div>
    </section>

    <!-- About Section -->
    <section class="about">
        <div class="container">
            <h2>About Us</h2>
            <p>
                Pokhara Palate is your destination for authentic Nepali cuisine and innovative fusion dishes. 
                Located in the beautiful city of Pokhara, we've been serving locals and tourists with 
                passion and dedication since our establishment.
            </p>
            <p>
                From traditional Dal Bhat to mouth-watering Momos, every dish is prepared with fresh 
                ingredients and love. Order online now and enjoy restaurant-quality food at your doorstep!
            </p>
        </div>
    </section>

    <!-- Features Section -->
    <section class="features">
        <div class="container">
            <h2>Why Choose Us?</h2>
            <div class="feature-grid">
                <div class="feature-card">
                    <div class="feature-icon">🍜</div>
                    <h3>Authentic Nepali Food</h3>
                    <p>Traditional recipes passed down through generations</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">🚀</div>
                    <h3>Fast Delivery</h3>
                    <p>Get your food delivered hot and fresh to your doorstep</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">💰</div>
                    <h3>Best Prices</h3>
                    <p>Enjoy 10% discount on orders above NPR 1,500</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">⭐</div>
                    <h3>Quality Assured</h3>
                    <p>Fresh ingredients and hygienic preparation always</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Gallery Section -->
    <section class="gallery-section">
        <div class="container">
            <h2>Our Restaurant</h2>
            <p class="gallery-subtitle">Take a peek at our cozy ambiance and delicious dishes</p>
            <div class="gallery-grid">
                <div class="gallery-item">
                    <img src="images/gallery/restaurant-1.jpg" alt="Restaurant Interior" 
                         onerror="this.src='https://images.unsplash.com/photo-1517248135467-4c7edcad34c4?w=500'">
                </div>
                <div class="gallery-item">
                    <img src="images/gallery/restaurant-2.jpg" alt="Food Display" 
                         onerror="this.src='https://images.unsplash.com/photo-1414235077428-338989a2e8c0?w=500'">
                </div>
                <div class="gallery-item">
                    <img src="images/gallery/restaurant-3.jpg" alt="Dining Area" 
                         onerror="this.src='https://images.unsplash.com/photo-1554679665-f5537f187268?w=500'">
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