<?php
require_once "config.php";
require_once "fungsi.php";

$kode = $_GET["edit"];
$query_forecast = mysqli_query($con,"SELECT * FROM tbl_forecast WHERE id_forecast = '$kode'");
$data_forecast  = mysqli_fetch_array($query_forecast);
$user           = $_GET['userapp'];
$bln            = $data_forecast['bln_forecast'];
$thn            = $data_forecast['thn_forecast'];

## Read value
$draw               = $_POST['draw'];
$row                = $_POST['start'];
$rowperpage         = $_POST['length']; // Rows display per page
$columnIndex        = $_POST['order'][0]['column']; // Column index
$columnName         = $_POST['columns'][$columnIndex]['data']; // Column name
$columnSortOrder    = $_POST['order'][0]['dir']; // asc or desc
$searchValue        = $_POST['search']['value']; // Search value

## Search 
$searchQuery = " ";
if($searchValue != ''){
    $searchQuery = " and a.nama_customer like '%".$searchValue."%' or 
        a.user_created like '%".$searchValue."%' ";
}

$area = $_GET['area'];
$tujuan = $_GET['tujuan'];

## Total number of records without filtering
$sel = mysqli_query($con,"SELECT count(a.id_po_detail) AS full_count
FROM tbl_po_detail a, tbl_cabang b WHERE a.daerah = b.kode_cabang AND a.id_forecast = '$kode' AND b.nama_cabang = '$area' AND a.tujuan = '$tujuan'");
$records = mysqli_fetch_array($sel);
$totalRecords = $records['full_count'];

## Total number of records with filtering
$sel = mysqli_query($con,"SELECT count(a.id_po_detail) AS full_count
FROM tbl_po_detail a, tbl_cabang b WHERE a.daerah = b.kode_cabang AND a.id_forecast = '$kode' AND b.nama_cabang = '$area' AND a.tujuan = '$tujuan' ".$searchQuery);
$records = mysqli_fetch_array($sel);
$totalRecordwithFilter = $records['full_count'];

## Fetch records
$empQuery = "SELECT a.id_po_detail,a.id_po,a.id_forecast,a.id_customer,a.bln_po,a.thn_po,a.nama_customer,a.tujuan,a.user_created, a.nama_cabang,IFNULL(b.jmlForecast,'0') AS jmlForecast,IFNULL(b.jmlPo,'0') AS jmlPo,
IFNULL(b.tot+b.tots,'0') AS jml_real,
IFNULL(b.jmlPo-(b.tot+b.tots),'0') AS jml_out FROM (
SELECT a.id_po_detail,a.id_po,a.id_forecast,a.id_customer,a.bln_po,a.thn_po,a.nama_customer,a.tujuan,a.user_created, b.nama_cabang
FROM tbl_po_detail a, tbl_cabang b WHERE a.daerah = b.kode_cabang AND a.user_created='$user' AND a.bln_po = '$bln' AND a.thn_po = '$thn' 
AND a.id_forecast = '$kode' AND b.nama_cabang = '$area' AND a.tujuan = '$tujuan'
) AS a LEFT JOIN (
SELECT a.id_po_detail,a.jmlForecast, b.jmlPo, c.tot, p.tots FROM (
SELECT SUM(jml_forecast) AS jmlForecast, id_po_detail FROM tbl_po_transaksi GROUP BY id_po_detail
) AS a LEFT JOIN (
SELECT SUM(jml_po) AS jmlPo, id_po_detail FROM tbl_po_transaksi_detail GROUP BY id_po_detail
) AS b ON a.id_po_detail = b.id_po_detail LEFT JOIN (
SELECT IFNULL(SUM(b.exp),'0') AS tots,a.id_po_detail, b.motif FROM tbl_po_transaksi a LEFT JOIN tbl_po_realisasi b ON a.motif = b.motif AND a.warna = b.warna 
AND a.kwalitas = 'Exp' AND a.plant = b.plant AND a.id_po_detail = b.id_po_detail GROUP BY a.id_po_detail
) AS p ON a.id_po_detail = p.id_po_detail LEFT JOIN (
SELECT IFNULL(SUM(b.eco),'0') AS tot,a.id_po_detail, b.motif FROM tbl_po_transaksi a LEFT JOIN tbl_po_realisasi b ON a.motif = b.motif AND a.warna = b.warna 
AND a.kwalitas = 'Eco' AND a.plant = b.plant AND a.id_po_detail = b.id_po_detail GROUP BY a.id_po_detail
) AS c ON a.id_po_detail = c.id_po_detail) AS b ON a.id_po_detail = b.id_po_detail WHERE 1=1 ".$searchQuery." GROUP BY a.id_po_detail limit ".$rowperpage." OFFSET ".$row."";
$empRecords = mysqli_query($con, $empQuery);
$data = array();
$no = $row+1;
while ($row = mysqli_fetch_array($empRecords)) {
    $data[] = array(
            "no"=>$no++,
            "nama_customer"=>$row['nama_customer'],
            "daerah"=>strtoupper($row['nama_cabang']),
            "tujuan"=>$row['tujuan'],
            "forecast"=>rupiah($row['jmlForecast']),
            "po"=>rupiah($row['jmlPo']),
            "realisasi"=>rupiah($row['jml_real']),
            "outstanding"=>rupiah($row['jml_out']),
            "id_po"=>$row['id_po'],
            "id_po_detail"=>$row['id_po_detail'],
            "role" => $_SESSION['role']
        );
}

## Response
$response = array(
    "draw" => intval($draw),
    "iTotalRecords" => $totalRecords,
    "iTotalDisplayRecords" => $totalRecordwithFilter,
    "aaData" => $data
);

echo json_encode($response);

?>