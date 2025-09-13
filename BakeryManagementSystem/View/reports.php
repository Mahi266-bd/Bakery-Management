<?php
session_start();
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    header('location: login.php');
    exit;
}
require_once('../Model/report_model.php');

$sales_summary = getSalesSummary();
$top_products = getTopSellingProducts();
$inventory_report = getInventoryReport();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Generate Reports - Bakery Management System</title>
    <link rel="stylesheet" href="../public/css/style.css">
    <style>
        .report-section {
            margin-bottom: 40px;
        }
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
            <h1>Generate Reports</h1>
        </header>
        <main>
            <div class="report-section">
                <h2>Sales Summary</h2>
                <p>Total Completed Orders: <strong><?php echo $sales_summary['total_orders'] ?? 0; ?></strong></p>
                <p>Total Revenue: <strong>$<?php echo number_format($sales_summary['total_revenue'] ?? 0, 2); ?></strong></p>
                <p>Average Order Value: <strong>$<?php echo number_format($sales_summary['average_order_value'] ?? 0, 2); ?></strong></p>
            </div>

            <div class="report-section">
                <h2>Top 5 Selling Products</h2>
                <table>
                    <thead>
                        <tr>
                            <th>Product Name</th>
                            <th>Total Quantity Sold</th>
                            <th>Total Revenue</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($top_products as $product): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($product['name']); ?></td>
                            <td><?php echo $product['total_quantity_sold']; ?></td>
                            <td>$<?php echo number_format($product['total_revenue'], 2); ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <div class="report-section">
                <h2>Inventory Report</h2>
                <table>
                    <thead>
                        <tr>
                            <th>Product Name</th>
                            <th>Quantity in Stock</th>
                            <th>Last Updated</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($inventory_report as $item): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($item['name']); ?></td>
                            <td class="<?php echo $item['quantity'] < 10 ? 'low-stock' : ''; ?>">
                                <?php echo $item['quantity']; ?>
                            </td>
                            <td><?php echo date('F j, Y, g:i a', strtotime($item['last_updated'])); ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </main>
    </div>
</body>
</html>