<?php
include 'database.php';
session_start();

// Check if the user is logged in as admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: admin_login.html");
    exit();
}

if (isset($_GET['id'])) {
    $booking_id = $_GET['id'];

    // Update the booking status to 'Rejected'
    $sql = "UPDATE bookings SET status='Rejected' WHERE id='$booking_id'";
    
    if ($conn->query($sql) === TRUE) {
        echo "<script>alert('Booking rejected successfully.'); window.location.href='manage_bookings.php';</script>";
    } else {
        echo "<script>alert('Failed to reject booking.'); window.location.href='manage_bookings.php';</script>";
    }
} else {
    echo "<script>alert('No booking selected.'); window.location.href='manage_bookings.php';</script>";
}

$conn->close();
?>
