<?php
include 'database.php';
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'buyer') {
    header("Location: login.html");
    exit();
}

if (!isset($_GET['id'])) {
    echo "<script>alert('Invalid Booking ID.'); window.location.href='my_bookings.php';</script>";
    exit();
}

$booking_id = $_GET['id'];
$buyer_id = $_SESSION['user_id'];

// Fetch the Ad Space ID from the booking
$sql = "SELECT ad_space_id FROM bookings WHERE id='$booking_id' AND buyer_id='$buyer_id'";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
    $ad_space_id = $row['ad_space_id'];

    // Delete the booking from the database
    $delete_booking = "DELETE FROM bookings WHERE id='$booking_id'";
    if ($conn->query($delete_booking) === TRUE) {
        
        // Update the Ad Space status back to 'available'
        $update_ad_space = "UPDATE ad_spaces SET status='available' WHERE id='$ad_space_id'";
        $conn->query($update_ad_space);

        echo "<script>alert('Booking Canceled Successfully.'); window.location.href='my_bookings.php';</script>";
    } else {
        echo "<script>alert('Failed to Cancel Booking. Try Again.'); window.location.href='my_bookings.php';</script>";
    }
} else {
    echo "<script>alert('Booking not found.'); window.location.href='my_bookings.php';</script>";
}

$conn->close();
?>
