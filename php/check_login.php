<?php
session_start();

// Include database connection
include 'db_connect.php';

// Check if form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Debugging: Check form input
    // Uncomment for debugging purposes
    // var_dump($username, $password);
    // die();

    // Prepare SQL query to fetch user details
    $sql = "SELECT * FROM users WHERE username = ? LIMIT 1";
    $stmt = $conn->prepare($sql);

    if ($stmt === false) {
        die('Prepare failed: ' . htmlspecialchars($conn->error));
    }

    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result === false) {
        die('Execute failed: ' . htmlspecialchars($stmt->error));
    }

    if ($result->num_rows === 1) {
        $row = $result->fetch_assoc();

        // Debugging: Check password verification
        // Uncomment for debugging purposes
        // var_dump(password_verify($password, $row['password']));
        // die();

        // Verify password
        if (password_verify($password, $row['password'])) {
            // Set session variables for the logged-in user
            session_regenerate_id(true);
            $_SESSION['username'] = $row['username'];
            $_SESSION['user_id'] = $row['id'];
            $_SESSION['role'] = $row['role'];
            $_SESSION['loggedin'] = true;

            // Redirect to dashboard
            header("Location: ../dashboard.html");
            exit();
        } else {
            // Redirect back with an error message
            header("Location: ../index.html?error=Incorrect password");
            exit();
        }
    } else {
        // Redirect back with an error message if user not found
        header("Location: ../index.html?error=Username not found");
        exit();
    }
} else {
    // Redirect back to login page if the request method is not POST
    header("Location: ../index.html");
    exit();
}
