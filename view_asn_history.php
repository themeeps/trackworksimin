<?php
include "config.php";

// Cek apakah ada keyword pencarian dari search
if(!empty($keyword1) || !empty($keyword2) || !empty($keyword3)){ 
    
    $param1 = '%'.mysqli_real_escape_string($con, $keyword1).'%';
    $param2 = mysqli_real_escape_string($con, $keyword2);
    $param3 = mysqli_real_escape_string($con, $keyword3);

    $fltr = "";
    if(!empty($keyword1)){ $fltr.=" AND no_sj LIKE '".$param1."'"; }
    if(!empty($keyword2)){ $fltr.=" AND status = '".$param2."'"; }
    if(!empty($keyword3)){ $fltr.=" AND DATE(tanggal_kirim) = '".$param3."'"; }

    echo '
    <link rel="stylesheet" href="'.$BaseUrl.'/themes/bower_components/datatables.net-bs/css/dataTables.bootstrap.min.css">
    <script src="'.$BaseUrl.'/themes/bower_components/datatables.net/js/jquery.dataTables.min.js"></script>
    <script src="'.$BaseUrl.'/themes/bower_components/datatables.net-bs/js/dataTables.bootstrap.min.js"></script>
    <table id="table_id" class="table table-condensed table-striped table-responsive table-bordered">
        <thead>
            <tr>
                <th>No</th>
                <th>No SJ</th>
                <th>Tanggal SJ</th>
                <th>User</th>
                <th>Waktu Kirim</th>
                <th>Status</th>
                <th>Warnings</th>
            </tr>
        </thead>
        <tbody>';

    $query = mysqli_query($con, "SELECT * FROM tbl_asn_log WHERE 1=1 $fltr ORDER BY waktu_kirim DESC");
    if(mysqli_num_rows($query) > 0) {
        $no = 1;
        while($data = mysqli_fetch_array($query)) {
            // Status badge
            $status_badge = $data['status'] == 'success' 
                ? '<span class="label label-success"><i class="fa fa-check-circle"></i> Berhasil</span>'
                : '<span class="label label-danger"><i class="fa fa-times-circle"></i> Gagal</span>';
            
            // Warnings
            $warnings_text = '-';
            if(!empty($data['warnings']) && $data['warnings'] != '[]' && $data['warnings'] != '""') {
                $warnings = json_decode($data['warnings'], true);
                if(is_array($warnings) && !empty($warnings)) {
                    $warnings_text = '<span class="label label-warning">' . htmlspecialchars(implode('; ', $warnings)) . '</span>';
                } else {
                    $warnings_text = '<span class="label label-warning">' . htmlspecialchars($data['warnings']) . '</span>';
                }
            }
            
            // User
            $user_html = '<strong>' . htmlspecialchars($data['fullname']) . '</strong><br>
                          <small class="text-muted"><i class="fa fa-user"></i> ' . htmlspecialchars($data['username']) . '</small>';
            
            echo '
            <tr>
                <td style="text-align:center; width:5%;">' . $no++ . '</td>
                <td style="text-align:left; width:15%;"><strong>' . htmlspecialchars($data['no_sj']) . '</strong></td>
                <td style="text-align:left; width:15%;">' . $user_html . '</td>
                <td style="text-align:center; width:15%;">' . date('d/m/Y H:i:s', strtotime($data['waktu_kirim'])) . '</td>
                <td style="text-align:center; width:10%;">' . date('d/m/Y', strtotime($data['tanggal_kirim'])) . '</td>
                <td style="text-align:center; width:10%;">' . $status_badge . '</td>
                <td style="text-align:left; width:15%;">' . $warnings_text . '</td>
            </tr>';
        }
    } else {
        echo "<tr><td colspan='8' class='text-center'><i class='fa fa-inbox'></i> Tidak ada data history ASN</td></tr>";
    }
    echo '
        </tbody>
    </table>';

} else { 
    // Tampilkan DataTables
    echo '
        <table id="tabel-asn-history" class="table table-condensed table-striped table-bordered nowrap">
            <thead>
                <tr>
                    <th>No</th>
                    <th>No SJ</th>
                    <th>Tanggal SJ</th>
                    <th>User</th>
                    <th>Waktu Kirim</th>
                    <th>Status</th>
                    <th>Warnings</th>
                </tr>
            </thead>
        </table>
    ';
}
?>

<script>
$(document).ready( function () {
    // Inisialisasi DataTable untuk hasil pencarian
    if ($('#table_id').length > 0) {
        $('#table_id').DataTable({
            order: [],
            columnDefs: [{orderable: false, targets: 'no-sort'}],
            bSort: false,
            "scrollX": false,
            "autoWidth": true,
            "searching": false,
            "lengthChange": false,
            "language": {
                "emptyTable": "Tidak ada data"
            }
        });
    }
});

// Event untuk tombol detail pada hasil pencarian
$(document).ready(function() {
    $(".detail_btn_search").click(function(e) {
        e.preventDefault();
        var id = $(this).data('id');
        
        $.ajax({
            type: "POST",
            url: "<?php echo $BaseUrl; ?>/asn_history_detail.php",
            data: {
                "id": id
            },
            success: function(data) {
                $('#modalContent').html(data);
                $('#modalDetail').modal('show');
            },
            error: function(xhr, ajaxOptions, thrownError) {
                alert('Error: ' + xhr.responseText);
            }
        });
    });
});
</script>