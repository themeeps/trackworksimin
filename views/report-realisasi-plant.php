<?php
if (!defined('website')) {
    include("index.php");
   die();
}

error_reporting(E_ALL);
ini_set('display_errors', 1);

$user_plant = $_SESSION['role'];
?>

<div class="content-wrapper">
    <section class="content-header">
        <h1>Tarik Data Realisasi Pabrik</h1>
        <ol class="breadcrumb">
            <li><a href="#"><i class="fa fa-truck"></i> Realisasi</a></li>
            <li class="active">Tarik Data Realisasi</li>
        </ol>
    </section>

    <section class="content">
        <div class="row">
            <div class="col-md-12">
                <div class="box box-success">
                    <div class="box-header with-border">
                        <h3 class="box-title">Tarik Data Realisasi Berdasarkan Range Tanggal & Plant</h3>
                    </div>
                    <div class="box-body">
                        <form method="POST" action="<?php echo $BaseUrl; ?>/models/export_realisasi_pabrik.php" target="_blank">
                            <div class="row">
                                <!-- Kolom 1 -->
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label>Tanggal Awal <span class="text-danger">*</span></label>
                                        <input type="date" name="tglawal" class="form-control" required id="tglawal"> 
                                    </div>
                                </div>

                                <!-- Kolom 2 -->
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label>Tanggal Akhir <span class="text-danger">*</span></label>
                                        <input type="date" name="tglakhir" class="form-control" required id="tglakhir">
                                    </div>
                                </div>

                                <!-- Kolom 3: Plant -->
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label>Plant</label>
                                        <select name="plant" id="plant" class="form-control select2-plant" style="width:100%">
                                            <option value="">-- Semua Plant --</option>
                                            <?php
                                            if($_SESSION['role'] == 'Plant 1' || $_SESSION['role'] == 'Plant 2' || $_SESSION['role'] == 'Plant 3' || $_SESSION['role'] == 'Plant 4' || $_SESSION['role'] == 'Plant 5') {
                                                echo '<option value="' . $_SESSION['role'] . '" selected>' . $_SESSION['role'] . '</option>';
                                            } else {
                                                echo '<option value="Plant 1">Plant 1</option>';
                                                echo '<option value="Plant 2">Plant 2</option>';
                                                echo '<option value="Plant 3">Plant 3</option>';
                                                echo '<option value="Plant 4">Plant 4</option>';
                                                echo '<option value="Plant 5">Plant 5</option>';
                                            }
                                            ?>
                                        </select>
                                    </div>
                                </div>
                                
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label>Subplant <span class="text-muted">(jika kosong maka Semua Subplant)</span></label>
                                        <select name="subplant_filter[]" id="subplant_filter" class="form-control select2-subplant" style="width:100%" multiple>
                                            <option value="0">0</option>
                                            <option value="A">A</option>
                                            <option value="B">B</option>
                                            <option value="C">C</option>
                                            <option value="D">D</option>
                                            <option value="E">E</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="alert alert-info">
                                        <i class="fa fa-info-circle"></i> 
                                        <strong>Info:</strong> Sistem akan menampilkan data realisasi pabrik berdasarkan range tanggal, plant, dan subplant yang dipilih.
                                        <br>Kosongkan filter plant/subplant untuk menampilkan semua data.
                                    </div>
                                </div>
                            </div>
                            
                            <div class="row">
                                <div class="col-md-12">
                                    <button type="submit" class="btn btn-md btn-success" id="btnTarikData">
                                        <i class="fa fa-file-excel-o"></i> Tarik Data & Export Excel
                                    </button>
                                    <button type="button" class="btn btn-md btn-default" onclick="resetFilter()">
                                        <i class="fa fa-refresh"></i> Reset
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

<!-- JS & CSS -->
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<!-- Select2 CSS & JS -->
<link href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/css/select2.min.css" rel="stylesheet" />
<script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/js/select2.min.js"></script>

<script>
$(document).ready(function() {
    // Inisialisasi Select2 untuk Plant
    $('.select2-plant').select2({ 
        placeholder: '-- Semua Plant --', 
        allowClear: true, 
        width: '100%' 
    });
    
    // Inisialisasi Select2 untuk Subplant (MULTIPLE)
    $('.select2-subplant').select2({ 
        placeholder: '-- Pilih Subplant (bisa lebih dari satu) --', 
        allowClear: true, 
        width: '100%',
        closeOnSelect: false // Agar tidak langsung close setelah memilih
    });
    
    // Set default date to today
    let today = new Date().toISOString().split('T')[0];
    $('#tglawal').val(today);
    $('#tglakhir').val(today);
});

function resetFilter() {
    let today = new Date().toISOString().split('T')[0];
    $('#tglawal').val(today);
    $('#tglakhir').val(today);
    $('#plant').val('').trigger('change');
    $('#subplant_filter').val(null).trigger('change'); // Reset multiple select
    Swal.fire({ 
        icon: 'success', 
        title: 'Berhasil!', 
        text: 'Filter telah direset ke hari ini', 
        timer: 1500, 
        showConfirmButton: false 
    });
}

// Validasi sebelum submit form
$('form').on('submit', function(e) {
    let tglawal = $('#tglawal').val();
    let tglakhir = $('#tglakhir').val();
    
    if (!tglawal || !tglakhir) {
        e.preventDefault();
        Swal.fire({ 
            icon: 'error', 
            title: 'Oops...', 
            text: 'Silahkan pilih tanggal awal dan tanggal akhir terlebih dahulu!' 
        });
        return false;
    }
    
    if (tglawal > tglakhir) {
        e.preventDefault();
        Swal.fire({ 
            icon: 'error', 
            title: 'Oops...', 
            text: 'Tanggal awal tidak boleh lebih besar dari tanggal akhir!' 
        });
        return false;
    }
    
    // Hitung jumlah hari
    let start = new Date(tglawal);
    let end = new Date(tglakhir);
    let diffTime = Math.abs(end - start);
    let diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24)) + 1;
    
    // Ambil nilai subplant yang dipilih
    let selectedSubplant = $('#subplant_filter').val();
    let subplantDisplay = 'Semua Subplant';
    if (selectedSubplant && selectedSubplant.length > 0) {
        subplantDisplay = selectedSubplant.join(', ');
    }
    
    // Konfirmasi sebelum export
    Swal.fire({
        title: 'Konfirmasi Export Excel',
        html: `
            <p>Anda akan mengekspor data realisasi untuk:</p>
            <p style="font-size:20px; font-weight:bold; color:#3c8dbc;">
                ${diffDays} Hari
            </p>
            <p style="font-size:14px; color:#666;">
                ${formatDate(tglawal)} s/d ${formatDate(tglakhir)}
            </p>
            <p style="font-size:14px; color:#666; margin-top:10px;">
                Plant: ${$('#plant').val() || 'Semua Plant'}
            </p>
            <p style="font-size:14px; color:#666;">
                Subplant: ${subplantDisplay}
            </p>
        `,
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#28a745',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Ya, Export!',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (!result.isConfirmed) {
            e.preventDefault();
        }
    });
});

function formatDate(dateString) {
    if (!dateString) return '-';
    let date = new Date(dateString);
    let day = String(date.getDate()).padStart(2, '0');
    let month = String(date.getMonth() + 1).padStart(2, '0');
    let year = date.getFullYear();
    return day + '/' + month + '/' + year;
}
</script>

<style>
.box-footer .btn { margin-right: 10px; margin-bottom: 5px; }
.alert-info {
    background-color: #d9edf7;
    border-color: #bce8f1;
    color: #31708f;
    padding: 10px 15px;
    border-radius: 4px;
}
.select2-container .select2-selection--single {
    height: 34px !important;
}
.select2-container--default .select2-selection--single .select2-selection__rendered {
    line-height: 34px !important;
}
.select2-container--default .select2-selection--single .select2-selection__arrow {
    height: 34px !important;
}
/* Style untuk multiple select */
.select2-container--default .select2-selection--multiple {
    min-height: 34px !important;
    border: 1px solid #d2d6de !important;
    border-radius: 4px !important;
}
.select2-container--default .select2-selection--multiple .select2-selection__rendered {
    padding: 2px 5px !important;
}
.select2-container--default .select2-selection--multiple .select2-selection__choice {
    background-color: #3c8dbc !important;
    color: #fff !important;
    border: 1px solid #3c8dbc !important;
    border-radius: 3px !important;
    padding: 2px 8px !important;
    font-size: 12px !important;
}
.select2-container--default .select2-selection--multiple .select2-selection__choice__remove {
    color: #fff !important;
    margin-right: 5px !important;
}
.select2-container--default .select2-selection--multiple .select2-selection__choice__remove:hover {
    color: #ff0000 !important;
}
</style>