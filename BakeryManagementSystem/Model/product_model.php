<?php
require_once('db_connect.php');

function createProduct($name, $description, $price, $image_url) {
    $con = getConnection();
    $sql = "INSERT INTO products (name, description, price, image_url) VALUES (?, ?, ?, ?)";
    $stmt = $con->prepare($sql);
    $stmt->bind_param("ssds", $name, $description, $price, $image_url);
    $res = $stmt->execute();
    if ($res) {
        $new_id = $stmt->insert_id;
        $stmt->close();
        $con->close();
        return $new_id;
    }
    $stmt->close();
    $con->close();
    return false;
}

function getAllProducts() {
    $con = getConnection();
    $sql = "SELECT * FROM products";
    $res = mysqli_query($con, $sql);
    $products = [];
    if ($res) {
        while ($row = mysqli_fetch_assoc($res)) {
            $products[] = $row;
        }
    }
    $con->close();
    return $products;
}

function getProductById($id) {
    $con = getConnection();
    $sql = "SELECT * FROM products WHERE id = ?";
    $stmt = $con->prepare($sql);
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $product = $result->fetch_assoc();
    $stmt->close();
    $con->close();
    return $product;
}

function updateProduct($id, $name, $description, $price, $image_url) {
    $con = getConnection();
    $sql = "UPDATE products SET name = ?, description = ?, price = ?, image_url = ? WHERE id = ?";
    $stmt = $con->prepare($sql);
    $stmt->bind_param("ssdsi", $name, $description, $price, $image_url, $id);
    $res = $stmt->execute();
    $stmt->close();
    $con->close();
    return $res;
}

function deleteProduct($id) {
    $con = getConnection();
    $sql = "DELETE FROM products WHERE id = ?";
    $stmt = $con->prepare($sql);
    $stmt->bind_param("i", $id);
    $res = $stmt->execute();
    $stmt->close();
    $con->close();
    return $res;
}

function updateProductPrices(array $products) {
    $con = getConnection();
    $sql = "UPDATE products SET price = ? WHERE id = ?";
    $stmt = $con->prepare($sql);
    $all_successful = true;

    foreach ($products as $product) {
        $stmt->bind_param("di", $product['price'], $product['id']);
        if (!$stmt->execute()) {
            $all_successful = false;
        }
    }

    $stmt->close();
    $con->close();
    return $all_successful;
}
?>