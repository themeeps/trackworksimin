<?php
require_once "config.php";
session_start();

header('Content-Type: application/json');

// Ambil parameter dari DataTables
$draw       = isset($_POST['draw']) ? intval($_POST['draw']) : 1;
$start      = isset($_POST['start']) ? intval($_POST['start']) : 0;
$length     = isset($_POST['length']) ? intval($_POST['length']) : 10;
$searchValue = isset($_POST['search']['value']) ? mysqli_real_escape_string($con, $_POST['search']['value']) : '';

// Kolom order
$orderColumnIndex = isset($_POST['order'][0]['column']) ? $_POST['order'][0]['column'] : 0;
$orderDir         = isset($_POST['order'][0]['dir']) ? $_POST['order'][0]['dir'] : 'asc';
$orderColumnName  = isset($_POST['columns'][$orderColumnIndex]['data']) ? $_POST['columns'][$orderColumnIndex]['data'] : 'no';

// Mapping kolom DataTables ke kolom database
$columnMap = [
    'plant'     => 'plant',
    'ukuran'    => 'ukuran',
    'motif'     => 'motif',
    'warna'     => 'warna',
    'kwalitas'  => 'kwalitas',
    'ket'       => 'ket',
    'qty'       => 'qty',
    'periode'   => 'tgl_awal'  // sorting berdasarkan tgl_awal
];
$orderBy = "id_stok_produksi DESC";
if (isset($columnMap[$orderColumnName])) {
    $orderBy = $columnMap[$orderColumnName] . " $orderDir";
}

// Search query
$searchQuery = "";
if (!empty($searchValue)) {
    $searchQuery = " AND (plant LIKE '%$searchValue%' 
                        OR ukuran LIKE '%$searchValue%' 
                        OR motif LIKE '%$searchValue%' 
                        OR warna LIKE '%$searchValue%'
                        OR kwalitas LIKE '%$searchValue%'
                        OR ket LIKE '%$searchValue%')";
}

// --- Filter dari form ---
$plantFilter = isset($_POST['plant_filter']) ? trim($_POST['plant_filter']) : '';
$ukuranFilter = isset($_POST['ukuran_filter']) ? trim($_POST['ukuran_filter']) : '';
$bulanFilter = isset($_POST['bulan_filter']) ? trim($_POST['bulan_filter']) : '';
$tahunFilter = isset($_POST['tahun_filter']) ? intval($_POST['tahun_filter']) : 0;
$ketFilter   = isset($_POST['plant_ket']) ? trim($_POST['plant_ket']) : '';

$bulan_list = ['Januari'=>1,'Februari'=>2,'Maret'=>3,'April'=>4,'Mei'=>5,'Juni'=>6,
               'Juli'=>7,'Agustus'=>8,'September'=>9,'Oktober'=>10,'November'=>11,'Desember'=>12];

$whereFilter = "";

if ($plantFilter !== '') {
    $p = mysqli_real_escape_string($con, $plantFilter);
    $whereFilter .= " AND plant = '$p'";
}

if ($ukuranFilter !== '') {
    $u = mysqli_real_escape_string($con, $ukuranFilter);
    $whereFilter .= " AND ukuran = '$u'";
}

if (isset($bulan_list[$bulanFilter])) {
    $whereFilter .= " AND MONTH(tgl_awal) = " . $bulan_list[$bulanFilter];
}

if ($tahunFilter > 0) {
    $whereFilter .= " AND YEAR(tgl_awal) = $tahunFilter";
}

if ($ketFilter !== '') {
    $k = mysqli_real_escape_string($con, $ketFilter);
    $whereFilter .= " AND ket = '$k'";
}

// gabungkan dengan search bawaan DataTables
$whereAll = $searchQuery . $whereFilter;

// Total semua data
$totalQuery = mysqli_query($con, "SELECT COUNT(*) as total FROM tbl_stok_produksi");
$totalData = mysqli_fetch_assoc($totalQuery);
$totalRecords = $totalData['total'];

// Total data dengan filter
$filterQuery = mysqli_query($con, "SELECT COUNT(*) as total FROM tbl_stok_produksi WHERE 1=1 $whereAll");
$filterData = mysqli_fetch_assoc($filterQuery);
$totalFiltered = $filterData['total'];

// Ambil data sesuai limit
$sql = "SELECT id_stok_produksi, plant, ukuran, motif, warna, kwalitas, ket, qty, tgl_awal, tgl_akhir,
        CASE MONTH(tgl_awal) 
            WHEN 1 THEN 'Januari'
            WHEN 2 THEN 'Februari'
            WHEN 3 THEN 'Maret'
            WHEN 4 THEN 'April'
            WHEN 5 THEN 'Mei'
            WHEN 6 THEN 'Juni'
            WHEN 7 THEN 'Juli'
            WHEN 8 THEN 'Agustus'
            WHEN 9 THEN 'September'
            WHEN 10 THEN 'Oktober'
            WHEN 11 THEN 'November'
            WHEN 12 THEN 'Desember'
        END AS bulan,
        YEAR(tgl_awal) AS tahun
        FROM tbl_stok_produksi 
        WHERE 1=1 $whereAll 
        ORDER BY $orderBy 
        LIMIT $start, $length";
$result = mysqli_query($con, $sql);

$data = [];
$no = $start + 1;
while ($row = mysqli_fetch_assoc($result)) {
    // Format periode: tgl_awal s/d tgl_akhir (jika sama, tampilkan satu tanggal)
    $tgl_awal  = date('d/m/Y', strtotime($row['tgl_awal']));
    $tgl_akhir = date('d/m/Y', strtotime($row['tgl_akhir']));
    if ($tgl_awal == $tgl_akhir) {
        $periode = $tgl_awal;
    } else {
        $periode = $tgl_awal . ' - ' . $tgl_akhir;
    }
    
    $data[] = [
        "no"       => $no++,
        "plant"    => $row['plant'],
        "ukuran"   => $row['ukuran'],
        "motif"    => $row['motif'],
        "warna"    => $row['warna'],
        "kwalitas" => $row['kwalitas'],
        "ket"      => $row['ket'],
        "qty"      => $row['qty'],
        "bulan"    => $row['bulan'],
        "tahun"    => $row['tahun'],
        "periode"  => $periode
    ];
}

$response = [
    "draw" => $draw,
    "iTotalRecords" => $totalRecords,
    "iTotalDisplayRecords" => $totalFiltered,
    "aaData" => $data
];

echo json_encode($response);
?>