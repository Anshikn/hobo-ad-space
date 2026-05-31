<?php
include 'database.php';
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'seller') {
    header("Location: login.html");
    exit();
}

if (isset($_GET['id'])) {
    $ad_space_id = $_GET['id'];
    $seller_id = $_SESSION['user_id'];

    $sql = "SELECT * FROM ad_spaces WHERE id='$ad_space_id' AND seller_id='$seller_id'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $ad_space = $result->fetch_assoc();
    } else {
        echo "Ad Space not found or you don't have permission to edit this.";
        exit();
    }
} else {
    echo "Invalid request.";
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = $_POST['title'];
    $description = $_POST['description'];
    $price = $_POST['price'];
    $location = $_POST['location'];

    if ($_FILES['image']['name'] != '') {
        $target_dir = "uploads/";
        $target_file = $target_dir . basename($_FILES["image"]["name"]);
        move_uploaded_file($_FILES["image"]["tmp_name"], $target_file);
        $image_path = $target_file;

        $sql_update = "UPDATE ad_spaces SET 
            title='$title', 
            description='$description', 
            price='$price', 
            location='$location', 
            image_path='$image_path' 
            WHERE id='$ad_space_id' AND seller_id='$seller_id'";
    } else {
        $sql_update = "UPDATE ad_spaces SET 
            title='$title', 
            description='$description', 
            price='$price', 
            location='$location'
            WHERE id='$ad_space_id' AND seller_id='$seller_id'";
    }

    if ($conn->query($sql_update) === TRUE) {
        header("Location: seller_dashboard.php?edit_success=1");
        exit();
    } else {
        echo "Error updating ad space: " . $conn->error;
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Ad Space</title>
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
        input, textarea {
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
    <h1>Edit Ad Space</h1>
</header>

<nav>
    <a href="index.php">HOBO</a>
    <a href="seller_dashboard.php">Seller Dashboard</a>
    <a href="login.html" onclick="return confirm('Are you sure you want to logout?')">Logout</a>
</nav>

<div class="container">
    <form action="" method="post" enctype="multipart/form-data">
        <label>Title:</label>
        <input type="text" name="title" value="<?php echo $ad_space['title']; ?>" required>

        <label>Description:</label>
        <textarea name="description" required><?php echo $ad_space['description']; ?></textarea>

        <label>Price:</label>
        <input type="number" name="price" value="<?php echo $ad_space['price']; ?>" required>

        <label>Location:</label>
        <input type="text" name="location" value="<?php echo $ad_space['location']; ?>" required>

        <label>Upload Image (optional):</label>
        <input type="file" name="image">

        <input type="submit" value="Update Ad Space">
    </form>
</div>

<footer>
    <p>&copy; 2025 HOBO Ads. All Rights Reserved.</p>
</footer>

</body>
</html>