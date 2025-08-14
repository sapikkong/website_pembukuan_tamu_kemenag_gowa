<?php
// It's good practice to set up error reporting for debugging, 
// but you might want to turn this off in a live production environment.
ini_set('display_errors', 1);
error_reporting(E_ALL);

include 'koneksi.php'; // Your database connection file

// Set the content type header to JSON for the response
header('Content-Type: application/json');

// --- FIX 1: Read JSON data from the request body ---
// Use file_get_contents('php://input') to get the raw POST data
$json_data = file_get_contents('php://input');
// Decode the JSON string into a PHP associative array
$data = json_decode($json_data, true);

// --- FIX 2: Get data from the decoded JSON array, not $_POST ---
// Use null coalescing operator (??) for safety
$nama = $data['nama'] ?? null;
$alamat = $data['alamat'] ?? null;
$telepon = $data['telepon'] ?? null;
$tanggal = $data['tanggal'] ?? null;
$jam = $data['jam'] ?? null;
$tujuan = $data['tujuan'] ?? null;

// --- FIX 3: Robust Server-Side Validation ---
if (empty($nama) || empty($alamat) || empty($telepon) || empty($tanggal) || empty($jam) || empty($tujuan)) {
    echo json_encode(['success' => false, 'error' => 'Semua field wajib diisi.']);
    exit; // Stop script execution
}

// Additional validation for phone number (matching the frontend)
if (!preg_match('/^[0-9]{10,13}$/', $telepon)) {
    echo json_encode(['success' => false, 'error' => 'Nomor telepon tidak valid (harus 10-13 digit angka).']);
    exit;
}

// --- Generate queue number ---
// This logic is correct, no changes needed here.
$sql_queue = "SELECT MAX(nomor_antrian) as last_queue FROM tamu WHERE tanggal = ?";
$stmt_queue = $conn->prepare($sql_queue);
$stmt_queue->bind_param("s", $tanggal);
$stmt_queue->execute();
$result = $stmt_queue->get_result();
$row = $result->fetch_assoc();
$lastQueue = $row['last_queue'];

if ($lastQueue) {
    $lastNumber = intval(substr($lastQueue, 2));
    $nextNumber = $lastNumber + 1;
} else {
    $nextNumber = 1;
}
$nomor_antrian = 'A-' . str_pad($nextNumber, 3, '0', STR_PAD_LEFT);
$stmt_queue->close();


// --- FIX 4: Corrected SQL INSERT statement and binding ---
// Do not include the 'id' column if it's auto-incrementing.
$sql_insert = "INSERT INTO tamu (nama, alamat, telepon, tanggal, jam, tujuan, nomor_antrian) 
               VALUES (?, ?, ?, ?, ?, ?, ?)";
$stmt_insert = $conn->prepare($sql_insert);

// The type definition string should match the number of columns (7 strings = "sssssss")
$stmt_insert->bind_param("sssssss", $nama, $alamat, $telepon, $tanggal, $jam, $tujuan, $nomor_antrian);

// --- Execute and respond ---
if ($stmt_insert->execute()) {
    echo json_encode(['success' => true, 'nomor_antrian' => $nomor_antrian]);
} else {
    // Provide a generic error in production but log the detailed one
    error_log("SQL Error: " . $stmt_insert->error); // Log the real error for the admin
    echo json_encode(['success' => false, 'error' => 'Gagal menyimpan data ke database.']);
}

// --- FIX 5: Close statement and connection ---
$stmt_insert->close();
$conn->close();

// (The extra '}' at the end of the original file has been removed)
?>