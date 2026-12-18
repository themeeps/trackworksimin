<?php
require_once "../config.php";

header('Content-Type: application/json');

// Ambil data daerah yang dikirim dari AJAX
$daerahArray = isset($_POST['daerah']) ? $_POST['daerah'] : array();

// Jika berupa string JSON, decode dulu
if (is_string($daerahArray)) {
    $daerahArray = json_decode($daerahArray, true);
}

// Pastikan tetap array (json_decode bisa kembalikan null bila input kosong/invalid)
if (!is_array($daerahArray)) {
    $daerahArray = array();
}

$daerahArray = array_filter($daerahArray, function ($v) {
    return $v !== '' && $v !== null && $v !== 'all';
});

$isAllDaerah = empty($daerahArray);

$baseQuery = "SELECT x.nama_customer, x.daerah FROM (
    SELECT DISTINCT nama_customer, kode_cabang AS daerah FROM tbl_customer
    UNION ALL
    SELECT DISTINCT nama_customer, daerah FROM tbl_po_detail WHERE nama_customer = 'GUDANG' AND daerah != ''
) AS x";

if ($isAllDaerah) {
    $query = $baseQuery . " ORDER BY x.daerah, x.nama_customer ASC";
    $result = mysqli_query($con, $query);
} else {
    $placeholders = implode(',', array_fill(0, count($daerahArray), '?'));
    $query = $baseQuery . " WHERE x.daerah IN ($placeholders) ORDER BY x.daerah, x.nama_customer ASC";

    $stmt = mysqli_prepare($con, $query);
    $types = str_repeat('s', count($daerahArray));
    $bindParams = array_merge([$stmt, $types], $daerahArray);
    call_user_func_array('mysqli_stmt_bind_param', refValues($bindParams));

    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
}

$customers = array();

// Tambahkan option SEMUA CUSTOMER terlebih dahulu
$customers["all"] = $isAllDaerah
    ? "SEMUA CUSTOMER"
    : "SEMUA CUSTOMER (DAERAH TERPILIH)";

while ($row = mysqli_fetch_assoc($result)) {
    $namaCustomer = $row['nama_customer'];
    $daerah = $row['daerah'];

    if (strtoupper($namaCustomer) === 'GUDANG') {
        $key = 'GUDANG-' . $daerah;
        $label = 'GUDANG - ' . strtoupper($daerah);
    } else {
        $key = $namaCustomer;
        $label = strtoupper($namaCustomer);
    }

    $customers[$key] = $label;
}

echo json_encode($customers);

function refValues($arr) {
    $refs = array();
    foreach ($arr as $key => $value) {
        $refs[$key] = &$arr[$key];
    }
    return $refs;
}
?>