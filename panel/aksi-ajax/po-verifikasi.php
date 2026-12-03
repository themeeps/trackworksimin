<?php
include '../config.php'; // File koneksi database

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Ambil ID dari permintaan
    $id = $_POST['id'];

    // Validasi input
    if (empty($id)) {
        echo json_encode(['status' => 'error', 'message' => 'ID tidak valid.']);
        exit;
    }

    // Query untuk update status
    $query = "UPDATE tbl_po SET status = 'Diperiksa', tgl_verified = NOW(), user_verified = ? WHERE id_po = ?";

    // Persiapkan statement MySQLi
    $stmt = $db->prepare($query); // Menggunakan objek $db dari konfigurasi
    if ($stmt) {
        // Bind parameter
        $user_verifikasi = $_SESSION['userapp']; // Asumsi session sudah diatur
        $stmt->bind_param('si', $user_verifikasi, $id);

        // Eksekusi statement
        if ($stmt->execute()) {
            echo json_encode(['status' => 'success', 'message' => 'Status berhasil diupdate.']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Gagal mengupdate status.']);
        }

        // Tutup statement
        $stmt->close();
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Gagal mempersiapkan query.']);
    }

    // Tutup koneksi database
    $db->close();
}
?>
