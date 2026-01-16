<?php
// Izinkan akses dari mana saja (CORS)
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, DELETE, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");
header("Content-Type: application/json; charset=UTF-8");

// Koneksi ke database
include 'index.php';

$response = [];

// Tangani preflight (OPTIONS)
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

// Ambil ID dari GET atau POST
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if ($id == 0 && isset($_POST['id'])) {
    $id = intval($_POST['id']);
}

if ($id == 0) {
    echo json_encode([
        'isSuccess' => false,
        'message' => 'ID pegawai tidak ditemukan!',
        'data' => null
    ]);
    exit();
}

// Cek apakah pegawai dengan ID tersebut ada
$check = $con->prepare("SELECT * FROM employees WHERE id = ?");
$check->bind_param("i", $id);
$check->execute();
$result = $check->get_result();

if ($result->num_rows == 0) {
    echo json_encode([
        'isSuccess' => false,
        'message' => 'Pegawai tidak ditemukan!',
        'data' => null
    ]);
    exit();
}

// Hapus data pegawai
$stmt = $con->prepare("DELETE FROM employees WHERE id = ?");
$stmt->bind_param("i", $id);

if ($stmt->execute()) {
    $response = [
        'isSuccess' => true,
        'message' => 'Pegawai berhasil dihapus!',
        'data' => ['id' => $id]
    ];
} else {
    $response = [
        'isSuccess' => false,
        'message' => 'Gagal menghapus pegawai: ' . $stmt->error,
        'data' => null
    ];
}

$stmt->close();
$con->close();

echo json_encode($response);
?>
