<?php
require_once('db_connect.php');

function getSalesSummary() {
    $con = getConnection();
    $sql = "SELECT 
                COUNT(id) as total_orders, 
                SUM(total_amount) as total_revenue,
                AVG(total_amount) as average_order_value
            FROM orders 
            WHERE status = 'completed'";
    $res = mysqli_query($con, $sql);
    $summary = mysqli_fetch_assoc($res);
    $con->close();
    return $summary;
}

function getTopSellingProducts($limit = 5) {
    $con = getConnection();
    $sql = "SELECT 
                p.name, 
                SUM(oi.quantity) as total_quantity_sold,
                SUM(oi.quantity * oi.price) as total_revenue
            FROM order_items oi
            JOIN products p ON oi.product_id = p.id
            JOIN orders o ON oi.order_id = o.id
            WHERE o.status = 'completed'
            GROUP BY p.name
            ORDER BY total_quantity_sold DESC
            LIMIT ?";
    $stmt = $con->prepare($sql);
    $stmt->bind_param("i", $limit);
    $stmt->execute();
    $result = $stmt->get_result();
    $products = [];
    while ($row = $result->fetch_assoc()) {
        $products[] = $row;
    }
    $stmt->close();
    $con->close();
    return $products;
}

function getInventoryReport() {
    $con = getConnection();
    $sql = "SELECT 
                p.name,
                i.quantity,
                i.last_updated
            FROM inventory i
            JOIN products p ON i.product_id = p.id
            ORDER BY i.quantity ASC";
    $res = mysqli_query($con, $sql);
    $inventory = [];
    if ($res) {
        while ($row = mysqli_fetch_assoc($res)) {
            $inventory[] = $row;
        }
    }
    $con->close();
    return $inventory;
}
?>