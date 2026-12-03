<?php

require_once("dbcontroller.php");
require_once("pagination.class.php");
require_once("../config.php");
session_start();

$db_handle = new DBController();
$perPage   = new PerPage();

$fltr = '';

// Ambil parameter nama untuk pencarian
if (!empty($_GET["pagination_setting_nama"])) {
    $fltr .= 'AND (a.motif LIKE "%' . $_GET["pagination_setting_nama"] . '%" OR a.nmr_sj LIKE "%' . $_GET["pagination_setting_nama"] . '%")';
}

$bln_awal = $_GET["bln_awal"];
$bln_akhir = $_GET["bln_akhir"];
$thn = $_GET["thn"];
// Ambil parameter 'status' dari URL
$status = isset($_GET['status']) ? $_GET['status'] : 'all';

// Menentukan kondisi WHERE berdasarkan status
$whereStatus = "";
if ($status == 'checked') {
    $whereStatus = "AND a.status_point = 'checked'"; // Misalnya status_point yang sudah diproses
} elseif ($status == 'unchecked') {
    $whereStatus = "AND a.status_point = 'unchecked'"; // Misalnya status_point yang belum diproses
}

// Query untuk mengambil data suplier dengan filter
$sql  = "SELECT a.id_barang, a.motif, a.warna, a.ukuran, a.tipe, a.status_point, a.nmr_sj, a.tgl_realisasi, a.exp, a.eco, a.total_point 
FROM tbl_po_realisasi a, tbl_po_detail b WHERE a.id_po_detail = b.id_po_detail AND b.bln_poid BETWEEN '$bln_awal' AND '$bln_akhir' AND b.thn_po = '$thn' AND b.id_customer = '$_SESSION[cusId]' $fltr $whereStatus
ORDER BY a.nmr_sj ASC"; 

$paginationlink     = "getresult.php?page=";    
$pagination_setting = $_GET["pagination_setting"];            

$page = 1;
if(!empty($_GET["page"])) {
    $page = $_GET["page"];
}

$start = ($page-1)*$perPage->perpage;
if($start < 0) $start = 0;

$query =  $sql . " limit " . $start . "," . $perPage->perpage; 
$faq = $db_handle->runQuery($query);

if(empty($_GET["rowcount"])) {
    $_GET["rowcount"] = $db_handle->numRows($sql);
}

$perpageresult = $perPage->getAllPageLinks($_GET["rowcount"], $paginationlink, $pagination_setting); 

if(empty($faq)) {
    echo 'Motif tidak ditemukan';
} else {
    foreach($faq as $k=>$v) {

        // Tentukan badge class berdasarkan status
        $badgeClass = '';
        switch ($faq[$k]["status_point"]) {
            case "unchecked":
                $badgeClass = 'bg-danger';
                break;
            case "checked":
                $badgeClass = 'bg-success';
                break;
            default:
                $badgeClass = 'bg-light'; // Warna default jika tidak sesuai
                break;
        }

        if($faq[$k]["eco"] !== '0') {
            $kwalitas = 'Eco';
            $qty = $faq[$k]["eco"];
        } else {
            $kwalitas = 'Exp';
            $qty = $faq[$k]["exp"];
        }

        if($faq[$k]["status_point"] == 'exclude' || $faq[$k]["status_point"] == 'unchecked') {
            $sts = "Not get points";
        } else {
            $sts = "Get points";
        }
        
        $output .= '<!-- Single Top Product Card -->
        <div class="col-12 col-sm-12 col-lg-12 mb-2">
            <div class="card single-product-card">
                <div class="card-body p-3 position-relative">
                    <!-- Badge -->
                    <span class="badge ' . $badgeClass . ' sale-badge position-absolute end-0 me-2">' . $sts . '</span>
                    <!-- Product Title -->
                    <a class="product-title d-block text-truncate" href="">' . $faq[$k]["motif"] . '</a>
                    <!-- Product Info -->
                    <p style="margin-bottom: 3px;">Warna: '.$faq[$k]["warna"].'</p>
                    <p style="margin-bottom: 10px;">Ukuran: '.$faq[$k]["ukuran"].'</p>

                    <a class="btn btn-warning btn-sm text-white" href="#">No SJ : ' . $faq[$k]["nmr_sj"] . '</a>
                    &nbsp;
                    <a class="btn btn-primary btn-sm" href="#">
                        <i class="bi bi-check"></i> Qty : ' . $qty . ' | Point : ' . $faq[$k]["total_point"] . '
                    </a>
                </div>
            </div>
        </div>';

    }
}

if(!empty($perpageresult)) {
    $output .= '<!-- Pagination -->
    <div class="shop-pagination pt-3 pb-4">
        <div class="container">
            <div class="card">
                <div class="card-body py-3">
                    <nav aria-label="Page navigation example">
                        <ul class="pagination pagination-two justify-content-center">
                            ' . $perpageresult . '
                        </ul>
                    </nav>
                </div>
            </div>
        </div>
    </div>';
}
print $output;
?>
