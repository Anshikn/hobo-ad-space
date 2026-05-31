<?php
session_start();
include 'database.php';

$admin_email = 'admin@gmail.com';
$admin_password = 'admin123';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = $_POST['email'];
    $password = $_POST['password'];

    if ($email == $admin_email && $password == $admin_password) {
        $_SESSION['admin_logged_in'] = true;
        $_SESSION['role'] = 'admin';
        header("Location: admin_dashboard.php");
        exit();
    } else {
        echo "<script>alert('Invalid email or password'); window.location.href='admin_login.html';</script>";
    }
} else {
    echo "<script>alert('Invalid request'); window.location.href='admin_login.html';</script>";
}
?>
