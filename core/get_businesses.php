<?php


$servername = "localhost";
$username = "root";
$password = "";
$dbname = "business_rating";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

$query = "SELECT b.*, 
          COALESCE(ROUND(AVG(r.rating), 1), 0) as avg_rating
          FROM businesses b
          LEFT JOIN ratings r ON b.id = r.business_id
          GROUP BY b.id
          ORDER BY b.id DESC";

$result = $conn->query($query);

$businesses = [];
while ($row = $result->fetch_assoc()) {
    $businesses[] = $row;
}

echo json_encode(['success' => true, 'data' => $businesses]);
?>