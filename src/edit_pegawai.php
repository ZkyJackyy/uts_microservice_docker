<?php
// Izinkan akses dari mana saja
header("Access-Control-Allow-Origin: *");
// Tentukan tipe konten sebagai JSON
header("Content-Type: application/json; charset=UTF-8");
// Izinkan metode PUT
header("Access-Control-Allow-Methods: PUT");
// Izinkan header tertentu yang mungkin dikirim oleh client
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

include 'index.php'; // koneksi ke database

$response = array();

// 1. Ubah pengecekan menjadi 'PUT'
if ($_SERVER['REQUEST_METHOD'] === 'PUT') {

    // 2. Ambil data dari body request PUT
    // Data ini dikirim dari tab 'Form' di Insomnia
    $data = array();
    parse_str(file_get_contents("php://input"), $data);

    // 3. Ambil ID dari URL (Contoh: ...?id=7)
    $id = $_GET['id'] ?? '';

    // 4. Ambil data dari variabel $data (BUKAN $_POST)
    $name = $data['name'] ?? '';
    $role = $data['role'] ?? '';
    $phone = $data['phone'] ?? '';
    $email = $data['email'] ?? '';
    $department = $data['department'] ?? '';

    // Validasi: Pastikan ID, nama, nip, dan alamat tidak kosong
    if ($id && $name && $role && $email) {

        // --- BLOK AMAN (Prepared Statements) ---
        // 5. Siapkan query dengan placeholder (?) untuk keamanan
        $query = "UPDATE employees SET 
                    name=?, 
                    role=?, 
                    phone=?, 
                    email=?, 
                    department=? 
                  WHERE id=?";

        // 6. Siapkan statement
        if ($stmt = mysqli_prepare($con, $query)) {

            // 7. Bind parameter ke placeholder
            // "sssssi" artinya: string, string, string, string, string, integer
            // Sesuaikan jika tipe data di database Anda berbeda
            mysqli_stmt_bind_param(
                $stmt,
                "sssssi",
                $name,
                $role,
                $phone,
                $email,
                $department,
                $id
            );

            // 8. Eksekusi statement
            if (mysqli_stmt_execute($stmt)) {
                $response['isSuccess'] = true;
                $response['message'] = "Data pegawai berhasil diperbarui";
            } else {
                $response['isSuccess'] = false;
                $response['message'] = "Gagal memperbarui data: " + mysqli_stmt_error($stmt);
            }
            // 9. Tutup statement
            mysqli_stmt_close($stmt);
        } else {
            $response['isSuccess'] = false;
            $response['message'] = "Gagal menyiapkan query: " . mysqli_error($con);
        }
        // --- AKHIR BLOK AMAN ---

    } else {
        $response['isSuccess'] = false;
        // Beri pesan error yang lebih jelas
        $response['message'] = "Data tidak lengkap. Pastikan ID ada di URL dan semua field (nama, nip, alamat) terisi.";
    }
} else {
    $response['isSuccess'] = false;
    // Pesan ini akan muncul jika metodenya bukan PUT (misal: GET atau POST)
    $response['message'] = "Metode tidak valid, gunakan metode PUT.";
}

// Kembalikan response sebagai JSON
echo json_encode($response);
?>