<?php
session_start(); // Start the session

// Database connection
require __DIR__ . '/db_connect.php';

// Get username and password from the form
$username = $_POST['username'];
$password = $_POST['password'];

// Prepare SQL statement to prevent SQL injection
$stmt = $conn->prepare("SELECT id, password, role FROM users WHERE username = ?");
$stmt->bind_param("s", $username);
$stmt->execute();
$stmt->store_result();
$stmt->bind_result($id, $hashed_password, $role);

if ($stmt->num_rows > 0) {
    $stmt->fetch();
    
    // Verify the password
    if (password_verify($password, $hashed_password)) {
        // Set session variables
        $_SESSION['user_id'] = $id;
        $_SESSION['username'] = $username;
        $_SESSION['role'] = $role;

        // Redirect to admin dashboard if admin
        if ($role == 'admin') {
            header("Location: ../dashboard.html");
        } else {
            echo "Unauthorized access.";
        }
    } else {
        echo "Invalid password.";
    }
} else {
    echo "No user found with that username.";
}

$stmt->close();
$conn->close();
