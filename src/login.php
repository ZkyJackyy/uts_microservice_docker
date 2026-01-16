<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
include 'index.php'; // koneksi $con

$response = array();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';

    // Gunakan Prepared Statement untuk keamanan
    $stmt = $con->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->bind_param("s", $username); // 's' berarti tipenya string
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();
        
        // Cek password yang sudah di-hash (lihat poin 2)
        if (password_verify($password, $user['password'])) {
            // Password cocok
            unset($user['password']); // Jangan kirim hash password ke client
            $response = [
                "isSuccess" => true,
                "message" => "Login berhasil",
                "data" => $user
            ];
        } else {
            // Password salah
            $response = [
                "isSuccess" => false,
                "message" => "Username atau password salah",
                "data" => null
            ];
        }
    } else {
        // Username tidak ditemukan
        $response = [
            "isSuccess" => false,
            "message" => "Username atau password salah",    
            "data" => null
        ];
    }
    $stmt->close();
} else {
    $response = [
        "isSuccess" => false,
        "message" => "Metode tidak diizinkan",
        "data" => null
    ];
}

echo json_encode($response);
?>