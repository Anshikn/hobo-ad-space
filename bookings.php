<?php
include 'database.php';
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'seller') {
    header("Location: login.html");
    exit();
}

$seller_id = $_SESSION['user_id'];

// ✅ Fetch ad spaces booked by buyers
$bookings_sql = "SELECT b.id AS booking_id, a.id AS ad_id, a.title, b.buyer_id, a.status FROM bookings b
                  JOIN ad_spaces a ON b.ad_space_id = a.id
                  WHERE a.seller_id='$seller_id'";
$bookings_result = $conn->query($bookings_sql);

// ✅ Handle approve/reject without deleting booking
if (isset($_GET['approve_id'])) {
    $booking_id = $_GET['approve_id'];
    $update_sql = "UPDATE ad_spaces SET status='approved' WHERE id=(SELECT ad_space_id FROM bookings WHERE id='$booking_id')";
    $conn->query($update_sql);
    header("Location: bookings.php");
    exit();
}

if (isset($_GET['reject_id'])) {
    $booking_id = $_GET['reject_id'];
    $update_sql = "UPDATE ad_spaces SET status='rejected' WHERE id=(SELECT ad_space_id FROM bookings WHERE id='$booking_id')";
    $conn->query($update_sql);
    header("Location: bookings.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Seller Dashboard</title>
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
            align-items: center;
            padding: 15px 0;
        }
        nav a {
            color: white;
            text-decoration: none;
            padding: 14px 20px;
            border-radius: 5px;
            transition: background 0.3s;
        }
        nav a:hover {
            background-color: #0056b3;
        }
        .container {
            width: 90%;
            margin: auto;
        }
        .bookings-container {
            margin-top: 40px;
        }
        .bookings-container table {
            width: 100%;
            border-collapse: collapse;
        }
        .bookings-container th, .bookings-container td {
            border: 1px solid #ddd;
            padding: 10px;
            text-align: center;
        }
        .bookings-container th {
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
    <h1>Welcome, <?php echo $_SESSION['name']; ?> (Seller Dashboard)</h1>
</header>

<nav>
    <a href="index.php">HOBO</a>
    <a href="add_ad_space.php">Add New Ad Space</a>
    <a href="bookings.php">Bookings</a>
    <a href="login.html" onclick="return confirm('Are you sure you want to logout?')">Logout</a>
</nav>

<div class="container">
    <h2>Your Bookings</h2>
    <div class="bookings-container">
        <table>
            <tr>
                <th>Ad Title</th>
                <th>Buyer ID</th>
                <th>Status</th>
                <th>Action</th>
            </tr>
            <?php
            if ($bookings_result->num_rows > 0) {
                while ($row = $bookings_result->fetch_assoc()) {
                    echo "<tr>";
                    echo "<td>" . $row['title'] . "</td>";
                    echo "<td>" . $row['buyer_id'] . "</td>";
                    echo "<td style='color:" . ($row['status'] == 'approved' ? 'green' : ($row['status'] == 'rejected' ? 'red' : 'orange')) . ";'>" . ucfirst($row['status']) . "</td>";
                    if ($row['status'] == 'pending') {
                        echo "<td>
                                <a class='approve' href='bookings.php?approve_id=" . $row['booking_id'] . "'>Approve</a> |
                                <a class='reject' href='bookings.php?reject_id=" . $row['booking_id'] . "' onclick='return confirm(\"Are you sure you want to reject?\")'>Reject</a>
                              </td>";
                    } else {
                        echo "<td> - </td>";
                    }
                    echo "</tr>";
                }
            } else {
                echo "<tr><td colspan='4'>No bookings yet.</td></tr>";
            }
            ?>
        </table>
    </div>
</div>

<footer>
    <p>&copy; 2025 HOBO Ads. All Rights Reserved.</p>
</footer>
</body>
</html>
