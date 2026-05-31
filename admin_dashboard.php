<?php
session_start();
include 'database.php';

// Check if the user is logged in as admin
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['role'] != 'admin') {
    header("Location: admin_login.html");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - <a href="index.php>">HOBO</a></title>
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
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 20px;
        }
        .section {
            background-color: white;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            padding: 20px;
            transition: transform 0.3s;
        }
        .section:hover {
            transform: translateY(-10px);
        }
        .section h3 {
            margin: 0 0 10px;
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
    <h1>Admin Dashboard - HOBO</h1>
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
    <div class="section">
        <h3>Total Ad Spaces</h3>
        <?php
        $sql = "SELECT COUNT(*) as total FROM ad_spaces";
        $result = $conn->query($sql);
        $row = $result->fetch_assoc();
        echo "<p><strong>Total:</strong> " . $row['total'] . "</p>";
        ?>
    </div>

    <div class="section">
        <h3>Total Bookings</h3>
        <?php
        $sql = "SELECT COUNT(*) as total FROM bookings";
        $result = $conn->query($sql);
        $row = $result->fetch_assoc();
        echo "<p><strong>Total:</strong> " . $row['total'] . "</p>";
        ?>
    </div>

    <div class="section">
        <h3>Total Users</h3>
        <?php
        $sql = "SELECT COUNT(*) as total FROM users";
        $result = $conn->query($sql);
        $row = $result->fetch_assoc();
        echo "<p><strong>Total:</strong> " . $row['total'] . "</p>";
        ?>
    </div>

    <div class="section">
        <h3>Pending Ad Spaces</h3>
        <?php
        $sql = "SELECT COUNT(*) as total FROM ad_spaces WHERE status='pending'";
        $result = $conn->query($sql);
        $row = $result->fetch_assoc();
        echo "<p><strong>Total:</strong> " . $row['total'] . "</p>";
        ?>
    </div>
</div>



</body>
</html>
