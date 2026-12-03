<?php
require_once "config.php";
require_once "fungsi.php";

// Debug - log request
error_log("customer_area_detail_data.php called: " . date('Y-m-d H:i:s'));
error_log("POST data: " . print_r($_POST, true));
error_log("GET data: " . print_r($_GET, true));

// Pastikan parameter GET tersedia
if(!isset($_GET["edit"]) || !isset($_GET['userapp']) || !isset($_GET['area']) || !isset($_GET['tujuan'])) {
    $response = array(
        "draw" => isset($_POST['draw']) ? intval($_POST['draw']) : 0,
        "iTotalRecords" => 0,
        "iTotalDisplayRecords" => 0,
        "aaData" => array(),
        "total" => array(
            "forecast" => rupiah(0),
            "po" => rupiah(0),
            "realisasi" => rupiah(0),
            "outstanding" => rupiah(0)
        )
    );
    echo json_encode($response);
    exit;
}

$kode = mysqli_real_escape_string($con, $_GET["edit"]);
$userapp = mysqli_real_escape_string($con, $_GET['userapp']);
$area = mysqli_real_escape_string($con, $_GET['area']);
$tujuan = mysqli_real_escape_string($con, $_GET['tujuan']);

// Validasi parameter
if(empty($kode) || empty($userapp) || empty($area) || empty($tujuan)) {
    $response = array(
        "draw" => isset($_POST['draw']) ? intval($_POST['draw']) : 0,
        "iTotalRecords" => 0,
        "iTotalDisplayRecords" => 0,
        "aaData" => array(),
        "total" => array(
            "forecast" => rupiah(0),
            "po" => rupiah(0),
            "realisasi" => rupiah(0),
            "outstanding" => rupiah(0)
        )
    );
    echo json_encode($response);
    exit;
}

$query_forecast = mysqli_query($con,"SELECT * FROM tbl_forecast WHERE id_forecast = '$kode'");
if(!$query_forecast || mysqli_num_rows($query_forecast) == 0) {
    $response = array(
        "draw" => isset($_POST['draw']) ? intval($_POST['draw']) : 0,
        "iTotalRecords" => 0,
        "iTotalDisplayRecords" => 0,
        "aaData" => array(),
        "total" => array(
            "forecast" => rupiah(0),
            "po" => rupiah(0),
            "realisasi" => rupiah(0),
            "outstanding" => rupiah(0)
        )
    );
    echo json_encode($response);
    exit;
}

$data_forecast  = mysqli_fetch_array($query_forecast);
$bln            = $data_forecast['bln_forecast'];
$thn            = $data_forecast['thn_forecast'];

## Read value
$draw               = $_POST['draw'];
$row                = $_POST['start'];
$rowperpage         = $_POST['length'];
$columnIndex        = isset($_POST['order'][0]['column']) ? $_POST['order'][0]['column'] : 0;
$columnName         = isset($_POST['columns'][$columnIndex]['data']) ? $_POST['columns'][$columnIndex]['data'] : 'nama_customer';
$columnSortOrder    = isset($_POST['order'][0]['dir']) ? $_POST['order'][0]['dir'] : 'asc';
$searchValue        = mysqli_real_escape_string($con, $_POST['search']['value']);

## Filter Motif dan Status
$motif = isset($_POST['motif']) ? mysqli_real_escape_string($con, $_POST['motif']) : '';
$status = isset($_POST['status']) ? mysqli_real_escape_string($con, $_POST['status']) : '';

## Search 
$searchQuery = " ";
if($searchValue != ''){
    $searchQuery = " and (a.nama_customer like '%".$searchValue."%' or 
        a.user_created like '%".$searchValue."%' OR b.nama_cabang LIKE '%".$searchValue."%') ";
}

## Filter Motif - PERBAIKAN: Filter motif harus mempengaruhi perhitungan total
$motifFilter = "";
$motifSubqueryFilter = "";
if($motif != ''){
    $motifFilter = " AND EXISTS (
        SELECT 1 FROM tbl_po_transaksi pt 
        WHERE pt.id_po_detail = a.id_po_detail 
        AND pt.motif = '$motif'
    ) ";
    
    // TAMBAHAN: Filter untuk subquery perhitungan total
    $motifSubqueryFilter = " AND pt.motif = '$motif' ";
}

## Filter Status
$statusFilter = "";
if($status != ''){
    if($status == 'outstanding') {
        $statusFilter = " AND (IFNULL(c.jmlPo,0) - (IFNULL(c.tot,0) + IFNULL(c.tots,0))) > 0 ";
    } elseif($status == 'completed') {
        $statusFilter = " AND (IFNULL(c.jmlPo,0) - (IFNULL(c.tot,0) + IFNULL(c.tots,0))) <= 0 ";
    } elseif($status == 'partial') {
        $statusFilter = " AND (IFNULL(c.tot,0) + IFNULL(c.tots,0)) > 0 
                          AND (IFNULL(c.jmlPo,0) - (IFNULL(c.tot,0) + IFNULL(c.tots,0))) > 0 ";
    }
}

## Total number of records without filtering
$sel = mysqli_query($con,"SELECT count(*) AS full_count
FROM tbl_po_detail a 
INNER JOIN tbl_cabang b ON a.daerah = b.kode_cabang 
WHERE a.id_forecast = '$kode' 
AND b.nama_cabang = '$area' 
AND a.tujuan = '$tujuan'");

if($sel) {
    $records = mysqli_fetch_array($sel);
    $totalRecords = $records['full_count'];
} else {
    $totalRecords = 0;
}

## Total number of records with filtering
$countQuery = "SELECT count(*) AS full_count
FROM tbl_po_detail a 
INNER JOIN tbl_cabang b ON a.daerah = b.kode_cabang 
LEFT JOIN (
    SELECT 
        pt.id_po_detail,
        SUM(pt.jml_forecast) AS jmlForecast,
        SUM(IFNULL(ptd.jml_po,0)) AS jmlPo,
        SUM(CASE WHEN pt.kwalitas = 'Eco' THEN IFNULL(pr.eco,0) ELSE 0 END) AS tot,
        SUM(CASE WHEN pt.kwalitas = 'Exp' THEN IFNULL(pr.exp,0) ELSE 0 END) AS tots
    FROM tbl_po_transaksi pt
    LEFT JOIN tbl_po_transaksi_detail ptd ON pt.id_po_transaksi = ptd.id_po_transaksi
    LEFT JOIN tbl_po_realisasi pr ON pt.motif = pr.motif AND pt.warna = pr.warna AND pt.plant = pr.plant AND pt.id_po_detail = pr.id_po_detail
    WHERE 1=1 ".$motifSubqueryFilter."
    GROUP BY pt.id_po_detail
) c ON a.id_po_detail = c.id_po_detail
WHERE a.id_forecast = '$kode' 
AND b.nama_cabang = '$area' 
AND a.tujuan = '$tujuan' 
".$searchQuery.$motifFilter.$statusFilter;

$sel = mysqli_query($con, $countQuery);
if($sel) {
    $records = mysqli_fetch_array($sel);
    $totalRecordwithFilter = $records['full_count'];
} else {
    $totalRecordwithFilter = 0;
}

## Fetch records - PERBAIKAN: Tambahkan filter motif dalam subquery
$empQuery = "SELECT 
    a.id_po_detail,
    a.id_po,
    a.id_forecast,
    a.id_customer,
    a.bln_po,
    a.thn_po,
    a.nama_customer,
    a.tujuan,
    a.user_created, 
    b.nama_cabang,
    IFNULL(c.jmlForecast,0) AS jmlForecast,
    IFNULL(c.jmlPo,0) AS jmlPo,
    IFNULL(COALESCE(c.tot,0) + COALESCE(c.tots,0),0) AS jml_real,
    IFNULL(c.jmlPo - (COALESCE(c.tot,0) + COALESCE(c.tots,0)),0) AS jml_out 
FROM tbl_po_detail a 
INNER JOIN tbl_cabang b ON a.daerah = b.kode_cabang 
LEFT JOIN (
    SELECT 
        pt.id_po_detail,
        SUM(pt.jml_forecast) AS jmlForecast,
        SUM(IFNULL(ptd.jml_po,0)) AS jmlPo,
        SUM(CASE WHEN pt.kwalitas = 'Eco' THEN IFNULL(pr.eco,0) ELSE 0 END) AS tot,
        SUM(CASE WHEN pt.kwalitas = 'Exp' THEN IFNULL(pr.exp,0) ELSE 0 END) AS tots
    FROM tbl_po_transaksi pt
    LEFT JOIN tbl_po_transaksi_detail ptd ON pt.id_po_transaksi = ptd.id_po_transaksi
    LEFT JOIN tbl_po_realisasi pr ON pt.motif = pr.motif AND pt.warna = pr.warna AND pt.plant = pr.plant AND pt.id_po_detail = pr.id_po_detail
    WHERE 1=1 ".$motifSubqueryFilter."
    GROUP BY pt.id_po_detail
) c ON a.id_po_detail = c.id_po_detail
WHERE a.id_forecast = '$kode' 
AND b.nama_cabang = '$area' 
AND a.tujuan = '$tujuan' 
".$searchQuery.$motifFilter.$statusFilter."
ORDER BY ".$columnName." ".$columnSortOrder." 
LIMIT ".$rowperpage." OFFSET ".$row;

$empRecords = mysqli_query($con, $empQuery);
$data = array();
$no = $row+1;

// Variabel untuk total
$total_forecast = 0;
$total_po = 0;
$total_realisasi = 0;
$total_outstanding = 0;

while ($row = mysqli_fetch_array($empRecords)) {
    // Konversi ke angka untuk perhitungan
    $forecast = convertToNumber($row['jmlForecast']);
    $po = convertToNumber($row['jmlPo']);
    $realisasi = convertToNumber($row['jml_real']);
    $outstanding = convertToNumber($row['jml_out']);
    
    // Akumulasi total - HANYA data yang sesuai filter
    $total_forecast += $forecast;
    $total_po += $po;
    $total_realisasi += $realisasi;
    $total_outstanding += $outstanding;
    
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
        "role" => $_SESSION['role'],
        // Tambahkan nilai numerik untuk perhitungan
        "forecast_num" => $forecast,
        "po_num" => $po,
        "realisasi_num" => $realisasi,
        "outstanding_num" => $outstanding
    );
}

## Response
$response = array(
    "draw" => intval($draw),
    "iTotalRecords" => $totalRecords,
    "iTotalDisplayRecords" => $totalRecordwithFilter,
    "aaData" => $data,
    "total" => array(
        "forecast" => rupiah($total_forecast),
        "po" => rupiah($total_po),
        "realisasi" => rupiah($total_realisasi),
        "outstanding" => rupiah($total_outstanding)
    )
);

// Debug - log response
error_log("Response: " . print_r($response, true));
error_log("Motif Filter: " . $motif);
error_log("Motif Subquery Filter: " . $motifSubqueryFilter);
error_log("Total PO: " . $total_po);
error_log("Total Realisasi: " . $total_realisasi);
error_log("Total Outstanding: " . $total_outstanding);

echo json_encode($response);

// Fungsi untuk konversi string ke number
function convertToNumber($value) {
    if (is_numeric($value)) {
        return floatval($value);
    }
    
    // Hapus karakter non-numeric kecuali titik dan koma
    $clean = preg_replace("/[^0-9,.-]/", "", $value);
    // Ganti koma dengan titik
    $clean = str_replace(",", ".", $clean);
    // Hapus titik sebagai pemisah ribuan
    $clean = preg_replace("/\.(?=.*\.)/", "", $clean);
    
    return floatval($clean);
}
?>