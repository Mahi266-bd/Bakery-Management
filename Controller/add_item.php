
<?php
require_once("../Model/db_connect.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $product_name   = $_POST['product_name'];
    $mfg  = $_POST['mfg'];
    $exp  = $_POST['exp'];
    $quantity = $_POST['quantity'];

    $sql = "INSERT INTO item (product_name, mfg, exp, quantity) 
            VALUES ('$product_name', '$mfg', '$exp', '$quantity')";

    if ($conn->query($sql) === TRUE) {
        header("Location: ../view/production.php");
        exit();
    } else {
        echo "Error: " . $conn->error;
    }
}
?>

