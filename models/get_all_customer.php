<?php
require_once "../config.php";
require_once "../fungsi.php";

header('Content-Type: application/json');

$query = "SELECT DISTINCT nama_customer FROM tbl_po_detail WHERE nama_customer != '' ORDER BY nama_customer ASC";
$result = mysqli_query($con, $query);

$customers = array();
while ($row = mysqli_fetch_assoc($result)) {
    $customers[] = $row['nama_customer'];
}

echo json_encode($customers);
?>