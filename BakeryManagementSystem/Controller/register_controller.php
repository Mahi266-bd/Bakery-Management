<?php
session_start();
require_once('../Model/user_model.php');

if (isset($_POST['register'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $phone = $_POST['phone'];
    $role = $_POST['role'];

    if (empty($name) || empty($email) || empty($password) || empty($role)) {
        $_SESSION['error'] = 'All fields are required except phone.';
        header('location: ../View/register.php');
        exit;
    }

    $user = getUserByEmail($email);
    if ($user) {
        $_SESSION['error'] = 'User with this email already exists.';
        header('location: ../View/register.php');
        exit;
    }

    $res = createUser($name, $email, $password, $phone, $role);
    if ($res) {
        $_SESSION['success'] = 'Registration successful. Please login.';
        header('location: ../View/login.php');
    } else {
        $_SESSION['error'] = 'An error occurred during registration.';
        header('location: ../View/register.php');
    }
}
?>
