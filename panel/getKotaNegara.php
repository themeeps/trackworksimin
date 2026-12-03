<?php
// Set header type konten
header("Content-Type: application/json; charset=UTF-8");

include 'config.php';

// Ambil search term dari permintaan (gunakan filter untuk keamanan)
$searchTerm = isset($_GET['term']) ? '%' . $_GET['term'] . '%' : '';

// Siapkan query dengan filter yang sesuai
$stmt = $db->prepare("
    (SELECT id, name COLLATE utf8_general_ci AS nama FROM regencies WHERE name LIKE ?)
    UNION ALL
    (SELECT id, country_name COLLATE utf8_general_ci AS nama FROM countries WHERE country_name LIKE ?)
    ORDER BY nama ASC
");

// Bind parameter (dua kali untuk dua query)
$stmt->bind_param('ss', $searchTerm, $searchTerm);

// Eksekusi query
$stmt->execute();
$result = $stmt->get_result();

// Siapkan array untuk menampung data
$data = [];

// Masukkan hasil query ke dalam array
while ($row = $result->fetch_assoc()) {
    $data[] = $row['nama'];
}

// Kembalikan hasil dalam bentuk JSON
echo json_encode($data);
?>
