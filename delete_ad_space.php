<?php
include 'database.php';
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'seller') {
    header("Location: login.html");
    exit();
}

if (isset($_GET['id'])) {
    $ad_space_id = $_GET['id'];
    $seller_id = $_SESSION['user_id'];

    // Check if the ad space belongs to the logged-in seller
    $sql = "SELECT * FROM ad_spaces WHERE id='$ad_space_id' AND seller_id='$seller_id'";
    $result = $conn->query($sql);

    if ($result->num_rows == 1) {
        // Delete the ad space
        $sql_delete = "DELETE FROM ad_spaces WHERE id='$ad_space_id' AND seller_id='$seller_id'";
        if ($conn->query($sql_delete) === TRUE) {
            echo "<script>alert('Ad space deleted successfully.'); window.location.href='seller_dashboard.php';</script>";
        } else {
            echo "<script>alert('Failed to delete ad space.'); window.location.href='seller_dashboard.php';</script>";
        }
    } else {
        echo "<script>alert('Invalid ad space or unauthorized access.'); window.location.href='seller_dashboard.php';</script>";
    }
} else {
    echo "<script>alert('No ad space selected.'); window.location.href='seller_dashboard.php';</script>";
}

$conn->close();
?>
