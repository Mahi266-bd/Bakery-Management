<?php
session_start();
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    header('location: login.php');
    exit;
}
$user = $_SESSION['user'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - Bakery Management System</title>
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
            <h1>Dashboard</h1>
        </header>
        <main>
            <h2>Welcome, Admin!</h2>
            <p>Select an option from the navigation to manage the bakery.</p>
        </main>
    </div>
</body>
</html>
