<?php
require_once "config.php";
require_once "fungsi.php";
require_once "Classes/PHPExcel.php";

session_start();
if (!isset($_SESSION['userapp'])) {
    header("location: login.php");
    exit;
}

$objPHPExcel = new PHPExcel();
$objPHPExcel->removeSheetByIndex(0);

// =============================================
// Sheet 1: Customer + Nama Cabang
// =============================================
$sheetCustomer = $objPHPExcel->createSheet(0);
$objPHPExcel->setActiveSheetIndex(0);
$sheetCustomer->setTitle('Customer');

// Header
$sheetCustomer->setCellValue('A1', 'ID Customer');
$sheetCustomer->setCellValue('B1', 'Nomor Customer');
$sheetCustomer->setCellValue('C1', 'Nama Customer');
$sheetCustomer->setCellValue('D1', 'Kode Cabang');
$sheetCustomer->setCellValue('E1', 'Nama Cabang');

$styleHeader = array(
    'font' => array('bold' => true),
    'alignment' => array('horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_CENTER)
);
$sheetCustomer->getStyle('A1:G1')->applyFromArray($styleHeader);

// Query dengan JOIN ke tbl_cabang
$queryCust = mysqli_query($con, "
    SELECT 
        c.id_customer, 
        c.nmr_customer, 
        c.nama_customer, 
        c.kode_cabang, 
        cb.nama_cabang,
        c.created_at, 
        c.updated_at
    FROM tbl_customer c
    LEFT JOIN tbl_cabang cb ON c.kode_cabang = cb.kode_cabang
    ORDER BY c.id_customer
");

$row = 2;
while ($data = mysqli_fetch_assoc($queryCust)) {
    $sheetCustomer->setCellValue('A' . $row, $data['id_customer']);
    $sheetCustomer->setCellValue('B' . $row, $data['nmr_customer']);
    $sheetCustomer->setCellValue('C' . $row, $data['nama_customer']);
    $sheetCustomer->setCellValue('D' . $row, $data['kode_cabang']);
    $sheetCustomer->setCellValue('E' . $row, strtoupper($data['nama_cabang']));
    $row++;
}
foreach(range('A','E') as $col) {
    $sheetCustomer->getColumnDimension($col)->setAutoSize(true);
}

// =============================================
// Sheet 2: Ukuran (tidak berubah)
// =============================================
$sheetUkuran = $objPHPExcel->createSheet(1);
$objPHPExcel->setActiveSheetIndex(1);
$sheetUkuran->setTitle('Ukuran');

$sheetUkuran->setCellValue('A1', 'ID Ukuran');
$sheetUkuran->setCellValue('B1', 'Kode Ukuran');
$sheetUkuran->setCellValue('C1', 'Nama Ukuran');
$sheetUkuran->setCellValue('D1', 'Kategori');
$sheetUkuran->setCellValue('E1', 'Volume');
$sheetUkuran->setCellValue('F1', 'Meter');
$sheetUkuran->getStyle('A1:F1')->applyFromArray($styleHeader);

$queryUkuran = mysqli_query($con, "SELECT id_ukuran, kode_ukuran, nama_ukuran, kategori, volume, meter FROM tbl_ukuran ORDER BY id_ukuran");
$row = 2;
while ($data = mysqli_fetch_assoc($queryUkuran)) {
    $sheetUkuran->setCellValue('A' . $row, $data['id_ukuran']);
    $sheetUkuran->setCellValue('B' . $row, $data['kode_ukuran']);
    $sheetUkuran->setCellValue('C' . $row, $data['nama_ukuran']);
    $sheetUkuran->setCellValue('D' . $row, $data['kategori']);
    $sheetUkuran->setCellValue('E' . $row, $data['volume']);
    $sheetUkuran->setCellValue('F' . $row, $data['meter']);
    $row++;
}
foreach(range('A','F') as $col) {
    $sheetUkuran->getColumnDimension($col)->setAutoSize(true);
}

$objPHPExcel->setActiveSheetIndex(0);

header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header('Content-Disposition: attachment;filename="Master_Customer_Ukuran.xlsx"');
header('Cache-Control: max-age=0');

$objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
$objWriter->save('php://output');
exit;
?>