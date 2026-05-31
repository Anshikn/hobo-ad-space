<?php
include 'database.php';
session_start();

if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: admin_login.html");
    exit();
}

if (isset($_GET['id'])) {
    $ad_space_id = $_GET['id'];

    // First delete all bookings related to this ad space
    $sql_delete_bookings = "DELETE FROM bookings WHERE ad_space_id='$ad_space_id'";
    $conn->query($sql_delete_bookings);

    // Now delete the ad space
    $sql_delete_ad_space = "DELETE FROM ad_spaces WHERE id='$ad_space_id'";
    if ($conn->query($sql_delete_ad_space) === TRUE) {
        header("Location: manage_ad_spaces.php?delete_success=1");
        exit();
    } else {
        echo "Error deleting record: " . $conn->error;
    }
} else {
    echo "Invalid request.";
}

$conn->close();
?>