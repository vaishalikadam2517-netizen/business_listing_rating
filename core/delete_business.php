<?php
header('Content-Type: application/json');

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "business_rating";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

if (empty($_POST['id'])) {
    echo json_encode(['success' => false, 'message' => 'Business ID is required']);
    exit;
}

$id = (int)$_POST['id'];

// Delete business (ratings will be deleted automatically due to CASCADE)
$query = "DELETE FROM businesses WHERE id = $id";

if ($conn->query($query)) {
    echo json_encode(['success' => true, 'message' => 'Business deleted successfully']);
} else {
    echo json_encode(['success' => false, 'message' => 'Error deleting business: ' . $conn->error]);
}
?>