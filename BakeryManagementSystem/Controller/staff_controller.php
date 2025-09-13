<?php
session_start();
require_once('../Model/staff_model.php');
require_once('../Model/user_model.php');

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    header('location: ../View/login.php');
    exit;
}

$action = $_POST['action'] ?? $_GET['action'] ?? '';

switch ($action) {
    case 'add_staff':
        $name = $_POST['name'];
        $email = $_POST['email'];
        $password = $_POST['password'];
        $phone = $_POST['phone'];
        $role = $_POST['role'];

        if (getUserByEmail($email)) {
            $_SESSION['error'] = "A user with this email already exists.";
        } else {
            if (addStaff($name, $email, $password, $phone, $role)) {
                $_SESSION['success'] = "Staff member added successfully.";
            } else {
                $_SESSION['error'] = "Failed to add staff member.";
            }
        }
        header('location: ../View/staff.php');
        break;

    case 'remove_staff':
        $id = $_GET['id'];
        if (removeStaff($id)) {
            $_SESSION['success'] = "Staff member removed successfully.";
        } else {
            $_SESSION['error'] = "Failed to remove staff member.";
        }
        header('location: ../View/staff.php');
        break;

    case 'update_role':
        $id = $_POST['id'];
        $role = $_POST['role'];
        if (updateStaffRole($id, $role)) {
            $_SESSION['success'] = "Staff role updated successfully.";
        } else {
            $_SESSION['error'] = "Failed to update staff role.";
        }
        header('location: ../View/staff.php');
        break;

    default:
        header('location: ../View/staff.php');
        break;
}
?>