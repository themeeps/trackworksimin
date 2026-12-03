<?php
if (!defined('website')) {
    include("index.php");
    die();
}

error_reporting(E_ALL);
ini_set('display_errors', 1);
?>

<div class="content-wrapper">
    <section class="content-header">
        <h1>Switch PO Admin</h1>
        <ol class="breadcrumb">
            <li><a href="#"><i class="fa fa-book"></i> Switch PO</a></li>
            <li class="active">Switch PO Admin</li>
        </ol>
    </section>

    <section class="content">
        <div class="row">
            <div class="col-md-12">
                <div class="box box-success">
                    <div class="box-header with-border">
                        <h3 class="box-title">Switch PO Per Admin</h3>
                    </div>
                    <div class="box-body">
                        <div class="row">
                            <!-- KOLOM 1 -->
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Bulan</label>
                                    <select name="bulan" id="bulan" class="form-control">
                                        <option value="">Pilih Bulan</option>
                                        <option value="Januari">Januari</option>
                                        <option value="Februari">Februari</option>
                                        <option value="Maret">Maret</option>
                                        <option value="April">April</option>
                                        <option value="Mei">Mei</option>
                                        <option value="Juni">Juni</option>
                                        <option value="Juli">Juli</option>
                                        <option value="Agustus">Agustus</option>
                                        <option value="September">September</option>
                                        <option value="Oktober">Oktober</option>
                                        <option value="November">November</option>
                                        <option value="Desember">Desember</option>
                                    </select>
                                </div>

                                <div class="form-group">
                                    <label>Tahun</label>
                                    <select name="tahun" id="tahun" class="form-control select2">
                                        <option value="">Pilih Tahun</option>
                                        <?php
                                        $tahun_awal  = date('Y') - 5;
                                        $tahun_akhir = date('Y') + 5;
                                        for ($i = $tahun_akhir; $i >= $tahun_awal; $i--) {
                                            echo "<option value='$i'>$i</option>";
                                        }
                                        ?>
                                    </select>
                                </div>

                                <div class="form-group">
                                    <label>Tujuan</label>
                                    <select name="tujuan" id="tujuan" class="form-control" required>
                                        <option value="all">Semua Tujuan</option>
                                        <option value="GUDANG">GUDANG</option>
                                        <option value="BLK">BLK</option>
                                    </select>
                                </div>
                            </div>

                            <!-- KOLOM 2 -->
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Admin From</label>
                                    <select name="user_from" id="user_from" class="form-control select2" required>
                                        <option value="">Pilih User</option>
                                        <?php
                                            $sql_user = mysqli_query($con,"SELECT * FROM tbl_users WHERE role = 'USER' ORDER BY username ASC");
                                            while($data_user = mysqli_fetch_array($sql_user)) {
                                                echo '<option value="'.$data_user['username'].'">'.strtoupper($data_user['username']).'</option>';
                                            }
                                        ?>
                                    </select>
                                </div>

                                <div class="form-group">
                                    <label>Daerah (Bisa pilih multiple)</label>
                                    <select name="daerah[]" id="daerah" class="form-control select2-multiple" required multiple></select>
                                </div>

                                <div class="form-group">
                                    <label>Admin To</label>
                                    <select name="user_to" id="user_to" class="form-control select2" required>
                                        <option value="">Pilih User</option>
                                        <?php
                                            $sql_user = mysqli_query($con,"SELECT * FROM tbl_users WHERE role = 'USER' ORDER BY username ASC");
                                            while($data_user = mysqli_fetch_array($sql_user)) {
                                                echo '<option value="'.$data_user['username'].'">'.strtoupper($data_user['username']).'</option>';
                                            }
                                        ?>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="box-footer">
                        <button type="button" class="btn btn-md btn-primary" id="btnDownload" onclick="confirmDownload()">
                            <i class="fa fa-download"></i> Switch Data
                        </button>
                        <button type="button" class="btn btn-md btn-success" onclick="resetFilter()">
                            <i class="fa fa-refresh"></i> Reset Filter
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- OVERLAY LOADING -->
        <div id="overlay" style="display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.7); z-index:9999; text-align:center;">
            <div id="loader" style="position:absolute; top:50%; left:50%; transform:translate(-50%, -50%); background:#fff; padding:20px 40px; border-radius:5px; color:#333; text-align:center;">
                <i class="fa fa-spinner fa-spin fa-3x"></i>
                <p style="margin-top:10px;">Mohon tunggu, proses download sedang berjalan...</p>
            </div>
        </div>
        <iframe id="downloadFrame" style="display:none;"></iframe>
    </section>
</div>

<!-- JS & CSS -->
<link href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/css/select2.min.css" rel="stylesheet" />
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/js/select2.min.js"></script>

<script>
$(document).ready(function() {
    // Initialize Select2 untuk single select
    $('.select2').select2({
        width: '100%'
    });
    
    // Initialize Select2 untuk multiple select
    $('.select2-multiple').select2({
        width: '100%',
        placeholder: 'Pilih opsi...'
    });

    $('#bulan, #tahun, #tujuan, #user_from').on('change', function() {
        var selectedBulan = $('#bulan').val();
        var selectedTahun = $('#tahun').val();
        var selectedTujuan = $('#tujuan').val();
        var selectedUserFrom = $('#user_from').val(); 

        // HANCURKAN Select2 dulu sebelum mengubah isi (PENTING!)
        if ($('#daerah').data('select2')) {
            $('#daerah').select2('destroy');
        }

        // Kosongkan dropdown Customer
        $('#daerah').empty();

        // Jika tidak ada daerah yang dipilih, berhenti
        if (!selectedBulan || !selectedTahun || !selectedTujuan || !selectedUserFrom || selectedBulan.length === 0 || selectedTahun.length === 0 || selectedTujuan.length === 0 || selectedUserFrom.length === 0) {
            // Re-inisialisasi Select2 kosong
            $('#daerah').select2({
                width: '100%',
                placeholder: 'Pilih opsi...'
            });
            return;
        }

        // AJAX Request
        $.ajax({
            url: '<?php echo $BaseUrl; ?>/models/get_daerah_switch.php',
            type: 'POST',
            data: { bulan: selectedBulan, tahun: selectedTahun, tujuan: selectedTujuan, user_from: selectedUserFrom },
            dataType: 'json',
            success: function(response) {
                // Tambahkan opsi default
                $('#daerah').append('<option value="">-- Pilih Daerah --</option>');
                
                // Loop data customer
                $.each(response, function(key, value) {
                    $('#daerah').append('<option value="' + key + '">' + value + '</option>');
                });
                
                // RE-INISIALISASI Select2 dengan data baru
                $('#daerah').select2({
                    width: '100%',
                    placeholder: 'Pilih opsi...'
                });
            },
            error: function(xhr, status, error) {
                console.log("Error AJAX: " + error);
                // Tetap re-inisialisasi meskipun error
                $('#daerah').select2({
                    width: '100%',
                    placeholder: 'Pilih opsi...'
                });
            }
        });
    });
});

function showLoader() {
    $('#overlay').show();
}
function hideLoader() {
    $('#overlay').hide();
}

function resetFilter() {
    $('#bulan').val('').trigger('change');
    $('#tahun').val('').trigger('change');
    $('#tujuan').val('all').trigger('change');
    $('#user_from').val(null).trigger('change');
    $('#user_to').val(null).trigger('change');
    $('#daerah').empty().val(null).trigger('change');   // empty() supaya opsi lama ikut hilang
    Swal.fire({ icon: 'success', title: 'Berhasil!', text: 'Filter telah direset', timer: 1500, showConfirmButton: false });
}

function confirmDownload() {
    let bulan  = $('#bulan').val();
    let tahun  = $('#tahun').val();
    let tujuan = $('#tujuan').val();
    let daerah = $('#daerah').val();
    let user_from = $('#user_from').val();
    let user_to = $('#user_to').val();

    // Validasi bulan dan tahun
    if ((bulan && !tahun) || (!bulan && tahun)) {
        Swal.fire({ icon: 'error', title: 'Oops...', text: 'Bulan dan tahun harus dipilih kedua-duanya!' });
        return false;
    }

    if (!daerah || daerah.length === 0) {
        Swal.fire({ icon: 'error', title: 'Oops...', text: 'Daerah harus dipilih terlebih dahulu!' });
        return false;
    }

    if (!user_from || !user_to) {
        Swal.fire({ icon: 'error', title: 'Oops...', text: 'Admin From dan Admin To harus dipilih terlebih dahulu!' });
        return false;
    }

    Swal.fire({
        title: 'Konfirmasi Switch Data',
        text: 'Apakah Anda yakin ingin switch data po?',
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Ya, Switch!',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) downloadFile();
    });
}

function downloadFile() {
    showLoader();
    let formData = new FormData();

    formData.append('bulan', $('#bulan').val());
    formData.append('tahun', $('#tahun').val());
    formData.append('tujuan', $('#tujuan').val());
    formData.append('daerah', JSON.stringify($('#daerah').val()));
    formData.append('user_from', $('#user_from').val());
    formData.append('user_to', $('#user_to').val());

    fetch('<?php echo $BaseUrl; ?>/models/switch_po_real_admin.php', {
        method: 'POST',
        body: formData,
        credentials: 'same-origin'
    })
    .then(response => response.json().then(data => {
        if (!response.ok || data.status !== 'success') {
            throw new Error(data.message || 'Terjadi kesalahan');
        }
        return data;
    }))
    .then(data => {
        hideLoader();
        console.log(data.detail);            // rincian per tabel
        Swal.fire({ icon: 'success', title: 'Berhasil!', text: data.message });
        resetFilter();
    })
    .catch(error => {
        hideLoader();
        Swal.fire({ icon: 'error', title: 'Switch Data PO Gagal!', text: error.message });
    });
}

document.getElementById('btnDownload').addEventListener('click', function() {
    if (this.disabled) return;
    this.disabled = true;
    setTimeout(() => { this.disabled = false; }, 3000);
});
</script>

<style>
.select2-container .select2-selection--single { height: 34px; }
.select2-container--default .select2-selection--single .select2-selection__rendered { line-height: 32px; }
.select2-container--default .select2-selection--single .select2-selection__arrow { height: 32px; }
.select2-container--default .select2-selection--multiple {
    min-height: 34px;
    border: 1px solid #d2d6de;
    border-radius: 0;
}
.select2-container--default .select2-selection--multiple .select2-selection__choice {
    background-color: #3c8dbc;
    color: white;
    border: none;
    padding: 4px 8px;
    margin: 2px;
}
.select2-container--default .select2-selection--multiple .select2-selection__choice__remove {
    color: white;
    margin-right: 5px;
}
.select2-container--default .select2-selection--multiple .select2-selection__choice__remove:hover {
    color: #ff9800;
}
.box-footer .btn { margin-right: 10px; }
</style>