<?php
require_once('db_connect.php');

function getStaff() {
    $con = getConnection();
    $sql = "SELECT id, name, email, phone_number, role 
            FROM users 
            WHERE role IN ('staff', 'driver')";
    $res = mysqli_query($con, $sql);
    $staff = [];
    if ($res) {
        while ($row = mysqli_fetch_assoc($res)) {
            $staff[] = $row;
        }
    }
    $con->close();
    return $staff;
}

function addStaff($name, $email, $password, $phone, $role) {
    $con = getConnection();
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);
    $sql = "INSERT INTO users (name, email, password, phone_number, role) VALUES (?, ?, ?, ?, ?)";
    $stmt = $con->prepare($sql);
    $stmt->bind_param("sssss", $name, $email, $hashed_password, $phone, $role);
    $res = $stmt->execute();
    $stmt->close();
    $con->close();
    return $res;
}

function removeStaff($id) {
    $con = getConnection();
    $sql = "DELETE FROM users WHERE id = ? AND role IN ('staff', 'driver')";
    $stmt = $con->prepare($sql);
    $stmt->bind_param("i", $id);
    $res = $stmt->execute();
    $stmt->close();
    $con->close();
    return $res;
}

function updateStaffRole($id, $role) {
    $con = getConnection();
    $sql = "UPDATE users SET role = ? WHERE id = ? AND role IN ('staff', 'driver')";
    $stmt = $con->prepare($sql);
    $stmt->bind_param("si", $role, $id);
    $res = $stmt->execute();
    $stmt->close();
    $con->close();
    return $res;
}
?>