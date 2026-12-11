<?php
session_start();
include "config.php"; // Include the database connection
// Handle login via AJAX
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Sanitize input values
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

   

    $sql="SELECT * FROM users WHERE username=? and password=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ss", $username, $password);
    $stmt->execute();
    $result = $stmt->get_result();

    
    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc(); //Id, Username, Name, User Type and Admin
        $_SESSION['id'] =  $row ['id'];
        $_SESSION['username'] =  $row ['username'];
        $_SESSION['name'] =  $row ['name'];
        $_SESSION['user_type'] =  $row ['user_type'];
        $_SESSION['admin'] =  $row ['admin'];
        echo "success";
    } else {
        echo "Invalid username or password.";
    }

    exit();
}

?>