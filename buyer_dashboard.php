<?php
include 'database.php';
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'buyer') {
    header("Location: login.html");
    exit();
}

$buyer_id = $_SESSION['user_id'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buyer Dashboard - HOBO</title>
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
        .ad-space {
            background-color: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s;
        }
        .ad-space img {
            width: 100%;
            height: 200px;
            object-fit: cover;
        }
        .ad-space:hover {
            transform: translateY(-10px);
        }
        .ad-space div {
            padding: 15px;
        }
        .ad-space h3 {
            margin: 0 0 10px;
        }
        .ad-space p {
            margin: 5px 0;
        }
        .btn {
            background-color: #4CAF50;
            color: white;
            padding: 10px 15px;
            text-decoration: none;
            border: none;
            cursor: pointer;
            border-radius: 5px;
        }
        .btn:hover {
            background-color: #45a049;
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
    <h1>Buyer Dashboard - HOBO</h1>
</header>

<nav>
    <a href="index.php">Home</a>
    <a href="my_bookings.php">My Bookings</a>
    <a href="login.html" onclick="return confirm('Are you sure you want to logout?')">Logout</a>
</nav>

<div class="container">

<?php
$sql = "SELECT * FROM ad_spaces WHERE status='available'";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        echo "<div class='ad-space'>";
        echo "<img src='uploads/" . basename($row['image_path']) . "'>";
        echo "<div>";
        echo "<h3>" . $row['title'] . "</h3>";
        echo "<p><strong>Location:</strong> " . $row['location'] . "</p>";
        echo "<p><strong>Price:</strong> $" . $row['price'] . "</p>";
        echo "<p><strong>Description:</strong> " . $row['description'] . "</p>";
        echo "<a href='book_ad_space.php?id=" . $row['id'] . "' class='btn'>Book Now</a>";
        echo "</div>";
        echo "</div>";
    }
} else {
    echo "<p>No available ad spaces at the moment.</p>";
}
$conn->close();
?>

</div>

<footer>
    <p>&copy; 2025 HOBO Ads. All Rights Reserved.</p>
</footer>

</body>
</html>