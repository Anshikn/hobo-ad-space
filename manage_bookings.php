<?php
session_start();
include 'database.php';

// Check if the user is logged in as admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: admin_login.html");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Bookings - HOBO</title>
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
            margin: 20px auto;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            background-color: white;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }
        table, th, td {
            border: 1px solid #ddd;
        }
        th, td {
            padding: 15px;
            text-align: center;
        }
        th {
            background-color: #f4f4f4;
        }
        img {
            border-radius: 5px;
        }
        a {
            text-decoration: none;
            padding: 10px 15px;
            color: white;
            border-radius: 5px;
        }
        .approve {
            background-color: #28a745;
        }
        .reject {
            background-color: #dc3545;
        }
        .delete {
            background-color: #ff5722;
        }
        a:hover {
            opacity: 0.9;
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
    <h1>Manage Bookings - HOBO</h1>
</header>

<nav>
<a href="index.php">HOBO</a>
    <a href="admin_dashboard.php">Admin Dashboard</a>
    <a href="manage_bookings.php">Manage Bookings</a>
    <a href="manage_users.php">Manage Users</a>
    <a href="manage_ad_spaces.php">Manage Ad Spaces</a>
    <a href="logout.php">Logout</a>
</nav>

<div class="container">
    <table>
        <tr>
            <th>Title</th>
            <th>Buyer Name</th>
            <th>Price</th>
            <th>Location</th>
            <th>Image</th>
            <th>Status</th>
            <th>Booking Date</th>
            <th>Actions</th>
        </tr>

        <?php
        $sql = "SELECT bookings.id AS booking_id, ad_spaces.title, ad_spaces.location, ad_spaces.price, 
                ad_spaces.image_path, ad_spaces.status, bookings.booking_date, 
                users.name AS buyer_name
                FROM bookings
                JOIN ad_spaces ON bookings.ad_space_id = ad_spaces.id
                JOIN users ON bookings.buyer_id = users.id";

        $result = $conn->query($sql);

        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                echo "<tr>";
                echo "<td>" . $row['title'] . "</td>";
                echo "<td>" . $row['buyer_name'] . "</td>";
                echo "<td>$" . $row['price'] . "</td>";
                echo "<td>" . $row['location'] . "</td>";
                echo "<td><img src='uploads/" . basename($row['image_path']) . "' width='100' height='80'></td>";
                echo "<td>" . $row['status'] . "</td>";
                echo "<td>" . $row['booking_date'] . "</td>";
                echo "<td>";

                if ($row['status'] == 'Pending') {
                    echo "<a class='approve' href='approve_booking.php?id=" . $row['booking_id'] . "'>Approve</a> ";
                    echo "<a class='reject' href='reject_booking.php?id=" . $row['booking_id'] . "'>Reject</a> ";
                } else {
                    echo "<a class='delete' href='admin_delete_ad_space.php?id=" . $row['booking_id'] . "'>Delete</a>";
                }

                echo "</td>";
                echo "</tr>";
            }
        } else {
            echo "<tr><td colspan='8'>No Bookings Found</td></tr>";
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
