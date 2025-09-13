<?php
session_start();
require_once("../Model/db_connect.php");


$old = ['name'=>'', 'username'=>'', 'email'=>'', 'role'=>''];
$errorMessages = ['name'=>'', 'username'=>'', 'email'=>'', 'role'=>'', 'password'=>''];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = trim($_POST['name']);
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $confirm = $_POST['confirm_password'];
    $role = $_POST['role'];

  
    $old = ['name'=>$name, 'username'=>$username, 'email'=>$email, 'role'=>$role];

    // Validation
    $valid = true;

    if ($name == '') { $errorMessages['name'] = "Must fill the Name"; $valid=false; }
    if ($username == '') { $errorMessages['username'] = "Must fill the username"; $valid=false; }
    if ($email == '') { $errorMessages['email'] = "Give your Email address"; $valid=false; }
    if ($role == '') { $errorMessages['role'] = "Select Role"; $valid=false; }
    if ($password == '' || $confirm == '') { $errorMessages['password'] = "Fill the Password"; $valid=false; }
    if ($password !== $confirm) { $errorMessages['password'] = "Password aren't same"; $valid=false; }

    
    $stmt = $conn->prepare("SELECT id FROM users WHERE username=? OR email=? LIMIT 1");
    $stmt->bind_param("ss", $username, $email);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows > 0) {
        $errorMessages['username'] = "Username বা Email ইতিমধ্যে ব্যবহার হয়েছে"; 
        $valid = false;
    }
    $stmt->close();

   
    if ($valid) {
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $conn->prepare("INSERT INTO users (full_name, username, email, password, role) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("sssss", $name, $username, $email, $hashedPassword, $role);
        if ($stmt->execute()) {
            $_SESSION['success'] = "Registration Successful! এখন Login করুন।";
            header("Location: ../View/login.php");
            exit();
        } else {
            $errorMessages['username'] = "DB Error: " . $conn->error;
        }
        $stmt->close();
    }

  
    $_SESSION['old'] = $old;
    $_SESSION['errors'] = $errorMessages;
    header("Location: ../View/registration.php");
    exit();
}
?>
