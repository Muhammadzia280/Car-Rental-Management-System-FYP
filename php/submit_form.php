<?php
require __DIR__ . '/db_connect.php';

// Collect form data
$pickup_location = isset($_POST['pickup_location']) ? $_POST['pickup_location'] : '';
$return_location = isset($_POST['return_location']) ? $_POST['return_location'] : '';
$pickup_datetime = isset($_POST['pickup_datetime']) ? $_POST['pickup_datetime'] : '';
$return_datetime = isset($_POST['return_datetime']) ? $_POST['return_datetime'] : '';
$full_name = isset($_POST['full_name']) ? $_POST['full_name'] : '';
$email = isset($_POST['email']) ? $_POST['email'] : '';
$phone = isset($_POST['phone']) ? $_POST['phone'] : '';

// Validate return_location (must be alphanumeric)
if (!preg_match('/^[a-zA-Z0-9 ]+$/', $return_location)) {
    echo json_encode(['success' => false, 'message' => 'Return location must contain only letters and numbers']);
    exit();
}

// Validate pickup_datetime and return_datetime (no past dates allowed)
$current_datetime = date('Y-m-d H:i:s'); // Current date and time in 'YYYY-MM-DD HH:MM:SS' format
if ($pickup_datetime < $current_datetime) {
    echo json_encode(['success' => false, 'message' => 'Pickup date and time cannot be in the past']);
    exit();
}

if ($return_datetime < $pickup_datetime) {
    echo json_encode(['success' => false, 'message' => 'Return date and time cannot be earlier than pickup date and time']);
    exit();
}

// Insert data into the database
header('Content-Type: application/json');
$stmt = $conn->prepare("INSERT INTO bookings (pickup_location, return_location, pickup_datetime, return_datetime, full_name, email, phone) VALUES (?, ?, ?, ?, ?, ?, ?)");
if (!$stmt) {
    http_response_code(500);
    exit(json_encode(['success' => false, 'message' => 'Could not prepare booking.']));
}
$stmt->bind_param("sssssss", $pickup_location, $return_location, $pickup_datetime, $return_datetime, $full_name, $email, $phone);
if ($stmt->execute()) {
    echo json_encode(['success' => true, 'message' => 'Booking saved successfully']);
} else {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Could not save booking.']);
}
$stmt->close();

// Close the connection
$conn->close();
?>
