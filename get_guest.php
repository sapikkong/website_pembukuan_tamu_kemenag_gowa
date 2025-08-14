<?php
include 'koneksi.php';
header('Content-Type: application/json');

$query = "SELECT * FROM tamu ORDER BY created_at DESC";
$result = $conn->query($query);

$guests = [];
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $guests[] = $row;
    }
}

echo json_encode($guests);
?>