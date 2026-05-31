<?php
include 'database.php';

// Handle search inputs
$search = isset($_GET['location']) ? $conn->real_escape_string($_GET['location']) : '';

// Function to fetch ads by category
function fetchAdsByCategory($conn, $category, $search = '') {
    $query = "SELECT * FROM ad_spaces WHERE category='$category' AND status='available'";
    
    if (!empty($search)) {
        $query .= " AND location LIKE '%$search%'";
    }

    return $conn->query($query);
}

// Fetch ads for each category
$billboard_ads = fetchAdsByCategory($conn, 'billboard', $search);
$airport_ads = fetchAdsByCategory($conn, 'airport', $search);
$railway_ads = fetchAdsByCategory($conn, 'railway', $search);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HOBO - Ad Space Marketplace</title>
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
        header h1 {
            margin: 0;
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
        .search-bar {
            display: flex;
            gap: 10px;
        }
        .search-bar input[type="text"] {
            padding: 10px;
            width: 250px;
            border: none;
            border-radius: 5px;
        }
        .search-bar button {
            padding: 10px 20px;
            background-color: #4CAF50;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }
        .search-bar button:hover {
            background-color: #388e3c;
        }
        .container {
            width: 90%;
            margin: auto;
            overflow: hidden;
        }
        .category-section {
            margin-top: 20px;
        }
        .category-section h3 {
            background-color: #007bff;
            color: white;
            padding: 10px;
            border-radius: 5px;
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
            height: 200px;
            object-fit: cover;
        }
        .ad-card h4, .ad-card p {
            margin: 10px;
        }
        .ad-card a {
            display: block;
            text-align: center;
            padding: 10px;
            background-color: #007bff;
            color: white;
            text-decoration: none;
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
    <h1>HOBO - Ad Space Marketplace</h1>
</header>

<nav>
    <a href="index.php">Home</a>
    <a href="index.php?category=billboard">🏙️ Billboards</a>
    <a href="index.php?category=airport">✈️ Airport Ads</a>
    <a href="index.php?category=railway">🚉 Railway Ads</a>
    <a href="login.html">Buyer/Seller Login</a>
    <a href="register.html">Register</a>
    <a href="admin_login.html">Admin Login</a>
</nav>

<div class="container">
    <h2>Available Ad Spaces</h2>

    <!-- ✅ Search Form -->
    <div class="search-bar">
        <form method="get" action="index.php">
            <input type="text" name="location" placeholder="Search by location" value="<?php echo $search; ?>">
            <button type="submit">Search</button>
        </form>
    </div>

    <!-- 🔹 Billboards Section -->
    <div class="category-section">
        <h3>🏙️ Billboards</h3>
        <div class="ads-container">
            <?php
            if ($billboard_ads->num_rows > 0) {
                while ($row = $billboard_ads->fetch_assoc()) {
                    echo "<div class='ad-card'>";
                    echo "<img src='uploads/" . basename($row['image_path']) . "'>";
                    echo "<h4>" . $row['title'] . "</h4>";
                    echo "<p><strong>Location:</strong> " . $row['location'] . "</p>";
                    echo "<p><strong>Price:</strong> $" . $row['price'] . "</p>";
                    echo "<a href='view_ad.php?id=" . $row['id'] . "'>View Details</a>";
                    echo "</div>";
                }
            } else {
                echo "<p>No Billboards found for this location.</p>";
            }
            ?>
        </div>
    </div>

    <!-- 🔹 Airport Ads Section -->
    <div class="category-section">
        <h3>✈️ Airport Ads</h3>
        <div class="ads-container">
            <?php
            if ($airport_ads->num_rows > 0) {
                while ($row = $airport_ads->fetch_assoc()) {
                    echo "<div class='ad-card'>";
                    echo "<img src='uploads/" . basename($row['image_path']) . "'>";
                    echo "<h4>" . $row['title'] . "</h4>";
                    echo "<p><strong>Location:</strong> " . $row['location'] . "</p>";
                    echo "<p><strong>Price:</strong> $" . $row['price'] . "</p>";
                    echo "<a href='view_ad.php?id=" . $row['id'] . "'>View Details</a>";
                    echo "</div>";
                }
            } else {
                echo "<p>No Airport Ads found for this location.</p>";
            }
            ?>
        </div>
    </div>

    <!-- 🔹 Railway Ads Section -->
    <div class="category-section">
        <h3>🚉 Railway Ads</h3>
        <div class="ads-container">
            <?php
            if ($railway_ads->num_rows > 0) {
                while ($row = $railway_ads->fetch_assoc()) {
                    echo "<div class='ad-card'>";
                    echo "<img src='uploads/" . basename($row['image_path']) . "'>";
                    echo "<h4>" . $row['title'] . "</h4>";
                    echo "<p><strong>Location:</strong> " . $row['location'] . "</p>";
                    echo "<p><strong>Price:</strong> $" . $row['price'] . "</p>";
                    echo "<a href='view_ad.php?id=" . $row['id'] . "'>View Details</a>";
                    echo "</div>";
                }
            } else {
                echo "<p>No Railway Ads found for this location.</p>";
            }
            ?>
        </div>
    </div>
</div>

<footer>
    <p>&copy; 2025 HOBO Ads. All Rights Reserved.</p>
</footer>
</body>
</html>
