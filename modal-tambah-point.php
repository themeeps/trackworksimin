<?php
include "config.php";

if (!empty($_POST['idx'])) {
    $id     = $_POST['idx'];
    $brand  = isset($_POST['brand']) ? $_POST['brand'] : '';
    $satuan = isset($_POST['satuan']) ? $_POST['satuan'] : '';
    $token  = isset($_POST['token']) ? $_POST['token'] : '';

    // Data header (customer & daerah) - prepared statement agar aman dari SQL injection
    $stmt = $con->prepare("SELECT a.*, b.nama_cabang
                           FROM tbl_po_detail a
                           JOIN tbl_cabang b ON a.daerah = b.kode_cabang
                           WHERE a.id_po_detail = ?");
    $stmt->bind_param("s", $id);
    $stmt->execute();
    $data = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    if (!$data) {
        echo '<div class="alert alert-warning">Data tidak ditemukan.</div>';
        exit;
    }
?>
<style>
    /* Perbaikan tampilan kolom DataTables di dalam modal */
    #example {
        width: 100% !important;
        margin: 0 !important;
        table-layout: auto;
    }
    #example th,
    #example td {
        white-space: nowrap;
        vertical-align: middle !important;
    }
    #example thead th {
        padding-right: 28px; /* ruang untuk ikon sort */
    }
    #example th.text-center,
    #example td.text-center {
        text-align: center;
    }
    .kp-badge-red {
        display: inline-block;
        padding: 3px 10px;
        font-size: 12px;
        font-weight: 700;
        line-height: 1.2;
        color: #fff;
        background-color: #dc3545;
        border-radius: 10px;
        white-space: nowrap;
    }
    .kp-table-wrap {
        width: 100%;
        overflow-x: auto;
    }
</style>

<div class="row">
    <div class="col-md-12" style="margin-bottom:10px">
        <table class="table table-striped">
            <tr>
                <td style="width:150px;font-weight:bold">Nama Customer</td>
                <td> : <?php echo htmlspecialchars($data["nama_customer"]); ?></td>
            </tr>
            <tr>
                <td style="width:150px;font-weight:bold">Daerah</td>
                <td> : <?php echo htmlspecialchars(strtoupper($data["nama_cabang"])); ?></td>
            </tr>
        </table>
    </div>

    <!-- Table Motif dan Warna dengan Checkbox -->
    <div class="col-md-12" style="margin-bottom:10px">
        <input type="hidden" name="id_po_detail" value="<?php echo htmlspecialchars($data["id_po_detail"]); ?>">
        <input type="hidden" name="brand" value="<?php echo htmlspecialchars($brand); ?>">

        <div class="kp-table-wrap">
            <table id="example" class="table table-striped display nowrap">
                <thead>
                    <tr>
                        <th>No SJ</th>
                        <th>Tgl SJ</th>
                        <th>Motif</th>
                        <th>Warna</th>
                        <th>Kwalitas</th>
                        <th>Ukuran</th>
                        <th>Qty</th>
                        <th>Jenis Barang</th>
                        <th class="text-center">Checked</th>
                        <th class="text-center">Exclude</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $stmt2 = $con->prepare("SELECT id_po_realisasi, id_barang, motif, warna, ukuran, status_point,
                                                   nmr_sj, tgl_realisasi, exp, eco, jenis_barang
                                            FROM tbl_po_realisasi
                                            WHERE id_po_detail = ?
                                            ORDER BY nmr_sj ASC");
                    $stmt2->bind_param("s", $id);
                    $stmt2->execute();
                    $result = $stmt2->get_result();

                    while ($row = $result->fetch_assoc()) {
                        $id_barang       = $row["id_barang"];
                        $motif           = htmlspecialchars($row["motif"]);
                        $warna           = $row["warna"];
                        $ukuran          = htmlspecialchars($row["ukuran"]);
                        $nmr_sj          = $row["nmr_sj"];
                        $jenis_barang    = htmlspecialchars($row["jenis_barang"]);
                        // Tandai badge merah jika jenis barang = Rimpil
                        if (strcasecmp(trim($row["jenis_barang"]), 'Rimpil') === 0) {
                            $jenis_barang = '<span class="kp-badge-red">' . $jenis_barang . '</span>';
                        }
                        $id_po_realisasi = $row["id_po_realisasi"];
                        $tgl_sj          = date('d/m/Y', strtotime($row["tgl_realisasi"]));

                        // Gunakan perbandingan angka (bukan string) agar "0", "0.00", 0 dianggap sama
                        if ((float)$row["eco"] != 0) {
                            $kwalitas = 'Eco';
                            $qty      = $row["eco"];
                        } else {
                            $kwalitas = 'Exp';
                            $qty      = $row["exp"];
                        }

                        $exclude = ($row["status_point"] == 'exclude') ? 'checked' : '';
                        $checked = ($row["status_point"] == 'checked') ? 'checked' : '';

                        $warnas = preg_replace('/\s+/', '', $warna);
                        // ID row aman untuk HTML/JS (hanya huruf, angka, _ dan -)
                        $row_id = preg_replace('/[^A-Za-z0-9_-]/', '', 'row_' . $id_barang . $nmr_sj . $kwalitas . $warnas);
                        $val    = htmlspecialchars($id_barang . '-' . $nmr_sj . '-' . $id_po_realisasi);

                        echo '
                        <tr id="' . $row_id . '">
                            <td>' . htmlspecialchars($nmr_sj) . '</td>
                            <td>' . $tgl_sj . '</td>
                            <td>' . $motif . '</td>
                            <td>' . htmlspecialchars($warna) . '</td>
                            <td>' . $kwalitas . '</td>
                            <td>' . $ukuran . '</td>
                            <td>' . htmlspecialchars($qty) . '</td>
                            <td>' . $jenis_barang . '</td>
                            <td class="text-center">
                                <input type="checkbox" name="checked[]" value="' . $val . '" class="checkbox" ' . $checked . '
                                       onclick="toggleCheckbox(this, \'' . $row_id . '\')">
                            </td>
                            <td class="text-center">
                                <input type="checkbox" name="exclude[]" value="' . $val . '" class="checkbox" ' . $exclude . '
                                       onclick="toggleCheckbox(this, \'' . $row_id . '\')">
                            </td>
                        </tr>';
                    }
                    $stmt2->close();
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
(function () {
    function initKontrolPoint() {
        var $table = $('#example');
        if (!$table.length) return;

        // Hancurkan DataTable yang mungkin sudah dibuat oleh halaman induk
        if ($.fn.DataTable.isDataTable($table)) {
            $table.DataTable().destroy();
        }

        var dt = $table.DataTable({
            destroy: true,      // aman jika diinisialisasi ulang
            autoWidth: false,   // jangan hitung lebar kolom saat modal tersembunyi
            paging: false,      // supaya semua checkbox tetap terkirim saat Simpan
            order: [[0, 'asc']],
            columnDefs: [
                { orderable: false, targets: [8, 9] }
            ],
            language: {
                search: 'Cari Nmr SJ / Motif:',
                searchPlaceholder: 'Ketik disini ya ..',
                info: 'Showing _TOTAL_ entries',
                infoEmpty: 'Tidak ada data',
                zeroRecords: 'Data tidak ditemukan'
            }
        });

        function fixWidth() { dt.columns.adjust(); }

        $(document).off('shown.bs.modal.kpfix').on('shown.bs.modal.kpfix', '.modal', fixWidth);
        setTimeout(fixWidth, 150);
    }

    // Tunggu sebentar agar init dari halaman induk (jika ada) selesai lebih dulu,
    // lalu kita ganti dengan init yang benar.
    setTimeout(initKontrolPoint, 200);
})();
</script>
<?php } ?>