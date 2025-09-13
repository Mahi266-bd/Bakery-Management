<?php
session_start();

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

$username = $_SESSION['username'];
?>
<!DOCTYPE html>


<head>
    
    <title>Staff Dashboard</title>
    <link rel="stylesheet" href="../view/dashboard.css">
</head>

<body>
    <header>
        <h2>LIVE BAKERY</h2>
        <a href="../Controller/logout.php" class="logout">Logout</a>
    </header>

    <div class="sidebar">
        <ul>
            <li><a href="dailyinfo.php">Daily Info</a></li>

            <li><a href="orders.php">Customer Orders</a></li>

            <li><a href="production.php">Production</a></li>

        </ul>
    </div>

    <div class="content">
        <h3>Welcome, <?php echo htmlspecialchars($username); ?> 👋</h3>
        <p>staff dashboard.
            Use the sidebar to manage <b>Daily Info, Orders, Production</b>
        </p>
    </div>
</body>

</html>