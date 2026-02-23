<?php
header('Content-Type: application/json');

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "business_rating";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Validate input
if (empty($_POST['id']) || empty($_POST['name'])) {
    echo json_encode(['success' => false, 'message' => 'Business ID and name are required']);
    exit;
}

$id = (int)$_POST['id'];
$name = $conn->real_escape_string($_POST['name']);
$address = $conn->real_escape_string($_POST['address'] ?? '');
$phone = $conn->real_escape_string($_POST['phone'] ?? '');
$email = $conn->real_escape_string($_POST['email'] ?? '');

$query = "UPDATE businesses 
          SET name = '$name', address = '$address', 
              phone = '$phone', email = '$email' 
          WHERE id = $id";

if ($conn->query($query)) {
    echo json_encode(['success' => true, 'message' => 'Business updated successfully']);
} else {
    echo json_encode(['success' => false, 'message' => 'Error updating business: ' . $conn->error]);
}
?>