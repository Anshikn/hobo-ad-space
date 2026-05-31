<?php
include 'database.php';
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'seller') {
    header("Location: login.html");
    exit();
}

$seller_id = $_SESSION['user_id'];

$sql = "SELECT * FROM ad_spaces WHERE seller_id='$seller_id'";
$result = $conn->query($sql);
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
        .ads-container {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
        }
        .ad-card {
            background-color: white;
            border: 1px solid #ddd;
            border-radius: 10px;
            overflow: hidden;
            transition: transform 0.3s;
        }
        .ad-card img {
            width: 100%;
            height: 150px;
            object-fit: cover;
        }
        .ad-card h3, .ad-card p {
            margin: 10px;
        }
        .ad-card a {
            display: block;
            text-align: center;
            padding: 10px;
            margin: 5px 0;
            background-color: #007bff;
            color: white;
            text-decoration: none;
            border-radius: 5px;
        }
        .ad-card a:hover {
            background-color: #0056b3;
        }
        .ad-card:hover {
            transform: scale(1.05);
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
    <h2>Your Ad Spaces</h2>
    <div class="ads-container">
        <?php
        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                echo "<div class='ad-card'>";
                echo "<img src='uploads/" . basename($row['image_path']) . "'>";
                echo "<h3>" . $row['title'] . "</h3>";
                echo "<p><strong>Description:</strong> " . $row['description'] . "</p>";
                echo "<p><strong>Price:</strong> $" . $row['price'] . "</p>";
                echo "<p><strong>Location:</strong> " . $row['location'] . "</p>";
                echo "<p><strong>Status:</strong> " . ucfirst($row['status']) . "</p>";
                echo "<a href='edit_ad_space.php?id=" . $row['id'] . "'>Edit</a>";
                echo "<a href='delete_ad_space.php?id=" . $row['id'] . "' onclick=\"return confirm('Are you sure you want to delete this ad space?')\">Delete</a>";
                echo "</div>";
            }
        } else {
            echo "<p>You have not added any ad spaces yet.</p>";
        }
        $conn->close();
        ?>
    </div>
</div>

<footer>
    <p>&copy; 2025 HOBO Ads. All Rights Reserved.</p>
</footer>
</body>
</html>
