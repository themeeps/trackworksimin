<?php
    include "config.php";

    if (!empty($_POST['ids']) && is_array($_POST['ids'])) {

        $ids     = $_POST['ids'];
        $brand   = isset($_POST['brand'])  ? $_POST['brand']  : '';
        $satuan  = isset($_POST['satuan']) ? $_POST['satuan'] : '';
        $token   = isset($_POST['token'])  ? $_POST['token']  : '';
        $lastId  = isset($_POST['lastId']) ? $_POST['lastId'] : '';

        // sanitasi id
        $ids = array_map(function($v) use ($con){
            return mysqli_real_escape_string($con, $v);
        }, $ids);

        $total = count($ids);
?>
<div class="cetak-terpilih-wrapper">
    <div class="slide-nav" style="display:flex;justify-content:space-between;align-items:center;margin-bottom:10px;">
        <button type="button" class="btn btn-default btn-sm" id="slide-prev"><i class="fa fa-chevron-left"></i> Prev</button>
        <span id="slide-indicator" style="font-weight:bold;">Customer 1 / <?php echo $total; ?></span>
        <button type="button" class="btn btn-default btn-sm" id="slide-next">Next <i class="fa fa-chevron-right"></i></button>
    </div>

    <div class="slide-container" style="overflow:hidden;">
        <div class="slide-track" style="display:flex;transition:transform .3s ease;">
<?php
        $index = 0;
        foreach ($ids as $id) {

            $query_data = mysqli_query($con,"SELECT a.*, b.nama_cabang FROM tbl_po_detail a, tbl_cabang b WHERE a.daerah = b.kode_cabang AND a.id_po_detail = '$id'");
            $data = mysqli_fetch_array($query_data);

            if (!$data) { continue; }

            $cek_paket = mysqli_query($con,"SELECT * FROM tbl_paket_master WHERE id_customer = '".$data["id_customer"]."' AND tahun = '".$data["thn_po"]."' GROUP BY id_customer ASC");
            $data_paket = mysqli_fetch_array($cek_paket);

            // ===== Ambil anak customer berdasarkan customer_group dari induk =====
            $namaCustEsc = mysqli_real_escape_string($con, $data["nama_customer"]);

            // Query 1: ambil customer_group milik induk
            $q_group = mysqli_query($con, "SELECT a.`customer_group`, b.nama_customer 
                                           FROM tbl_users_toko a 
                                           LEFT JOIN tbl_customer b ON a.id_customer = b.id_customer
                                           WHERE b.`nama_customer` = '$namaCustEsc'
                                           ORDER BY a.id_users_toko ASC");

            $group_ids = array();
            while ($rg = mysqli_fetch_array($q_group)) {
                if (trim($rg['customer_group']) !== '') {
                    // customer_group bisa berisi banyak id dipisah koma, pecah dulu
                    $parts = explode(',', $rg['customer_group']);
                    foreach ($parts as $p) {
                        $p = trim($p);
                        if ($p !== '') { $group_ids[] = $p; }
                    }
                }
            }
            $group_ids = array_unique($group_ids);

            // Query 2: ambil daftar anak customer dari id yang ada di customer_group
            $anak = array();
            $seen_ids = array();
            if (!empty($group_ids)) {
                $group_ids_esc = array_map(function($v) use ($con){
                    return "'" . mysqli_real_escape_string($con, $v) . "'";
                }, $group_ids);
                $in_list = implode(', ', $group_ids_esc);

                $q_anak = mysqli_query($con, "SELECT * FROM tbl_customer WHERE `id_customer` IN ($in_list) ORDER BY nama_customer ASC");
                while ($ra = mysqli_fetch_array($q_anak)) {
                    if (!isset($seen_ids[$ra['id_customer']])) {   
                        $anak[] = $ra;
                        $seen_ids[$ra['id_customer']] = true;  
                    }
                }
            }

            $daerahEsc = mysqli_real_escape_string($con, $data["daerah"]);

            $q_daerah = mysqli_query($con, "SELECT id_customer, nama_customer 
                                            FROM tbl_customer
                                            WHERE kode_cabang = '$daerahEsc'
                                            ORDER BY nama_customer ASC");
            while ($rd = mysqli_fetch_array($q_daerah)) {
                if (!isset($seen_ids[$rd['id_customer']])) {
                    $anak[] = $rd;
                    $seen_ids[$rd['id_customer']] = true;
                }
            }
?>
            <div class="slide-item" style="min-width:100%;box-sizing:border-box;padding:0 5px;" data-index="<?php echo $index; ?>">
                <div class="row">
                    <div class="col-md-12" style="margin-bottom:10px">
                        <table class="table table-striped">
                            <tr>
                                <td style="width:150px;font-weight:bold">Nama Customer</td>
                                <td> : <?php echo $data["nama_customer"]; ?></td>
                            </tr>
                            <tr>
                                <td style="width:150px;font-weight:bold">Daerah</td>
                                <td> : <?php echo strtoupper($data["nama_cabang"]); ?></td>
                            </tr>
                        </table>
                    </div>
                    <div class="col-md-12" style="margin-bottom:10px">
                        <label>Nama Paket</label>
                        <input type="hidden" name="id_po_detail[]" value="<?php echo $data["id_po_detail"]; ?>">
                        <input type="hidden" name="lastId" value="<?php echo $lastId; ?>">
                        <input type="text" name="nama_paket[]" class="form-control" autocomplete="off" oninput="this.value = this.value.toUpperCase();" value="<?php echo $data_paket["nama_paket"]; ?>" required>
                        <input type="hidden" name="brand[]" value="<?php echo $brand; ?>">
                        <input type="hidden" name="satuan[]" value="<?php echo $satuan; ?>">
                    </div>
                    <div class="col-md-6" style="margin-bottom:10px">
                        <label>Periode</label>
                        <input type="text" name="periode[]" class='form-control' value="<?php echo $data_paket["periode"]; ?>" placeholder="Januari 2024 - Desember 2024" autocomplete="off" required>
                    </div>
                    <div class="col-md-6" style="margin-bottom:10px">
                        <label>Total Paket</label>
                        <input type="text" name="total_paket[]" class='form-control money' value="<?php echo $data_paket["total_paket"]; ?>" autocomplete="off" required>
                    </div>
                    <div class="col-md-6" style="margin-bottom:10px">
                        <label>Total Bulanan</label>
                        <input type="text" name="total_bulanan[]" class='form-control money' value="<?php echo $data_paket["total_bulanan"]; ?>" autocomplete="off" required>
                    </div>
                    <div class="col-md-6" style="margin-bottom:10px">
                        <label>Kepada / To</label>
                        <select name="kepada[]" class='form-control' required>
                            <option value="Bp. Agustinus">Bp. Agustinus</option>
                        </select>
                    </div>
                    <div class="col-md-6" style="margin-bottom:10px">
                        <label>Nama Mengetahui</label>
                        <select name="mengetahui[]" class='form-control' autocomplete="off" required>
                            <option value="Reny A Sandy">Reny A Sandy</option>
                        </select>
                    </div>
                    <div class="col-md-6" style="margin-bottom:10px">
                        <label>Anak Customer</label>
                        <?php if (!empty($anak)) { ?>
                            <select name="anak_customer[<?php echo $index; ?>][]" class='form-control select2-anak' autocomplete="off" multiple>
                                <?php foreach ($anak as $ac) { ?>
                                    <option value="<?php echo $ac['id_customer']; ?>"><?php echo $ac['nama_customer']; ?></option>
                                <?php } ?>
                            </select>
                        <?php } else { ?>
                            <select name="anak_customer[<?php echo $index; ?>][]" class='form-control' disabled multiple>
                                <option value="">- Tidak ada anak customer -</option>
                            </select>
                            <!-- placeholder agar index tetap ada meski kosong -->
                            <input type="hidden" name="anak_customer[<?php echo $index; ?>][]" value="">
                        <?php } ?>
                    </div>
                </div>
            </div>
<?php
            $index++;
        }
?>
        </div>
    </div>
</div>

<script>
(function(){
    var current = 0;
    var totalSlides = <?php echo $total; ?>;
    var track = document.querySelector('.slide-track');
    var indicator = document.getElementById('slide-indicator');

    function update() {
        track.style.transform = 'translateX(-' + (current * 100) + '%)';
        indicator.textContent = 'Customer ' + (current + 1) + ' / ' + totalSlides;
    }
    document.getElementById('slide-prev').onclick = function(){
        if (current > 0) { current--; update(); }
    };
    document.getElementById('slide-next').onclick = function(){
        if (current < totalSlides - 1) { current++; update(); }
    };
})();
</script>
<?php
    } else {
        echo '<div class="alert alert-warning">Tidak ada customer yang dipilih.</div>';
    }
?>