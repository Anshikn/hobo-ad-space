<?php
include 'database.php';

if (isset($_GET['id'])) {
    $user_id = $_GET['id'];

    // First, delete all ad spaces associated with this user
    $delete_ad_spaces = "DELETE FROM ad_spaces WHERE seller_id='$user_id'";
    $conn->query($delete_ad_spaces);

    // Now delete the user from the database
    $sql = "DELETE FROM users WHERE id='$user_id'";

    if ($conn->query($sql) === TRUE) {
        echo "<script>alert('User and their ad spaces have been deleted successfully.'); window.location.href='manage_users.php';</script>";
    } else {
        echo "<script>alert('Failed to delete user.'); window.location.href='manage_users.php';</script>";
    }
} else {
    echo "<script>alert('Invalid request.'); window.location.href='manage_users.php';</script>";
}

$conn->close();
?>
