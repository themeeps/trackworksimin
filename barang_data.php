<?php
require_once "config.php";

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
    $searchQuery = " and a.nmr_seri like '%".$searchValue."%' or 
        d.nama_tipe like '%".$searchValue."%' ";
}

## Total number of records without filtering
$sel = mysqli_query($con,"SELECT count(a.id_barang) AS full_count
             FROM tbl_barang a, tbl_warna b, tbl_ukuran c, tbl_tipe d WHERE a.id_warna = b.id_warna AND a.id_ukuran = c.id_ukuran AND a.id_tipe = d.id_tipe");
$records = mysqli_fetch_array($sel);
$totalRecords = $records['full_count'];

## Total number of records with filtering
$sel = mysqli_query($con,"SELECT count(a.id_barang) AS full_count
FROM tbl_barang a, tbl_warna b, tbl_ukuran c, tbl_tipe d WHERE a.id_warna = b.id_warna AND a.id_ukuran = c.id_ukuran AND a.id_tipe = d.id_tipe ".$searchQuery);
$records = mysqli_fetch_array($sel);
$totalRecordwithFilter = $records['full_count'];

## Fetch records
$empQuery = "SELECT a.*,b.*,c.*,d.*
             FROM tbl_barang a, tbl_warna b, tbl_ukuran c, tbl_tipe d WHERE a.id_warna = b.id_warna AND a.id_ukuran = c.id_ukuran AND a.id_tipe = d.id_tipe ".$searchQuery." ORDER BY a.id_barang DESC limit ".$rowperpage." OFFSET ".$row."";
$empRecords = mysqli_query($con, $empQuery);
$data = array();
$no = 1;
while ($row = mysqli_fetch_array($empRecords)) {
    $data[] = array(
            "no"=>$no++,
            "nmr_seri"=>$row['nmr_seri'],
            "nama_ukuran"=>$row['nama_ukuran'],
            "nama_tipe"=>$row['nama_tipe'],
            "nama_warna"=>$row['nama_warna'],
            "kategori"=>$row['kategori'],
            "is_valid"=>$row['is_valid'],
            "id_barang_detail"=>$row['id_barang'],
            "id_barang_edit"=>$row['id_barang'],
            "id_barang_hapus"=>$row['id_barang']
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