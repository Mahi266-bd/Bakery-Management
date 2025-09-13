<?php
require_once('db_connect.php');

function getInventory() {
    $con = getConnection();
    $sql = "SELECT i.id, i.quantity, i.last_updated, p.name as product_name, p.id as product_id
            FROM inventory i
            JOIN products p ON i.product_id = p.id
            ORDER BY p.name";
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

function getInventoryByProductId($product_id) {
    $con = getConnection();
    $sql = "SELECT * FROM inventory WHERE product_id = ?";
    $stmt = $con->prepare($sql);
    $stmt->bind_param("i", $product_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $inventory_item = $result->fetch_assoc();
    $stmt->close();
    $con->close();
    return $inventory_item;
}


function updateInventory($product_id, $quantity) {
    $con = getConnection();
    
    // Check if inventory record exists
    $inventory_item = getInventoryByProductId($product_id);
    
    if ($inventory_item) {
        // Update existing record
        $sql = "UPDATE inventory SET quantity = ?, last_updated = CURRENT_TIMESTAMP WHERE product_id = ?";
        $stmt = $con->prepare($sql);
        $stmt->bind_param("ii", $quantity, $product_id);
    } else {
        // Insert new record
        $sql = "INSERT INTO inventory (product_id, quantity) VALUES (?, ?)";
        $stmt = $con->prepare($sql);
        $stmt->bind_param("ii", $quantity, $product_id);
    }
    
    $res = $stmt->execute();
    $stmt->close();
    $con->close();
    return $res;
}

// This function should be called when a new product is created
function addProductToInventory($product_id, $initial_quantity = 0) {
    $con = getConnection();
    $sql = "INSERT INTO inventory (product_id, quantity) VALUES (?, ?)";
    $stmt = $con->prepare($sql);
    $stmt->bind_param("ii", $product_id, $initial_quantity);
    $res = $stmt->execute();
    $stmt->close();
    $con->close();
    return $res;
}
?>