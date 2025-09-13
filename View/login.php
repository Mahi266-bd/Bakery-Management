<?php
session_start();

$errorUsername = isset($_SESSION['error_username']) ? $_SESSION['error_username'] : '';
$errorPassword = isset($_SESSION['error_password']) ? $_SESSION['error_password'] : '';
$oldUsername = isset($_SESSION['old_username']) ? $_SESSION['old_username'] : '';

unset($_SESSION['error_username'], $_SESSION['error_password'], $_SESSION['old_username']);
?>
<!DOCTYPE html>
<head>
  <title>Login Form</title>
  <link rel="stylesheet" href="login.css">
  <style>
    .error-text { color: red; font-size: 14px; margin-bottom: 8px; }
  </style>
</head>
<body>
  <div class="site-header">
    <h1>LIVE BAKERY</h1>
    </div>
  <div class="login-container">
    <h2>Login</h2>
    <form action="../Controller/login.php" method="post">
      
      <input type="text" placeholder="Username" name="username" value="<?php echo htmlspecialchars($oldUsername); ?>" >
      <?php if (!empty($errorUsername)): ?>
        <div class="error-text"><?php echo htmlspecialchars($errorUsername); ?></div>
      <?php endif; ?>

      <input type="password" placeholder="Password" name="password" >
      <?php if (!empty($errorPassword)): ?>
        <div class="error-text"><?php echo htmlspecialchars($errorPassword); ?></div>
      <?php endif; ?>

      <button type="submit">Login</button>
    </form>

    <div class="link">
      <p>Don't have an account? <a href="registration.php">Registration</a></p>
    </div>
  </div>
</body>
</html>
