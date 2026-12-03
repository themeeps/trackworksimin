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
        <h1>Realisasi Plant</h1>
        <ol class="breadcrumb">
            <li><a href="#"><i class="fa fa-book"></i> Realisasi</a></li>
            <li class="active">Realisasi Plant</li>
        </ol>
    </section>

    <section class="content">
        <div class="row">
            <div class="col-md-12">
                <div class="box box-success">
                    <div class="box-header with-border">
                        <h3 class="box-title">Download Realisasi Plant</h3>
                    </div>
                    <div class="box-body">
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Plant</label>
                                    <select name="plant" id="plant" class="form-control" required>
                                        <option value="all">Semua Plant</option>
                                        <option value="Plant 1">Plant 1</option>
                                        <option value="Plant 2">Plant 2</option>
                                        <option value="Plant 3">Plant 3</option>
                                        <option value="Plant 4">Plant 4</option>
                                        <option value="Plant 5">Plant 5</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Dari Tanggal</label>
                                    <input type="text" name="tglawal" id="tglawal" class="form-control datepickeradd" autocomplete="off" placeholder="dd/mm/yyyy">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Sampai Tanggal</label>
                                    <input type="text" name="tglakhir" id="tglakhir" class="form-control datepickeradd" autocomplete="off" placeholder="dd/mm/yyyy">
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="box-footer">
                        <button type="button" class="btn btn-md btn-primary" id="btnDownload" onclick="confirmDownload()">
                            <i class="fa fa-download"></i> Download Realisasi Plant
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Full-page overlay for loading spinner -->
        <div id="overlay" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.7); z-index: 9999; text-align: center;">
            <div id="loader" style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); background: #fff; padding: 20px 40px; border-radius: 5px; color: #333; text-align: center;">
                <i class="fa fa-spinner fa-spin fa-3x"></i>
                <p>Mohon tunggu, proses download sedang berjalan</p>
            </div>
        </div>

        <!-- Hidden iframe for fallback -->
        <iframe id="downloadFrame" style="display: none;" src="" width="0" height="0"></iframe>
    </section>
</div>

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.9.0/js/bootstrap-datepicker.min.js"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.9.0/css/bootstrap-datepicker.min.css">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
$(document).ready(function() {
    $('.datepickeradd').datepicker({
        format: 'dd/mm/yyyy',
        autoclose: true,
        todayHighlight: true
    });
});

// Function to show the overlay (loader)
function showLoader() {
    document.getElementById('overlay').style.display = 'block';
}

// Function to hide the overlay (loader)
function hideLoader() {
    document.getElementById('overlay').style.display = 'none';
}

// Function to handle confirmation before download
function confirmDownload() {
    var plant = document.getElementById('plant').value;
    var tglawal = document.getElementById('tglawal').value;
    var tglakhir = document.getElementById('tglakhir').value;
    
    // Validasi jika tanggal tidak lengkap
    if ((tglawal && !tglakhir) || (!tglawal && tglakhir)) {
        Swal.fire({
            icon: 'error',
            title: 'Oops...',
            text: 'Tanggal awal dan akhir harus diisi kedua-duanya atau kosongkan keduanya!'
        });
        return false;
    }
    
    // Konfirmasi download
    Swal.fire({
        title: 'Konfirmasi Download',
        text: "Apakah Anda yakin ingin mendownload data realisasi plant?",
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Ya, Download!',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            downloadFile();
        }
    });
}

// Function to trigger the download
function downloadFile() {
    showLoader();
    
    var plant = document.getElementById('plant').value;
    var tglawal = document.getElementById('tglawal').value;
    var tglakhir = document.getElementById('tglakhir').value;
    
    // Buat form data
    var formData = new FormData();
    formData.append('plant', plant);
    formData.append('tglawal', tglawal);
    formData.append('tglakhir', tglakhir);
    
    // Gunakan fetch dengan mode yang lebih baik
    fetch('<?php echo $BaseUrl; ?>/models/export_realisasi_plant.php', {
        method: 'POST',
        body: formData,
        mode: 'cors',
        credentials: 'same-origin'
    })
    .then(response => {
        if (!response.ok) {
            throw new Error('HTTP error! status: ' + response.status);
        }
        return response.blob();
    })
    .then(blob => {
        // Cek apakah blob adalah error message (bukan excel)
        if (blob.type === 'application/json' || blob.size < 100) {
            // Bisa jadi ini error message, baca sebagai text
            return blob.text().then(text => {
                throw new Error(text.substring(0, 200));
            });
        }
        
        const downloadUrl = window.URL.createObjectURL(blob);
        const link = document.createElement('a');
        link.href = downloadUrl;
        link.download = 'Realisasi_Plant.xlsx';
        document.body.appendChild(link);
        link.click();
        document.body.removeChild(link);
        window.URL.revokeObjectURL(downloadUrl);
        
        hideLoader();
        Swal.fire({
            icon: 'success',
            title: 'Berhasil!',
            text: 'File telah terdownload',
            timer: 2000
        });
    })
    .catch(error => {
        console.error('Error:', error);
        hideLoader();
        Swal.fire({
            icon: 'error',
            title: 'Download Gagal!',
            text: 'Error: ' + error.message + '. Cek console untuk detail.'
        });
    });
}
</script>