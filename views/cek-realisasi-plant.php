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
                                        <label>Tanggal Awal</label>
                                        <input type="date" name="tglawal" class="form-control" id="tglawal"> 
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label>Tanggal Akhir</label>
                                        <input type="date" name="tglakhir" class="form-control" id="tglakhir">
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label>Nomor SJ</label>
                                        <input type="text" name="nmr_sj" class="form-control" id="nmr_sj" placeholder="Masukkan Nomor SJ" onkeyup="this.value = this.value.toUpperCase()">
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label>Plant</label>
                                        <select name="plant" id="plant" class="form-control select2-plant" style="width:100%">
                                            <option value="">-- Semua Plant --</option>
                                            <option value="Plant 1">Plant 1</option>
                                            <option value="Plant 2">Plant 2</option>
                                            <option value="Plant 3">Plant 3</option>
                                            <option value="Plant 4">Plant 4</option>
                                            <option value="Plant 5">Plant 5</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label>Daerah (Cabang)</label>
                                        <select name="id_cabang" id="id_cabang" class="form-control select2-cabang" style="width:100%">
                                            <option value="">-- Semua Cabang --</option>
                                            <?php
                                            $query_cabang = "SELECT id_cabang, kode_cabang, nama_cabang FROM tbl_cabang ORDER BY nama_cabang ASC";
                                            $result_cabang = mysqli_query($con, $query_cabang);
                                            while($row_cabang = mysqli_fetch_assoc($result_cabang)) {
                                                echo '<option value="' . $row_cabang['id_cabang'] . '">' . $row_cabang['kode_cabang'] . ' - ' . $row_cabang['nama_cabang'] . '</option>';
                                            }
                                            ?>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label>Customer</label>
                                        <select name="kd_customer" id="kd_customer" class="form-control select2-customer" style="width:100%">
                                            <option value="">-- Semua Customer --</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-4" style="padding-top:25px;">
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
                                    <div class="alert alert-info">
                                        <i class="fa fa-info-circle"></i> 
                                        <strong>Info:</strong> Sistem akan menampilkan data realisasi pabrik berdasarkan filter yang dipilih.
                                        <br>Kosongkan filter untuk menampilkan semua data.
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
                            <span class="badge bg-yellow" id="filterInfo"></span>
                            <!-- ========== TAMBAHKAN SEARCH BOX ========== -->
                            <div class="input-group input-group-sm" style="width:250px; display:inline-block; margin-left:10px;">
                                <input type="text" id="searchSJ" class="form-control" placeholder="Cari Surat Jalan..." onkeyup="searchTable()">
                                <span class="input-group-btn">
                                    <button class="btn btn-default" type="button" onclick="searchTable()">
                                        <i class="fa fa-search"></i>
                                    </button>
                                </span>
                            </div>
                        </div>
                    </div>
                    <div class="box-body">
                        <div class="table-responsive" style="max-height:600px; overflow-y:auto; overflow-x:auto;">
                            <table class="table table-bordered table-striped table-hover" id="tableRealisasi">
                                <thead style="position:sticky; top:0; z-index:10;">
                                    <tr>
                                        <th style="width:3%; background:#f7d21c; text-align:center;">No</th>
                                        <th style="width:8%; background:#f7d21c; text-align:center;">No SJ</th>
                                        <th style="width:10%; background:#f7d21c; text-align:center;">Tgl SJ</th>
                                        <th style="width:12%; background:#f7d21c; text-align:center;">Daerah</th>
                                        <th style="width:12%; background:#f7d21c; text-align:center;">Gudang / Toko</th>
                                        <th style="width:5%; background:#f7d21c; text-align:center;">UP</th>
                                        <th style="width:8%; background:#f7d21c; text-align:center;">Type</th>
                                        <th style="width:8%; background:#f7d21c; text-align:center;">Warna</th>
                                        <th style="width:8%; background:#f7d21c; text-align:center;">EXP</th>
                                        <th style="width:8%; background:#f7d21c; text-align:center;">ECO</th>
                                        <th style="width:8%; background:#f7d21c; text-align:center;">TOTAL</th>
                                        <th style="width:8%; background:#f7d21c; text-align:center;">DO</th>
                                        <th style="width:10%; background:#f7d21c; text-align:center;">PO</th>
                                        <th style="width:8%; background:#f7d21c; text-align:center;">No Cont</th>
                                        <th style="width:10%; background:#f7d21c; text-align:center;">Ekspedisi</th>
                                        <th style="width:8%; background:#f7d21c; text-align:center;">Tipe Kiriman</th>
                                        <th style="width:10%; background:#f7d21c; text-align:center;">Keterangan</th>
                                        <th style="width:8%; background:#f7d21c; text-align:center;">Shading</th>
                                        <th style="width:8%; background:#f7d21c; text-align:center;">Sub Plant</th>
                                        <th style="width:10%; background:#f7d21c; text-align:center;">Timbangan</th>
                                        <th style="width:8%; background:#f7d21c; text-align:center;">Kondisi</th>
                                    </tr>
                                </thead>
                                <tbody id="resultBody">
                                    <tr>
                                        <td colspan="21" class="text-center text-muted">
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
<!-- Select2 CSS & JS -->
<link href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/css/select2.min.css" rel="stylesheet" />
<script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/js/select2.min.js"></script>

<script>
$(document).ready(function() {
    // Inisialisasi Select2
    $('.select2-plant').select2({ placeholder: '-- Semua Plant --', allowClear: true, width: '100%' });
    $('.select2-cabang').select2({ placeholder: '-- Semua Cabang --', allowClear: true, width: '100%' });
    $('.select2-customer').select2({ placeholder: '-- Semua Customer --', allowClear: true, width: '100%' });
    
    // Set default date to today
    let today = new Date().toISOString().split('T')[0];
    $('#tglawal').val(today);
    $('#tglakhir').val(today);
    
    // Event change cabang untuk load customer
    $('#id_cabang').change(function() {
        var id_cabang = $(this).val();
        if (id_cabang) {
            loadCustomer(id_cabang);
        } else {
            $('#kd_customer').html('<option value="">-- Semua Customer --</option>');
            $('#kd_customer').trigger('change');
        }
    });
    
    // Form submit
    $('#formTarikData').on('submit', function(e) {
        e.preventDefault();
        tarikData();
    });
});

// ========== FUNGSI SEARCH ==========
function searchTable() {
    var input = document.getElementById("searchSJ");
    var filter = input.value.toUpperCase().trim();
    var table = document.getElementById("tableRealisasi");
    var rows = table.getElementsByTagName("tr");
    
    // Lewati baris pertama (header) dan baris grand total
    var skipRows = ['GRAND TOTAL', 'Total'];
    
    for (var i = 1; i < rows.length; i++) {
        var row = rows[i];
        var cells = row.getElementsByTagName("td");
        var found = false;
        
        // Cek apakah ini baris total (skip)
        var firstCell = cells[0] ? cells[0].textContent.toUpperCase() : '';
        if (firstCell.includes('GRAND TOTAL') || firstCell.includes('TOTAL')) {
            row.style.display = "";
            continue;
        }
        
        if (cells.length > 0) {
            // Cari di kolom No SJ (kolom ke-2)
            var sjCell = cells[1];
            if (sjCell) {
                var txtValue = sjCell.textContent || sjCell.innerText;
                if (txtValue.toUpperCase().indexOf(filter) > -1) {
                    found = true;
                }
            }
            
            // Jika tidak ditemukan, cari di semua kolom
            if (!found && filter !== '') {
                for (var j = 0; j < cells.length; j++) {
                    var cellValue = cells[j].textContent || cells[j].innerText;
                    if (cellValue.toUpperCase().indexOf(filter) > -1) {
                        found = true;
                        break;
                    }
                }
            }
            
            row.style.display = found ? "" : "none";
        }
    }
}

// ========== FUNGSI LAINNYA ==========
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
                var options = '<option value="">-- Semua Customer --</option>';
                $.each(response.data, function(index, customer) {
                    options += '<option value="' + customer.id_customer + '">' + 
                              customer.kode_cabang + ' - ' + customer.nama_customer + 
                              '</option>';
                });
                $('#kd_customer').html(options);
                $('#kd_customer').trigger('change');
            } else {
                $('#kd_customer').html('<option value="">-- Tidak ada customer --</option>');
                $('#kd_customer').trigger('change');
            }
        },
        error: function() {
            alert('Gagal memuat data customer');
        }
    });
}

function showLoader(message = 'Mohon tunggu, data sedang diproses...') {
    $('#overlay').show();
    $('#progressText').text(message);
}

function hideLoader() {
    $('#overlay').hide();
}

function resetFilter() {
    let today = new Date().toISOString().split('T')[0];
    $('#tglawal').val(today);
    $('#tglakhir').val(today);
    $('#nmr_sj').val('');
    $('#plant').val('').trigger('change');
    $('#id_cabang').val('').trigger('change');
    $('#kd_customer').html('<option value="">-- Semua Customer --</option>');
    $('#kd_customer').trigger('change');
    $('#searchSJ').val('');
    $('#resultContainer').hide();
    $('#resultBody').html('<tr><td colspan="21" class="text-center text-muted"><i class="fa fa-inbox"></i> Silahkan pilih filter dan klik "Tarik Data"</td></tr>');
    Swal.fire({ 
        icon: 'success', 
        title: 'Berhasil!', 
        text: 'Semua filter telah direset', 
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
    let nmr_sj = $('#nmr_sj').val().trim();
    let plant = $('#plant').val();
    let id_cabang = $('#id_cabang').val();
    let kd_customer = $('#kd_customer').val();
    
    // Validasi: minimal satu filter harus diisi
    if (!tglawal && !tglakhir && !nmr_sj && !plant && !id_cabang && !kd_customer) {
        Swal.fire({ 
            icon: 'warning', 
            title: 'Perhatian', 
            text: 'Silahkan isi minimal satu filter untuk mencari data!' 
        });
        return false;
    }
    
    // Jika tanggal diisi hanya satu
    if ((tglawal && !tglakhir) || (!tglawal && tglakhir)) {
        Swal.fire({ 
            icon: 'error', 
            title: 'Oops...', 
            text: 'Silahkan isi tanggal awal DAN tanggal akhir secara lengkap!' 
        });
        return false;
    }
    
    if (tglawal && tglakhir && tglawal > tglakhir) {
        Swal.fire({ 
            icon: 'error', 
            title: 'Oops...', 
            text: 'Tanggal awal tidak boleh lebih besar dari tanggal akhir!' 
        });
        return false;
    }
    
    showLoader('Mempersiapkan data...');
    $('#resultContainer').hide();
    $('#searchSJ').val('');
    
    let formData = new FormData();
    formData.append('tglawal', tglawal || '');
    formData.append('tglakhir', tglakhir || '');
    formData.append('nmr_sj', nmr_sj || '');
    formData.append('plant', plant || '');
    formData.append('id_cabang', id_cabang || '');
    formData.append('kd_customer', kd_customer || '');
    formData.append('action', 'tarik_data_filter');

    fetch('<?php echo $BaseUrl; ?>/models/tarik_realisasi_filter_ajax.php', {
        method: 'POST',
        body: formData,
        credentials: 'same-origin'
    })
    .then(response => response.json())
    .then(data => {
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
            $('#resultBody').html('<tr><td colspan="21" class="text-center text-muted"><i class="fa fa-inbox"></i> ' + data.message + '</td></tr>');
            $('#resultContainer').show();
            Swal.fire({
                icon: 'warning',
                title: 'Info',
                text: data.message,
                timer: 2000,
                showConfirmButton: false
            });
        }
    })
    .catch(error => {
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
        
        // Hitung grand total
        data.data.forEach(function(item) {
            if (item.id_subrealisasi > 0) {
                grandTotalExp += parseFloat(item.exp) || 0;
                grandTotalEco += parseFloat(item.eco) || 0;
                grandTotalJumlah += (parseFloat(item.exp) || 0) + (parseFloat(item.eco) || 0);
            }
        });
        
        // ========== GRAND TOTAL ==========
        html += '<tr style="background:#fbe2c9;font-weight:bold;">';
        html += '<td colspan="8" style="text-align:center;">GRAND TOTAL</td>';
        html += '<td style="text-align:right;color:#28a745;">' + formatNumber(grandTotalExp) + '</td>';
        html += '<td style="text-align:right;color:#007bff;">' + formatNumber(grandTotalEco) + '</td>';
        html += '<td style="text-align:right;color:#dc3545;">' + formatNumber(grandTotalJumlah) + '</td>';
        html += '<td colspan="10"></td>';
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
            
            // Detail barang
            details.forEach(function(item) {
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
                html += '<td>' + (item.ket_1 || '-') + '</td>';
                html += '<td>' + (item.shading || '-') + '</td>';
                html += '<td>' + subplantLetter + '</td>';
                html += '<td>' + (item.timbangan || '-') + '</td>';
                html += '<td>' + (item.kondisi || '-') + '</td>';
                html += '</tr>';
            });
            
            // Total per SJ
            html += '<tr style="background:#dddddd;font-weight:bold;">';
            html += '<td colspan="8" style="text-align:right;">Total ' + key + '</td>';
            html += '<td style="text-align:right;">' + formatNumber(sjExp) + '</td>';
            html += '<td style="text-align:right;">' + formatNumber(sjEco) + '</td>';
            html += '<td style="text-align:right;">' + formatNumber(sjJumlah) + '</td>';
            html += '<td colspan="10"></td>';
            html += '</tr>';
        });
        
        var totalRecords = 0;
        data.data.forEach(function(item) {
            if (item.id_subrealisasi > 0) totalRecords++;
        });
        
        $('#totalRecords').text(totalRecords + ' Record');
        
        // Tampilkan info filter
        var filterText = '';
        if ($('#nmr_sj').val()) filterText += ' SJ: ' + $('#nmr_sj').val();
        if ($('#plant').val()) filterText += ' | Plant: ' + $('#plant').val();
        if ($('#id_cabang').val()) {
            var cabangText = $('#id_cabang option:selected').text();
            filterText += ' | Daerah: ' + cabangText;
        }
        if ($('#kd_customer').val()) {
            var customerText = $('#kd_customer option:selected').text();
            filterText += ' | Customer: ' + customerText;
        }
        if ($('#tglawal').val() && $('#tglakhir').val()) {
            filterText = 'Periode: ' + formatDate($('#tglawal').val()) + ' - ' + formatDate($('#tglakhir').val()) + filterText;
        }
        $('#filterInfo').text(filterText);
        
    } else {
        html = '<tr><td colspan="21" class="text-center text-muted"><i class="fa fa-inbox"></i> Tidak ada data dengan filter yang dipilih</td></tr>';
        $('#totalRecords').text('0 Record');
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
.table-condensed > thead > tr > th {
    background: #f7d21c;
    text-align: center;
    font-size: 11px;
    white-space: nowrap;
}
.table-condensed > tbody > tr > td {
    padding: 3px 5px;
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

/* ========== STYLING SCROLL & STICKY HEADER ========== */
.table-responsive {
    max-height: 600px;
    overflow-y: auto;
    overflow-x: auto;
    border: 1px solid #ddd;
    border-radius: 4px;
}

.table-responsive thead th {
    position: sticky;
    top: 0;
    z-index: 10;
    background: #f7d21c;
    border-bottom: 2px solid #ddd;
}

.table-responsive thead th:after {
    content: '';
    position: absolute;
    left: 0;
    bottom: -2px;
    width: 100%;
    border-bottom: 2px solid #ddd;
}

.table-responsive tbody tr:hover {
    background-color: #f5f5f5;
}

/* Search box styling */
.input-group-sm {
    display: inline-flex !important;
    width: 250px !important;
}

.input-group-sm input {
    height: 30px !important;
    font-size: 12px !important;
}

.input-group-sm .btn {
    height: 30px !important;
    padding: 0 10px !important;
}

.box-tools .badge {
    font-size: 12px;
    padding: 4px 10px;
}

/* Styling untuk total row */
tr[style*="background:#fbe2c9"] td,
tr[style*="background:#dddddd"] td {
    font-weight: bold;
}
</style>