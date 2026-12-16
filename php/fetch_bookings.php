<?php
session_start();
header('Content-Type: application/json');
if (($_SESSION['role'] ?? '') !== 'admin') {
    http_response_code(403);
    exit(json_encode(['error' => 'Unauthorized']));
}
require __DIR__ . '/db_connect.php';

// Fetch bookings data
$sql = "SELECT * FROM bookings"; // Adjust this query based on your requirements
$result = $conn->query($sql);

$bookings = array();
if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $bookings[] = $row;
    }
}

// Output data as JSON
header('Content-Type: application/json');
echo json_encode($bookings);

$conn->close();
