<?php
session_start();

if (!isset($_SESSION['username'])) {
   header("Location: login.php");
   exit();
}
?>

<!DOCTYPE html>


<head>
   
   <title>Customer Orders</title>
   <link rel="stylesheet" href="../view/dashboard.css">
   <link rel="stylesheet" href="../view/orders.css">
</head>

<body>
   <header>
      <h2>LIVE BAKERY</h2>
      <a href="login.php" class="logout">Logout</a>
   </header>

   <div class="sidebar">
      <ul>
         <li><a href="dailyinfo.php">Daily Info</a></li>
         <li><a href="customerorders.php" class="active">Customer Orders</a></li>
         <li><a href="production.php">Production</a></li>
      </ul>
   </div>

   <div class="content">

      <form action="../Controller/customerorders.php" method="post" class="orders-grid">
         <div class="form-group">
            <label for="customer">Customer Name</label>
            <input type="text" id="customer" name="customer" placeholder="Enter customer name" required>
         </div>

         <div class="form-group">
            <label for="product">Address</label>
            <input type="text" id="Address" name="Address" placeholder="Enter Address" required>
         </div>

         <div class="form-group">
            <label for="quantity">Contact</label>
            <input type="text" id="contact" name="contact" placeholder="Enter Phone Number" required>
         </div>

         <div class="form-group">
            <label for="price">Order Item</label>
            <input type="text" id="Order Item" name="Order Item" placeholder="Item Name" required>
         </div>


         <div class="form-group">
            <label for="status">Delivery Status</label>
            <select id="status" name="status" required>
               <option value="" disabled selected>-- Select --</option>
               <option value="pending">Pending</option>
               <option value="delivered">Delivered</option>
            </select>
         </div>

         <div class="form-group full">
            <button type="submit" class="btn">Save Order</button>
         </div>
      </form>


</body>

</html>