<?php
// Izinkan akses dari mana saja (CORS)
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");

// Memasukkan koneksi database
include 'index.php';

// Siapkan array respons
$response = [];

// Pastikan metode request adalah POST
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Ambil data dari body request
    $name   = isset($_POST['name']) ? trim($_POST['name']) : '';
    $role            = isset($_POST['role']) ? trim($_POST['role']) : '';
    $phone         = isset($_POST['phone']) ? trim($_POST['phone']) : '';
    $email  = isset($_POST['email']) ? trim($_POST['email']) : '';
    $department  = isset($_POST['department']) ? trim($_POST['department']) : '';

    // Validasi input dasar
    if (empty($name) || empty($role) || empty($phone) || empty($email) || empty($department)) {
        $response = [
            'isSuccess' => false,
            'message' => 'Semua field wajib diisi!',
            'data' => null
        ];
    } else {
        // Cek apakah NIP sudah ada (unik)
        $check = $con->prepare("SELECT id FROM employees WHERE role = ?");
        $check->bind_param("s", $role);
        $check->execute();
        $result = $check->get_result();

        if ($result->num_rows > 0) {
            $response = [
                'isSuccess' => false,
                'message' => 'NIP sudah terdaftar!',
                'data' => null
            ];
        } else {
            // Query untuk menambah data pegawai
            $sql = "INSERT INTO employees (name, role, phone, email, department) VALUES (?, ?, ?, ?, ?)";
            $stmt = $con->prepare($sql);
            $stmt->bind_param("sssss", $name, $role, $phone, $email, $department);

            if ($stmt->execute()) {
                $response = [
                    'isSuccess' => true,
                    'message' => 'Pegawai berhasil ditambahkan!',
                    'data' => [
                        'id' => $con->insert_id,
                        'name' => $name,
                        'role' => $role,
                        'phone' => $phone,
                        'email' => $email,
                        'department' => $department
                    ]
                ];
            } else {
                $response = [
                    'isSuccess' => false,
                    'message' => 'Gagal menambahkan pegawai: ' . $stmt->error,
                    'data' => null
                ];
            }
            $stmt->close();
        }
        $check->close();
    }
} else {
    $response = [
        'isSuccess' => false,
        'message' => 'Metode request tidak valid! Gunakan POST.',
        'data' => null
    ];
}

$con->close();
echo json_encode($response);
?>