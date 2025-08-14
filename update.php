<?php
include 'koneksi.php';
header('Content-Type: application/json');

if (isset($_GET['id']) && isset($_GET['nama'])) {
    $id = intval($_GET['id']);
    $nama = $_GET['nama'];
    
    $sql = "UPDATE tamu SET nama_lengkap = ? WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("si", $nama, $id);
    
    if ($stmt->execute()) {
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false, 'error' => $conn->error]);
    }
} else {
    echo json_encode(['success' => false, 'error' => 'Parameter tidak valid']);
}
?>