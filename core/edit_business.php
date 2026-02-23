<?php
header('Content-Type: application/json');
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "business_rating";

$conn = new mysqli($servername, $username, $password, $dbname);

if (empty($_POST['id'])) {
    echo json_encode(['success' => false, 'message' => 'Business ID is required']);
    exit;
}

$id = (int)$_POST['id'];
$query = "SELECT * FROM businesses WHERE id = $id";
$result = $conn->query($query);

if ($result->num_rows > 0) {
    $business = $result->fetch_assoc();
    echo json_encode(['success' => true, 'data' => $business]);
} else {
    echo json_encode(['success' => false, 'message' => 'Business not found']);
}
?>