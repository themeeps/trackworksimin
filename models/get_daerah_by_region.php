<?php
require_once "../config.php";

header('Content-Type: application/json');

$regionArray = isset($_POST['region']) ? json_decode($_POST['region'], true) : array();
// Pastikan tetap array (json_decode bisa kembalikan null bila input kosong/invalid)
if (!is_array($regionArray)) {
    $regionArray = array();
}
$regionArray = array_filter($regionArray, function ($v) {
    return $v !== '' && $v !== null && $v !== 'all';
});

$query = "SELECT DISTINCT c.kode_cabang, c.nama_cabang 
          FROM tbl_cabang c
          JOIN tbl_region r ON c.kode_region = r.kode_region";

if (!empty($regionArray)) {
    $placeholders = implode(',', array_fill(0, count($regionArray), '?'));
    $query .= " WHERE r.kode_region IN ($placeholders)";
}

$query .= " ORDER BY c.nama_cabang ASC";

if (!empty($regionArray)) {
    $stmt = mysqli_prepare($con, $query);
    $types = str_repeat('s', count($regionArray));
    $bindParams = array_merge([$stmt, $types], $regionArray);
    call_user_func_array('mysqli_stmt_bind_param', refValues($bindParams));
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
} else {
    $result = mysqli_query($con, $query);
}

$daerah = array();
while($row = mysqli_fetch_assoc($result)) {
    $daerah[$row['kode_cabang']] = strtoupper($row['nama_cabang']);
}

echo json_encode($daerah);

function refValues($arr) {
    $refs = array();
    foreach ($arr as $key => $value) {
        $refs[$key] = &$arr[$key];
    }
    return $refs;
}
?>