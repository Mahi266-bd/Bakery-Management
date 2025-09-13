<?php
session_start();

require_once("../Model/db_connect.php");

if (!isset($_SESSION['username'])) {
  header(header: "Location: login.php");
  exit();
}
?>



<!DOCTYPE html>


<head>
  
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Production</title>
  <link rel="stylesheet" href="../view/production.css">
</head>

<body>
  <div class="form-container">
    <h2>Add Product Details</h2>
    <form action="../Controller/add_item.php" method="POST">
      <div class="form-group">
        <label for="product_name">Product Name</label>
        <input type="text" id="product_name" name="product_name" placeholder="Enter the product name" required>
      </div>
      <div class="form-group">
        <label for="mfg">MGF Date</label>
        <input type="date" id="mfg" name="mfg" placeholder="Enter MGF date" required>
      </div>
      <div class="form-group">
        <label for="exp">EXP date</label>
        <input type="date" id="exp" name="exp" placeholder="Enter EXP Date" required>
      </div>
      <div class="form-group">
        <label for="quantity">Quantity</label>
        <textarea id="quantity" name="quantity" placeholder="How many number product" required></textarea>
      </div>
      <button type="submit">ADD ITEM</button>
    </form>
  </div>

  <table>
    <thead>
      <tr>
        <th>Product Name</th>
        <th>MFG Date</th>
        <th>EXP Date</th>
        <th>Quantity</th>
      </tr>
    </thead>
    <tbody>
      <?php
      $sql = "SELECT * FROM item ORDER BY product_name ASC";
      $result = $conn->query(query: $sql);
      if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
          echo "<tr>
                    <td>{$row['product_name']}</td>
                    <td>{$row['mfg']}</td>
                    <td>{$row['exp']}</td>
                    <td>{$row['quantity']}</td>
                  </tr>";
        }
      }
      ?>
    </tbody>
  </table>
</body>

</html>