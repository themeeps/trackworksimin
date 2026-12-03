<?php
if (!defined('website')) {
    include("index.php");
    die();
}

error_reporting(E_ALL);
ini_set('display_errors', 1);

$user_plant = $_SESSION['role'];
$filterPlant = "";
if($_SESSION['role'] == 'Plant 1' || $_SESSION['role'] == 'Plant 2' || $_SESSION['role'] == 'Plant 3' || $_SESSION['role'] == 'Plant 4' || $_SESSION['role'] == 'Plant 5') {
    $filterPlant .= "AND a.plant = '$user_plant'";
}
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
                        <h3 class="box-title">Tarik Data Realisasi Berdasarkan Filter</h3>
                    </div>
                    <div class="box-body">
                        <form method="POST" action="" id="formTarikData">
                            <div class="row">
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label>Tanggal Awal <span class="text-danger">*</span></label>
                                        <input type="date" name="tglawal" class="form-control" required id="tglawal"> 
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label>Tanggal Akhir <span class="text-danger">*</span></label>
                                        <input type="date" name="tglakhir" class="form-control" required id="tglakhir">
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label>Filter Plant (Multiple)</label>
                                        <select name="filter_plant[]" id="filter_plant" class="form-control select2-plant" multiple="multiple" style="width:100%">
                                            <?php
                                            // ========== AMBIL DATA PLANT DARI DATABASE ==========
                                            $query_plant = "SELECT DISTINCT plant FROM tb_realisasi WHERE plant IS NOT NULL AND plant != '' ORDER BY plant ASC";
                                            $result_plant = mysqli_query($con, $query_plant);
                                            $plant_list = [];
                                            while($row_plant = mysqli_fetch_assoc($result_plant)) {
                                                $plant_value = trim($row_plant['plant']);
                                                if (!in_array($plant_value, $plant_list)) {
                                                    $plant_list[] = $plant_value;
                                                    echo '<option value="' . htmlspecialchars($plant_value) . '">' . htmlspecialchars($plant_value) . '</option>';
                                                }
                                            }
                                            ?>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label>Filter Sub Plant (Multiple)</label>
                                        <select name="filter_subplant[]" id="filter_subplant" class="form-control select2-subplant" multiple="multiple" style="width:100%">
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
                                <div class="col-md-12" style="padding-top:10px;">
                                    <button type="submit" class="btn btn-md btn-success" id="btnTarikData">
                                        <i class="fa fa-search"></i> Tarik Data
                                    </button>
                                    <button type="button" class="btn btn-md btn-default" onclick="resetFilter()">
                                        <i class="fa fa-refresh"></i> Reset
                                    </button>
                                </div>
                            </div>
                            
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="alert alert-info" style="margin-top:15px;">
                                        <i class="fa fa-info-circle"></i> 
                                        <strong>Info:</strong> Sistem akan menampilkan data realisasi pabrik berdasarkan filter yang dipilih. Untuk multiple pilih, gunakan Ctrl+Click.
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <!-- Hasil Data -->
        <div class="row" id="resultContainer" style="display:none;">
            <div class="col-md-12">
                <div class="box box-primary">
                    <div class="box-header with-border">
                        <h3 class="box-title"><i class="fa fa-list"></i> Hasil Data Realisasi</h3>
                        <div class="box-tools pull-right">
                            <span class="badge bg-green" id="totalRecords">0 Record</span>
                            <span class="badge bg-yellow" id="periodeInfo"></span>
                            <span class="badge bg-blue" id="filterInfo"></span>
                        </div>
                    </div>
                    <div class="box-body">
                        <div class="table-responsive">
                            <table class="table table-bordered table-striped table-hover" id="tableRealisasi">
                                <thead>
                                    <tr>
                                        <th style="width:3%;">No</th>
                                        <th style="width:8%;">No SJ</th>
                                        <th style="width:10%;">Tanggal SJ</th>
                                        <th style="width:10%;">Daerah</th>
                                        <th style="width:12%;">Gudang / Toko</th>
                                        <th style="width:5%;">UP</th>
                                        <th style="width:8%;">Type</th>
                                        <th style="width:8%;">Warna</th>
                                        <th style="width:8%;">EXP</th>
                                        <th style="width:8%;">ECO</th>
                                        <th style="width:8%;">TOTAL</th>
                                        <th style="width:8%;">DO</th>
                                        <th style="width:10%;">PO</th>
                                        <th style="width:8%;">No Cont</th>
                                        <th style="width:10%;">Ekspedisi</th>
                                        <th style="width:8%;">Tipe Kiriman</th>
                                        <th style="width:8%;">Plant</th>
                                        <th style="width:8%;">Sub Plant</th>
                                        <th style="width:10%;">Keterangan</th>
                                        <th style="width:8%;">Shading</th>
                                        <th style="width:10%;">Timbangan</th>
                                        <th style="width:8%;">Kondisi</th>
                                    </tr>
                                </thead>
                                <tbody id="resultBody">
                                    <tr>
                                        <td colspan="22" class="text-center text-muted">
                                            <i class="fa fa-inbox"></i> Silahkan pilih filter dan klik "Tarik Data"
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- OVERLAY LOADING -->
        <div id="overlay" style="display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.7); z-index:9999; text-align:center;">
            <div id="loader" style="position:absolute; top:50%; left:50%; transform:translate(-50%, -50%); background:#fff; padding:20px 40px; border-radius:5px; color:#333; text-align:center; min-width:300px;">
                <i class="fa fa-spinner fa-spin fa-3x" style="color:#3c8dbc;"></i>
                <p style="margin-top:10px; font-size:16px;">Mohon tunggu, data sedang diproses...</p>
                <p id="progressText" style="font-size:14px; color:#666;"></p>
            </div>
        </div>
    </section>
</div>

<!-- JS & CSS -->
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<link href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/css/select2.min.css" rel="stylesheet" />
<script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/js/select2.min.js"></script>

<script>
$(document).ready(function() {
    // Set default date to today
    let today = new Date().toISOString().split('T')[0];
    $('#tglawal').val(today);
    $('#tglakhir').val(today);
    
    // Init Select2 Multiple
    $('.select2-plant').select2({
        placeholder: '-- Pilih Plant (Multiple) --',
        allowClear: true,
        width: '100%'
    });
    
    $('.select2-subplant').select2({
        placeholder: '-- Pilih Sub Plant (Multiple) --',
        allowClear: true,
        width: '100%'
    });
    
    // Form submit
    $('#formTarikData').on('submit', function(e) {
        e.preventDefault();
        tarikData();
    });
});

function showLoader(message) {
    $('#overlay').show();
    $('#progressText').text(message || 'Mohon tunggu, data sedang diproses...');
}

function hideLoader() {
    $('#overlay').hide();
}

function resetFilter() {
    let today = new Date().toISOString().split('T')[0];
    $('#tglawal').val(today);
    $('#tglakhir').val(today);
    $('#filter_plant').val(null).trigger('change');
    $('#filter_subplant').val(null).trigger('change');
    $('#resultContainer').hide();
    $('#resultBody').html('<tr><td colspan="22" class="text-center text-muted"><i class="fa fa-inbox"></i> Silahkan pilih filter dan klik "Tarik Data"</td></tr>');
    Swal.fire({ 
        icon: 'success', 
        title: 'Berhasil!', 
        text: 'Filter telah direset', 
        timer: 1500, 
        showConfirmButton: false 
    });
}

function formatDate(dateString) {
    if (!dateString) return '-';
    let date = new Date(dateString);
    let day = String(date.getDate()).padStart(2, '0');
    let month = String(date.getMonth() + 1).padStart(2, '0');
    let year = date.getFullYear();
    return day + '/' + month + '/' + year;
}

function formatNumber(num) {
    if (num === null || num === undefined || isNaN(num)) return '0';
    return Number(num).toLocaleString('id-ID');
}

function tarikData() {
    let tglawal = $('#tglawal').val();
    let tglakhir = $('#tglakhir').val();
    let filterPlant = $('#filter_plant').val() || [];
    let filterSubplant = $('#filter_subplant').val() || [];
    
    if (!tglawal || !tglakhir) {
        Swal.fire({ 
            icon: 'error', 
            title: 'Oops...', 
            text: 'Silahkan pilih tanggal awal dan tanggal akhir terlebih dahulu!' 
        });
        return false;
    }
    
    if (tglawal > tglakhir) {
        Swal.fire({ 
            icon: 'error', 
            title: 'Oops...', 
            text: 'Tanggal awal tidak boleh lebih besar dari tanggal akhir!' 
        });
        return false;
    }
    
    showLoader('Mempersiapkan data...');
    $('#resultContainer').hide();
    
    let formData = new FormData();
    formData.append('tglawal', tglawal);
    formData.append('tglakhir', tglakhir);
    formData.append('action', 'tarik_data');
    
    // ========== KIRIM FILTER PLANT ==========
    if (filterPlant.length > 0) {
        filterPlant.forEach(function(val) {
            formData.append('filter_plant[]', val);
        });
    }
    
    // ========== KIRIM FILTER SUBPLANT ==========
    if (filterSubplant.length > 0) {
        filterSubplant.forEach(function(val) {
            formData.append('filter_subplant[]', val);
        });
    }

    fetch('<?php echo $BaseUrl; ?>/models/tarik_realisasi_ajax.php', {
        method: 'POST',
        body: formData,
        credentials: 'same-origin'
    })
    .then(function(response) {
        return response.text();
    })
    .then(function(text) {
        try {
            var data = JSON.parse(text);
            return data;
        } catch(e) {
            console.error('Invalid JSON:', text);
            throw new Error('Response tidak valid dari server');
        }
    })
    .then(function(data) {
        hideLoader();
        
        if (data.status === 'success') {
            displayData(data);
            Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: 'Data berhasil ditemukan: ' + data.total + ' record',
                timer: 2000,
                showConfirmButton: false
            });
        } else {
            $('#resultBody').html('<tr><td colspan="22" class="text-center text-muted"><i class="fa fa-inbox"></i> ' + data.message + '</td></tr>');
            $('#resultContainer').show();
            Swal.fire({
                icon: 'warning',
                title: 'Info',
                text: data.message,
                timer: 3000,
                showConfirmButton: false
            });
        }
    })
    .catch(function(error) {
        console.error('Error:', error);
        hideLoader();
        Swal.fire({
            icon: 'error',
            title: 'Error!',
            text: 'Terjadi kesalahan pada sistem: ' + error.message
        });
    });
}

function displayData(data) {
    let html = '';
    let no = 1;
    
    if (data.data && data.data.length > 0) {
        // ========== HITUNG GRAND TOTAL ==========
        let grandTotalExp = 0;
        let grandTotalEco = 0;
        let grandTotalJumlah = 0;
        
        // Group data by nmr_sj
        var groups = {};
        data.data.forEach(function(item) {
            if (item.id_subrealisasi > 0) {
                var key = item.nmr_sj;
                if (!groups[key]) {
                    groups[key] = {
                        header: item,
                        details: []
                    };
                }
                groups[key].details.push(item);
            }
        });
        
        // ========== HITUNG GRAND TOTAL ==========
        data.data.forEach(function(item) {
            if (item.id_subrealisasi > 0) {
                grandTotalExp += parseFloat(item.exp) || 0;
                grandTotalEco += parseFloat(item.eco) || 0;
                grandTotalJumlah += (parseFloat(item.exp) || 0) + (parseFloat(item.eco) || 0);
            }
        });
        
        // ========== GRAND TOTAL (DI ATAS) ==========
        html += '<tr style="background:#fbe2c9;font-weight:bold;">';
        html += '<td colspan="8" style="text-align:center;">GRAND TOTAL</td>';
        html += '<td style="text-align:right;color:#28a745;">' + formatNumber(grandTotalExp) + '</td>';
        html += '<td style="text-align:right;color:#007bff;">' + formatNumber(grandTotalEco) + '</td>';
        html += '<td style="text-align:right;color:#dc3545;">' + formatNumber(grandTotalJumlah) + '</td>';
        html += '<td colspan="11"></td>';
        html += '</tr>';
        
        // ========== LOOP PER SJ ==========
        var sjKeys = Object.keys(groups);
        sjKeys.forEach(function(key) {
            var group = groups[key];
            var header = group.header;
            var details = group.details;
            
            var sjExp = 0;
            var sjEco = 0;
            var sjJumlah = 0;
            
            details.forEach(function(detail) {
                sjExp += parseFloat(detail.exp) || 0;
                sjEco += parseFloat(detail.eco) || 0;
                sjJumlah += (parseFloat(detail.exp) || 0) + (parseFloat(detail.eco) || 0);
            });
            
            // Tampilkan detail barang
            details.forEach(function(item, index) {
                var subplant = item.subplant || '';
                var subplantLetter = '';
                if (subplant && !isNaN(subplant)) {
                    subplantLetter = '0';
                } else if (subplant) {
                    var match = subplant.match(/[A-Za-z]+/);
                    subplantLetter = match ? match[0].toUpperCase() : '';
                }
                
                var exp = parseFloat(item.exp) || 0;
                var eco = parseFloat(item.eco) || 0;
                var jumlah = exp + eco;
                
                var customerName = 'GUDANG';
                if (item.kd_customer && item.kd_customer != 0 && item.kd_customer != '0') {
                    customerName = item.nama_customer || '-';
                }
                
                html += '<tr>';
                html += '<td style="text-align:center;">' + no++ + '</td>';
                html += '<td>' + (item.nmr_sj || '-') + '</td>';
                html += '<td style="text-align:center;">' + formatDate(item.tanggal) + '</td>';
                html += '<td>' + (item.tujuan || '-') + '</td>';
                html += '<td>' + customerName + '</td>';
                html += '<td style="text-align:center;">' + ((item.up == 0) ? '-' : item.up) + '</td>';
                html += '<td>' + (item.nmr_seri || '-') + '</td>';
                html += '<td>' + (item.warna || '-') + '</td>';
                html += '<td style="text-align:right;">' + formatNumber(exp) + '</td>';
                html += '<td style="text-align:right;">' + formatNumber(eco) + '</td>';
                html += '<td style="text-align:right;">' + formatNumber(jumlah) + '</td>';
                html += '<td>' + (item.no_do || '-') + '</td>';
                html += '<td>' + (item.no_po || '-') + '</td>';
                html += '<td>' + (item.no_cont || '-') + '</td>';
                html += '<td>' + (item.ekspedisi || '-') + '</td>';
                html += '<td>' + (item.tipe_kendaraan || '-') + '</td>';
                html += '<td>' + (item.plant || '-') + '</td>';
                html += '<td>' + subplantLetter + '</td>';
                html += '<td>' + (item.ket_1 || '-') + '</td>';
                html += '<td>' + (item.shading || '-') + '</td>';
                html += '<td>' + (item.timbangan || '-') + '</td>';
                html += '<td>' + (item.kondisi || '-') + '</td>';
                html += '</tr>';
            });
            
            // ========== TOTAL PER SJ (DI BAWAH DETAIL) ==========
            html += '<tr style="background:#dddddd;font-weight:bold;">';
            html += '<td colspan="8" style="text-align:right;">Total ' + key + '</td>';
            html += '<td style="text-align:right;">' + formatNumber(sjExp) + '</td>';
            html += '<td style="text-align:right;">' + formatNumber(sjEco) + '</td>';
            html += '<td style="text-align:right;">' + formatNumber(sjJumlah) + '</td>';
            html += '<td colspan="11"></td>';
            html += '</tr>';
        });
        
        var totalRecords = 0;
        data.data.forEach(function(item) {
            if (item.id_subrealisasi > 0) totalRecords++;
        });
        
        $('#totalRecords').text(totalRecords + ' Record');
        $('#periodeInfo').text(formatDate($('#tglawal').val()) + ' - ' + formatDate($('#tglakhir').val()));
        
        // Show filter info
        let filterInfo = [];
        let selectedPlant = $('#filter_plant').val() || [];
        let selectedSubplant = $('#filter_subplant').val() || [];
        if (selectedPlant.length > 0) filterInfo.push('Plant: ' + selectedPlant.join(', '));
        if (selectedSubplant.length > 0) filterInfo.push('Sub Plant: ' + selectedSubplant.join(', '));
        $('#filterInfo').text(filterInfo.length > 0 ? ' | ' + filterInfo.join(' | ') : '');
        
    } else {
        html = '<tr><td colspan="22" class="text-center text-muted"><i class="fa fa-inbox"></i> Tidak ada data dalam filter yang dipilih</td></tr>';
        $('#totalRecords').text('0 Record');
        $('#periodeInfo').text('');
        $('#filterInfo').text('');
    }
    
    $('#resultBody').html(html);
    $('#resultContainer').show();
}
</script>

<style>
.box-footer .btn { margin-right: 10px; margin-bottom: 5px; }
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
.table > tbody > tr > td {
    vertical-align: middle;
    font-size: 12px;
}
.table-hover > tbody > tr:hover {
    background-color: #f5f5f5;
}
.badge {
    font-size: 14px;
    padding: 5px 12px;
}
.bg-green {
    background-color: #28a745;
    color: white;
}
.bg-yellow {
    background-color: #ffc107;
    color: #333;
}
.bg-blue {
    background-color: #007bff;
    color: white;
}
.table-condensed > thead > tr > th {
    background: #f7d21c;
    text-align: center;
    font-size: 11px;
    white-space: nowrap;
}
.table-condensed > tbody > tr > td {
    padding: 3px 5px;
}
.select2-container--default .select2-selection--multiple {
    min-height: 34px;
    border: 1px solid #d2d6de;
    border-radius: 3px;
}
.select2-container--default .select2-selection--multiple .select2-selection__choice {
    background-color: #3c8dbc;
    border: 1px solid #367fa9;
    color: #fff;
    border-radius: 3px;
    padding: 0 6px;
    margin-top: 3px;
    font-size: 12px;
}
.select2-container--default .select2-selection--multiple .select2-selection__choice__remove {
    color: #fff;
    margin-right: 3px;
}
.select2-container--default .select2-selection--multiple .select2-selection__choice__remove:hover {
    color: #ff6b6b;
}
</style>