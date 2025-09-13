<?php
session_start();
require_once('../Model/order_model.php');

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    header('location: ../View/login.php');
    exit;
}

$action = $_POST['action'] ?? $_GET['action'] ?? '';

switch ($action) {
    case 'update_status':
        $order_id = $_POST['order_id'];
        $status = $_POST['status'];
        
        if (updateOrderStatus($order_id, $status)) {
            $_SESSION['success'] = "Order status updated successfully.";
        } else {
            $_SESSION['error'] = "Failed to update order status.";
        }
        header('location: ../View/order_details.php?id=' . $order_id);
        break;

    default:
        header('location: ../View/orders.php');
        break;
}
?>