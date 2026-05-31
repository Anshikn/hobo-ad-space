<?php
session_start();
include 'database.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $buyer_id = $_POST['buyer_id'];
    $buyer_name = $_POST['buyer_name'];
    $buyer_email = $_POST['buyer_email'];
    $ad_space_id = $_POST['ad_space_id'];

    // Check if the Ad Space is still available
    $check_sql = "SELECT * FROM ad_spaces WHERE id='$ad_space_id' AND status='approved'";
    $result = $conn->query($check_sql);

    if ($result->num_rows > 0) {
        $ad = $result->fetch_assoc();

        // Insert booking details into the bookings table
        $insert_sql = "INSERT INTO bookings (ad_space_id, buyer_id, buyer_name, buyer_email, status) 
                       VALUES ('$ad_space_id', '$buyer_id', '$buyer_name', '$buyer_email', 'pending')";

        if ($conn->query($insert_sql) === TRUE) {
            // Update Ad Space status to booked
            $update_sql = "UPDATE ad_spaces SET status='booked' WHERE id='$ad_space_id'";
            $conn->query($update_sql);

            $message = "Booking Successful!";
            $color = "#4CAF50";
        } else {
            $message = "Booking Failed. Try Again.";
            $color = "#f44336";
        }
    } else {
        $message = "Ad Space not available.";
        $color = "#f44336";
    }
} else {
    $message = "Invalid Request.";
    $color = "#f44336";
}
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Booking Status - HOBO</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f4f4f4;
        }
        header {
            background-color: #222;
            color: white;
            padding: 20px 0;
            text-align: center;
        }
        .container {
            width: 50%;
            margin: 50px auto;
            padding: 20px;
            background-color: white;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            text-align: center;
        }
        .container h2 {
            color: <?php echo $color; ?>;
        }
        a {
            text-decoration: none;
            padding: 10px 20px;
            background-color: #007bff;
            color: white;
            border-radius: 5px;
        }
        a:hover {
            background-color: #0056b3;
        }
    </style>
</head>
<body>

<header>
    <h1>Booking Status - HOBO</h1>
</header>

<div class="container">
    <h2><?php echo $message; ?></h2>
    <a href="index.php">Back to Home</a>
</div>

</body>
</html>
