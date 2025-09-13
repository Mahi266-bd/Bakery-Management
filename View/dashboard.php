<?php
session_start();
require_once("../Model/db_connect.php");

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

if (isset($_GET['deliver_id'])) {
    $deliver_id = intval($_GET['deliver_id']); 
    $update_sql = "UPDATE orders SET status='Delivered' WHERE id=$deliver_id";
    $conn->query($update_sql);
    header("Location: dashboard.php");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Delivery Man Dashboard</title>
    <link rel="stylesheet" href="dashboard.css">
</head>
<body>
    <h2 class="center">Delivery Man Dashboard</h2>

    <table border="1" cellpadding="8" cellspacing="0">
        <thead>
            <tr>
                <th>Order Id</th>
                <th>Customer name</th>
                <th>Address</th>
                <th>Contact</th>
                <th>Order Item</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
        <?php
            $sql = "SELECT * FROM orders ORDER BY id ASC";
            $result = $conn->query($sql);
            if ($result->num_rows > 0) {
                while($row = $result->fetch_assoc()) {
                    echo "<tr>
                            <td>{$row['id']}</td>
                            <td>{$row['customer_name']}</td>
                            <td>{$row['address']}</td>
                            <td>{$row['contact']}</td>
                            <td>{$row['order_item']}</td>
                            <td>";
                            
                    if ($row['status'] == 'Pending') {
                        echo "<a href='dashboard.php?deliver_id={$row['id']}' 
                                onclick=\"return confirm('Are you sure this order is delivered?');\">
                                Mark as Delivered</a>";
                    } else {
                        echo "✔ Delivered";
                    }
                    echo "</td></tr>";
                }
            }
        ?>
        </tbody>
    </table>

    <p class="links">
        
        <a href="../Controller/logout.php">Logout</a> 
    </p>
</body>
</html>
