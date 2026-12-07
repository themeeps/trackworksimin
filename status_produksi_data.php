<?php
require_once "config.php";
session_start();
header('Content-Type: application/json');

// Helper: bangun klausa "AND <field> IN (...)" dari input (array atau skalar)
function inClause($con, $field, $vals) {
    if (!is_array($vals)) $vals = ($vals === null || $vals === '') ? [] : [$vals];
    $parts = [];
    foreach ($vals as $v) {
        $v = trim((string)$v);
        if ($v === '') continue;
        $parts[] = "'" . mysqli_real_escape_string($con, $v) . "'";
    }
    if (!count($parts)) return '';
    return " AND $field IN (" . implode(',', $parts) . ")";
}

$draw   = isset($_POST['draw']) ? intval($_POST['draw']) : 1;
$start  = isset($_POST['start']) ? intval($_POST['start']) : 0;
$length = isset($_POST['length']) ? intval($_POST['length']) : 25;
$search = isset($_POST['search']['value']) ? mysqli_real_escape_string($con, $_POST['search']['value']) : '';

$bln    = isset($_POST['bulan_filter']) ? mysqli_real_escape_string($con, trim($_POST['bulan_filter'])) : '';
$thn    = isset($_POST['tahun_filter']) ? intval($_POST['tahun_filter']) : 0;
$stat   = isset($_POST['status_filter']) ? mysqli_real_escape_string($con, trim($_POST['status_filter'])) : '';
$ucreated = isset($_SESSION['userapp']) ? mysqli_real_escape_string($con, $_SESSION['userapp']) : '';
$role     = isset($_SESSION['role']) ? $_SESSION['role'] : '';
$isSA     = ($role === 'SA'); // SA: lihat semua user (read-only)

if ($bln === '' || $thn === 0) {
    echo json_encode(["draw"=>$draw,"iTotalRecords"=>0,"iTotalDisplayRecords"=>0,"aaData"=>[],"message"=>"Pilih Bulan dan Tahun dulu"]);
    exit;
}

$join = "JOIN tbl_po_detail d ON t.id_po_detail = d.id_po_detail
         LEFT JOIN tbl_cabang cb ON cb.kode_cabang = d.daerah
         LEFT JOIN tbl_region rg ON rg.kode_region = cb.kode_region";

$where  = "WHERE d.bln_po = '$bln' AND d.thn_po = '$thn'";
if (!$isSA) $where .= " AND t.user_created = '$ucreated'"; // SA tidak difilter per-user
$where .= inClause($con, 'cb.kode_region', isset($_POST['region_filter'])   ? $_POST['region_filter']   : null);
$where .= inClause($con, 'd.daerah',       isset($_POST['daerah_filter'])   ? $_POST['daerah_filter']   : null);
$where .= inClause($con, 'd.id_customer',  isset($_POST['customer_filter']) ? $_POST['customer_filter'] : null);
$where .= inClause($con, 't.plant',        isset($_POST['plant_filter'])    ? $_POST['plant_filter']    : null);
$where .= inClause($con, 't.motif',        isset($_POST['motif_filter'])    ? $_POST['motif_filter']    : null);
$where .= inClause($con, 't.warna',        isset($_POST['warna_filter'])    ? $_POST['warna_filter']    : null);
if ($stat   !== '') $where .= " AND t.status_barang = '$stat'";
if ($search !== '') $where .= " AND (t.motif LIKE '%$search%' OR t.warna LIKE '%$search%' OR t.plant LIKE '%$search%' OR d.nama_customer LIKE '%$search%' OR d.daerah LIKE '%$search%' OR rg.nama_region LIKE '%$search%')";

$groupUser = $isSA ? ", t.user_created" : "";
$base = "FROM tbl_po_transaksi t $join $where
         GROUP BY t.plant, t.motif, t.kwalitas, t.warna, d.daerah, d.id_customer$groupUser";

$totRes = mysqli_query($con, "SELECT COUNT(*) AS n FROM (SELECT 1 $base) z");
$total  = $totRes ? intval(mysqli_fetch_assoc($totRes)['n']) : 0;

$selUser = $isSA ? ", t.user_created AS user_created" : "";
$sql = "SELECT t.plant, t.motif, t.kwalitas, t.warna, d.daerah,
               COALESCE(MAX(rg.nama_region), '-') AS regional,
               d.id_customer, MAX(d.nama_customer) AS nama_customer,
               COUNT(*) AS jml,
               IF(COUNT(DISTINCT t.status_barang) = 1, MAX(t.status_barang), 'Campuran') AS status_sekarang$selUser
        $base
        ORDER BY regional ASC, t.plant ASC, d.daerah ASC, t.motif ASC
        LIMIT $start, $length";
$res = mysqli_query($con, $sql);

$data = [];
$no = $start + 1;
if ($res) { while ($r = mysqli_fetch_assoc($res)) { $r['no'] = $no++; $data[] = $r; } }
echo json_encode(["draw"=>$draw,"iTotalRecords"=>$total,"iTotalDisplayRecords"=>$total,"aaData"=>$data]);
