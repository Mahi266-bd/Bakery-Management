<?php
session_start();
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    header('location: login.php');
    exit;
}
require_once('../Model/inventory_model.php');
require_once('../Model/product_model.php');

$inventory = getInventory();
$products = getAllProducts();

// Create a map of product IDs in inventory
$inventory_product_ids = array_column($inventory, 'product_id');

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Track Inventory - Bakery Management System</title>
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
        .low-stock {
            color: red;
            font-weight: bold;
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
            <h1>Track Inventory</h1>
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

            <h2>Current Stock Levels</h2>
            <table>
                <thead>
                    <tr>
                        <th>Product</th>
                        <th>Quantity in Stock</th>
                        <th>Last Updated</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($inventory as $item): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($item['product_name']); ?></td>
                        <td class="<?php echo $item['quantity'] < 10 ? 'low-stock' : ''; ?>">
                            <?php echo $item['quantity']; ?>
                        </td>
                        <td><?php echo date('F j, Y, g:i a', strtotime($item['last_updated'])); ?></td>
                        <td>
                            <form action="../Controller/inventory_controller.php" method="POST" class="form-inline">
                                <input type="hidden" name="action" value="update_inventory">
                                <input type="hidden" name="product_id" value="<?php echo $item['product_id']; ?>">
                                <input type="number" name="quantity" value="<?php echo $item['quantity']; ?>" min="0" required>
                                <button type="submit">Update</button>
                            </form>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            
            <hr>
        </main>
    </div>
</body>
</html>