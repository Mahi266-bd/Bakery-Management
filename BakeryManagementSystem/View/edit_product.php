<?php
session_start();
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    header('location: login.php');
    exit;
}
require_once('../Model/product_model.php');

if (!isset($_GET['id'])) {
    header('location: products.php');
    exit;
}

$product = getProductById($_GET['id']);
if (!$product) {
    $_SESSION['error'] = "Product not found.";
    header('location: products.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Product - Bakery Management System</title>
    <link rel="stylesheet" href="../public/css/style.css">
</head>
<body>
    <div class="sidebar">
        <nav>
            <ul>
                <li><a href="dashboard.php">Dashboard</a></li>
                <li><a href="profile.php">Profile</a></li>
                <li><a href="products.php">Manage Products</a></li>
                <li><a href="orders.php">Manage Orders</a></li>
                <li><a href="inventory.php">Track Inventory</a></li>
                <li><a href="reports.php">Generate Reports</a></li>
                <li><a href="staff.php">Manage Staff</a></li>
                <li><a href="set_pricing.php">Set Pricing</a></li>
                <li><a href="../Controller/logout_controller.php">Logout</a></li>
            </ul>
        </nav>
    </div>
    <div class="main-content">
        <header>
            <h1>Edit Product</h1>
        </header>
        <main>
            <div class="form-container">
                <form action="../Controller/product_controller.php" method="POST" enctype="multipart/form-data" class="form">
                    <input type="hidden" name="action" value="edit">
                    <input type="hidden" name="id" value="<?php echo $product['id']; ?>">
                    <input type="text" name="name" placeholder="Product Name" value="<?php echo htmlspecialchars($product['name']); ?>" required>
                    <textarea name="description" placeholder="Description"><?php echo htmlspecialchars($product['description']); ?></textarea>
                    <input type="number" step="0.01" name="price" placeholder="Price" value="<?php echo htmlspecialchars($product['price']); ?>" required>
                    <p>Current Image:</p>
                    <img src="../<?php echo htmlspecialchars($product['image_url']); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>" style="max-width: 150px; display: block; margin-bottom: 10px;">
                    <label for="image">Upload New Image (optional):</label>
                    <input type="file" name="image">
                    <button type="submit">Update Product</button>
                </form>
            </div>
        </main>
    </div>
</body>
</html>