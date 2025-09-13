<?php
session_start();

if (!isset($_SESSION['username'])) {
   header("Location: login.php");
   exit();
}


?>
<!DOCTYPE html>


<head>
   
   <title>Daily Info</title>
   <link rel="stylesheet" href="../view/dashboard.css">
   <link rel="stylesheet" href="../view/dailyinfo.css">
</head>

<body>
   <header>
      <h2>LIVE BAKERY</h2>
      <a href="login.php" class="logout">Logout</a>
   </header>

   <div class="sidebar">
      <ul>
         <li><a href="dailyinfo.php" class="active">Daily Info</a></li>
         <li><a href="orders.php">Customer Orders</a></li>
         <li><a href="production.php">Production</a></li>
         
      </ul>
   </div>

   <div class="content">
 

      <form action="../Controller/dailyinfo.php" method="post" class="daily-grid">
         <div class="form-group">
            <label for="date">Date</label>
            <input type="text" id="customer" name="customer" placeholder="Enter customer name" required>
         </div>

         <div class="form-group">
            <label for="Total Sales Amount">Total Sales Amount</label>
            <input type="text" id="Total Sales Amount" name="address" placeholder="Enter Sales Amount" required>
         </div>

         <div class="form-group">
            <label for="Number of Orders Served">Number of Orders Served</label>
            <input type="text" id="Number of Orders Served" name="Number of Orders Served" placeholder="Order Number" required>
         </div>

         <div class="form-group">
            <label for="Most Sold Item">Most Sold Item</label>
            <input type="text" id="Most Sold Item" name="Most Sold Item" placeholder="Enter Sold Item" required>
         </div>


         <div class="form-group full">
            <button type="submit">Save Daily Info</button>
         </div>
      </form>

            
</body>

</html>