<?php
include 'database.php';
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'buyer') {
    if(!isset($_SESSION['role'])){
        header("Location: login.html");
        exit();
    }
}

$buyer_id = $_SESSION['user_id'];

if (isset($_GET['delete'])) {
    $booking_id = $_GET['delete'];
    // ✅ Only delete the booking, not the ad space
    $conn->query("DELETE FROM bookings WHERE id='$booking_id'");
    header("Location: my_bookings.php");
    exit();
}

// ✅ Fetch all bookings without deleting after approval/rejection
$sql = "SELECT a.title, a.status AS ad_status, b.id AS booking_id 
        FROM ad_spaces a 
        JOIN bookings b ON a.id = b.ad_space_id 
        WHERE b.buyer_id='$buyer_id'";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Bookings</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f4f4f4;
        }
        header {
            background-color: #007bff;
            color: white;
            padding: 20px 0;
            text-align: center;
        }
        nav {
            background-color: #007bff;
            display: flex;
            justify-content: space-around;
            padding: 10px 0;
        }
        nav a {
            color: white;
            text-decoration: none;
            padding: 10px 20px;
        }
        nav a:hover {
            background-color: #0056b3;
        }
        .container {
            width: 90%;
            margin: auto;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 10px;
            text-align: center;
        }
        th {
            background-color: #007bff;
            color: white;
        }
        footer {
            background-color: #222;
            color: white;
            text-align: center;
            padding: 15px 0;
            margin-top: 20px;
        }
    </style>
</head>
<body>

<header>
    <h1>Your Bookings</h1>
</header>

<nav>
    <a href="buyer_dashboard.php">Dashboard</a>
    <a href="my_bookings.php">My Bookings</a>
    <a href="logout.php">Logout</a>
</nav>

<div class="container">
    <h2>Status of Booked Ad Spaces</h2>
    <table>
        <tr>
            <th>Ad Title</th>
            <th>Status</th>
            <th>Action</th>
        </tr>
        <?php
        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                echo "<tr>";
                echo "<td>" . $row['title'] . "</td>";
                if($row['ad_status'] == 'approved'){
                    echo "<td style='color:green;'>Approved</td>";
                } else if($row['ad_status'] == 'rejected'){
                    echo "<td style='color:red;'>Rejected</td>";
                } else {
                    echo "<td style='color:orange;'>Pending</td>";
                }
                echo "<td><a href='my_bookings.php?delete=" . $row['booking_id'] . "' onclick='return confirm(\"Are you sure you want to delete this booking?\")'>Delete Booking</a></td>";
                echo "</tr>";
            }
        } else {
            echo "<tr><td colspan='3'>No bookings yet.</td></tr>";
        }
        $conn->close();
        ?>
    </table>
</div>

<footer>
    <p>&copy; 2025 HOBO Ads. All Rights Reserved.</p>
</footer>
</body>
</html>
