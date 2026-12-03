<?php
require_once "../Classes/PHPExcel.php";
include "../config.php";
include "../fungsi.php";

$kode = $_GET["kode"];
$bln = $_GET["bln"];
$thn = $_GET["thn"];

// Konversi bulan ke angka
$bulan_konversi = array_search($bln, [
    1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
    'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
]);
$bln_angka = $bulan_konversi ?: 0;

// Ambil user
$q_forecast = mysqli_query($con, "SELECT user_created FROM tbl_forecast WHERE id_forecast = '$kode'");
$d_forecast = mysqli_fetch_assoc($q_forecast);
$user = $d_forecast['user_created'];

// Ambil cabang
$cabang = [];
$q_cabang = mysqli_query($con, "SELECT DISTINCT c.kode_cabang, c.nama_cabang 
    FROM tbl_po_detail a 
    LEFT JOIN tbl_cabang c ON a.daerah = c.kode_cabang 
    WHERE a.id_forecast = '$kode' AND a.user_created = '$user' AND a.tujuan = 'GUDANG' 
    AND a.bln_po = '$bln' AND a.thn_po = '$thn'");
while($r = mysqli_fetch_assoc($q_cabang)) {
    $cabang[] = $r;
}

// Setup PHPExcel
$objPHPExcel = new PHPExcel();
$sheet = $objPHPExcel->getActiveSheet();
$sheet->setTitle("Update PO Gudang");

// Judul
$total_col = 1 + count($cabang) * 3 + 3;
$last_col_letter = PHPExcel_Cell::stringFromColumnIndex($total_col - 1);

$sheet->mergeCells("A1:$last_col_letter" . "1");
$sheet->setCellValue("A1", "UPDATE PO vs Realisasi GUDANG " . strtoupper($bln) . " $thn");
$sheet->mergeCells("A2:$last_col_letter" . "2");
$sheet->setCellValue("A2", "PER TGL " . date("d M Y"));

$sheet->getStyle("A1:A2")->getFont()->setBold(true)->setSize(14);
$sheet->getStyle("A1:A2")->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);

// Header
$row = 4;
$col = 0;
$sheet->setCellValueByColumnAndRow($col++, $row, "SIZE");
foreach ($cabang as $cb) {
    $sheet->mergeCellsByColumnAndRow($col, $row, $col + 2, $row);
    $sheet->setCellValueByColumnAndRow($col, $row, strtoupper($cb['nama_cabang']));
    $col += 3;
}
$sheet->mergeCellsByColumnAndRow($col, $row, $col + 2, $row);
$sheet->setCellValueByColumnAndRow($col, $row, "TOTAL");

// Subheader
$row++;
$col = 1;
foreach ($cabang as $cb) {
    $sheet->setCellValueByColumnAndRow($col++, $row, "PO");
    $sheet->setCellValueByColumnAndRow($col++, $row, "REAL");
    $sheet->setCellValueByColumnAndRow($col++, $row, "SELISIH");
}
$sheet->setCellValueByColumnAndRow($col++, $row, "PO");
$sheet->setCellValueByColumnAndRow($col++, $row, "REAL");
$sheet->setCellValueByColumnAndRow($col++, $row, "SELISIH");

// Styling header
$styleHeader = [
    'font' => ['bold' => true],
    'alignment' => ['horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_CENTER],
    'fill' => ['type' => PHPExcel_Style_Fill::FILL_SOLID, 'color' => ['rgb' => 'd9ead3']],
    'borders' => ['allborders' => ['style' => PHPExcel_Style_Border::BORDER_THIN]]
];
$sheet->getStyle("A4:$last_col_letter" . "5")->applyFromArray($styleHeader);

// Ambil ukuran dari tbl_target (bukan dari tbl_po_transaksi_detail)
$q_ukuran = mysqli_query($con, "SELECT DISTINCT nama_ukuran AS ukuran FROM tbl_target 
    WHERE bulan = '$bln_angka' AND tahun = '$thn' AND tujuan = 'GUDANG' 
    ORDER BY nama_ukuran ASC");

$row++;
$start_data_row = $row;

while ($u = mysqli_fetch_array($q_ukuran)) {
    $col = 0;
    $ukuran = strtoupper($u['ukuran']);
    $sheet->setCellValueByColumnAndRow($col++, $row, $ukuran);

    $total_real = 0;
    $total_po = 0;

    foreach ($cabang as $cb) {
        $kode_cb = $cb['kode_cabang'];
        $nama_cb = $cb['nama_cabang'];

        $q_real = mysqli_query($con, "SELECT IFNULL(SUM(b.total),0) AS realisasi FROM tbl_po_detail a 
            LEFT JOIN tbl_po_realisasi b ON a.id_po_detail = b.id_po_detail 
            WHERE a.daerah = '$kode_cb' AND a.user_created = '$user'
            AND a.id_forecast = '$kode' AND a.bln_po = '$bln' AND a.thn_po = '$thn' 
            AND a.tujuan = 'GUDANG' AND b.ukuran = '$ukuran'");
        $real = (int)mysqli_fetch_assoc($q_real)['realisasi'];

        $q_po = mysqli_query($con, "SELECT IFNULL(SUM(b.jml_po),0) AS po FROM tbl_po_detail a 
            LEFT JOIN tbl_po_transaksi_detail b ON a.id_po_detail = b.id_po_detail 
            WHERE a.daerah = '$kode_cb' AND a.user_created = '$user'
            AND a.id_forecast = '$kode' AND a.bln_po = '$bln' AND a.thn_po = '$thn' 
            AND a.tujuan = 'GUDANG' AND b.ukuran = '$ukuran'");
        $po = (int)mysqli_fetch_assoc($q_po)['po'];

        $selisih = $real - $po;

        $sheet->setCellValueByColumnAndRow($col++, $row, $po ?: "-");
        $sheet->setCellValueByColumnAndRow($col++, $row, $real ?: "-");
        $sheet->setCellValueByColumnAndRow($col++, $row, $selisih ?: "-");

        $total_real += $real;
        $total_po += $po;
    }

    $total_selisih = $total_po - $total_real;
    $sheet->setCellValueByColumnAndRow($col++, $row, $total_po ?: "-");
    $sheet->setCellValueByColumnAndRow($col++, $row, $total_real ?: "-");
    $sheet->setCellValueByColumnAndRow($col++, $row, $total_selisih ?: "-");

    $row++;
}

// Baris TOTAL
$sheet->setCellValue("A$row", "TOTAL");
$sheet->getStyle("A$row:$last_col_letter$row")->getFont()->setBold(true);
$sheet->getStyle("A$row:$last_col_letter$row")->getFill()->setFillType(PHPExcel_Style_Fill::FILL_SOLID)
      ->getStartColor()->setRGB('cfe2f3');

// Isi SUM ke semua kolom angka dari baris data
$end_data_row = $row - 1;

for ($colIndex = 1; $colIndex < $total_col; $colIndex++) {
    $colLetter = PHPExcel_Cell::stringFromColumnIndex($colIndex);
    $sheet->setCellValue("$colLetter$row", "=SUM($colLetter$start_data_row:$colLetter$end_data_row)");
    $sheet->getStyle("$colLetter$row")->getFont()->setBold(true);
    $sheet->getStyle("$colLetter$row")->getFill()->setFillType(PHPExcel_Style_Fill::FILL_SOLID)
          ->getStartColor()->setRGB('cfe2f3');
    $sheet->getStyle("$colLetter$row")->getBorders()->getAllBorders()->setBorderStyle(PHPExcel_Style_Border::BORDER_THIN);
}

// Format angka ribuan
$sheet->getStyle("B$start_data_row:$last_col_letter$row")->getNumberFormat()
    ->setFormatCode('#,##0;(#,##0);-');

// Border semua tabel
$sheet->getStyle("A4:$last_col_letter$row")->getBorders()->getAllBorders()
    ->setBorderStyle(PHPExcel_Style_Border::BORDER_THIN);

// Output Excel
header("Content-Type: application/vnd.ms-excel");
header("Content-Disposition: attachment; filename=Update_POvsReal_Gudang_$bln_$thn.xls");
header("Cache-Control: max-age=0");

$objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel5');
$objWriter->save('php://output');
exit;
?>