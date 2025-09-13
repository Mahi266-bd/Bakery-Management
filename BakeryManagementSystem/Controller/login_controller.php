<?php
session_start();
require_once('../Model/user_model.php');

if (isset($_POST['login'])) {
    $email = $_POST['email'];
    $password = $_POST['password'];

    if (empty($email) || empty($password)) {
        $_SESSION['error'] = 'Email and password are required.';
        header('location: ../View/login.php');
        exit;
    }

    $user = authUser($email, $password);

    if ($user) {
        $_SESSION['user'] = $user;
        if ($user['role'] === 'admin') {
            header('location: ../View/dashboard.php');
        }
    } else {
        $_SESSION['error'] = 'Invalid email or password.';
        header('location: ../View/login.php');
    }
}
?>
