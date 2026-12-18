<?php
// Include database connection (make sure to configure your database credentials)
include('../config.php');

// Initialize response array
$response = array();

// Check if form data is received via POST
if (isset($_POST['bln']) && isset($_POST['thn'])) {
    $bln = $_POST['bln']; // Month (1-12)
    $thn = $_POST['thn']; // Year

    // Validate year and month
    if (empty($bln) || empty($thn)) {
        $response['success'] = false;
        $response['message'] = 'Bulan atau tahun tidak boleh kosong';
        echo json_encode($response);
        exit;
    }

    // Optionally, validate month and year range
    if ($bln < 1 || $bln > 12 || $thn < 1900 || $thn > 2100) {
        $response['success'] = false;
        $response['message'] = 'Bulan atau tahun tidak valid';
        echo json_encode($response);
        exit;
    }

    $generated_points = mysqli_query($con, "UPDATE tbl_po_realisasi SET point = '0', total_point = '0', status_point = 'unchecked' WHERE motif = '$data_point[motif]' AND warna = '$data_point[warna]' AND  MONTH(tgl_realisasi) = '$bln' AND YEAR(tgl_realisasi) = '$thn'");

    // Generate points
    $point = mysqli_query($con, "SELECT * FROM tbl_motif_point WHERE bln = '$bln' AND thn = '$thn'");
    while ($data_point = mysqli_fetch_array($point)) {
        $generated_points = mysqli_query($con, "UPDATE tbl_po_realisasi SET point = '$data_point[point]', total_point = total * $data_point[point], status_point = 'checked' WHERE motif = '$data_point[motif]' AND warna = '$data_point[warna]' AND  MONTH(tgl_realisasi) = '$bln' AND YEAR(tgl_realisasi) = '$thn' AND status_point = 'unchecked' AND jenis_barang NOT IN('Rimpil')");
    }
     
    // Execute the query
    if ($generated_points) {
        $response['success'] = true;
        $response['message'] = 'Point berhasil digenerate';
    } else {
        $response['success'] = false;
        $response['message'] = 'Gagal mengenerate point, cek lagi List Point Anda: ' . mysqli_error($db);
    }

} else {
    $response['success'] = false;
    $response['message'] = 'Data tidak lengkap';
}

// Send JSON response back to the client
echo json_encode($response);

// Close the database connection
mysqli_close($db);
?>