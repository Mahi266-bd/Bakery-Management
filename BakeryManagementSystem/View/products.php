<?php
session_start();
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    header('location: login.php');
    exit;
}
require_once('../Model/product_model.php');
$products = getAllProducts();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Products - Bakery Management System</title>
    <link rel="stylesheet" href="../public/css/style.css">
    <style>
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }
        th {
            background-color: #f2f2f2;
        }
        .action-links a {
            margin-right: 10px;
        }
        .product-image {
            max-width: 100px;
            max-height: 100px;
        }
    </style>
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
            <h1>Manage Products</h1>
        </header>
        <main>
            <?php
            if (isset($_SESSION['error'])) {
                echo '<p class="error">' . $_SESSION['error'] . '</p>';
                unset($_SESSION['error']);
            }
            if (isset($_SESSION['success'])) {
                echo '<p class="success">' . $_SESSION['success'] . '</p>';
                unset($_SESSION['success']);
            }
            ?>

            <div class="form-container">
                <h2>Add New Product</h2>
                <form action="../Controller/product_controller.php" method="POST" enctype="multipart/form-data" class="form">
                    <input type="hidden" name="action" value="add">
                    <input type="text" name="name" placeholder="Product Name" required>
                    <textarea name="description" placeholder="Description"></textarea>
                    <input type="number" step="0.01" name="price" placeholder="Price" required>
                    <input type="file" name="image">
                    <button type="submit">Add Product</button>
                </form>
            </div>

            <h2>Existing Products</h2>
            <table>
                <thead>
                    <tr>
                        <th>Image</th>
                        <th>Name</th>
                        <th>Description</th>
                        <th>Price</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($products as $product): ?>
                    <tr>
                        <td><img src="../<?php echo htmlspecialchars($product['image_url']); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>" class="product-image"></td>
                        <td><?php echo htmlspecialchars($product['name']); ?></td>
                        <td><?php echo htmlspecialchars($product['description']); ?></td>
                        <td>$<?php echo htmlspecialchars($product['price']); ?></td>
                        <td class="action-links">
                            <a href="edit_product.php?id=<?php echo $product['id']; ?>">Edit</a>
                            <a href="../Controller/product_controller.php?action=delete&id=<?php echo $product['id']; ?>" onclick="return confirm('Are you sure?')">Delete</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </main>
    </div>
</body>
</html>