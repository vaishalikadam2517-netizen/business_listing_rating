<?php
header('Content-Type: application/json');

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "business_rating";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Validate input
if (empty($_POST['business_id']) || empty($_POST['name']) || 
    empty($_POST['email']) || empty($_POST['phone']) || 
    !isset($_POST['rating'])) {
    echo json_encode(['success' => false, 'message' => 'All fields are required']);
    exit;
}

$business_id = (int)$_POST['business_id'];
$name = $conn->real_escape_string($_POST['name']);
$email = $conn->real_escape_string($_POST['email']);
$phone = $conn->real_escape_string($_POST['phone']);
$rating = (float)$_POST['rating'];

// Validate rating
if ($rating < 0 || $rating > 5) {
    echo json_encode(['success' => false, 'message' => 'Rating must be between 0 and 5']);
    exit;
}

// Check if business exists
$checkBusiness = "SELECT id FROM businesses WHERE id = $business_id";
$businessResult = $conn->query($checkBusiness);

if ($businessResult->num_rows === 0) {
    echo json_encode(['success' => false, 'message' => 'Business not found']);
    exit;
}

// Check if user has already rated this business
$checkQuery = "SELECT id FROM ratings 
               WHERE business_id = $business_id 
               AND (email = '$email' OR phone = '$phone')";

$result = $conn->query($checkQuery);

if ($result->num_rows > 0) {
    // Update existing rating
    $row = $result->fetch_assoc();
    $updateQuery = "UPDATE ratings 
                   SET name = '$name', rating = $rating, updated_at = NOW() 
                   WHERE id = {$row['id']}";
    
    if ($conn->query($updateQuery)) {
        echo json_encode(['success' => true, 'message' => 'Rating updated successfully']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Error updating rating: ' . $conn->error]);
    }
} else {
    // Insert new rating
    $insertQuery = "INSERT INTO ratings (business_id, name, email, phone, rating) 
                   VALUES ($business_id, '$name', '$email', '$phone', $rating)";
    
    if ($conn->query($insertQuery)) {
        echo json_encode(['success' => true, 'message' => 'Rating submitted successfully']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Error submitting rating: ' . $conn->error]);
    }
}
?>