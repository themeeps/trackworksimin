<?php
require_once "../config.php";

error_reporting(E_ALL);
ini_set('display_errors', 0);

header('Content-Type: application/json; charset=utf-8');

// ---------- 1. Ambil & bersihkan input ----------
$bulan     = isset($_POST['bulan'])     ? trim($_POST['bulan'])     : '';
$tahun     = isset($_POST['tahun'])     ? trim($_POST['tahun'])     : '';
$tujuan    = isset($_POST['tujuan'])    ? trim($_POST['tujuan'])    : '';
$user_from = isset($_POST['user_from']) ? trim($_POST['user_from']) : '';

// Kalau ada yang kosong, balikan array kosong (JS akan menampilkan select kosong)
if ($bulan === '' || $tahun === '' || $tujuan === '' || $user_from === '') {
    echo json_encode([]);
    exit;
}

// ---------- 2. Susun WHERE dinamis ----------
$where  = [];
$params = [];
$types  = '';

// Admin pemilik PO saat ini
$where[]  = "a.user_created = ?";
$types   .= 's';
$params[] = $user_from;

$where[]  = "a.bln_po = ?";
$types   .= 's';
$params[] = $bulan;

$where[]  = "a.thn_po = ?";
$types   .= 's';
$params[] = $tahun;

// Tujuan: 'all' berarti tidak difilter.
// Ganti "a.tujuan" bila nama kolomnya berbeda di tbl_po_detail.
if ($tujuan !== 'all') {
    $where[]  = "a.tujuan = ?";
    $types   .= 's';
    $params[] = $tujuan;
}

// Hanya daerah yang benar-benar terisi
$where[] = "a.daerah IS NOT NULL";
$where[] = "a.daerah <> ''";

// ---------- 3. Query ----------
$sql = "SELECT a.daerah AS kode_cabang, b.nama_cabang
        FROM tbl_po_detail a
        LEFT JOIN tbl_cabang b ON a.daerah = b.kode_cabang
        WHERE " . implode(' AND ', $where) . "
        GROUP BY a.daerah, b.nama_cabang
        ORDER BY a.daerah ASC";

$data = [];

$stmt = mysqli_prepare($con, $sql);
if ($stmt === false) {
    http_response_code(500);
    echo json_encode(['error' => 'Query gagal disiapkan']);
    exit;
}

mysqli_stmt_bind_param($stmt, $types, ...$params);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

while ($row = mysqli_fetch_assoc($result)) {
    $kode = $row['kode_cabang'];

    $nama = ($row['nama_cabang'] !== null && $row['nama_cabang'] !== '')
          ? $row['nama_cabang']
          : $kode;

    $data[$kode] = strtoupper($nama);
}

mysqli_stmt_close($stmt);

echo json_encode($data, JSON_UNESCAPED_UNICODE);
?>