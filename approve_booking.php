<?php
include 'database.php';
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'seller') {
    header("Location: login.html");
    exit();
}

$seller_id = $_SESSION['user_id'];

if (isset($_GET['approve_id'])) {
    $ad_space_id = $_GET['approve_id'];
    $update_sql = "UPDATE ad_spaces SET status='booked' WHERE id='$ad_space_id' AND seller_id='$seller_id'";
    $conn->query($update_sql);
    header("Location: seller_dashboard.php");
    exit();
}

if (isset($_GET['reject_id'])) {
    $ad_space_id = $_GET['reject_id'];
    $update_sql = "UPDATE ad_spaces SET status='available' WHERE id='$ad_space_id' AND seller_id='$seller_id'";
    $conn->query($update_sql);
    header("Location: seller_dashboard.php");
    exit();
}
?>