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
    <title>Set Pricing - Bakery Management System</title>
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
            <h1>Set Product Pricing</h1>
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

            <h2>Update Prices</h2>
            <form action="../Controller/product_controller.php" method="POST">
                <input type="hidden" name="action" value="update_prices">
                <table>
                    <thead>
                        <tr>
                            <th>Product Name</th>
                            <th>Current Price</th>
                            <th>New Price</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($products as $product): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($product['name']); ?></td>
                            <td>$<?php echo htmlspecialchars($product['price']); ?></td>
                            <td>
                                <input type="hidden" name="product_ids[]" value="<?php echo $product['id']; ?>">
                                <input type="number" step="0.01" name="prices[]" value="<?php echo htmlspecialchars($product['price']); ?>" min="0" required>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
                <button type="submit" class="btn" style="margin-top: 20px;">Update All Prices</button>
            </form>
        </main>
    </div>
</body>
</html>