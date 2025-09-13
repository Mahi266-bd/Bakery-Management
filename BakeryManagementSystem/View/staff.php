<?php
session_start();
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    header('location: login.php');
    exit;
}
require_once('../Model/staff_model.php');
$staff_members = getStaff();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Staff - Bakery Management System</title>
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
            <h1>Manage Staff</h1>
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
                <h2>Add New Staff Member</h2>
                <form action="../Controller/staff_controller.php" method="POST" class="form">
                    <input type="hidden" name="action" value="add_staff">
                    <input type="text" name="name" placeholder="Full Name" required>
                    <input type="email" name="email" placeholder="Email" required>
                    <input type="password" name="password" placeholder="Password" required>
                    <input type="text" name="phone" placeholder="Phone Number">
                    <select name="role" required>
                        <option value="staff">Staff</option>
                        <option value="driver">Driver</option>
                    </select>
                    <button type="submit">Add Staff</button>
                </form>
            </div>

            <h2>Current Staff</h2>
            <table>
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Role</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($staff_members as $staff): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($staff['name']); ?></td>
                        <td><?php echo htmlspecialchars($staff['email']); ?></td>
                        <td><?php echo htmlspecialchars($staff['phone_number']); ?></td>
                        <td>
                            <form action="../Controller/staff_controller.php" method="POST" class="form-inline">
                                <input type="hidden" name="action" value="update_role">
                                <input type="hidden" name="id" value="<?php echo $staff['id']; ?>">
                                <select name="role" onchange="this.form.submit()">
                                    <option value="staff" <?php if($staff['role'] == 'staff') echo 'selected'; ?>>Staff</option>
                                    <option value="driver" <?php if($staff['role'] == 'driver') echo 'selected'; ?>>Driver</option>
                                </select>
                            </form>
                        </td>
                        <td class="action-links">
                            <a href="../Controller/staff_controller.php?action=remove_staff&id=<?php echo $staff['id']; ?>" onclick="return confirm('Are you sure?')">Remove</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </main>
    </div>
</body>
</html>