<?php
session_start();
require_once('../Model/product_model.php');
require_once('../Model/inventory_model.php');

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    header('location: ../View/login.php');
    exit;
}

$action = $_POST['action'] ?? $_GET['action'] ?? '';

switch ($action) {
    case 'add':
        $name = $_POST['name'];
        $description = $_POST['description'];
        $price = $_POST['price'];
        $image_url = '';
        if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
            $target_dir = "../public/images/";
            if (!is_dir($target_dir)) {
                mkdir($target_dir, 0777, true);
            }
            $target_file = $target_dir . basename($_FILES["image"]["name"]);
            if (move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
                $image_url = "public/images/" . basename($_FILES["image"]["name"]);
            }
        }

        $new_product_id = createProduct($name, $description, $price, $image_url);
        if ($new_product_id) {
            addProductToInventory($new_product_id, 0); // Add to inventory with 0 quantity
            $_SESSION['success'] = "Product added successfully.";
        } else {
            $_SESSION['error'] = "Failed to add product.";
        }
        header('location: ../View/products.php');
        break;

    case 'edit':
        $id = $_POST['id'];
        $name = $_POST['name'];
        $description = $_POST['description'];
        $price = $_POST['price'];
        $product = getProductById($id);
        $image_url = $product['image_url'];

        if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
            $target_dir = "../public/images/";
             if (!is_dir($target_dir)) {
                mkdir($target_dir, 0777, true);
            }
            $target_file = $target_dir . basename($_FILES["image"]["name"]);
            if (move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
                $image_url = "public/images/" . basename($_FILES["image"]["name"]);
            }
        }

        if (updateProduct($id, $name, $description, $price, $image_url)) {
            $_SESSION['success'] = "Product updated successfully.";
        } else {
            $_SESSION['error'] = "Failed to update product.";
        }
        header('location: ../View/products.php');
        break;

    case 'delete':
        $id = $_GET['id'];
        if (deleteProduct($id)) {
            $_SESSION['success'] = "Product deleted successfully.";
        } else {
            $_SESSION['error'] = "Failed to delete product.";
        }
        header('location: ../View/products.php');
        break;

    case 'update_prices':
        $product_ids = $_POST['product_ids'];
        $prices = $_POST['prices'];
        $products_to_update = [];

        for ($i = 0; $i < count($product_ids); $i++) {
            $products_to_update[] = [
                'id' => $product_ids[$i],
                'price' => $prices[$i]
            ];
        }

        if (updateProductPrices($products_to_update)) {
            $_SESSION['success'] = "Prices updated successfully.";
        } else {
            $_SESSION['error'] = "Failed to update some or all prices.";
        }
        header('location: ../View/set_pricing.php');
        break;

    default:
        header('location: ../View/products.php');
        break;
}
?>