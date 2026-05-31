<?php
include 'database.php';

if (!isset($_GET['id'])) {
    echo "Invalid Ad.";
    exit();
}

$ad_id = $_GET['id'];
$sql = "SELECT * FROM ad_spaces WHERE id = '$ad_id' AND status = 'available'";
$result = $conn->query($sql);

if ($result->num_rows == 0) {
    echo "Ad not found or already booked.";
    exit();
}

$ad = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $ad['title']; ?> - Ad Space Details</title>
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
        .container {
            width: 60%;
            margin: 30px auto;
            padding: 20px;
            background-color: white;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }
        .container img {
            width: 100%;
            max-height: 400px;
            border-radius: 10px;
        }
        .container h2 {
            color: #007bff;
        }
        .container p {
            font-size: 18px;
            margin-bottom: 10px;
        }
        .btn-container {
            text-align: center;
            margin-top: 20px;
        }
        .btn {
            text-decoration: none;
            padding: 12px 25px;
            background-color: #007bff;
            color: white;
            border-radius: 5px;
            font-size: 18px;
            transition: 0.3s;
        }
        .btn:hover {
            background-color: #0056b3;
        }
        .back-btn {
            background-color: #f44336;
        }
        .back-btn:hover {
            background-color: #c9302c;
        }
    </style>
</head>
<body>

<header>
    <h1>Ad Space Details - HOBO</h1>
</header>

<div class="container">
    <img src='uploads/<?php echo basename($ad['image_path']); ?>' alt="Ad Space Image">
    <h2><?php echo $ad['title']; ?></h2>
    <p><strong>Description:</strong> <?php echo $ad['description']; ?></p>
    <p><strong>Price:</strong> $<?php echo $ad['price']; ?></p>
    <p><strong>Location:</strong> <?php echo $ad['location']; ?></p>
    <p><strong>Category:</strong> <?php echo ucfirst($ad['category']); ?></p>

    <div class="btn-container">
        <form method="post" action="book.php">
            <input type="hidden" name="ad_space_id" value="<?php echo $ad['id']; ?>">
            <button type="submit" class="btn">Book Now</button>
        </form>
        <br>
        <a href="index.php" class="btn back-btn">Back to Home</a>
    </div>
</div>

</body>
</html>

<?php
$conn->close();
?>
