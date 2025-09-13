<?php
session_start();
require_once('../Model/user_model.php');

if (!isset($_SESSION['user'])) {
    header('location: ../View/login.php');
    exit;
}

$user = $_SESSION['user'];

if (isset($_POST['update_profile'])) {
    $name = $_POST['name'];
    $phone = $_POST['phone'];
    
    $res = updateUser($user['email'], $name, $phone);
    if ($res) {
        // Update session data
        $_SESSION['user']['name'] = $name;
        $_SESSION['user']['phone_number'] = $phone;
        $_SESSION['success'] = 'Profile updated successfully.';
    } else {
        $_SESSION['error'] = 'Failed to update profile.';
    }
    header('location: ../View/profile.php');
}

if (isset($_POST['change_password'])) {
    $current_password = $_POST['current_password'];
    $new_password = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];

    if ($new_password !== $confirm_password) {
        $_SESSION['error'] = 'New passwords do not match.';
        header('location: ../View/profile.php');
        exit;
    }

    $db_user = authUser($user['email'], $current_password);

    if ($db_user) {
        $res = updatePassword($user['email'], $new_password);
        if ($res) {
            $_SESSION['success'] = 'Password changed successfully.';
        } else {
            $_SESSION['error'] = 'Failed to change password.';
        }
    } else {
        $_SESSION['error'] = 'Incorrect current password.';
    }
    header('location: ../View/profile.php');
}

if (isset($_POST['delete_account'])) {
    $res = deleteUser($user['email']);
    if ($res) {
        session_destroy();
        header('location: ../View/login.php');
    } else {
        $_SESSION['error'] = 'Failed to delete account.';
        header('location: ../View/profile.php');
    }
}
?>
