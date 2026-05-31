<?php
include 'database.php';

if (isset($_GET['id'])) {
    $ad_space_id = $_GET['id'];

    // Delete the ad space from the database
    $sql = "DELETE FROM ad_spaces WHERE id='$ad_space_id'";

    if ($conn->query($sql) === TRUE) {
        echo "<script>alert('Ad space has been deleted successfully.'); window.location.href='seller_dashboard.php';</script>";
    } else {
        echo "<script>alert('Failed to delete ad space.'); window.location.href='seller_dashboard.php';</script>";
    }
} else {
    echo "<script>alert('Invalid request.'); window.location.href='seller_dashboard.php';</script>";
}

$conn->close();
?>
