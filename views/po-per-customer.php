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
        <h1>PO Per Customer</h1>
        <ol class="breadcrumb">
            <li><a href="#"><i class="fa fa-book"></i> Report</a></li>
            <li class="active">PO Per Customer</li>
        </ol>
    </section>

    <section class="content">
        <div class="row">
            <div class="col-md-12">
                <div class="box box-success">
                    <div class="box-header with-border">
                        <h3 class="box-title">Download PO Per Customer</h3>
                    </div>
                    <div class="box-body">
                        <div class="row">
                            <!-- KOLOM 1 -->
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Plant</label>
                                    <select name="plant[]" id="plant" class="form-control select2-multiple" multiple required>
                                        <option value="all">Semua Plant</option>
                                        <?php
                                            $plants = $database->tampilPlant($con);
                                            foreach($plants as $plant) {
                                                echo '<option value="'.$plant['nama_plant'].'">'.ucwords($plant['nama_plant']).'</option>';
                                            }
                                        ?>
                                    </select>
                                    <small class="help-block">Hold Ctrl untuk pilih multiple plant</small>
                                </div>

                                <div class="form-group">
                                    <label>Tujuan</label>
                                    <select name="tujuan" id="tujuan" class="form-control" required>
                                        <option value="all">Semua Tujuan</option>
                                        <option value="GUDANG">GUDANG</option>
                                        <option value="BLK">BLK</option>
                                    </select>
                                </div>

                                <div class="form-group">
                                    <label>Daerah</label>
                                    <select name="daerah[]" id="daerah" class="form-control select2-multiple" required multiple>
                                        <option value="all">Semua Daerah</option>
                                        <?php
                                        $daerah = mysqli_query($con, "SELECT * FROM tbl_cabang ORDER BY nama_cabang ASC");
                                        while ($data_daerah = mysqli_fetch_array($daerah)) {
                                            echo "<option value='" . $data_daerah['kode_cabang'] . "'>" . strtoupper($data_daerah['nama_cabang']) . "</option>";
                                        }
                                        ?>
                                    </select>
                                    <small class="help-block">Hold Ctrl untuk pilih multiple daerah</small>
                                </div>

                                <div class="form-group" id="wrapper_customer" style="display:none;">
                                    <label>Customer (Bisa pilih multiple)</label>
                                    <select name="customer[]" id="customer" class="form-control select2-multiple" multiple></select>
                                    <small class="help-block">Hold Ctrl untuk pilih multiple customer</small>
                                </div>
                                
                                <div class="form-group">
                                    <label>User Created</label>
                                    <select name="user_created[]" id="user_created" class="form-control select2-multiple" required multiple>
                                        <?php
                                            $sql_user = mysqli_query($con,"SELECT * FROM tbl_users WHERE role = 'USER' ORDER BY username ASC");
                                            while($data_user = mysqli_fetch_array($sql_user)) {
                                                echo '<option value="'.$data_user['username'].'">'.strtoupper($data_user['username']).'</option>';
                                            }
                                        ?>
                                    </select>
                                </div>
                            </div>

                            <!-- KOLOM 2 -->
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Ukuran</label>
                                    <select name="ukuran[]" id="ukuran" class="form-control select2-multiple" required multiple>
                                        <option value="all">Semua Ukuran</option>
                                        <?php
                                            $sql_ukuran = mysqli_query($con,"SELECT nama_ukuran FROM tbl_ukuran ORDER BY nama_ukuran ASC");
                                            while($data_ukuran = mysqli_fetch_array($sql_ukuran)) {
                                                echo '<option value="'.$data_ukuran['nama_ukuran'].'">'.strtoupper($data_ukuran['nama_ukuran']).'</option>';
                                            }
                                        ?>
                                    </select>
                                </div>
                            
                                <div class="form-group">
                                    <label>Filter Outstanding</label>
                                    <select name="filter_outstanding" id="filter_outstanding" class="form-control">
                                        <option value="all">Semua Outstanding</option>
                                        <option value="more0">Outstanding > 0</option>
                                        <option value="equal0">Outstanding = 0</option>
                                        <option value="less0">Outstanding &lt; 0</option>
                                        <option value="more45">Outstanding >= 45</option>
                                        <option value="more95">Outstanding > 95</option>
                                        <option value="more100">Outstanding > 100</option>
                                        <option value="less100">Outstanding &lt;= 100</option>
                                    </select>
                                </div>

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
                            </div>
                        </div>
                    </div>

                    <div class="box-footer">
                        <button type="button" class="btn btn-md btn-primary" id="btnDownload" onclick="confirmDownload()">
                            <i class="fa fa-download"></i> Download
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
    // Untuk elemen dengan class .select2 (single select)
    $('.select2').select2({
        width: '100%'
    });
    
    // Untuk elemen dengan class .select2-multiple (multiple select)
    $('.select2-multiple').select2({
        width: '100%',
        placeholder: 'Bisa pilih multiple...'
    });

    // ===== FUNGSI TOGGLE CUSTOMER BERDASARKAN TUJUAN =====
    function toggleCustomerField() {
        var tujuan = $('#tujuan').val();
        if (tujuan === 'all') {
            $('#wrapper_customer').show();
        } else if (tujuan === 'BLK') {
            $('#wrapper_customer').show();
        } else {
            $('#wrapper_customer').hide();

            // Kosongkan value customer supaya tidak ikut kekirim saat form di-hide
            if ($('#customer').data('select2')) {
                $('#customer').val(null).trigger('change');
            }
        }
    }

    // Jalankan sekali saat halaman load (jaga-jaga ada default value)
    toggleCustomerField();

    // ===== EVENT UNTUK DROPDOWN TUJUAN =====
    $('#tujuan').on('change', function() {
        toggleCustomerField();
    });

    // ===== EVENT UNTUK DROPDOWN DAERAH =====
    $('#daerah').on('change', function() {
        var selectedDaerah = $(this).val(); 

        // HANCURKAN Select2 dulu sebelum mengubah isi (PENTING!)
        if ($('#customer').data('select2')) {
            $('#customer').select2('destroy');
        }

        // Kosongkan dropdown Customer
        $('#customer').empty();

        // Jika tidak ada daerah yang dipilih, berhenti
        if (!selectedDaerah || selectedDaerah.length === 0) {
            // Re-inisialisasi Select2 kosong
            $('#customer').select2({
                width: '100%',
                placeholder: 'Pilih opsi...'
            });
            return;
        }

        // AJAX Request
        $.ajax({
            url: '<?php echo $BaseUrl; ?>/models/get_customer_by_daerah.php',
            type: 'POST',
            data: { daerah: selectedDaerah },
            dataType: 'json',
            success: function(response) {
                // Tambahkan opsi default
                $('#customer').append('<option value="">-- Pilih Customer --</option>');
                
                // Loop data customer
                $.each(response, function(key, value) {
                    $('#customer').append('<option value="' + key + '">' + value + '</option>');
                });
                
                // RE-INISIALISASI Select2 dengan data baru
                $('#customer').select2({
                    width: '100%',
                    placeholder: 'Pilih opsi...'
                });
            },
            error: function(xhr, status, error) {
                console.log("Error AJAX: " + error);
                // Tetap re-inisialisasi meskipun error
                $('#customer').select2({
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
    $('#plant').val(null).trigger('change');
    $('#daerah').val(null).trigger('change');
    $('#customer').val(null).trigger('change');
    $('#tujuan').val('all');
    $('#filter_outstanding').val('more0');
    $('#bulan').val('');
    $('#tahun').val('');
    $('#user_created').val(null).trigger('change');
    $('#ukuran').val(null).trigger('change');
    $('#wrapper_customer').hide();
    Swal.fire({ icon: 'success', title: 'Berhasil!', text: 'Filter telah direset', timer: 1500, showConfirmButton: false });
}

function confirmDownload() {
    let plant = $('#plant').val();
    let daerah = $('#daerah').val();
    let bulan  = $('#bulan').val();
    let tahun  = $('#tahun').val();

    // if (!daerah || daerah.length === 0) {
    //     Swal.fire({ icon: 'error', title: 'Oops...', text: 'Silahkan pilih daerah terlebih dahulu!' });
    //     return false;
    // }
    // if ((bulan && !tahun) || (!bulan && tahun)) {
    //     Swal.fire({ icon: 'error', title: 'Oops...', text: 'Bulan dan tahun harus dipilih kedua-duanya!' });
    //     return false;
    // }

    Swal.fire({
        title: 'Konfirmasi Download',
        text: 'Apakah Anda yakin ingin mendownload data outstanding per daerah?',
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Ya, Download!',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) downloadFile();
    });
}

function downloadFile() {
    showLoader();
    let formData = new FormData();
    
    // Kirim multiple plant sebagai JSON string
    let plantValues = $('#plant').val();
    if (plantValues && plantValues.length > 0) {
        formData.append('plant', JSON.stringify(plantValues));
    } else {
        formData.append('plant', JSON.stringify(['all']));
    }
    
    // Kirim multiple daerah sebagai JSON string
    let daerahValues = $('#daerah').val();
    formData.append('daerah', JSON.stringify(daerahValues));

    let customerValues = $('#customer').val();
    formData.append('customer', JSON.stringify(customerValues));

    let userCreatedValues = $('#user_created').val();
    formData.append('user_created', JSON.stringify(userCreatedValues));

    let ukuranValues = $('#ukuran').val();
    formData.append('ukuran', JSON.stringify(ukuranValues));
    
    formData.append('tujuan', $('#tujuan').val());
    formData.append('filter', $('#filter_outstanding').val());
    formData.append('bulan', $('#bulan').val());
    formData.append('tahun', $('#tahun').val());
    // formData.append('user_created', $('#user_created').val());
    // formData.append('customer', $('#customer').val());

    fetch('<?php echo $BaseUrl; ?>/models/export_po_per_customer.php', {
        method: 'POST',
        body: formData,
        credentials: 'same-origin'
    })
    .then(response => {
        if (!response.ok) throw new Error('HTTP error! status: ' + response.status);
        let contentType = response.headers.get('content-type');
        if (contentType && contentType.includes('application/json')) {
            return response.json().then(data => { throw new Error(data.message || 'Terjadi kesalahan'); });
        }
        return response.blob();
    })
    .then(blob => {
        let url = window.URL.createObjectURL(blob);
        let a = document.createElement('a');
        a.href = url;
        a.download = 'outstanding_all_customer_' + new Date().getTime() + '.xlsx';
        document.body.appendChild(a);
        a.click();
        document.body.removeChild(a);
        window.URL.revokeObjectURL(url);
        hideLoader();
        Swal.fire({ icon: 'success', title: 'Berhasil!', text: 'File berhasil didownload', timer: 2000, showConfirmButton: false });
    })
    .catch(error => {
        console.error(error);
        hideLoader();
        Swal.fire({ icon: 'error', title: 'Download Gagal!', text: error.message || 'Terjadi kesalahan saat download.' });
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