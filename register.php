<?php
session_start();
include 'database.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $role = $_POST['role'];

    // Hash the password
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // Check if the email already exists
    $check_email = "SELECT * FROM users WHERE email='$email'";
    $result = $conn->query($check_email);

    if ($result->num_rows > 0) {
        echo "<script>alert('Email already exists. Please use a different email.'); window.location.href='register.html';</script>";
        exit();
    }

    // Insert the user into the database
    $sql = "INSERT INTO users (name, email, password, role) 
            VALUES ('$name', '$email', '$hashed_password', '$role')";

    if ($conn->query($sql) === TRUE) {
        echo "<script>alert('Registration successful. You can now login.'); window.location.href='login.html';</script>";
    } else {
        echo "<script>alert('Failed to register. Please try again.'); window.location.href='register.html';</script>";
    }

} else {
    echo "<script>alert('Invalid request'); window.location.href='register.html';</script>";
}

$conn->close();
?>
