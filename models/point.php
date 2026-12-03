
<?php
include "../config.php";

if (isset($_POST['id_po_detail'])) {

    $id_po_detail = $_POST['id_po_detail'];
    $brand = $_POST['brand'];
    $checked = $_POST['checked'];
    $exclude = $_POST['exclude'];

    // Start a transaction to ensure data consistency
    mysqli_begin_transaction($con);
    try {
        // First, reset previous values for the specific `id_po_detail`
        $upt = mysqli_query($con, "UPDATE tbl_po_realisasi SET point = '0', total_point = '0', status_point = 'unchecked' WHERE id_po_detail = '$id_po_detail'");
        if (!$upt) {
            throw new Exception("Error resetting previous values for id_po_detail: $id_po_detail");
        }

        // Update status_point based on checked items
        for($i=0; $i < count($checked); $i++) {
            $barangId = explode("-", $checked[$i]);
            $id_barang = $barangId[0];
            $nmr_sj = $barangId[1];
            $id_po_realisasi = $barangId[2];
            // Fetch the point data for each `id_barang`
            $point = mysqli_query($con, "SELECT * FROM tbl_motif_point WHERE id_barang = '$id_barang'");
            if (!$point) {
                throw new Exception("Error fetching point data for id_barang: $id_barang");
            }

            while ($data_point = mysqli_fetch_array($point)) {
                $query = "UPDATE tbl_po_realisasi 
                          SET point = '$data_point[point]', 
                              total_point = total * $data_point[point], 
                              status_point = 'checked' 
                          WHERE id_po_realisasi = '$id_po_realisasi' AND id_po_detail = '$id_po_detail' AND id_barang = '$id_barang' AND nmr_sj = '$nmr_sj'";

                // Execute the query for each checked item
                if (!mysqli_query($con, $query)) {
                    throw new Exception("Error updating status for item ID: $id_barang");
                }
            }
        }

        // Update status_point based on excluded items
        for($j=0; $j < count($exclude); $j++) {
            $barangId2 = explode("-", $exclude[$j]);
            $id_barang2 = $barangId2[0];
            $nmr_sj = $barangId2[1];
            $id_po_realisasi = $barangId2[2];
            $query2 = "UPDATE tbl_po_realisasi 
            SET point = '0', 
                total_point = '0', 
                status_point = 'exclude' 
            WHERE id_po_realisasi = '$id_po_realisasi' AND id_po_detail = '$id_po_detail' AND id_barang = '$id_barang2' AND nmr_sj = '$nmr_sj'";

            // Execute the query for each checked item
            if (!mysqli_query($con, $query2)) {
                throw new Exception("Error updating status for item ID: $id_barang2");
            }
        }   

        // Commit the transaction if no errors
        mysqli_commit($con);
        echo json_encode(['status' => 'success', 'message' => 'Data successfully saved']);
    } catch (Exception $e) {
        // Rollback the transaction on error
        mysqli_rollback($con);
        echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
    }
} else {
    echo json_encode(['status' => 'error', 'message' => 'Invalid request']);
}
?>
