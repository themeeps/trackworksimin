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
        <h1>Outstanding Per Daerah</h1>
        <ol class="breadcrumb">
            <li><a href="#"><i class="fa fa-book"></i> Outstanding</a></li>
            <li class="active">Outstanding Per Daerah</li>
        </ol>
    </section>

    <section class="content">
        <div class="row">
            <div class="col-md-12">
                <div class="box box-success">
                    <div class="box-header with-border">
                        <h3 class="box-title">Download Outstanding Per Daerah</h3>
                    </div>
                    <div class="box-body">
                        <div class="row">
                            <!-- KOLOM 1 -->
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Plant (Bisa pilih multiple)</label>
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
                                    <label>Region (Bisa pilih multiple)</label>
                                    <select name="region[]" id="region" class="form-control select2-multiple" multiple required>
                                        <option value="all">Semua Region</option>
                                        <?php
                                            $regions = $database->tampilRegion($con);
                                            foreach($regions as $region) {
                                                echo '<option value="'.$region['kode_region'].'">'.strtoupper($region['nama_region']).'</option>';
                                            }
                                        ?>
                                    </select>
                                    <small class="help-block">Hold Ctrl untuk pilih multiple region</small>
                                </div>

                                <div class="form-group">
                                    <label>Daerah (Bisa pilih multiple)</label>
                                    <select name="daerah[]" id="daerah" class="form-control select2-multiple" required multiple>
                                        <option value="all">SEMUA DAERAH</option>
                                        <?php
                                        $daerah = mysqli_query($con, "SELECT * FROM tbl_cabang ORDER BY nama_cabang ASC");
                                        while ($data_daerah = mysqli_fetch_array($daerah)) {
                                            echo "<option value='" . $data_daerah['kode_cabang'] . "'>" . strtoupper($data_daerah['nama_cabang']) . "</option>";
                                        }
                                        ?>
                                    </select>
                                    <small class="help-block">Hold Ctrl untuk pilih multiple daerah</small>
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
                                    <label>User Created</label>
                                    <select name="user_created[]" id="user_created" class="form-control select2-multiple" multiple required>
                                        <option value="">Pilih User</option>
                                        <option value="all">Semua User</option>
                                        <?php
                                            $sql_user = mysqli_query($con,"SELECT * FROM tbl_users WHERE role = 'USER' ORDER BY username ASC");
                                            while($data_user = mysqli_fetch_array($sql_user)) {
                                                echo '<option value="'.$data_user['username'].'">'.strtoupper($data_user['username']).'</option>';
                                            }
                                        ?>
                                    </select>
                                    <small class="help-block">Hold Ctrl untuk pilih multiple user</small>
                                </div>
                                
                                <div class="form-group">
                                    <label>Filter Outstanding</label>
                                    <select name="filter_outstanding" id="filter_outstanding" class="form-control">
                                        <option value="all">Semua Outstanding</option>
                                        <option value="more0">Outstanding > 0</option>
                                        <option value="more00">Outstanding >= 0</option>
                                        <option value="equal0">Outstanding = 0</option>
                                        <option value="less0">Outstanding &lt; 0</option>
                                        <option value="more40">Outstanding >= 40</option>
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
    // Initialize Select2 untuk single select
    $('.select2').select2({
        width: '100%'
    });
    
    // Initialize Select2 untuk multiple select
    $('.select2-multiple').select2({
        width: '100%',
        placeholder: 'Pilih opsi...'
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
    $('#region').val(null).trigger('change');
    $('#daerah').val(null).trigger('change');
    $('#tujuan').val('all');
    $('#filter_outstanding').val('more0');
    $('#bulan').val('');
    $('#tahun').val('');
    $('#user_created').val(null).trigger('change');
    Swal.fire({ icon: 'success', title: 'Berhasil!', text: 'Filter telah direset', timer: 1500, showConfirmButton: false });
}

function confirmDownload() {
    let plant = $('#plant').val();
    // let daerah = $('#daerah').val();
    let user = $('#user_created').val();
    let bulan  = $('#bulan').val();
    let tahun  = $('#tahun').val();

    // Validasi daerah
    // if (!daerah || daerah.length === 0) {
    //     Swal.fire({ icon: 'error', title: 'Oops...', text: 'Silahkan pilih daerah terlebih dahulu!' });
    //     return false;
    // }

    // Validasi user
    if (!user || user.length === 0) {
        Swal.fire({ icon: 'error', title: 'Oops...', text: 'Silahkan pilih user terlebih dahulu!' });
        return false;
    }

    // Validasi bulan dan tahun
    if ((bulan && !tahun) || (!bulan && tahun)) {
        Swal.fire({ icon: 'error', title: 'Oops...', text: 'Bulan dan tahun harus dipilih kedua-duanya!' });
        return false;
    }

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
    
    // Kirim multiple region sebagai JSON string
    let regionValues = $('#region').val();
    if (regionValues && regionValues.length > 0) {
        formData.append('region', JSON.stringify(regionValues));
    } else {
        formData.append('region', JSON.stringify(['all']));
    }
    
    // Kirim multiple daerah sebagai JSON string
    let daerahValues = $('#daerah').val();
    if (daerahValues && daerahValues.length > 0) {
        formData.append('daerah', JSON.stringify(daerahValues));
    } else {
        formData.append('daerah', JSON.stringify(['all']));
    }
    
    // Kirim multiple daerah sebagai JSON string
    // let daerahValues = $('#daerah').val();
    // formData.append('daerah', JSON.stringify(daerahValues));
    
    let userValues = $('#user_created').val();
    if (userValues && userValues.length > 0) {
        formData.append('user_created', JSON.stringify(userValues));
    }
    
    formData.append('tujuan', $('#tujuan').val());
    formData.append('filter', $('#filter_outstanding').val());
    formData.append('bulan', $('#bulan').val());
    formData.append('tahun', $('#tahun').val());

    fetch('<?php echo $BaseUrl; ?>/models/export_outstanding_per_plant.php', {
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
        a.download = 'outstanding_per_daerah_' + new Date().getTime() + '.xlsx';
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