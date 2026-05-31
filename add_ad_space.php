<?php
include 'database.php';
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'seller') {
    header("Location: login.html");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = $_POST['title'];
    $description = $_POST['description'];
    $price = $_POST['price'];
    $location = $_POST['location'];
    $category = $_POST['category'];
    $seller_id = $_SESSION['user_id'];

    $target_dir = "uploads/";
    $target_file = $target_dir . basename($_FILES["image"]["name"]);

    if (move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
        $sql = "INSERT INTO ad_spaces (seller_id, title, description, price, location, image_path, category, status) 
                VALUES ('$seller_id', '$title', '$description', '$price', '$location', '$target_file', '$category', 'available')";

        if ($conn->query($sql) === TRUE) {
            echo "<script>alert('Ad Space Added Successfully'); window.location.href='seller_dashboard.php';</script>";
        } else {
            echo "Error: " . $sql . "<br>" . $conn->error;
        }
    } else {
        echo "Error uploading file.";
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Ad Space</title>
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
            width: 50%;
            margin: auto;
            background-color: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }
        form {
            display: flex;
            flex-direction: column;
        }
        label {
            margin-bottom: 5px;
        }
        input, textarea, select {
            margin-bottom: 15px;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 5px;
        }
        input[type="submit"] {
            background-color: #007bff;
            color: white;
            border: none;
            cursor: pointer;
            transition: background 0.3s;
        }
        input[type="submit"]:hover {
            background-color: #0056b3;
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
    <h1>Add New Ad Space</h1>
</header>

<nav>
    <a href="index.php">HOBO</a>
    <a href="seller_dashboard.php">Seller Dashboard</a>
    <a href="login.html" onclick="return confirm('Are you sure you want to logout?')">Logout</a>
</nav>

<div class="container">
    <form action="add_ad_space.php" method="post" enctype="multipart/form-data">
        <label>Title:</label>
        <input type="text" name="title" required>

        <label>Description:</label>
        <textarea name="description" required></textarea>

        <label>Price:</label>
        <input type="number" name="price" required>

        <label>Location:</label>
        <input type="text" name="location" required>

        <label>Category:</label>
        <select name="category" required>
            <option value="billboard">Billboard</option>
            <option value="airport">Airport Ads</option>
            <option value="railway">Railway Ads</option>
        </select>

        <label>Image:</label>
        <input type="file" name="image" required>

        <input type="submit" value="Add Ad Space">
    </form>
</div>

<footer>
    <p>&copy; 2025 HOBO Ads. All Rights Reserved.</p>
</footer>

</body>
</html>