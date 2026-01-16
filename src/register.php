<?php
// register.php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");
header("Content-Type: application/json; charset=UTF-8");

include 'index.php'; // pastikan $con koneksi MySQL aktif
$response = array();

// Jika method POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'] ?? '';
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';
    $fullname = $_POST['fullname'] ?? '';

    // Validasi input
    if (empty($username) || empty($email) || empty($password) || empty($fullname)) {
        $response = [
            'isSuccess' => false,
            'message' => 'Semua field wajib diisi!',
            'data' => null
        ];
    } else {
        // Hash password agar aman
        $hashed_password = password_hash($password, PASSWORD_BCRYPT);

        // Cek apakah username/email sudah ada
        $checkQuery = "SELECT * FROM users WHERE username = ? OR email = ?";
        $checkStmt = $con->prepare($checkQuery);
        $checkStmt->bind_param("ss", $username, $email);
        $checkStmt->execute();
        $result = $checkStmt->get_result();

        if ($result->num_rows > 0) {
            $response = [
                'isSuccess' => false,
                'message' => 'Username atau Email sudah terdaftar!',
                'data' => null
            ];
        } else {
            // Simpan data ke tabel users
            $insertQuery = "INSERT INTO users (username, email, password, fullname) VALUES (?, ?, ?, ?)";
            $stmt = $con->prepare($insertQuery);
            $stmt->bind_param("ssss", $username, $email, $hashed_password, $fullname);

            if ($stmt->execute()) {
                $response = [
                    'isSuccess' => true,
                    'message' => 'Registrasi berhasil!',
                    'data' => [
                        'username' => $username,
                        'email' => $email,
                        'fullname' => $fullname
                    ]
                ];
            } else {
                $response = [
                    'isSuccess' => false,
                    'message' => 'Gagal registrasi: ' . $stmt->error,
                    'data' => null
                ];
            }

            $stmt->close();
        }

        $checkStmt->close();
    }
} else {
    $response = [
        'isSuccess' => false,
        'message' => 'Metode request tidak valid!',
        'data' => null
    ];
}

echo json_encode($response);
$con->close();
