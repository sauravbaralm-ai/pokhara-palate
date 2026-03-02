<?php
session_start();
require_once '../config/database.php';
require_once 'auth-check.php';

$success = '';
$error = '';

// Handle Add/Edit/Delete
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['add_item'])) {
        $category_id = (int)$_POST['category_id'];
        $item_name = trim($_POST['item_name']);
        $description = trim($_POST['description']);
        $price = (float)$_POST['price'];
        $is_available = isset($_POST['is_available']) ? 1 : 0;
        
        $insert_query = "INSERT INTO menu_items (category_id, item_name, description, price, is_available) VALUES (?, ?, ?, ?, ?)";
        $stmt = mysqli_prepare($conn, $insert_query);
        mysqli_stmt_bind_param($stmt, "issdi", $category_id, $item_name, $description, $price, $is_available);
        
        if (mysqli_stmt_execute($stmt)) {
            $success = 'Menu item added successfully!';
        } else {
            $error = 'Failed to add item.';
        }
    } elseif (isset($_POST['toggle_availability'])) {
        $item_id = (int)$_POST['item_id'];
        $current_status = (int)$_POST['current_status'];
        $new_status = $current_status ? 0 : 1;
        
        $update_query = "UPDATE menu_items SET is_available = ? WHERE item_id = ?";
        $stmt = mysqli_prepare($conn, $update_query);
        mysqli_stmt_bind_param($stmt, "ii", $new_status, $item_id);
        mysqli_stmt_execute($stmt);
        
        $success = 'Item availability updated!';
    } elseif (isset($_POST['delete_item'])) {
        $item_id = (int)$_POST['item_id'];
        
        $delete_query = "DELETE FROM menu_items WHERE item_id = ?";
        $stmt = mysqli_prepare($conn, $delete_query);
        mysqli_stmt_bind_param($stmt, "i", $item_id);
        
        if (mysqli_stmt_execute($stmt)) {
            $success = 'Menu item deleted successfully!';
        } else {
            $error = 'Cannot delete item (it may be in existing orders).';
        }
    }
}

// Get all menu items with categories
$items_query = "SELECT m.*, c.category_name 
                FROM menu_items m 
                JOIN categories c ON m.category_id = c.category_id 
                ORDER BY c.display_order, m.item_name";
$items_result = mysqli_query($conn, $items_query);

// Get categories for dropdown
$categories_query = "SELECT * FROM categories ORDER BY display_order";
$categories_result = mysqli_query($conn, $categories_query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Menu Items - Admin</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <!-- Admin Navigation -->
    <nav class="navbar">
        <div class="container">
            <div class="nav-brand">
                <h1>🍽️ Pokhara Palate - Admin</h1>
            </div>
            <ul class="nav-menu">
                <li><a href="index.php">Dashboard</a></li>
                <li><a href="orders.php">Orders</a></li>
                <li><a href="customers.php">Customers</a></li>
                <li><a href="menu-items.php" class="active">Menu Items</a></li>
                <li><a href="../index.php">View Site</a></li>
                <li><a href="../logout.php">Logout</a></li>
            </ul>
        </div>
    </nav>

    <!-- Menu Items Header -->
    <section class="page-header">
        <div class="container">
            <h1>Menu Items</h1>
            <p>Manage your restaurant menu</p>
        </div>
    </section>

    <!-- Menu Items Content -->
    <section class="admin-section">
        <div class="container">
            <?php if ($success): ?>
                <div class="alert alert-success"><?php echo $success; ?></div>
            <?php endif; ?>
            
            <?php if ($error): ?>
                <div class="alert alert-error"><?php echo $error; ?></div>
            <?php endif; ?>

            <!-- Add New Item Form -->
            <div class="admin-card">
                <div class="card-header">
                    <h2>Add New Menu Item</h2>
                </div>
                
                <form method="POST" class="admin-form">
                    <div class="form-row">
                        <div class="form-group">
                            <label for="category_id">Category</label>
                            <select name="category_id" id="category_id" required>
                                <?php 
                                mysqli_data_seek($categories_result, 0);
                                while ($cat = mysqli_fetch_assoc($categories_result)): 
                                ?>
                                    <option value="<?php echo $cat['category_id']; ?>">
                                        <?php echo htmlspecialchars($cat['category_name']); ?>
                                    </option>
                                <?php endwhile; ?>
                            </select>
                        </div>
                        
                        <div class="form-group">
                            <label for="item_name">Item Name</label>
                            <input type="text" name="item_name" id="item_name" required>
                        </div>
                        
                        <div class="form-group">
                            <label for="price">Price (NPR)</label>
                            <input type="number" name="price" id="price" step="0.01" min="0" required>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="description">Description</label>
                        <textarea name="description" id="description" rows="2" required></textarea>
                    </div>
                    
                    <div class="form-group">
                        <label class="checkbox-label">
                            <input type="checkbox" name="is_available" checked>
                            Available for ordering
                        </label>
                    </div>
                    
                    <button type="submit" name="add_item" class="btn btn-primary">Add Item</button>
                </form>
            </div>

            <!-- Existing Menu Items -->
            <div class="admin-card">
                <div class="card-header">
                    <h2>All Menu Items (<?php echo mysqli_num_rows($items_result); ?>)</h2>
                </div>
                
                <div class="table-responsive">
                    <table class="admin-table">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Item Name</th>
                                <th>Category</th>
                                <th>Description</th>
                                <th>Price</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (mysqli_num_rows($items_result) > 0): ?>
                                <?php while ($item = mysqli_fetch_assoc($items_result)): ?>
                                    <tr>
                                        <td><strong>#<?php echo $item['item_id']; ?></strong></td>
                                        <td><?php echo htmlspecialchars($item['item_name']); ?></td>
                                        <td><?php echo htmlspecialchars($item['category_name']); ?></td>
                                        <td><?php echo htmlspecialchars(substr($item['description'], 0, 50)) . '...'; ?></td>
                                        <td><strong>NPR <?php echo number_format($item['price'], 2); ?></strong></td>
                                        <td>
                                            <form method="POST" style="display: inline;">
                                                <input type="hidden" name="item_id" value="<?php echo $item['item_id']; ?>">
                                                <input type="hidden" name="current_status" value="<?php echo $item['is_available']; ?>">
                                                <button type="submit" name="toggle_availability" 
                                                        class="status-badge <?php echo $item['is_available'] ? 'status-delivered' : 'status-cancelled'; ?>">
                                                    <?php echo $item['is_available'] ? 'Available' : 'Unavailable'; ?>
                                                </button>
                                            </form>
                                        </td>
                                        <td>
                                            <form method="POST" style="display: inline;" 
                                                  onsubmit="return confirm('Are you sure you want to delete this item?');">
                                                <input type="hidden" name="item_id" value="<?php echo $item['item_id']; ?>">
                                                <button type="submit" name="delete_item" class="btn-link" style="color: #e74c3c;">Delete</button>
                                            </form>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="7" class="text-center">No menu items yet</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="footer-bottom">
                <p>&copy; 2025 Pokhara Palate Admin Panel. All rights reserved.</p>
            </div>
        </div>
    </footer>
</body>
</html>