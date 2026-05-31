<?php
include 'database.php';
session_start();

if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: admin_login.html");
    exit();
}

if (isset($_GET['id'])) {
    $booking_id = $_GET['id'];

    // Delete the booking
    $sql_delete_booking = "DELETE FROM bookings WHERE id='$booking_id'";
    if ($conn->query($sql_delete_booking) === TRUE) {
        header("Location: manage_bookings.php?delete_success=1");
        exit();
    } else {
        echo "Error deleting booking: " . $conn->error;
    }
} else {
    echo "Invalid request.";
}

$conn->close();
?>
