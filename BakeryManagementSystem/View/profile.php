<?php
session_start();
if (!isset($_SESSION['user'])) {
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
    <title>Profile - Bakery Management System</title>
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
            <h1>Profile Management</h1>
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
            <form action="../Controller/profile_controller.php" method="POST" class="form">
                <h2>Edit Profile</h2>
                <input type="text" name="name" value="<?php echo htmlspecialchars($user['name']); ?>" required>
                <input type="email" name="email" value="<?php echo htmlspecialchars($user['email']); ?>" disabled>
                <input type="text" name="phone" value="<?php echo htmlspecialchars($user['phone_number']); ?>">
                <button type="submit" name="update_profile">Update Profile</button>
            </form>

            <form action="../Controller/profile_controller.php" method="POST" class="form">
                <h2>Change Password</h2>
                <input type="password" name="current_password" placeholder="Current Password" required>
                <input type="password" name="new_password" placeholder="New Password" required>
                <input type="password" name="confirm_password" placeholder="Confirm New Password" required>
                <button type="submit" name="change_password">Change Password</button>
            </form>

            <form action="../Controller/profile_controller.php" method="POST" class="form" onsubmit="return confirm('Are you sure you want to delete your account? This action cannot be undone.');">
                <h2>Delete Account</h2>
                <button type="submit" name="delete_account" class="danger-btn">Delete My Account</button>
            </form>
        </main>
    </div>
</body>
</html>
