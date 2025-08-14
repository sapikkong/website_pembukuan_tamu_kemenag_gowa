<?php
session_start();
header('Content-Type: application/json');

// Pastikan hanya admin yang login yang bisa mengakses
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    echo json_encode(['success' => false, 'error' => 'Akses ditolak.']);
    exit;
}

include 'koneksi.php';

$action = $_GET['action'] ?? '';
$response = ['success' => false, 'message' => 'Aksi tidak valid.'];

switch ($action) {
    case 'get_guests':
        $query = "SELECT id, nomor_antrian, nama, alamat, telepon, tanggal, jam, tujuan FROM tamu ORDER BY id DESC";
        $result = $conn->query($query);
        $data = $result->fetch_all(MYSQLI_ASSOC);
        $response = ['success' => true, 'data' => $data];
        break;

    case 'search_guests':
        $query_param = $_GET['query'] ?? '';
        $sql = "SELECT id, nomor_antrian, nama, alamat, telepon, tanggal, jam, tujuan FROM tamu WHERE nama LIKE ? OR nomor_antrian LIKE ? ORDER BY id DESC";
        $stmt = $conn->prepare($sql);
        $search_query = "%" . $query_param . "%";
        $stmt->bind_param("ss", $search_query, $search_query);
        $stmt->execute();
        $result = $stmt->get_result();
        $data = $result->fetch_all(MYSQLI_ASSOC);
        $response = ['success' => true, 'data' => $data];
        $stmt->close();
        break;

    case 'update_guest':
        $data = json_decode(file_get_contents('php://input'), true);
        $sql = "UPDATE tamu SET nama=?, alamat=?, telepon=?, tanggal=?, jam=?, tujuan=? WHERE id=?";
        $stmt = $conn->prepare($sql);
        if ($stmt) {
            $stmt->bind_param("ssssssi", $data['nama'], $data['alamat'], $data['telepon'], $data['tanggal'], $data['jam'], $data['tujuan'], $data['id']);
            if ($stmt->execute()) {
                $response = ['success' => true, 'message' => 'Data tamu berhasil diperbarui.'];
            } else {
                $response = ['success' => false, 'error' => 'Gagal memperbarui data: ' . $stmt->error];
            }
            $stmt->close();
        }
        break;

    case 'delete_guest':
        $data = json_decode(file_get_contents('php://input'), true);
        $sql = "DELETE FROM tamu WHERE id = ?";
        $stmt = $conn->prepare($sql);
        if ($stmt) {
            $stmt->bind_param("i", $data['id']);
            if ($stmt->execute()) {
                $response = ['success' => true, 'message' => 'Data tamu berhasil dihapus.'];
            } else {
                $response = ['success' => false, 'error' => 'Gagal menghapus data: ' . $stmt->error];
            }
            $stmt->close();
        }
        break;
        
    // === LOGIKA API BARU UNTUK HAPUS ADMIN ===
    case 'delete_admin':
        $data = json_decode(file_get_contents('php://input'), true);
        $admin_id_to_delete = $data['id'];
        
        // Pastikan admin tidak menghapus dirinya sendiri
        if ($admin_id_to_delete == $_SESSION['user_id']) {
            $response = ['success' => false, 'error' => 'Anda tidak bisa menghapus akun Anda sendiri.'];
        } else {
            $sql = "DELETE FROM users WHERE id = ?";
            $stmt = $conn->prepare($sql);
            if ($stmt) {
                $stmt->bind_param("i", $admin_id_to_delete);
                if ($stmt->execute()) {
                    $response = ['success' => true, 'message' => 'Akun admin berhasil dihapus.'];
                } else {
                    $response = ['success' => false, 'error' => 'Gagal menghapus akun admin: ' . $stmt->error];
                }
                $stmt->close();
            }
        }
        break;

    default:
        $response = ['success' => false, 'error' => 'Aksi tidak valid.'];
        break;
}

$conn->close();
echo json_encode($response);