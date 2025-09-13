<?php
require_once('db_connect.php');

function createUser($name, $email, $password, $phone, $role) {
    $con = getConnection();
    // $hashed_password = password_hash($password, PASSWORD_DEFAULT);
    $sql = "INSERT INTO users (name, email, password, phone_number, role) VALUES ('$name', '$email', '$password', '$phone', '$role')";
    $res = mysqli_query($con, $sql);
    return $res;
}

function getUserByEmail($email) {
    $con = getConnection();
    $sql = "SELECT * FROM users WHERE email='$email'";
    $res = mysqli_query($con, $sql);
    return mysqli_fetch_assoc($res);
}

function authUser($email, $password) {
    $con = getConnection();
    $sql = "SELECT * FROM users WHERE email='$email' and password='$password'";
    $res = mysqli_query($con, $sql);
    if ($res && mysqli_num_rows($res) > 0) {
        $user = mysqli_fetch_assoc($res);
        return $user;
    }
    return null;
}

function updateUser($email, $name, $phone) {
    $con = getConnection();
    $sql = "UPDATE users SET name='$name', phone_number='$phone' WHERE email='$email'";
    $res = mysqli_query($con, $sql);
    return $res;
}

function updatePassword($email, $new_password) {
    $con = getConnection();
    // $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
    $sql = "UPDATE users SET password='$new_password' WHERE email='$email'";
    $res = mysqli_query($con, $sql);
    return $res;
}

function deleteUser($email) {
    $con = getConnection();
    $sql = "DELETE FROM users WHERE email='$email'";
    $res = mysqli_query($con, $sql);
    return $res;
}
?>
