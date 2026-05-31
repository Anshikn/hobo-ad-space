<?php
session_start();
include 'database.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $password = $_POST['password'];

    // Validate user credentials
    $sql = "SELECT * FROM users WHERE email='$email'";
    $result = $conn->query($sql);

    if ($result->num_rows == 1) {
        $user = $result->fetch_assoc();

        // Verify password
        if (password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['name'] = $user['name'];
            $_SESSION['role'] = $user['role'];

            // Redirect based on role
            if ($user['role'] == 'buyer') {
                header("Location: buyer_dashboard.php");
            } elseif ($user['role'] == 'seller') {
                header("Location: seller_dashboard.php");
            }
            exit();
        } else {
            echo "<script>alert('Invalid email or password'); window.location.href='login.html';</script>";
        }
    } else {
        echo "<script>alert('User not found'); window.location.href='login.html';</script>";
    }
} else {
    echo "<script>alert('Invalid request'); window.location.href='login.html';</script>";
}

$conn->close();
?>
