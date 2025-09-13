<?php
session_start();


$old = isset($_SESSION['old']) ? $_SESSION['old'] : ['name'=>'', 'username'=>'', 'email'=>'', 'role'=>''];
$errorMessages = isset($_SESSION['errors']) ? $_SESSION['errors'] : ['name'=>'', 'username'=>'', 'email'=>'', 'role'=>'', 'password'=>''];


unset($_SESSION['old']);
unset($_SESSION['errors']);
?>

<!DOCTYPE html>

<head>
  
  <title>Registration Form</title>
  <link rel="stylesheet" href="registration.css">
  <style>
    .error-text { color:red; font-size:14px; margin-bottom:6px; }
    .success-text { color:green; font-size:14px; margin-bottom:6px; }
  </style>
</head>
<body>
<div class="form-container">
    <h2>Registration Form</h2>

    <?php if(isset($_SESSION['success'])): ?>
        <div class="success-text"><?php echo $_SESSION['success']; unset($_SESSION['success']); ?></div>
    <?php endif; ?>

    <form action="../Controller/registration.php" method="post">
      <div class="form-row">
        <div class="form-group">
          <label for="name">Full Name</label>
          <input type="text" id="name" name="name" value="<?php echo htmlspecialchars($old['name']); ?>" >
          <div class="error-text"><?php echo $errorMessages['name']; ?></div>
        </div>

        <div class="form-group">
          <label for="username">Username</label>
          <input type="text" id="username" name="username" value="<?php echo htmlspecialchars($old['username']); ?>" >
          <div class="error-text"><?php echo $errorMessages['username']; ?></div>
        </div>
      </div>

      <div class="form-row">
        <div class="form-group">
          <label for="email">Email Address</label>
          <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($old['email']); ?>" >
          <div class="error-text"><?php echo $errorMessages['email']; ?></div>
        </div>

        <div class="form-group">
          <label for="role">Select Role</label>
          <select id="role" name="role" >
            <option value="" disabled <?php echo $old['role']==''?'selected':''; ?>>-- Select --</option>
            <option value="delivery" <?php echo $old['role']=='delivery'?'selected':''; ?>>Delivery Man</option>
            <option value="customer" <?php echo $old['role']=='customer'?'selected':''; ?>>Customer</option>
            <option value="admin" <?php echo $old['role']=='admin'?'selected':''; ?>>Admin</option>
            <option value="staff" <?php echo $old['role']=='staff'?'selected':''; ?>>Staff</option>
          </select>
          <div class="error-text"><?php echo $errorMessages['role']; ?></div>
        </div>
      </div>

      <div class="form-row">
        <div class="form-group">
          <label for="password">Password</label>
          <input type="password" id="password" name="password" >
        </div>

        <div class="form-group">
          <label for="confirm_password">Re-type Password</label>
          <input type="password" id="confirm_password" name="confirm_password" >
          <div class="error-text"><?php echo $errorMessages['password']; ?></div>
        </div>
      </div>

      <button type="submit" class="btn">Register</button>
    </form>

    <div class="link">
        <p>Already have an account? <a href="login.php">Login</a></p>
    </div>
</div>
</body>
</html>
