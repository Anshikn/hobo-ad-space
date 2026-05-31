<?php
session_start();
include 'database.php';

// Check if the user is logged in as a buyer
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'buyer') {
    header("Location: login.html");
    exit();
}

// Get the buyer ID from session
$buyer_id = $_SESSION['user_id'];

// Check if ad_space_id is set in the POST request
if (isset($_POST['ad_space_id'])) {
    $ad_space_id = $_POST['ad_space_id'];

    // ✅ Check if the ad space is still available
    $result = $conn->query("SELECT * FROM ad_spaces WHERE id='$ad_space_id' AND status='available'");
    if ($result->num_rows == 0) {
        echo "<script>alert('This ad space is no longer available.'); 
        window.location.href='buyer_dashboard.php';</script>";
        exit();
    }

    // ✅ Insert booking record without status
    $stmt = $conn->prepare("INSERT INTO bookings (ad_space_id, buyer_id) 
                            VALUES (?, ?)");
    $stmt->bind_param("ii", $ad_space_id, $buyer_id);

    if ($stmt->execute()) {
        // ✅ Update the status in ad_spaces table to 'pending'
        $conn->query("UPDATE ad_spaces SET status='pending' WHERE id='$ad_space_id'");

        // ✅ Redirect to My Bookings
        echo "<script>alert('Booking request has been sent successfully. Please wait for admin approval.'); 
        window.location.href='my_bookings.php';</script>";
    } else {
        echo "<script>alert('Failed to book the ad space. Please try again.'); 
        window.location.href='buyer_dashboard.php';</script>";
    }
} else {
    echo "<script>alert('Invalid Request'); 
    window.location.href='buyer_dashboard.php';</script>";
}

$conn->close();
?>
