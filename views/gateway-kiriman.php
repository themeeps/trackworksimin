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
        <h1>WhatsApp Gateway Kiriman</h1>
        <ol class="breadcrumb">
            <li><a href="#"><i class="fa fa-whatsapp"></i> Gateway Kiriman</a></li>
            <li class="active">Whatsapp Gateway Kiriman</li>
        </ol>
    </section>

    <section class="content">
        <div class="row">
            <div class="col-md-12">
                <div class="box box-success">
                    <div class="box-header with-border">
                        <h3 class="box-title">Kirim Data Outstanding via WhatsApp</h3>
                    </div>
                    <div class="box-body">
                        <div class="row">
                            <!-- KOLOM 1 -->
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Tanggal Awal <span class="text-danger">*</span></label>
                                    <input type="date" name="tglawal" class="form-control" required id="tglawal"> 
                                </div>
                            </div>

                            <!-- KOLOM 2 -->
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Tanggal Akhir <span class="text-danger">*</span></label>
                                    <input type="date" name="tglakhir" class="form-control" required id="tglakhir">
                                </div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-12">
                                <div class="alert alert-info">
                                    <i class="fa fa-info-circle"></i> 
                                    <strong>Info:</strong> Sistem akan mengirimkan <strong>1 pesan WhatsApp per tanggal</strong> dalam range yang dipilih.
                                    Contoh: pilih 12-15 Juni 2026, maka akan terkirim 4 pesan (masing-masing untuk tanggal 12, 13, 14, 15).
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="box-footer">
                        <button type="button" class="btn btn-md btn-success" id="btnKirimWA" onclick="confirmKirimWA()">
                            <i class="fa fa-whatsapp"></i> Kirim WA
                        </button>
                        <button type="button" class="btn btn-md btn-primary" onclick="setHariIni()">
                            <i class="fa fa-calendar"></i> Hari Ini
                        </button>
                        <button type="button" class="btn btn-md btn-warning" onclick="setMingguIni()">
                            <i class="fa fa-calendar-week"></i> Minggu Ini
                        </button>
                        <button type="button" class="btn btn-md btn-default" onclick="resetFilter()">
                            <i class="fa fa-refresh"></i> Reset
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- OVERLAY LOADING -->
        <div id="overlay" style="display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.7); z-index:9999; text-align:center;">
            <div id="loader" style="position:absolute; top:50%; left:50%; transform:translate(-50%, -50%); background:#fff; padding:20px 40px; border-radius:5px; color:#333; text-align:center; min-width:300px;">
                <i class="fa fa-spinner fa-spin fa-3x" style="color:#25D366;"></i>
                <p style="margin-top:10px; font-size:16px;">Mohon tunggu, proses kirim WA sedang berjalan...</p>
                <p id="progressText" style="font-size:14px; color:#666;"></p>
            </div>
        </div>
    </section>
</div>

<!-- JS & CSS -->
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
$(document).ready(function() {
    // Set default date to today
    let today = new Date().toISOString().split('T')[0];
    $('#tglawal').val(today);
    $('#tglakhir').val(today);
});

function showLoader(message = 'Mohon tunggu, proses kirim WA sedang berjalan...') {
    $('#overlay').show();
    $('#progressText').text(message);
}

function updateProgress(message) {
    $('#progressText').text(message);
}

function hideLoader() {
    $('#overlay').hide();
}

function setHariIni() {
    let today = new Date().toISOString().split('T')[0];
    $('#tglawal').val(today);
    $('#tglakhir').val(today);
    Swal.fire({ 
        icon: 'success', 
        title: 'Berhasil!', 
        text: 'Tanggal diatur ke hari ini', 
        timer: 1500, 
        showConfirmButton: false 
    });
}

function setMingguIni() {
    let today = new Date();
    let firstDay = new Date(today);
    firstDay.setDate(today.getDate() - today.getDay()); // Minggu pertama (Minggu)
    
    // Jika hari Minggu, ambil 7 hari ke belakang
    if (today.getDay() === 0) {
        firstDay.setDate(today.getDate() - 6);
    }
    
    let lastDay = new Date(firstDay);
    lastDay.setDate(firstDay.getDate() + 6);
    
    $('#tglawal').val(firstDay.toISOString().split('T')[0]);
    $('#tglakhir').val(lastDay.toISOString().split('T')[0]);
    
    Swal.fire({ 
        icon: 'success', 
        title: 'Berhasil!', 
        text: 'Tanggal diatur ke minggu ini (Senin - Minggu)', 
        timer: 1500, 
        showConfirmButton: false 
    });
}

function resetFilter() {
    let today = new Date().toISOString().split('T')[0];
    $('#tglawal').val(today);
    $('#tglakhir').val(today);
    Swal.fire({ 
        icon: 'success', 
        title: 'Berhasil!', 
        text: 'Filter telah direset ke hari ini', 
        timer: 1500, 
        showConfirmButton: false 
    });
}

function confirmKirimWA() {
    let tglawal = $('#tglawal').val();
    let tglakhir = $('#tglakhir').val();
    
    if (!tglawal || !tglakhir) {
        Swal.fire({ 
            icon: 'error', 
            title: 'Oops...', 
            text: 'Silahkan pilih tanggal awal dan tanggal akhir terlebih dahulu!' 
        });
        return false;
    }
    
    // Validasi tanggal
    if (tglawal > tglakhir) {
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
    
    Swal.fire({
        title: 'Konfirmasi Kirim WA',
        html: `
            <p>Anda akan mengirim data outstanding untuk:</p>
            <p style="font-size:20px; font-weight:bold; color:#25D366;">
                ${diffDays} Hari
            </p>
            <p style="font-size:14px; color:#666;">
                ${formatDate(tglawal)} s/d ${formatDate(tglakhir)}
            </p>
            <p style="font-size:14px; color:#666; margin-top:10px;">
                <i class="fa fa-info-circle"></i> 
                Akan terkirim <strong>${diffDays} pesan WhatsApp</strong>
            </p>
        `,
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#25D366',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Ya, Kirim!',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) kirimWA();
    });
}

function formatDate(dateString) {
    let date = new Date(dateString);
    let day = String(date.getDate()).padStart(2, '0');
    let month = String(date.getMonth() + 1).padStart(2, '0');
    let year = date.getFullYear();
    return day + '/' + month + '/' + year;
}

function kirimWA() {
    let tglawal = $('#tglawal').val();
    let tglakhir = $('#tglakhir').val();
    
    showLoader('Mempersiapkan data...');
    
    let formData = new FormData();
    formData.append('tglawal', tglawal);
    formData.append('tglakhir', tglakhir);
    formData.append('action', 'kirim_wa');

    fetch('<?php echo $BaseUrl; ?>/models/gateway_kiriman_send.php', {
        method: 'POST',
        body: formData,
        credentials: 'same-origin'
    })
    .then(response => response.json())
    .then(data => {
        hideLoader();
        if (data.status === 'success') {
            // Tampilkan detail pengiriman
            let detailHtml = '<div style="text-align:left; max-height:300px; overflow-y:auto;">';
            if (data.details && data.details.length > 0) {
                data.details.forEach(function(msg) {
                    detailHtml += '<p style="margin:5px 0; font-size:13px;">' + msg + '</p>';
                });
            }
            detailHtml += '</div>';
            
            Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                html: `
                    <p style="font-size:16px;">${data.message}</p>
                    ${detailHtml}
                `,
                confirmButtonColor: '#25D366'
            });
        } else {
            let detailHtml = '<div style="text-align:left; max-height:300px; overflow-y:auto;">';
            if (data.details && data.details.length > 0) {
                data.details.forEach(function(msg) {
                    detailHtml += '<p style="margin:5px 0; font-size:13px;">' + msg + '</p>';
                });
            }
            detailHtml += '</div>';
            
            Swal.fire({
                icon: 'error',
                title: 'Gagal!',
                html: `
                    <p style="font-size:16px;">${data.message}</p>
                    ${detailHtml}
                `
            });
        }
    })
    .catch(error => {
        console.error(error);
        hideLoader();
        Swal.fire({
            icon: 'error',
            title: 'Error!',
            text: 'Terjadi kesalahan pada sistem'
        });
    });
}

// Prevent double click
document.getElementById('btnKirimWA').addEventListener('click', function() {
    if (this.disabled) return;
    this.disabled = true;
    setTimeout(() => { this.disabled = false; }, 5000);
});
</script>

<style>
.box-footer .btn { margin-right: 10px; margin-bottom: 5px; }
.btn-wa {
    background-color: #25D366;
    color: white;
}
.btn-wa:hover {
    background-color: #128C7E;
    color: white;
}
#progressText {
    margin-top: 10px;
    font-size: 14px;
    color: #666;
}
.alert-info {
    background-color: #d9edf7;
    border-color: #bce8f1;
    color: #31708f;
    padding: 10px 15px;
    border-radius: 4px;
}
</style>