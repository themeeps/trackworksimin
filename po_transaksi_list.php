<?php
require_once "config.php";
require_once "fungsi.php";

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
    $searchQuery .= " and a.nmr_sj like '%".$searchValue."%' or a.motif like '%".$searchValue."%'";
}

// $query_cabang = mysqli_query($con,"SELECT * FROM tbl_cabang WHERE kode_cabang = '".$_GET['drh']."'");
// $data_cabang = mysqli_fetch_array($query_cabang);
## Total number of records without filtering
$sel = mysqli_query($con,"SELECT COUNT(a.id_po_realisasi) AS jmlData FROM tbl_po_realisasi a, tbl_po_detail b, tbl_cabang c WHERE a.id_po_detail = b.id_po_detail AND b.daerah = c.kode_cabang AND a.id_po = '".$_GET['id']."' AND a.id_po_detail = '".$_GET['usr']."' ORDER BY a.nmr_sj ASC");
$records = mysqli_fetch_array($sel);
$totalRecords = $records['jmlData'];

## Total number of records with filtering
$sel = mysqli_query($con,"SELECT COUNT(a.id_po_realisasi) AS jmlData FROM tbl_po_realisasi a, tbl_po_detail b, tbl_cabang c WHERE a.id_po_detail = b.id_po_detail AND b.daerah = c.kode_cabang AND a.id_po = '".$_GET['id']."' AND a.id_po_detail = '".$_GET['usr']."' ".$searchQuery." ORDER BY a.nmr_sj ASC");
$records = mysqli_fetch_array($sel);
$totalRecordwithFilter = $records['jmlData'];

## Fetch records
$empQuery = "SELECT a.tgl_realisasi,nmr_sj,plant,motif,warna,ukuran,tipe,exp,eco,total,ekspedisi,ket_1,ket_2,shading,subplant, b.nama_customer, c.nama_cabang, a.id_po_realisasi, a.id_po, a.id_po_detail FROM tbl_po_realisasi a, tbl_po_detail b, tbl_cabang c WHERE a.id_po_detail = b.id_po_detail AND b.daerah = c.kode_cabang AND a.id_po = '".$_GET['id']."' AND a.id_po_detail = '".$_GET['usr']."' ".$searchQuery." ORDER BY a.nmr_sj ASC limit ".$rowperpage." OFFSET ".$row."";
$empRecords = mysqli_query($con, $empQuery);

##Hitung Total

$data = array();
$no = $row+1;
while ($row = mysqli_fetch_array($empRecords)) {

    $data[] = array(
        "no"=>$no++,
        "tgl_realisasi"=>$row['tgl_realisasi'],
        "nmr_sj"=>$row['nmr_sj'],
        "customer"=>$row['nama_customer'],
        "daerah"=>strtoupper($row['nama_cabang']),
        "plant"=>$row['plant'],
        "motif"=>$row['motif'],
        "warna"=>$row['warna'],
        "ukuran"=>$row['ukuran'],
        "tipe"=>$row['tipe'],
        "exp"=>rupiah($row['exp']),
        "eco"=>rupiah($row['eco']),
        "total"=>rupiah($row['total']),
        "ekspedisi"=>$row['ekspedisi'],
        "ket_1"=>$row['ket_1'],
        "ket_2"=>$row['ket_2'],
        "shading"=>$row['shading'],
        "subplant"=>$row['subplant'],
        "id_po_realisasi"=>$row['id_po_realisasi'],
        "id_po"=>$row['id_po'],
        "id_po_detail"=>$row['id_po_detail']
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