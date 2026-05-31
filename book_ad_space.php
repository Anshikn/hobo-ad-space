<?php
include 'database.php';
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'buyer') {
    header("Location: login.html");
    exit();
}

if (!isset($_GET['id'])) {
    echo "Invalid request.";
    exit();
}

$ad_space_id = $_GET['id'];
$buyer_id = $_SESSION['user_id'];

// Check if the ad space is available
$sql = "SELECT * FROM ad_spaces WHERE id='$ad_space_id' AND status='available'";
$result = $conn->query($sql);

if ($result->num_rows == 0) {
    echo "This ad space is no longer available.";
    exit();
}

$row = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book Ad Space - HOBO</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
        }
        .container {
            width: 600px;
            margin: 50px auto;
            background-color: #fff;
            padding: 20px;
            border-radius: 5px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        }
        h2 {
            text-align: center;
        }
        .ad-details {
            margin-bottom: 20px;
        }
        label {
            font-weight: bold;
        }
        .btn {
            background-color: #007bff;
            color: white;
            padding: 10px 15px;
            border: none;
            cursor: pointer;
        }
        .btn:hover {
            background-color:rgb(0, 101, 209);
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Book Ad Space</h2>
    <div class="ad-details">
        <p><strong>Title:</strong> <?php echo $row['title']; ?></p>
        <p><strong>Description:</strong> <?php echo $row['description']; ?></p>
        <p><strong>Price:</strong> $<?php echo $row['price']; ?></p>
        <p><strong>Location:</strong> <?php echo $row['location']; ?></p>
        <p><img src="uploads/<?php echo basename($row['image_path']); ?>" width="100%"></p>
    </div>

    <form action="book.php" method="POST">
        <input type="hidden" name="ad_space_id" value="<?php echo $ad_space_id; ?>">
        <input type="hidden" name="buyer_id" value="<?php echo $buyer_id; ?>">
        <input type="submit" class="btn" value="Payment/Confirm Booking">
    </form>
</div>

</body>
</html>
