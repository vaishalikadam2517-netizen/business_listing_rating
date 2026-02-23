<?php
// header('Content-Type: application/json');
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "business_rating";


$conn = new mysqli($servername, $username, $password, $dbname);


if (empty($_POST['name'])) {
    echo json_encode(['success' => false, 'message' => 'Business name is required']);
    exit;
}
// print_r($_POST);exit;
$name = $conn->real_escape_string($_POST['name']);
$address = $conn->real_escape_string($_POST['address'] ?? '');
$phone = $conn->real_escape_string($_POST['phone'] ?? '');
$email = $conn->real_escape_string($_POST['email'] ?? '');

$query = "INSERT INTO businesses (name, address, phone, email) 
          VALUES ('$name', '$address', '$phone', '$email')";

if ($conn->query($query)) {
    echo json_encode(['success' => true, 'message' => 'Business added successfully']);
} else {
    echo json_encode(['success' => false, 'message' => 'Error adding business: ' . $conn->error]);
}
?>