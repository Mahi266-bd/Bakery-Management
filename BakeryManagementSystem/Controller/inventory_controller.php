<?php
session_start();
require_once('../Model/inventory_model.php');

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    header('location: ../View/login.php');
    exit;
}

$action = $_POST['action'] ?? '';

if ($action === 'update_inventory') {
    $product_id = $_POST['product_id'];
    $quantity = $_POST['quantity'];

    if (updateInventory($product_id, $quantity)) {
        $_SESSION['success'] = "Inventory updated successfully.";
    } else {
        $_SESSION['error'] = "Failed to update inventory.";
    }
    header('location: ../View/inventory.php');
} else {
    header('location: ../View/inventory.php');
}
?>