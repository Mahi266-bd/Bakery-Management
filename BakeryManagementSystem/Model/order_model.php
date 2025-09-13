<?php
require_once('db_connect.php');

function getAllOrders() {
    $con = getConnection();
    $sql = "SELECT orders.*, users.name AS customer_name 
            FROM orders 
            JOIN users ON orders.customer_id = users.id 
            ORDER BY orders.order_date DESC";
    $res = mysqli_query($con, $sql);
    $orders = [];
    if ($res) {
        while ($row = mysqli_fetch_assoc($res)) {
            $orders[] = $row;
        }
    }
    $con->close();
    return $orders;
}

function getOrderById($order_id) {
    $con = getConnection();
    $sql = "SELECT orders.*, users.name AS customer_name, users.email AS customer_email
            FROM orders 
            JOIN users ON orders.customer_id = users.id 
            WHERE orders.id = ?";
    $stmt = $con->prepare($sql);
    $stmt->bind_param("i", $order_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $order = $result->fetch_assoc();
    $stmt->close();
    
    if ($order) {
        $sql_items = "SELECT order_items.*, products.name AS product_name 
                      FROM order_items 
                      JOIN products ON order_items.product_id = products.id 
                      WHERE order_items.order_id = ?";
        $stmt_items = $con->prepare($sql_items);
        $stmt_items->bind_param("i", $order_id);
        $stmt_items->execute();
        $result_items = $stmt_items->get_result();
        $items = [];
        while ($row = $result_items->fetch_assoc()) {
            $items[] = $row;
        }
        $order['items'] = $items;
        $stmt_items->close();
    }
    
    $con->close();
    return $order;
}

function updateOrderStatus($order_id, $status) {
    $con = getConnection();
    $sql = "UPDATE orders SET status = ? WHERE id = ?";
    $stmt = $con->prepare($sql);
    $stmt->bind_param("si", $status, $order_id);
    $res = $stmt->execute();
    $stmt->close();
    $con->close();
    return $res;
}
?>