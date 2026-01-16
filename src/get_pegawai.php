<?php
// Izinkan akses dari mana saja (CORS)
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");
header("Content-Type: application/json; charset=UTF-8");

// Koneksi ke database
include 'index.php';

// Tangani preflight request (OPTIONS)
if ($_SERVER['REQUEST_METHOD'] == 'OPTIONS') {
    http_response_code(200);
    exit();
}

$response = [];

// Ambil ID dari URL (contoh: get_pegawai.php/5)
$path = $_SERVER['REQUEST_URI'];
$pathParts = explode('/', trim($path, '/'));
$id = intval(end($pathParts));

// Kalau method bukan GET
if ($_SERVER['REQUEST_METHOD'] != 'GET') {
    $response = [
        'isSuccess' => false,
        'message' => 'Metode request tidak valid! Gunakan GET.',
        'data' => null
    ];
    echo json_encode($response);
    exit();
}

// Jika ada ID di URL → ambil data 1 pegawai
if ($id > 0) {
    $stmt = $con->prepare("SELECT * FROM employees WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $pegawai = $result->fetch_assoc();
        $response = [
            'isSuccess' => true,
            'message' => 'Berhasil menampilkan data pegawai',
            'data' => $pegawai
        ];
    } else {
        $response = [
            'isSuccess' => false,
            'message' => 'Pegawai dengan ID tersebut tidak ditemukan',
            'data' => null
        ];
    }

    $stmt->close();
} else {
    // Kalau tidak ada ID → ambil semua pegawai
    $sql = "SELECT * FROM employees ORDER BY id DESC";
    $result = $con->query($sql);

    if ($result->num_rows > 0) {
        $data = [];
        while ($row = $result->fetch_assoc()) {
            $data[] = $row;
        }

        $response = [
            'isSuccess' => true,
            'message' => 'Berhasil menampilkan semua pegawai',
            'data' => $data
        ];
    } else {
        $response = [
            'isSuccess' => false,
            'message' => 'Belum ada data pegawai',
            'data' => []
        ];
    }
}

$con->close();
echo json_encode($response);
