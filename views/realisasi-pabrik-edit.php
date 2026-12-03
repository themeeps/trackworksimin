<?php
if (!defined('website')) {include("index.php");die();}

$id_realisasi = isset($_GET['edit']) ? intval($_GET['edit']) : 0;

if ($id_realisasi == 0) {
    echo '<script>
        swal("Error!", "ID Realisasi tidak valid!", "error")
        .then(function() {
            window.location.href = "realisasi-pabrik.php";
        });
    </script>';
    exit;
}

// Ambil data realisasi
$query_realisasi = mysqli_query($con, "SELECT * FROM tb_realisasi WHERE id_realisasi = '$id_realisasi'");
$data_realisasi = mysqli_fetch_assoc($query_realisasi);

if (!$data_realisasi) {
    echo '<script>
        swal("Error!", "Data realisasi tidak ditemukan!", "error")
        .then(function() {
            window.location.href = "realisasi-pabrik.php";
        });
    </script>';
    exit;
}

// Ambil data sub realisasi
$query_sub = mysqli_query($con, "SELECT * FROM tb_subrealisasi WHERE id_realisasi = '$id_realisasi'");
$data_sub = array();
while ($row = mysqli_fetch_assoc($query_sub)) {
    $data_sub[] = $row;
}

// ========== OPTIMASI: Hanya ambil sedikit data untuk initial display ==========
$query_barang = mysqli_query($con, "SELECT nmr_seri FROM tbl_barang GROUP BY nmr_seri ASC LIMIT 10");
$data_barang = array();
while ($row = mysqli_fetch_assoc($query_barang)) {
    $data_barang[] = $row;
}

$query_warna = mysqli_query($con, "SELECT id_warna, UPPER(nama_warna) as nama_warna_upper, nama_warna FROM tbl_warna ORDER BY nama_warna ASC LIMIT 10");
$data_warna = array();
while ($row = mysqli_fetch_assoc($query_warna)) {
    $data_warna[] = $row;
}

// Handle submit form
if (isset($_POST['submit'])) {
    $no_sj = mysqli_real_escape_string($con, $_POST['no_sj']);
    $tanggal = mysqli_real_escape_string($con, $_POST['tanggal']);
    $tanggal_real = mysqli_real_escape_string($con, $_POST['tanggal_real']);
    $tujuan = mysqli_real_escape_string($con, $_POST['tujuan']);
    $id_cabang = mysqli_real_escape_string($con, $_POST['id_cabang']);
    
    // Ambil nama cabang
    $query_cabang = "SELECT UPPER(nama_cabang) as nama_cabang FROM tbl_cabang WHERE id_cabang = '$id_cabang'";
    $result_cabang = mysqli_query($con, $query_cabang);
    $data_cabang = mysqli_fetch_assoc($result_cabang);
    $nama_cabang = $data_cabang ? $data_cabang['nama_cabang'] : '';
    
    // Jika tujuan GUDANG, set kd_customer dan nmr_customer menjadi 0 dan 999999
    if ($tujuan == 'GUDANG') {
        $kd_customer = 0;
        $nmr_customer = '999999';
    } else {
        $kd_customer = isset($_POST['kd_customer']) ? mysqli_real_escape_string($con, $_POST['kd_customer']) : 0;
        $nmr_customer = isset($_POST['nmr_customer']) ? mysqli_real_escape_string($con, $_POST['nmr_customer']) : '';
    }
    
    $ekspedisi = mysqli_real_escape_string($con, $_POST['ekspedisi']);
    $plant = mysqli_real_escape_string($con, $_POST['plant']);
    $tipe_kendaraan = mysqli_real_escape_string($con, $_POST['tipe_kendaraan']);
    $detail_data = json_decode($_POST['detail_data'], true);
    
    $tgl_new = explode("/",$tanggal);
    $tgl_sj = $tgl_new[2]."-".$tgl_new[1]."-".$tgl_new[0];
    
    $tgl_new_real = explode("/",$tanggal_real);
    $tgl_real = $tgl_new_real[2]."-".$tgl_new_real[1]."-".$tgl_new_real[0];
    
    // Update tb_realisasi
    $query_update = "UPDATE tb_realisasi SET 
        tanggal = '$tgl_sj',
        tanggal_real = '$tgl_real',
        tujuan = '$nama_cabang',
        kd_customer = " . ($kd_customer ? "'$kd_customer'" : "NULL") . ",
        nmr_customer = " . ($nmr_customer ? "'$nmr_customer'" : "NULL") . ",
        nmr_sj = '$no_sj',
        ekspedisi = '$ekspedisi',
        plant = '$plant',
        tipe_kendaraan = '$tipe_kendaraan',
        updated = NOW()
    WHERE id_realisasi = '$id_realisasi'";
    
    if (mysqli_query($con, $query_update)) {
        // Hapus sub realisasi lama
        mysqli_query($con, "DELETE FROM tb_subrealisasi WHERE id_realisasi = '$id_realisasi'");
        
        // Insert sub realisasi baru dari detail_data
        if (!empty($detail_data) && is_array($detail_data)) {
            foreach ($detail_data as $key => $detail) {
                $nmr_seri = isset($detail['nmr_seri']) ? mysqli_real_escape_string($con, $detail['nmr_seri']) : '';
                $warna = isset($detail['warna']) ? mysqli_real_escape_string($con, $detail['warna']) : '';
                $up = isset($detail['up']) ? intval($detail['up']) : 0;
                $exp = isset($detail['exp']) ? floatval($detail['exp']) : 0;
                $eco = isset($detail['eco']) ? floatval($detail['eco']) : 0;
                $jumlah = isset($detail['jumlah']) ? floatval($detail['jumlah']) : 0;
                $no_po = isset($detail['no_po']) ? mysqli_real_escape_string($con, $detail['no_po']) : '';
                $no_do = isset($detail['no_do']) ? mysqli_real_escape_string($con, $detail['no_do']) : '';
                $no_cont = isset($detail['no_cont']) ? mysqli_real_escape_string($con, $detail['no_cont']) : '';
                $shading = isset($detail['shading']) ? mysqli_real_escape_string($con, $detail['shading']) : '';
                $ket_1 = isset($detail['ket_1']) ? mysqli_real_escape_string($con, $detail['ket_1']) : '';
                $ket_2 = isset($detail['ket_2']) ? mysqli_real_escape_string($con, $detail['ket_2']) : '';
                $subplant = isset($detail['subplant']) ? mysqli_real_escape_string($con, $detail['subplant']) : '';
                $kondisi = isset($detail['kondisi']) ? mysqli_real_escape_string($con, $detail['kondisi']) : '-';
                
                $query_sub = "INSERT INTO tb_subrealisasi (
                    nmr_seri, warna, tujuan_up, up, exp, eco, jumlah, 
                    no_do, no_po, no_cont, ket_1, ket_2, shading, 
                    subplant, timbangan, kondisi, id_realisasi, created, updated
                ) VALUES (
                    '$nmr_seri', '$warna', '', $up, $exp, $eco, $jumlah,
                    '$no_sj', '$no_po', '$no_cont', '$ket_1', '$ket_2', '$shading',
                    '$subplant', '', '$kondisi', $id_realisasi, NOW(), NOW()
                )";
                
                mysqli_query($con, $query_sub);
            }
        }
        
        echo '<script>
            swal("Berhasil!", "Data realisasi berhasil diupdate", "success")
            .then(function() {
                window.location.href = "realisasi-pabrik.php";
            });
        </script>';
    } else {
        echo '<script>
            swal("Error!", "Gagal mengupdate data: ' . mysqli_error($con) . '", "error");
        </script>';
    }
}
?>

<div class="content-wrapper">
    <section class="content-header">
        <h1>Edit Realisasi Pabrik<small><?php echo $subtitle; ?></small></h1>
        <ol class="breadcrumb">
            <li><a href="#"><i class="fa fa-truck"></i> Realisasi</a></li>
            <li><a href="realisasi-pabrik.php">Daftar</a></li>
            <li class="active">Edit</li>
        </ol>
    </section>

    <section class="content">
        <div class="row">
            <div class="col-md-12">
                <div class="box box-warning">
                    <div class="box-header with-border">
                        <h3 class="box-title"><i class="fa fa-edit"></i> Edit Data Realisasi</h3>
                    </div>
                    <div class="box-body">
                        <form method="POST" action="" id="formRealisasi">
                            <!-- Hidden input untuk detail_data -->
                            <input type="hidden" id="detail_data" name="detail_data" value="">
                            
                            <!-- Row 1: Data Realisasi -->
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="alert alert-info">
                                        <i class="fa fa-info-circle"></i> Edit data realisasi di bawah ini
                                    </div>
                                </div>
                            </div>
                            
                            <div class="row">
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label>Nomor SJ <span class="text-danger">*</span></label>
                                        <input type="text" name="no_sj" id="no_sj" class="form-control" value="<?php echo htmlspecialchars($data_realisasi['nmr_sj']); ?>" readonly>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="row">
                                        <div class="col-xs-6">
                                            <div class="form-group">
                                                <label>Tanggal SJ</label>
                                                <input type="text" name="tanggal" id="tanggal" class="form-control datepicker" value="<?php echo date('d/m/Y', strtotime($data_realisasi['tanggal'])); ?>">
                                            </div>
                                        </div>
                                
                                        <div class="col-xs-6">
                                            <div class="form-group">
                                                <label>Tanggal Real</label>
                                                <input type="text" name="tanggal_real" id="tanggal-real" class="form-control datepicker" value="<?php echo date('d/m/Y', strtotime($data_realisasi['tanggal_real'])); ?>">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label>Plant</label>
                                        <input type="text" name="plant" id="plant" class="form-control" value="<?php echo htmlspecialchars($data_realisasi['plant']); ?>" readonly>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label>Ekspedisi</label>
                                        <input type="text" name="ekspedisi" id="ekspedisi" class="form-control" value="<?php echo htmlspecialchars($data_realisasi['ekspedisi']); ?>">
                                    </div>
                                </div>
                            </div>
                            
                            <div class="row">
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label>Tujuan <span class="text-danger">*</span></label>
                                        <select name="tujuan" id="tujuan" class="form-control" required>
                                            <option value="">-- Pilih Tujuan --</option>
                                            <option value="BLK" <?php echo ($data_realisasi['kd_customer'] != 0 && $data_realisasi['kd_customer'] != '0') ? 'selected' : ''; ?>>BLK</option>
                                            <option value="GUDANG" <?php echo ($data_realisasi['kd_customer'] == 0 || $data_realisasi['kd_customer'] == '0') ? 'selected' : ''; ?>>GUDANG</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label>Daerah <span class="text-danger">*</span></label>
                                        <select name="id_cabang" id="id_cabang" class="form-control select2-cabang" style="width:100%" required>
                                            <option value="">-- Pilih Daerah --</option>
                                            <?php
                                            $query_cabang = "SELECT id_cabang, kode_cabang, UPPER(nama_cabang) as nama_cabang_upper, nama_cabang FROM tbl_cabang ORDER BY nama_cabang ASC";
                                            $result_cabang = mysqli_query($con, $query_cabang);
                                            while($row_cabang = mysqli_fetch_assoc($result_cabang)) {
                                                $selected = (strtoupper($data_realisasi['tujuan']) == strtoupper($row_cabang['nama_cabang'])) ? 'selected' : '';
                                                echo '<option value="' . $row_cabang['id_cabang'] . '" ' . $selected . '>' . $row_cabang['kode_cabang'] . ' - ' . $row_cabang['nama_cabang'] . '</option>';
                                            }
                                            ?>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-3" id="customerWrapper" <?php echo ($data_realisasi['kd_customer'] == 0 || $data_realisasi['kd_customer'] == '0') ? 'style="display:none;"' : ''; ?>>
                                    <div class="form-group">
                                        <label>Customer <span class="text-danger" id="customerRequired">*</span></label>
                                        <select name="kd_customer" id="kd_customer" class="form-control select2-customer" style="width:100%">
                                            <option value="">-- Pilih Customer --</option>
                                            <?php
                                            $query_customer = "SELECT id_customer, nmr_customer, nama_customer, kode_cabang 
                                                              FROM tbl_customer 
                                                              ORDER BY nama_customer ASC";
                                            $result_customer = mysqli_query($con, $query_customer);
                                            while($row_customer = mysqli_fetch_assoc($result_customer)) {
                                                $selected = ($data_realisasi['kd_customer'] == $row_customer['id_customer']) ? 'selected' : '';
                                                echo '<option value="' . $row_customer['id_customer'] . '" ' . $selected . '>' . $row_customer['kode_cabang'] . ' - ' . $row_customer['nama_customer'] . '</option>';
                                            }
                                            ?>
                                        </select>
                                        <input type="hidden" name="nmr_customer" id="nmr_customer" value="<?php echo htmlspecialchars($data_realisasi['nmr_customer']); ?>">
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label>Tipe Kiriman<span class="text-danger">*</span></label>
                                        <select name="tipe_kendaraan" id="tipe_kendaraan" class="form-control" required>
                                            <option value="Loco" <?php echo ($data_realisasi['tipe_kendaraan'] == 'Loco') ? 'selected' : ''; ?>>Loco</option>
                                            <option value="Franco" <?php echo ($data_realisasi['tipe_kendaraan'] == 'Franco') ? 'selected' : ''; ?>>Franco</option>
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <hr>

                            <!-- Row 2: Detail Barang (Sub Realisasi) -->
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="box box-warning">
                                        <div class="box-header with-border">
                                            <h4 class="box-title"><i class="fa fa-list-alt"></i> Detail Barang (Sub Realisasi)</h4>
                                            <div class="box-tools pull-right">
                                                <span class="badge bg-green" id="totalItem"><?php echo count($data_sub); ?> Item</span>
                                                <button type="button" class="btn btn-sm btn-success" id="btnTambahRow">
                                                    <i class="fa fa-plus"></i> Tambah Baris
                                                </button>
                                            </div>
                                        </div>
                                        <div class="box-body">
                                            <div class="table-responsive">
                                                <table class="table table-bordered table-striped table-condensed" id="tableDetail">
                                                    <thead>
                                                        <tr>
                                                            <th style="width:3%;">No</th>
                                                            <th style="width:12%;">Nmr Seri</th>
                                                            <th style="width:12%;">Warna</th>
                                                            <th style="width:5%;">UP</th>
                                                            <th style="width:8%;">EXP</th>
                                                            <th style="width:8%;">ECO</th>
                                                            <th style="width:8%;">Jumlah</th>
                                                            <th style="width:8%;">No DO</th>
                                                            <th style="width:10%;">No PO</th>
                                                            <th style="width:8%;">No Cont</th>
                                                            <th style="width:8%;">Shading</th>
                                                            <th style="width:8%;">Ket 1</th>
                                                            <th style="width:8%;">Ket 2</th>
                                                            <th style="width:8%;">Sub Plant</th>
                                                            <th style="width:8%;">Kondisi</th>
                                                            <th style="width:5%;">Aksi</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody id="detailBody">
                                                        <?php if (count($data_sub) > 0) { ?>
                                                            <?php foreach ($data_sub as $index => $sub) { 
                                                                // Tentukan subplant letter untuk dropdown
                                                                $subplant_value = $sub['subplant'];
                                                                $subplant_letter = '';
                                                                if (is_numeric($subplant_value)) {
                                                                    $subplant_letter = '0';
                                                                } else {
                                                                    preg_match('/[A-Za-z]+/', $subplant_value, $matches);
                                                                    $subplant_letter = !empty($matches) ? strtoupper($matches[0]) : '';
                                                                }
                                                            ?>
                                                            <tr class="detail-row">
                                                                <td style="text-align:center;"><?php echo ($index + 1); ?></td>
                                                                <td>
                                                                    <select class="form-control input-sm select2-nmr nmr_seri" style="width:100%" data-selected="<?php echo htmlspecialchars($sub['nmr_seri']); ?>">
                                                                        <option value="">-- Pilih Nmr Seri --</option>
                                                                        <?php foreach ($data_barang as $barang) { ?>
                                                                            <option value="<?php echo $barang['nmr_seri']; ?>" <?php echo ($sub['nmr_seri'] == $barang['nmr_seri']) ? 'selected' : ''; ?>>
                                                                                <?php echo $barang['nmr_seri']; ?>
                                                                            </option>
                                                                        <?php } ?>
                                                                    </select>
                                                                </td>
                                                                <td>
                                                                    <select class="form-control input-sm select2-warna warna" style="width:100%" data-selected="<?php echo htmlspecialchars($sub['warna']); ?>">
                                                                        <option value="">-- Pilih Warna --</option>
                                                                        <?php foreach ($data_warna as $warna) { 
                                                                            $warna_upper = strtoupper($warna['nama_warna']);
                                                                        ?>
                                                                            <option value="<?php echo $warna_upper; ?>" <?php echo ($sub['warna'] == $warna_upper) ? 'selected' : ''; ?>>
                                                                                <?php echo $warna_upper; ?>
                                                                            </option>
                                                                        <?php } ?>
                                                                    </select>
                                                                </td>
                                                                <td><input type="number" class="form-control input-sm up" value="<?php echo $sub['up']; ?>"></td>
                                                                <td><input type="number" class="form-control input-sm exp" value="<?php echo $sub['exp']; ?>" step="0.01"></td>
                                                                <td><input type="number" class="form-control input-sm eco" value="<?php echo $sub['eco']; ?>" step="0.01"></td>
                                                                <td><input type="number" class="form-control input-sm jumlah" value="<?php echo $sub['jumlah']; ?>" step="0.01"></td>
                                                                <td><input type="text" class="form-control input-sm no_do" value="<?php echo htmlspecialchars($sub['no_do']); ?>"></td>
                                                                <td><input type="text" class="form-control input-sm no_po" value="<?php echo htmlspecialchars($sub['no_po']); ?>"></td>
                                                                <td><input type="text" class="form-control input-sm no_cont" value="<?php echo htmlspecialchars($sub['no_cont']); ?>"></td>
                                                                <td><input type="text" class="form-control input-sm shading" value="<?php echo htmlspecialchars($sub['shading']); ?>"></td>
                                                                <td><input type="text" class="form-control input-sm ket_1" value="<?php echo $sub['ket_1']; ?>"></td>
                                                                <td><input type="text" class="form-control input-sm ket_2" value="<?php echo $sub['ket_2']; ?>"></td>
                                                                <td>
                                                                    <select class="form-control input-sm subplant">
                                                                        <option value="0" <?php echo ($subplant_letter == '0') ? 'selected' : ''; ?>>0</option>
                                                                        <option value="A" <?php echo ($subplant_letter == 'A') ? 'selected' : ''; ?>>A</option>
                                                                        <option value="B" <?php echo ($subplant_letter == 'B') ? 'selected' : ''; ?>>B</option>
                                                                        <option value="C" <?php echo ($subplant_letter == 'C') ? 'selected' : ''; ?>>C</option>
                                                                        <option value="D" <?php echo ($subplant_letter == 'D') ? 'selected' : ''; ?>>D</option>
                                                                        <option value="E" <?php echo ($subplant_letter == 'E') ? 'selected' : ''; ?>>E</option>
                                                                    </select>
                                                                </td>
                                                                <td>
                                                                    <select class="form-control input-sm kondisi">
                                                                        <option value="Baik" <?php echo ($sub['kondisi'] == 'Baik') ? 'selected' : ''; ?>>Baik</option>
                                                                        <option value="Rusak" <?php echo ($sub['kondisi'] == 'Rusak') ? 'selected' : ''; ?>>Rusak</option>
                                                                        <option value="-" <?php echo ($sub['kondisi'] == '-') ? 'selected' : ''; ?>>-</option>
                                                                    </select>
                                                                </td>
                                                                <td>
                                                                    <button type="button" class="btn btn-sm btn-danger hapus-row">
                                                                        <i class="fa fa-trash"></i>
                                                                    </button>
                                                                </td>
                                                            </tr>
                                                            <?php } ?>
                                                        <?php } else { ?>
                                                            <tr id="emptyRow">
                                                                <td colspan="14" class="text-center text-muted">
                                                                    <i class="fa fa-inbox"></i> Tidak ada detail barang. Klik "Tambah Baris" untuk menambahkan.
                                                                </td>
                                                            </tr>
                                                        <?php } ?>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Tombol Submit -->
                            <div class="row">
                                <div class="col-md-12">
                                    <hr>
                                    <div class="form-group">
                                        <button type="submit" name="submit" class="btn btn-warning btn-lg" id="btnSubmit">
                                            <i class="fa fa-save"></i> Update Realisasi
                                        </button>
                                        <a href="realisasi-pabrik.php" class="btn btn-default btn-lg">
                                            <i class="fa fa-arrow-left"></i> Kembali
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
<!-- Select2 CSS & JS -->
<link href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/css/select2.min.css" rel="stylesheet" />
<script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/js/select2.min.js"></script>
<!-- Datepicker -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.9.0/css/bootstrap-datepicker.min.css">
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.9.0/js/bootstrap-datepicker.min.js"></script>

<script type="text/javascript">
$(document).ready(function() {
    
    // ========== FUNGSI AUTO-CALCULATE JUMLAH ==========
    function calculateJumlah(row) {
        var exp = parseFloat(row.find('.exp').val()) || 0;
        var eco = parseFloat(row.find('.eco').val()) || 0;
        var jumlah = exp + eco;
        row.find('.jumlah').val(Math.round(jumlah));
    }
    
    $(document).on('input', '.exp, .eco', function() {
        var row = $(this).closest('tr');
        calculateJumlah(row);
    });
    
    $(document).on('change', '.exp, .eco', function() {
        var row = $(this).closest('tr');
        calculateJumlah(row);
    });
    
    // ========== FUNGSI INIT SELECT2 ==========
    function initSelect2Nmr(selector) {
        $(selector).each(function() {
            var $select = $(this);
            if ($select.hasClass('select2-hidden-accessible')) {
                $select.select2('destroy');
            }
            
            $select.select2({
                placeholder: '-- Pilih Nmr Seri --',
                allowClear: true,
                width: 'resolve',
                dropdownParent: $('body'),
                ajax: {
                    url: '<?php echo $BaseUrl; ?>/realisasi_pabrik_ajax.php',
                    dataType: 'json',
                    delay: 300,
                    data: function(params) {
                        return {
                            action: 'get_barang_list',
                            q: params.term || ''
                        };
                    },
                    processResults: function(data) {
                        return {
                            results: data.items || []
                        };
                    },
                    cache: true
                },
                minimumInputLength: 0,
                language: {
                    noResults: function() {
                        return 'Tidak ada data nmr seri';
                    }
                },
                dropdownCssClass: 'select2-dropdown-tabel'
            });
        });
    }
    
    function initSelect2Warna(selector) {
        $(selector).each(function() {
            var $select = $(this);
            if ($select.hasClass('select2-hidden-accessible')) {
                $select.select2('destroy');
            }
            
            $select.select2({
                placeholder: '-- Pilih Warna --',
                allowClear: true,
                width: 'resolve',
                dropdownParent: $('body'),
                ajax: {
                    url: '<?php echo $BaseUrl; ?>/realisasi_pabrik_ajax.php',
                    dataType: 'json',
                    delay: 300,
                    data: function(params) {
                        return {
                            action: 'get_warna_list',
                            q: params.term || ''
                        };
                    },
                    processResults: function(data) {
                        return {
                            results: data.items || []
                        };
                    },
                    cache: true
                },
                minimumInputLength: 0,
                language: {
                    noResults: function() {
                        return 'Tidak ada data warna';
                    }
                },
                dropdownCssClass: 'select2-dropdown-tabel'
            });
        });
    }
    
    function initSelect2Cabang() {
        $('.select2-cabang').select2({
            placeholder: '-- Pilih Cabang --',
            allowClear: true,
            width: '100%',
            language: {
                noResults: function() {
                    return 'Tidak ada data cabang';
                }
            }
        });
    }
    
    function initSelect2Customer() {
        $('.select2-customer').select2({
            placeholder: '-- Pilih Customer --',
            allowClear: true,
            width: '100%',
            language: {
                noResults: function() {
                    return 'Tidak ada data customer';
                }
            }
        });
    }
    
    // ========== FUNGSI SET VALUE AWAL (HANYA SEKALI) ==========
    function setInitialSelect2Value(selector) {
        $(selector).each(function() {
            var $select = $(this);
            var val = $select.data('selected');
            
            if (val && val !== '' && val !== 'NULL' && val !== null && val !== 'undefined') {
                var exists = $select.find('option[value="' + val + '"]').length > 0;
                if (!exists) {
                    var newOption = new Option(val, val, true, true);
                    $select.append(newOption);
                }
                $select.val(val).trigger('change');
            } else {
                $select.val('').trigger('change');
            }
        });
    }
    
    // ========== INISIALISASI AWAL ==========
    initSelect2Nmr('.select2-nmr');
    initSelect2Warna('.select2-warna');
    initSelect2Cabang();
    initSelect2Customer();
    
    // ========== SET VALUE AWAL (HANYA SEKALI) ==========
    setTimeout(function() {
        setInitialSelect2Value('.select2-nmr');
        setInitialSelect2Value('.select2-warna');
    }, 300);
    
    // ========== EVENT UNTUK SELECT2 NMR SERI ==========
    // Event ketika user memilih dari hasil pencarian (search)
    $(document).on('select2:select', '.select2-nmr', function(e) {
        var selectedValue = e.params.data.id;
        var $row = $(this).closest('tr');
        console.log('Nmr Seri terpilih: ' + selectedValue);
        
        // ========== HAPUS data-selected AGAR TIDAK KEMBALI ==========
        $(this).removeAttr('data-selected');
        
        calculateJumlah($row);
    });
    
    // Event ketika value berubah (termasuk dari keyboard)
    $(document).on('change', '.select2-nmr', function() {
        var $row = $(this).closest('tr');
        var selectedValue = $(this).val();
        console.log('Nmr Seri berubah: ' + selectedValue);
        
        // ========== HAPUS data-selected AGAR TIDAK KEMBALI ==========
        $(this).removeAttr('data-selected');
        
        calculateJumlah($row);
    });
    
    // ========== EVENT UNTUK SELECT2 WARNA ==========
    $(document).on('select2:select', '.select2-warna', function(e) {
        var selectedValue = e.params.data.id;
        var $row = $(this).closest('tr');
        console.log('Warna terpilih: ' + selectedValue);
        
        // ========== HAPUS data-selected AGAR TIDAK KEMBALI ==========
        $(this).removeAttr('data-selected');
        
        calculateJumlah($row);
    });
    
    $(document).on('change', '.select2-warna', function() {
        var $row = $(this).closest('tr');
        var selectedValue = $(this).val();
        console.log('Warna berubah: ' + selectedValue);
        
        // ========== HAPUS data-selected AGAR TIDAK KEMBALI ==========
        $(this).removeAttr('data-selected');
        
        calculateJumlah($row);
    });
    
    // ========== FUNGSI TAMBAH BARIS ==========
    function addNewRow(no_sj) {
        $('#emptyRow').remove();
        var rowCount = $('#detailBody .detail-row').length + 1;
        
        var html = '<tr class="detail-row">';
        html += '<td style="text-align:center;">' + rowCount + '</td>';
        html += '<td><select class="form-control input-sm select2-nmr nmr_seri" style="width:100%"><option value="">-- Pilih Nmr Seri --</option></select></td>';
        html += '<td><select class="form-control input-sm select2-warna warna" style="width:100%"><option value="">-- Pilih Warna --</option></select></td>';
        html += '<td><input type="number" class="form-control input-sm up" value="0"></td>';
        html += '<td><input type="number" class="form-control input-sm exp" value="0" step="0.01"></td>';
        html += '<td><input type="number" class="form-control input-sm eco" value="0" step="0.01"></td>';
        html += '<td><input type="number" class="form-control input-sm jumlah" value="0" readonly style="background:#f0f0f0;font-weight:bold;"></td>';
        html += '<td><input type="text" class="form-control input-sm no_do" value="' + (no_sj || '') + '"></td>';
        html += '<td><input type="text" class="form-control input-sm no_po" value=""></td>';
        html += '<td><input type="text" class="form-control input-sm no_cont" value=""></td>';
        html += '<td><input type="text" class="form-control input-sm shading" value=""></td>';
        html += '<td><input type="text" class="form-control input-sm ket_1" value=""></td>';
        html += '<td><input type="text" class="form-control input-sm ket_2" value=""></td>';
        html += '<td><select class="form-control input-sm subplant"><option value="0">0</option><option value="A">A</option><option value="B">B</option><option value="C">C</option><option value="D">D</option><option value="E">E</option></select></td>';
        html += '<td><select class="form-control input-sm kondisi"><option value="-">-</option><option value="Baik">Baik</option><option value="Rusak">Rusak</option></select></td>';
        html += '<td><button type="button" class="btn btn-sm btn-danger hapus-row"><i class="fa fa-trash"></i></button></td>';
        html += '</tr>';
        
        $('#detailBody').append(html);
        
        initSelect2Nmr('.select2-nmr:last');
        initSelect2Warna('.select2-warna:last');
        
        updateTotalItem();
        updateRowNumbers();
    }
    
    // ========== FUNGSI LAINNYA ==========
    // Event change tujuan
    $('#tujuan').change(function() {
        var tujuan = $(this).val();
        if (tujuan === 'BLK') {
            $('#customerWrapper').show();
            $('#kd_customer').prop('required', true);
            $('#customerRequired').show();
        } else if (tujuan === 'GUDANG') {
            $('#customerWrapper').hide();
            $('#kd_customer').prop('required', false);
            $('#customerRequired').hide();
            $('#kd_customer').val('');
            $('#nmr_customer').val('');
            $('#kd_customer').trigger('change');
        } else {
            $('#customerWrapper').hide();
            $('#kd_customer').prop('required', false);
            $('#customerRequired').hide();
        }
    });
    
    $('#id_cabang').change(function() {
        var id_cabang = $(this).val();
        var tujuan = $('#tujuan').val();
        if (id_cabang && tujuan === 'BLK') {
            loadCustomer(id_cabang);
        }
    });
    
    function loadCustomer(id_cabang) {
        $.ajax({
            type: 'POST',
            url: '<?php echo $BaseUrl; ?>/realisasi_pabrik_ajax.php',
            data: {
                action: 'get_customer_by_cabang',
                id_cabang: id_cabang
            },
            dataType: 'json',
            success: function(response) {
                if (response.success) {
                    var options = '<option value="">-- Pilih Customer --</option>';
                    var currentCustomer = '<?php echo $data_realisasi['kd_customer']; ?>';
                    $.each(response.data, function(index, customer) {
                        var selected = (customer.id_customer == currentCustomer) ? 'selected' : '';
                        options += '<option value="' + customer.id_customer + '" ' + selected + '>' + 
                                  customer.kode_cabang + ' - ' + customer.nama_customer + 
                                  '</option>';
                    });
                    $('#kd_customer').html(options);
                    $('#kd_customer').prop('disabled', false);
                    $('#kd_customer').trigger('change');
                } else {
                    $('#kd_customer').html('<option value="">-- Tidak ada customer --</option>');
                    $('#kd_customer').prop('disabled', true);
                    $('#kd_customer').trigger('change');
                }
            },
            error: function() {
                alert('Gagal memuat data customer');
            }
        });
    }
    
    $('#kd_customer').change(function() {
        var id_customer = $(this).val();
        if (id_customer) {
            $.ajax({
                type: 'POST',
                url: '<?php echo $BaseUrl; ?>/realisasi_pabrik_ajax.php',
                data: {
                    action: 'get_customer_detail',
                    id_customer: id_customer
                },
                dataType: 'json',
                success: function(response) {
                    if (response.success) {
                        $('#nmr_customer').val(response.data.nmr_customer);
                    }
                },
                error: function() {
                    alert('Gagal memuat detail customer');
                }
            });
        } else {
            $('#nmr_customer').val('');
        }
    });
    
    if ($('#tujuan').val() === 'BLK') {
        var id_cabang = $('#id_cabang').val();
        if (id_cabang) {
            loadCustomer(id_cabang);
        }
    }
    
    if ($('#tujuan').val() === 'GUDANG') {
        $('#customerWrapper').hide();
        $('#customerRequired').hide();
        $('#kd_customer').prop('required', false);
    }
    
    function updateTotalItem() {
        var count = $('#detailBody .detail-row').length;
        $('#totalItem').text(count + ' Item');
        if (count === 0) {
            $('#detailBody').html('<tr id="emptyRow"><td colspan="16" class="text-center text-muted"><i class="fa fa-inbox"></i> Tidak ada detail barang. Klik "Tambah Baris" untuk menambahkan.</td></tr>');
        }
    }
    
    function updateRowNumbers() {
        $('#detailBody .detail-row').each(function(index) {
            $(this).find('td:first').text(index + 1);
        });
    }
    
    function getDetailData() {
        var details = [];
        $('#detailBody .detail-row').each(function() {
            var row = $(this);
            details.push({
                nmr_seri: row.find('.nmr_seri').val(),
                warna: row.find('.warna').val(),
                up: row.find('.up').val(),
                exp: row.find('.exp').val(),
                eco: row.find('.eco').val(),
                jumlah: row.find('.jumlah').val(),
                no_do: row.find('.no_do').val(),
                no_po: row.find('.no_po').val(),
                no_cont: row.find('.no_cont').val(),
                shading: row.find('.shading').val(),
                ket_1: row.find('.ket_1').val(),
                ket_2: row.find('.ket_2').val(),
                subplant: row.find('.subplant').val(),
                kondisi: row.find('.kondisi').val(),
            });
        });
        return details;
    }
    
    $('#formRealisasi').on('submit', function(e) {
        $('#detailBody .detail-row').each(function() {
            calculateJumlah($(this));
        });
        
        var details = getDetailData();
        if (details.length === 0) {
            e.preventDefault();
            swal('Peringatan!', 'Tidak ada detail barang!', 'warning');
            return false;
        }
        $('#detail_data').val(JSON.stringify(details));
        return true;
    });
    
    $('#btnTambahRow').click(function() {
        var no_sj = $('#no_sj').val().trim();
        addNewRow(no_sj);
    });
    
    $(document).on('click', '.hapus-row', function() {
        var row = $(this).closest('tr');
        swal({
            title: "Hapus item?",
            text: "Data ini akan dihapus dari daftar",
            icon: "warning",
            buttons: ["Batal", "Ya, Hapus!"],
            dangerMode: true,
        }).then((willDelete) => {
            if (willDelete) {
                row.remove();
                updateTotalItem();
                updateRowNumbers();
            }
        });
    });
    
    $('.datepicker').datepicker({
        format: 'dd/mm/yyyy',
        autoclose: true,
        todayHighlight: true
    });
    
});
</script>

<style>
    .table-condensed > thead > tr > th,
    .table-condensed > tbody > tr > td {
        padding: 5px;
        vertical-align: middle;
    }
    .table-condensed > thead > tr > th {
        background: #f3ee7c;
        text-align: center;
        font-size: 11px;
    }
    .box-warning .box-header {
        background: #f39c12;
        color: white;
    }
    .text-danger {
        color: red;
    }
    .badge {
        font-size: 14px;
        padding: 5px 12px;
    }
    .bg-green {
        background-color: #28a745;
        color: white;
    }
    .alert-info {
        background-color: #d9edf7;
        border-color: #bce8f1;
        color: #31708f;
    }
    
    /* ========== STYLING TABEL DENGAN SELECT2 ========== */
    .table-responsive {
        overflow-x: auto !important;
        overflow-y: visible !important;
    }
    
    .table {
        overflow: visible !important;
    }
    
    .detail-row td {
        padding: 2px 3px !important;
        vertical-align: middle !important;
        min-width: 50px !important;
        max-width: 200px !important;
    }
    
    .detail-row .input-sm {
        height: 28px !important;
        padding: 2px 5px !important;
        font-size: 11px !important;
        border-radius: 3px !important;
        width: 100% !important;
        min-width: 50px !important;
        box-sizing: border-box !important;
        border: 1px solid #d2d6de !important;
    }
    
    .detail-row .input-sm:focus {
        border-color: #3c8dbc !important;
        outline: none !important;
        box-shadow: 0 0 5px rgba(60, 141, 188, 0.3) !important;
    }
    
    /* Select2 di dalam tabel */
    .detail-row .select2-container {
        min-width: 100px !important;
        max-width: 200px !important;
        display: block !important;
    }
    
    .detail-row .select2-container--default .select2-selection--single {
        height: 28px !important;
        padding: 0 !important;
        font-size: 11px !important;
        border-radius: 3px !important;
        border: 1px solid #d2d6de !important;
        background: #fff !important;
    }
    
    .detail-row .select2-container--default .select2-selection--single .select2-selection__rendered {
        line-height: 26px !important;
        font-size: 11px !important;
        padding-left: 5px !important;
        padding-right: 20px !important;
        white-space: nowrap !important;
        overflow: hidden !important;
        text-overflow: ellipsis !important;
        color: #333 !important;
    }
    
    .detail-row .select2-container--default .select2-selection--single .select2-selection__arrow {
        height: 26px !important;
        right: 3px !important;
    }
    
    .detail-row .select2-container--default .select2-selection--single .select2-selection__arrow b {
        border-color: #888 transparent transparent transparent !important;
        border-width: 4px 4px 0 4px !important;
    }
    
    /* Dropdown yang keluar dari tabel */
    .select2-dropdown-tabel {
        min-width: 200px !important;
        max-width: 350px !important;
        border: 1px solid #d2d6de !important;
        border-radius: 4px !important;
        box-shadow: 0 2px 10px rgba(0,0,0,0.15) !important;
        z-index: 9999 !important;
    }
    
    .select2-dropdown-tabel .select2-results__option {
        padding: 6px 10px !important;
        font-size: 12px !important;
        white-space: nowrap !important;
        overflow: hidden !important;
        text-overflow: ellipsis !important;
    }
    
    .select2-dropdown-tabel .select2-results__option--highlighted {
        background: #3c8dbc !important;
        color: #fff !important;
    }
    
    .select2-dropdown-tabel .select2-search__field {
        padding: 4px 8px !important;
        font-size: 12px !important;
        border: 1px solid #d2d6de !important;
        border-radius: 3px !important;
        min-height: 30px !important;
        width: 100% !important;
        box-sizing: border-box !important;
    }
    
    .select2-dropdown-tabel .select2-search {
        padding: 4px 6px !important;
    }
    
    /* Agar dropdown tidak terpotong */
    .select2-container--open {
        z-index: 9999 !important;
    }
    
    /* Fix untuk input number */
    .detail-row input[type="number"] {
        -moz-appearance: textfield;
    }
    
    .detail-row input[type="number"]::-webkit-inner-spin-button,
    .detail-row input[type="number"]::-webkit-outer-spin-button {
        -webkit-appearance: none;
        margin: 0;
    }
    
    /* Custom no results message */
    .select2-results__option--no-results {
        color: #999 !important;
        font-style: italic !important;
        padding: 8px 10px !important;
    }
    
    /* Responsif untuk mobile */
    @media (max-width: 768px) {
        .detail-row td {
            min-width: 40px !important;
            max-width: 120px !important;
        }
        .detail-row .select2-container {
            min-width: 80px !important;
            max-width: 120px !important;
        }
        .select2-dropdown-tabel {
            max-width: 280px !important;
            min-width: 180px !important;
        }
    }
</style>