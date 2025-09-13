<?php
session_start();
require_once("../Model/db_connect.php");


unset($_SESSION['error_username'], $_SESSION['error_password'], $_SESSION['old_username']);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

   
    if (empty($username)) {
        $_SESSION['error_username'] = "Must fill the Username";
        header("Location: ../View/login.php");
        exit();
    }

    if (empty($password)) {
        $_SESSION['error_password'] = "Must fill the Password";
        $_SESSION['old_username'] = $username; // preserve entered username
        header("Location: ../View/login.php");
        exit();
    }

    $sql = "SELECT * FROM users WHERE username=? LIMIT 1";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();

    if ($user) {
        if (password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['role'] = $user['role'];

            header("Location: ../View/dashboard.php");
            exit();
        } else {
            // wrong password
            $_SESSION['error_password'] = "Wrong Password. Try again";
            $_SESSION['old_username'] = $username;
            header("Location: ../View/login.php");
            exit();
        }
    } else {
     
        $_SESSION['error_username'] = "This username doesn't exists";
        header("Location: ../View/login.php");
        exit();
    }
}
?>
