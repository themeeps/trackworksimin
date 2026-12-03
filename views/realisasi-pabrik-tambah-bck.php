<?php
if (!defined('website')) {include("index.php");die();}

// Handle submit form
if (isset($_POST['submit'])) {
    // ========== HAPUS PREFIX BJK- DARI NO SJ UNTUK DISIMPAN ==========
    $no_sj_raw = mysqli_real_escape_string($con, $_POST['no_sj']);
    $no_sj = preg_replace('/^BJK-/i', '', $no_sj_raw);
    $no_sj = strtoupper(trim($no_sj));
    
    $tanggal      = mysqli_real_escape_string($con, $_POST['tanggal']);
    $tanggal_real = mysqli_real_escape_string($con, $_POST['tanggal_real']);
    $tujuan = mysqli_real_escape_string($con, $_POST['tujuan']); // BLK atau GUDANG
    $id_cabang = mysqli_real_escape_string($con, $_POST['id_cabang']);
    
    // ========== AMBIL NAMA CABANG DARI ID CABANG ==========
    $query_cabang = "SELECT UPPER(nama_cabang) as nama_cabang FROM tbl_cabang WHERE id_cabang = '$id_cabang'";
    $result_cabang = mysqli_query($con, $query_cabang);
    $data_cabang = mysqli_fetch_assoc($result_cabang);
    $nama_cabang = $data_cabang ? $data_cabang['nama_cabang'] : '';
    
    // ========== CEK APAKAH SJ SUDAH PERNAH DIINPUT (TANPA BJK-) ==========
    $cek_sj = mysqli_query($con, "SELECT COUNT(*) as total FROM tb_realisasi WHERE nmr_sj = '$no_sj'");
    $data_cek = mysqli_fetch_assoc($cek_sj);
    
    if ($data_cek['total'] > 0) {
        echo '<script>
            swal("Peringatan!", "Nomor SJ ' . $no_sj . ' sudah pernah diinput!", "warning")
            .then(function() {
                window.location.href = "realisasi-pabrik.php";
            });
        </script>';
        exit;
    }
    
    // Jika tujuan GUDANG, set kd_customer dan nmr_customer menjadi 0 dan 999999
    if ($tujuan == 'GUDANG') {
        $kd_customer = 0;
        $nmr_customer = '999999';
    } else {
        $kd_customer = isset($_POST['kd_customer']) ? mysqli_real_escape_string($con, $_POST['kd_customer']) : 0;
        $nmr_customer = isset($_POST['nmr_customer']) ? mysqli_real_escape_string($con, $_POST['nmr_customer']) : '';
    }
    
    $ekspedisi = mysqli_real_escape_string($con, $_POST['ekspedisi']);
    $username = $_SESSION['userapp'];
    $plant = mysqli_real_escape_string($con, $_POST['plant']);
    $tipe_kendaraan = mysqli_real_escape_string($con, $_POST['tipe_kendaraan']);
    $detail_data = json_decode($_POST['detail_data'], true);
    
    $tgl_new = explode("/",$tanggal);
    $tgl_sj = $tgl_new[2]."-".$tgl_new[1]."-".$tgl_new[0];
    
    $tgl_new_real = explode("/",$tanggal_real);
    $tgl_real = $tgl_new_real[2]."-".$tgl_new_real[1]."-".$tgl_new_real[0];
    
    // ========== INSERT KE TB_REALISASI (TANPA BJK-) ==========
    $query_insert = "INSERT INTO tb_realisasi (
        tanggal, tanggal_real, tujuan, kd_customer, nmr_customer, nmr_sj, 
        ekspedisi, username, plant, tipe_kendaraan, created, updated
    ) VALUES (
        '$tgl_sj', '$tgl_real', '$nama_cabang', " . ($kd_customer ? "'$kd_customer'" : "NULL") . ", " . ($nmr_customer ? "'$nmr_customer'" : "NULL") . ", '$no_sj',
        '$ekspedisi', '$username', '$plant', '$tipe_kendaraan', NOW(), NOW()
    )";
    
    if (mysqli_query($con, $query_insert)) {
        $id_realisasi = mysqli_insert_id($con);
        
        // Insert ke tb_subrealisasi
        if (!empty($detail_data) && is_array($detail_data)) {
            foreach ($detail_data as $key => $detail) {
                // Ambil data dari detail - sesuai dengan field di form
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
                $subplant = isset($detail['subplant']) ? mysqli_real_escape_string($con, $detail['subplant']) : '';
                $kondisi = isset($detail['kondisi']) ? mysqli_real_escape_string($con, $detail['kondisi']) : '-';
                $ket_1 = isset($detail['ket_1']) ? mysqli_real_escape_string($con, $detail['ket_1']) : '';
                $ket_2 = isset($detail['ket_2']) ? mysqli_real_escape_string($con, $detail['ket_2']) : '';
                
                $query_sub = "INSERT INTO tb_subrealisasi (
                    nmr_seri, warna, tujuan_up, up, exp, eco, jumlah, 
                    no_do, no_po, no_cont, ket_1, ket_2, shading, 
                    subplant, timbangan, kondisi, id_realisasi, created, updated
                ) VALUES (
                    '$nmr_seri', '$warna', '', $up, $exp, $eco, $jumlah,
                    '$no_sj', '$no_po', '$no_cont', '$ket_1', '$ket_2', '$shading',
                    '$subplant', '', '$kondisi', $id_realisasi, NOW(), NOW()
                )";
                
                if (!mysqli_query($con, $query_sub)) {
                    echo '<script>
                        swal("Error!", "Gagal menyimpan detail barang ke-' . ($key + 1) . ': ' . mysqli_error($con) . '", "error");
                    </script>';
                    exit;
                }
            }
        }
        
        echo '<script>
            swal("Berhasil!", "Data realisasi berhasil disimpan", "success")
            .then(function() {
                window.location.href = "realisasi-pabrik.php";
            });
        </script>';
    } else {
        echo '<script>
            swal("Error!", "Gagal menyimpan data: ' . mysqli_error($con) . '", "error");
        </script>';
    }
}
?>
<div class="content-wrapper">
    <section class="content-header">
        <h1>Tambah Realisasi Pabrik<small><?php echo $subtitle; ?></small></h1>
        <ol class="breadcrumb">
            <li><a href="#"><i class="fa fa-truck"></i> Realisasi</a></li>
            <li class="active">Tambah</li>
        </ol>
    </section>

    <section class="content">
        <div class="row">
            <div class="col-md-12">
                <div class="box box-success">
                    <div class="box-header with-border">
                        <h3 class="box-title"><i class="fa fa-plus"></i> Tambah Data Realisasi</h3>
                    </div>
                    <div class="box-body">
                        <form method="POST" action="" id="formRealisasi">
                            <!-- Hidden input untuk detail_data -->
                            <input type="hidden" id="detail_data" name="detail_data" value="">
                            
                            <!-- Row 1: Cari SJ -->
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="alert alert-info">
                                        <i class="fa fa-info-circle"></i> Masukkan Nomor SJ untuk mencari data otomatis
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-8">
                                    <div class="form-group">
                                        <label>Nomor SJ <span class="text-danger">*</span></label>
                                        <div class="input-group">
                                            <input type="text" name="no_sj" id="no_sj" class="form-control" placeholder="Masukkan Nomor SJ" onkeyup="this.value = this.value.toUpperCase()" required>
                                            <span class="input-group-btn">
                                                <button type="button" id="btnCari" class="btn btn-primary">
                                                    <i class="fa fa-search"></i> Cari
                                                </button>
                                            </span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label>&nbsp;</label>
                                        <div id="loadingInfo" style="display:none;padding-top:8px;">
                                            <i class="fa fa-spinner fa-spin"></i> Mencari data...
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <hr>

                            <!-- Row 2: Data Realisasi (muncul setelah cari) -->
                            <div id="dataRealisasi" style="display:none;">
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="box box-info">
                                            <div class="box-header with-border">
                                                <h4 class="box-title"><i class="fa fa-truck"></i> Data Realisasi</h4>
                                            </div>
                                            <div class="box-body">
                                                <div class="row">
                                                    <div class="col-md-4">
                                                        <div class="row">
                                                            <div class="col-xs-6">
                                                                <div class="form-group">
                                                                    <label>Tanggal SJ</label>
                                                                    <input type="text" name="tanggal" id="tanggal" class="form-control" readonly>
                                                                    <input type="hidden" name="tanggal_hidden" id="tanggal_hidden">
                                                                </div>
                                                            </div>
                                                    
                                                            <div class="col-xs-6">
                                                                <div class="form-group">
                                                                    <label>Tanggal Real</label>
                                                                    <input type="text" name="tanggal_real" id="tanggal-real" class="form-control datepicker">
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <div class="form-group">
                                                            <label>Tujuan <span class="text-danger">*</span></label>
                                                            <select name="tujuan" id="tujuan" class="form-control" required>
                                                                <option value="">-- Pilih Tujuan --</option>
                                                                <option value="BLK">BLK</option>
                                                                <option value="GUDANG">GUDANG</option>
                                                            </select>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <div class="form-group">
                                                            <label>Daerah <span class="text-danger">*</span></label>
                                                            <select name="id_cabang" id="id_cabang" class="form-control select2-cabang" style="width:100%" required>
                                                                <option value="">-- Pilih Daerah --</option>
                                                                <?php
                                                                $query_cabang = "SELECT id_cabang, kode_cabang, UPPER(nama_cabang) as nama_cabang_upper, nama_cabang FROM tbl_cabang ORDER BY nama_cabang ASC";
                                                                $result_cabang = mysqli_query($con, $query_cabang);
                                                                while($row_cabang = mysqli_fetch_assoc($result_cabang)) {
                                                                    echo '<option value="' . $row_cabang['id_cabang'] . '">' . $row_cabang['kode_cabang'] . ' - ' . $row_cabang['nama_cabang'] . '</option>';
                                                                }
                                                                ?>
                                                            </select>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="col-md-4" id="customerWrapper">
                                                        <div class="form-group">
                                                            <label>Customer <span class="text-danger" id="customerRequired">*</span></label>
                                                            <select name="kd_customer" id="kd_customer" class="form-control select2-customer" style="width:100%">
                                                                <option value="">-- Pilih Customer --</option>
                                                            </select>
                                                            <input type="hidden" name="nmr_customer" id="nmr_customer">
                                                            <input type="hidden" name="nm_customer" id="nm_customer">
                                                        </div>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <div class="form-group">
                                                            <label>Ekspedisi</label>
                                                            <input type="text" name="ekspedisi" id="ekspedisi" class="form-control">
                                                        </div>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <div class="form-group">
                                                            <label>Plant</label>
                                                            <input type="text" name="plant" id="plant" class="form-control" readonly>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <div class="form-group">
                                                            <label>Tipe Kiriman <span class="text-danger">*</span></label>
                                                            <select name="tipe_kendaraan" id="tipe_kendaraan" class="form-control" required>
                                                                <option value="Franco">Franco</option>
                                                                <option value="Loco">Loco</option>
                                                            </select>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Row 3: Detail Barang (Sub Realisasi) -->
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="box box-warning">
                                            <div class="box-header with-border">
                                                <h4 class="box-title"><i class="fa fa-list-alt"></i> Detail Barang (Sub Realisasi)</h4>
                                                <div class="box-tools pull-right">
                                                    <span class="badge bg-green" id="totalItem">0 Item</span>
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
                                                            <tr id="emptyRow">
                                                                <td colspan="16" class="text-center text-muted">
                                                                    <i class="fa fa-inbox"></i> Silahkan cari nomor SJ terlebih dahulu, atau klik "Tambah Baris" untuk menambahkan manual.
                                                                </td>
                                                            </tr>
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
                                            <button type="submit" name="submit" class="btn btn-success btn-lg" id="btnSubmit">
                                                <i class="fa fa-save"></i> Simpan Realisasi
                                            </button>
                                            <a href="realisasi-pabrik.php" class="btn btn-default btn-lg">
                                                <i class="fa fa-arrow-left"></i> Kembali
                                            </a>
                                        </div>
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
    
    // ========== FUNGSI INIT SELECT2 DENGAN AJAX ==========
    function initSelect2Nmr(selector) {
        $(selector).select2({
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
    }
    
    function initSelect2Warna(selector) {
        $(selector).select2({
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
    
    function initAllSelect2() {
        initSelect2Nmr('.select2-nmr');
        initSelect2Warna('.select2-warna');
        initSelect2Cabang();
        initSelect2Customer();
    }
    
    // Event change tujuan
    $('#tujuan').change(function() {
        var tujuan = $(this).val();
        if (tujuan === 'BLK') {
            $('#customerWrapper').show();
            $('#kd_customer').prop('required', true);
            $('#customerRequired').show();
            var id_cabang = $('#id_cabang').val();
            if (id_cabang) {
                loadCustomer(id_cabang);
            }
        } else if (tujuan === 'GUDANG') {
            $('#customerWrapper').hide();
            $('#kd_customer').prop('required', false);
            $('#customerRequired').hide();
            $('#kd_customer').html('<option value="">-- Pilih Customer --</option>');
            $('#kd_customer').prop('disabled', true);
            $('#nmr_customer').val('');
            $('#nm_customer').val('');
        } else {
            $('#customerWrapper').hide();
            $('#kd_customer').prop('required', false);
            $('#customerRequired').hide();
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
                    $.each(response.data, function(index, customer) {
                        options += '<option value="' + customer.id_customer + '">' + 
                                  customer.kode_cabang + ' - ' + customer.nama_customer + 
                                  '</option>';
                    });
                    $('#kd_customer').html(options);
                    $('#kd_customer').prop('disabled', false);
                    $('#kd_customer').trigger('change');
                } else {
                    $('#kd_customer').html('<option value="">-- Tidak ada customer --</option>');
                    $('#kd_customer').prop('disabled', true);
                }
            },
            error: function() {
                alert('Gagal memuat data customer');
            }
        });
    }
    
    $('#id_cabang').change(function() {
        var id_cabang = $(this).val();
        var tujuan = $('#tujuan').val();
        
        if (id_cabang && tujuan === 'BLK') {
            loadCustomer(id_cabang);
        } else if (id_cabang && tujuan !== 'BLK') {
            $('#kd_customer').html('<option value="">-- Pilih Customer --</option>');
            $('#kd_customer').prop('disabled', true);
        } else {
            $('#kd_customer').html('<option value="">-- Pilih Customer --</option>');
            $('#kd_customer').prop('disabled', true);
        }
        $('#nmr_customer').val('');
        $('#nm_customer').val('');
    });
    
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
                        $('#nm_customer').val(response.data.nama_customer);
                    }
                },
                error: function() {
                    alert('Gagal memuat detail customer');
                }
            });
        } else {
            $('#nmr_customer').val('');
            $('#nm_customer').val('');
        }
    });
    
    // ========== FUNGSI DETAIL BARANG ==========
    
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
        $('#emptyRow').remove();
        var rowCount = $('#detailBody .detail-row').length + 1;
        var no_sj = $('#no_sj').val().trim();
        
        var html = '<tr class="detail-row">';
        html += '<td style="text-align:center;">' + rowCount + '</td>';
        html += '<td><select class="form-control input-sm select2-nmr nmr_seri" style="width:100%"><option value="">-- Pilih Nmr Seri --</option></select></td>';
        html += '<td><select class="form-control input-sm select2-warna warna" style="width:100%"><option value="">-- Pilih Warna --</option></select></td>';
        html += '<td><input type="number" class="form-control input-sm up" value="0"></td>';
        html += '<td><input type="number" class="form-control input-sm exp" value="0" step="0.01"></td>';
        html += '<td><input type="number" class="form-control input-sm eco" value="0" step="0.01"></td>';
        html += '<td><input type="number" class="form-control input-sm jumlah" value="0" readonly style="background:#f0f0f0;font-weight:bold;"></td>';
        html += '<td><input type="text" class="form-control input-sm no_do" value="' + no_sj + '"></td>';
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
    
    $('#formRealisasi').on('submit', function(e) {
        var detailData = $('#detail_data').val();
        if (!detailData || detailData === '' || detailData === '[]') {
            e.preventDefault();
            swal('Peringatan!', 'Silahkan tambahkan detail barang terlebih dahulu!', 'warning');
            return false;
        }
        var totalItems = $('#totalItem').text();
        if (totalItems === '0 Item') {
            e.preventDefault();
            swal('Peringatan!', 'Tidak ada detail barang yang akan disimpan!', 'warning');
            return false;
        }
        return true;
    });
    
    // ========== CEK SJ SEBELUM CARI ==========
    function cekSJExists(no_sj, callback) {
        $.ajax({
            type: 'POST',
            url: '<?php echo $BaseUrl; ?>/realisasi_pabrik_ajax.php',
            data: {
                action: 'cek_sj_exists',
                no_sj: no_sj
            },
            dataType: 'json',
            success: function(response) {
                callback(response.exists);
            },
            error: function() {
                callback(false);
            }
        });
    }
    
    // Event klik tombol cari
    $('#btnCari').click(function() {
        var no_sj = $('#no_sj').val().trim();
        
        if (no_sj === '') {
            swal('Peringatan!', 'Masukkan Nomor SJ terlebih dahulu', 'warning');
            return;
        }
        
        // ========== HAPUS BJK- UNTUK CEK DUPLIKAT ==========
        var no_sj_clean = no_sj.replace(/^BJK-/i, '').toUpperCase().trim();
        
        // ========== TAMBAHKAN BJK- UNTUK QUERY KE TABEL PLANT ==========
        var no_sj_for_plant = no_sj;
        if (!no_sj.match(/^BJK-/i)) {
            no_sj_for_plant = 'BJK-' + no_sj_clean;
        }
        no_sj_for_plant = no_sj_for_plant.toUpperCase().trim();
        
        $('#loadingInfo').show();
        $('#dataRealisasi').hide();
        
        cekSJExists(no_sj_clean, function(exists) {
            if (exists) {
                $('#loadingInfo').hide();
                swal('Peringatan!', 'Nomor SJ ' + no_sj_clean + ' sudah pernah diinput!', 'warning');
                return;
            }
            
            $.ajax({
                type: 'POST',
                url: '<?php echo $BaseUrl; ?>/realisasi_pabrik_ajax.php',
                data: {
                    action: 'cari_sj',
                    no_sj: no_sj_for_plant
                },
                dataType: 'json',
                // Di dalam success function
                success: function(response) {
                    $('#loadingInfo').hide();
                    
                    if (response.success) {
                        var data = response.data;
                        var detail = response.detail;
                        var html = '';
                        var total = 0;
                        var no_sj_clean = $('#no_sj').val().trim().replace(/^BJK-/i, '').toUpperCase().trim();
                        
                        // Set tanggal, ekspedisi, plant
                        var tgl = new Date(data.tgl_sj);
                        var tgl_format = ('0' + tgl.getDate()).slice(-2) + '/' + 
                                        ('0' + (tgl.getMonth() + 1)).slice(-2) + '/' + 
                                        tgl.getFullYear();
                        
                        $('#tanggal').val(tgl_format);
                        $('#tanggal-real').val(tgl_format);
                        $('#tanggal_hidden').val(data.tgl_sj);
                        $('#ekspedisi').val(data.ekspedisi || data.nama_ekspedisi || '');
                        $('#plant').val(data.plant || '');
                        $('#no_sj').val(no_sj_clean);
                        
                        if (detail.length > 0) {
                            $.each(detail, function(index, item) {
                                total++;
                                
                                var subplant = item.sub_plant || '';
                                var subplantLetter = '';
                                if (subplant && !isNaN(subplant)) {
                                    subplantLetter = '0';
                                } else if (subplant) {
                                    var match = subplant.match(/[A-Za-z]+/);
                                    subplantLetter = match ? match[0].toUpperCase() : '';
                                }
                                
                                // ========== AMBIL EXP & ECO DARI RESPONSE ==========
                                var expVal = parseFloat(item.exp) || 0;
                                var ecoVal = parseFloat(item.eco) || 0;
                                var jumlahVal = Math.round(expVal + ecoVal);
                                var noDoValue = no_sj_clean;
                                
                                html += '<tr class="detail-row">';
                                html += '<td style="text-align:center;">' + (index + 1) + '</td>';
                                
                                var nmrSeri = item.real_kode || item.kd_barang || '';
                                html += '<td><select class="form-control input-sm select2-nmr nmr_seri" style="width:100%">';
                                html += '<option value="' + nmrSeri + '" selected>' + nmrSeri + '</option>';
                                html += '</select></td>';
                                
                                var warna = item.real_warna || '';
                                html += '<td><select class="form-control input-sm select2-warna warna" style="width:100%">';
                                html += '<option value="' + (warna ? warna.toUpperCase() : '') + '" selected>' + (warna ? warna.toUpperCase() : '') + '</option>';
                                html += '</select></td>';
                                
                                html += '<td><input type="number" class="form-control input-sm up" value="0"></td>';
                                html += '<td><input type="number" class="form-control input-sm exp" value="' + expVal + '" step="0.01"></td>';
                                html += '<td><input type="number" class="form-control input-sm eco" value="' + ecoVal + '" step="0.01"></td>';
                                html += '<td><input type="number" class="form-control input-sm jumlah" value="' + jumlahVal + '" readonly style="background:#f0f0f0;font-weight:bold;"></td>';
                                html += '<td><input type="text" class="form-control input-sm no_do" value="' + noDoValue + '"></td>';
                                html += '<td><input type="text" class="form-control input-sm no_po" value="' + (item.no_po || '') + '"></td>';
                                html += '<td><input type="text" class="form-control input-sm no_cont" value=""></td>';
                                html += '<td><input type="text" class="form-control input-sm shading" value="' + (item.itsize + ' ' + item.itshade || '') + '"></td>';
                                html += '<td><input type="text" class="form-control input-sm ket_1" value=""></td>';
                                html += '<td><input type="text" class="form-control input-sm ket_2" value=""></td>';
                                html += '<td><select class="form-control input-sm subplant">';
                                html += '<option value="0" ' + (subplantLetter === '0' ? 'selected' : '') + '>0</option>';
                                html += '<option value="A" ' + (subplantLetter === 'A' ? 'selected' : '') + '>A</option>';
                                html += '<option value="B" ' + (subplantLetter === 'B' ? 'selected' : '') + '>B</option>';
                                html += '<option value="C" ' + (subplantLetter === 'C' ? 'selected' : '') + '>C</option>';
                                html += '<option value="D" ' + (subplantLetter === 'D' ? 'selected' : '') + '>D</option>';
                                html += '<option value="E" ' + (subplantLetter === 'E' ? 'selected' : '') + '>E</option>';
                                html += '</select></td>';
                                html += '<td><select class="form-control input-sm kondisi"><option value="-">-</option><option value="Baik">Baik</option><option value="Rusak">Rusak</option></select></td>';
                                html += '<td><button type="button" class="btn btn-sm btn-danger hapus-row"><i class="fa fa-trash"></i></button></td>';
                                html += '</tr>';
                            });
                        } else {
                            html = '<tr id="emptyRow"><td colspan="16" class="text-center text-muted"><i class="fa fa-inbox"></i> Tidak ada detail barang. Klik "Tambah Baris" untuk menambahkan manual.</td></tr>';
                        }
                        
                        $('#detailBody').html(html);
                        $('#totalItem').text(total + ' Item');
                        
                        initSelect2Nmr('.select2-nmr');
                        initSelect2Warna('.select2-warna');
                        
                        $('#dataRealisasi').show();
                        $('#customerWrapper').hide();
                        $('#customerRequired').hide();
                        
                        swal('Sukses!', 'Data SJ ditemukan', 'success');
                    } else {
                        swal('Error!', response.message, 'error');
                        $('#dataRealisasi').hide();
                    }
                },
                error: function(xhr, status, error) {
                    $('#loadingInfo').hide();
                    swal('Error!', 'Terjadi kesalahan: ' + error, 'error');
                }
            });
        });
    });
    
    $('#no_sj').keypress(function(e) {
        if (e.which == 13) {
            e.preventDefault();
            $('#btnCari').click();
        }
    });
    
    $('#kd_customer').prop('disabled', true);
    $('#customerWrapper').hide();
    $('#customerRequired').hide();
    
    initSelect2Cabang();
    initSelect2Customer();
    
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
    .box-info .box-header {
        background: #3c8dbc;
        color: white;
    }
    .box-warning .box-header {
        background: #f39c12;
        color: white;
    }
    .box-success .box-header {
        background: #28a745;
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
    .input-group-btn .btn {
        height: 34px;
    }
    .table-responsive {
        overflow-x: auto;
        overflow-y: visible !important;
    }
    .table {
        overflow: visible !important;
    }
    .alert-info {
        background-color: #d9edf7;
        border-color: #bce8f1;
        color: #31708f;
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
    
    .select2-container--open {
        z-index: 9999 !important;
    }
    
    .detail-row input[type="number"] {
        -moz-appearance: textfield;
    }
    
    .detail-row input[type="number"]::-webkit-inner-spin-button,
    .detail-row input[type="number"]::-webkit-outer-spin-button {
        -webkit-appearance: none;
        margin: 0;
    }
    
    .select2-results__option--no-results {
        color: #999 !important;
        font-style: italic !important;
        padding: 8px 10px !important;
    }
    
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