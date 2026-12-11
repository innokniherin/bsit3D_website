<?php
session_start();
include "config.php"; // Include the database connection

// Handle registration via AJAX
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    // Generate the secure cryptographic hash
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    $stud_id = trim($_POST['stud_id']);
    $name = trim($_POST['name']);

    $sql = "INSERT INTO users (stud_id, name, username, password) VALUES (?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    
    // FIX: Changed $password to $hashedPassword
    $stmt->bind_param("ssss", $stud_id, $name, $username, $hashedPassword);

    if ($stmt->execute()) {
        echo "success";
    } else {
        // FIX: Adjusted error message to fit a registration failure (e.g., duplicate username/ID)
        echo "Registration failed. The Student ID or Username might already exist.";
    }

    $stmt->close();
    $conn->close();
    exit();
}
?>