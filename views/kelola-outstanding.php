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
        <h1>Kelola Data Outstanding</h1>
        <ol class="breadcrumb">
            <li><a href="#"><i class="fa fa-book"></i> Outstanding</a></li>
            <li class="active">Kelola Data</li>
        </ol>
    </section>

    <section class="content">
        <!-- FILTER SECTION -->
        <div class="row">
            <div class="col-md-12">
                <div class="box box-primary">
                    <div class="box-header with-border">
                        <h3 class="box-title"><i class="fa fa-filter"></i> Filter Data</h3>
                    </div>
                    <div class="box-body">
                        <div class="row">
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>Bulan</label>
                                    <select name="bulan" id="bulan" class="form-control select2" style="width:100%">
                                        <option value="">-- Pilih Bulan --</option>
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
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>Tahun</label>
                                    <select name="tahun" id="tahun" class="form-control select2" style="width:100%">
                                        <option value="">-- Pilih Tahun --</option>
                                        <?php
                                        $tahun_awal = date('Y') - 5;
                                        $tahun_akhir = date('Y') + 5;
                                        for ($i = $tahun_akhir; $i >= $tahun_awal; $i--) {
                                            echo "<option value='$i'>$i</option>";
                                        }
                                        ?>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>Tujuan</label>
                                    <select name="tujuan" id="tujuan" class="form-control select2" style="width:100%">
                                        <option value="">-- Pilih Tujuan --</option>
                                        <option value="GUDANG">GUDANG</option>
                                        <option value="BLK">BLK</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>User Created</label>
                                    <select name="user_created[]" id="user_created" class="form-control select2-multiple" multiple style="width:100%">
                                        <option value="all">-- Semua User --</option>
                                        <?php
                                        $sql_user = mysqli_query($con, "SELECT DISTINCT username FROM tbl_users WHERE role = 'USER' ORDER BY username ASC");
                                        while ($data_user = mysqli_fetch_array($sql_user)) {
                                            echo '<option value="' . $data_user['username'] . '">' . strtoupper($data_user['username']) . '</option>';
                                        }
                                        ?>
                                    </select>
                                    <small class="help-block">Hold Ctrl untuk pilih multiple user</small>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-3" id="wrapper_customer" style="display:none;">
                                <div class="form-group">
                                    <label>Customer (Multiple)</label>
                                    <select name="customer[]" id="customer" class="form-control select2-multiple" multiple style="width:100%">
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>Outstanding &lt; (Kurang dari)</label>
                                    <input type="number" name="outstanding_less" id="outstanding_less" class="form-control" placeholder="Contoh: 50" min="0">
                                    <small class="help-block">Kosongkan jika tidak ingin filter outstanding</small>
                                </div>
                            </div>
                            <div class="col-md-3" style="padding-top:25px;">
                                <button type="button" class="btn btn-primary" id="btnFilter">
                                    <i class="fa fa-search"></i> Filter
                                </button>
                                <button type="button" class="btn btn-default" id="btnReset">
                                    <i class="fa fa-refresh"></i> Reset
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- TABLE SECTION -->
        <div class="row">
            <div class="col-md-12">
                <div class="box box-success">
                    <div class="box-header with-border">
                        <h3 class="box-title"><i class="fa fa-table"></i> Data Outstanding</h3>
                        <div class="box-tools pull-right">
                            <button type="button" class="btn btn-danger btn-sm" id="btnHapusMultiple" disabled>
                                <i class="fa fa-trash"></i> Hapus Data Terpilih
                            </button>
                        </div>
                    </div>
                    <div class="box-body">
                        <div class="table-responsive">
                            <table id="tableOutstanding" class="table table-bordered table-striped table-hover" style="width:100%">
                                <thead>
                                    <tr>
                                        <th width="30"><input type="checkbox" id="checkAll"></th>
                                        <th>No</th>
                                        <th>Plant</th>
                                        <th>Motif</th>
                                        <th>Warna</th>
                                        <th>Ukuran</th>
                                        <th>Kwalitas</th>
                                        <th>Tujuan</th>
                                        <th>Customer</th>
                                        <th>Daerah</th>
                                        <th>Tanggal PO</th>
                                        <th>No PO</th>
                                        <th>PO (Dus)</th>
                                        <th>Realisasi (Dus)</th>
                                        <th>Outstanding (Dus)</th>
                                        <th>User</th>
                                    </tr>
                                </thead>
                                <tbody></tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

<!-- Modal Konfirmasi Hapus -->
<div class="modal fade" id="modalHapus" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header bg-red">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
                <h4 class="modal-title"><i class="fa fa-warning"></i> Konfirmasi Hapus</h4>
            </div>
            <div class="modal-body">
                <p>Apakah Anda yakin ingin menghapus <strong id="jumlahHapus">0</strong> PO yang dipilih?</p>
                <p class="text-danger"><small>Semua detail PO terkait juga akan dihapus. Data yang dihapus tidak dapat dikembalikan!</small></p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-danger" id="btnConfirmHapus">
                    <i class="fa fa-trash"></i> Hapus
                </button>
            </div>
        </div>
    </div>
</div>

<!-- OVERLAY LOADING -->
<div id="overlay" style="display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.7); z-index:9999; text-align:center;">
    <div id="loader" style="position:absolute; top:50%; left:50%; transform:translate(-50%, -50%); background:#fff; padding:40px 60px; border-radius:12px; color:#333; text-align:center; box-shadow:0 10px 40px rgba(0,0,0,0.3); min-width:300px;">
        <i class="fa fa-spinner fa-spin fa-4x" style="color:#3c8dbc;"></i>
        <h4 style="margin-top:20px; font-weight:600; color:#2c3e50;">Sedang Memuat Data</h4>
        <p style="margin-top:10px; font-size:14px; color:#7f8c8d;">Mohon tunggu sebentar ya...</p>
    </div>
</div>

<!-- CSS & JS -->
<link href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/css/select2.min.css" rel="stylesheet" />
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/js/select2.min.js"></script>

<style>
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
    font-size: 12px;
}
.select2-container--default .select2-selection--multiple .select2-selection__choice__remove {
    color: white;
    margin-right: 5px;
}
.select2-container--default .select2-selection--multiple .select2-selection__choice__remove:hover {
    color: #ff9800;
}
#tableOutstanding th, #tableOutstanding td {
    font-size: 12px;
    vertical-align: middle !important;
}
.checkbox-cell {
    text-align: center;
}
.row-selected {
    background-color: #fff3cd !important;
}
</style>

<script>
$(document).ready(function() {
    // Inisialisasi Select2
    $('.select2').select2({ width: '100%' });
    $('.select2-multiple').select2({ width: '100%', placeholder: 'Pilih opsi...' });

    var table;

    // ===== TOGGLE CUSTOMER FIELD =====
    $('#tujuan').on('change', function() {
        var tujuan = $(this).val();
        if (tujuan === 'BLK') {
            $('#wrapper_customer').show();
            loadCustomerOptions();
        } else {
            $('#wrapper_customer').hide();
            $('#customer').val(null).trigger('change');
        }
    });

    // ===== LOAD CUSTOMER OPTIONS =====
    function loadCustomerOptions() {
        $.ajax({
            url: '<?php echo $BaseUrl; ?>/models/get_all_customer.php',
            type: 'GET',
            dataType: 'json',
            success: function(response) {
                $('#customer').empty();
                $.each(response, function(key, value) {
                    $('#customer').append('<option value="' + value + '">' + value.toUpperCase() + '</option>');
                });
                $('#customer').trigger('change');
            },
            error: function() {
                console.log('Error loading customers');
            }
        });
    }

    // ===== INISIALISASI DATATABLE =====
    function initDataTable() {
        if ($.fn.DataTable.isDataTable('#tableOutstanding')) {
            $('#tableOutstanding').DataTable().destroy();
        }

        table = $('#tableOutstanding').DataTable({
            "processing": true,
            "serverSide": true,
            "ordering": false,
            "searching": false,
            "ajax": {
                "url": "<?php echo $BaseUrl; ?>/models/kelola_outstanding_data.php",
                "type": "POST",
                "data": function(d) {
                    d.bulan = $('#bulan').val();
                    d.tahun = $('#tahun').val();
                    d.tujuan = $('#tujuan').val();
                    d.customer = $('#customer').val();
                    d.user_created = $('#user_created').val();
                    d.outstanding_less = $('#outstanding_less').val();
                },
                "dataSrc": function(json) {
                    if (json.error) {
                        console.error('Server Error:', json.error);
                        Swal.fire({
                            icon: 'error',
                            title: 'Error!',
                            text: json.error
                        });
                        return [];
                    }
                    return json.data || [];
                },
                "error": function(xhr, error, thrown) {
                    console.error('AJAX Error:', error, thrown);
                    Swal.fire({
                        icon: 'error',
                        title: 'Error!',
                        text: 'Gagal memuat data: ' + error
                    });
                }
            },
            "columns": [
                {
                    "data": "id_po_transaksi",
                    "orderable": false,
                    "className": "checkbox-cell",
                    "render": function(data) {
                        return '<input type="checkbox" class="check-item" value="' + data + '">';
                    }
                },
                { "data": "no" },
                { "data": "plant" },
                { "data": "motif" },
                { "data": "warna" },
                { "data": "ukuran" },
                { "data": "kwalitas" },
                { "data": "tujuan" },
                { "data": "customer" },
                { "data": "daerah" },
                { "data": "tgl_po" },
                { "data": "no_po" },
                { 
                    "data": "po_dus",
                    "render": function(data) {
                        return formatRupiah(data);
                    }
                },
                { 
                    "data": "realisasi_dus",
                    "render": function(data) {
                        return formatRupiah(data);
                    }
                },
                { 
                    "data": "outstanding_dus",
                    "render": function(data) {
                        var val = parseInt(data) || 0;
                        if (val > 0) {
                            return '<span class="label label-danger">' + formatRupiah(val) + '</span>';
                        } else if (val < 0) {
                            return '<span class="label label-warning">' + formatRupiah(val) + '</span>';
                        } else {
                            return '<span class="label label-success">' + formatRupiah(val) + '</span>';
                        }
                    }
                },
                { "data": "user_created" }
            ],
            "order": [[1, "asc"]],
            "iDisplayLength": 25,
            "language": {
                "processing": "<i class='fa fa-spinner fa-spin'></i> Memuat data...",
                "lengthMenu": "Tampilkan _MENU_ data",
                "zeroRecords": "Tidak ada data ditemukan",
                "info": "Menampilkan _START_ sampai _END_ dari _TOTAL_ data",
                "infoEmpty": "Menampilkan 0 sampai 0 dari 0 data",
                "infoFiltered": "(difilter dari _MAX_ total data)",
                "paginate": {
                    "first": "Pertama",
                    "last": "Terakhir",
                    "next": "Selanjutnya",
                    "previous": "Sebelumnya"
                }
            },
            "drawCallback": function(settings) {
                updateCheckAllState();
            }
        });
    }

    // ===== FORMAT RUPIAH =====
    function formatRupiah(angka) {
        if (angka === null || angka === undefined) return '0';
        return new Intl.NumberFormat('id-ID').format(angka);
    }

    // ===== FILTER BUTTON dengan LOADER =====
    $('#btnFilter').click(function() {
        var bulan = $('#bulan').val();
        var tahun = $('#tahun').val();
        var tujuan = $('#tujuan').val();

        if (!bulan || !tahun || !tujuan) {
            Swal.fire({
                icon: 'warning',
                title: 'Perhatian!',
                text: 'Silakan pilih Bulan, Tahun, dan Tujuan terlebih dahulu!'
            });
            return;
        }

        $('#overlay').show();
        initDataTable();

        $('#tableOutstanding').one('draw.dt', function() {
            setTimeout(function() {
                $('#overlay').hide();
            }, 300);
        });

        setTimeout(function() {
            if ($('#overlay').is(':visible')) {
                $('#overlay').hide();
            }
        }, 5000);
    });

    // ===== RESET BUTTON =====
    $('#btnReset').click(function() {
        $('#bulan').val('').trigger('change');
        $('#tahun').val('').trigger('change');
        $('#tujuan').val('').trigger('change');
        $('#customer').val(null).trigger('change');
        $('#user_created').val(null).trigger('change');
        $('#outstanding_less').val('');
        $('#wrapper_customer').hide();
        $('#checkAll').prop('checked', false);
        $('#btnHapusMultiple').prop('disabled', true);

        if ($.fn.DataTable.isDataTable('#tableOutstanding')) {
            $('#tableOutstanding').DataTable().destroy();
            $('#tableOutstanding tbody').empty();
        }
    });

    // ===== CHECK ALL =====
    $('#checkAll').on('change', function() {
        var isChecked = $(this).prop('checked');
        $('.check-item').prop('checked', isChecked);
        updateRowSelection();
        updateHapusButton();
    });

    // ===== CHECK ITEM =====
    $(document).on('change', '.check-item', function() {
        updateRowSelection();
        updateCheckAllState();
        updateHapusButton();
    });

    // ===== UPDATE ROW SELECTION =====
    function updateRowSelection() {
        $('.check-item').each(function() {
            var row = $(this).closest('tr');
            if ($(this).prop('checked')) {
                row.addClass('row-selected');
            } else {
                row.removeClass('row-selected');
            }
        });
    }

    // ===== UPDATE CHECK ALL STATE =====
    function updateCheckAllState() {
        var total = $('.check-item').length;
        var checked = $('.check-item:checked').length;
        $('#checkAll').prop('checked', total > 0 && total === checked);
    }

    // ===== UPDATE HAPUS BUTTON =====
    function updateHapusButton() {
        var checked = $('.check-item:checked').length;
        $('#btnHapusMultiple').prop('disabled', checked === 0);
        
        if (checked > 0) {
            $('#btnHapusMultiple').html('<i class="fa fa-trash"></i> Hapus ' + checked + ' PO Terpilih');
        } else {
            $('#btnHapusMultiple').html('<i class="fa fa-trash"></i> Hapus Data Terpilih');
        }
    }

    // ===== HAPUS MULTIPLE =====
    $('#btnHapusMultiple').click(function() {
        var checked = $('.check-item:checked').length;
        if (checked === 0) return;

        $('#jumlahHapus').text(checked);
        $('#modalHapus').modal('show');
    });

    // ===== CONFIRM HAPUS =====
    $('#btnConfirmHapus').click(function() {
        var ids = [];
        $('.check-item:checked').each(function() {
            ids.push($(this).val());
        });

        if (ids.length === 0) return;

        $('#modalHapus').modal('hide');
        $('#overlay').show();

        $.ajax({
            url: '<?php echo $BaseUrl; ?>/models/hapus_outstanding_multiple.php',
            type: 'POST',
            data: { ids: JSON.stringify(ids) },
            dataType: 'json',
            success: function(response) {
                $('#overlay').hide();
                if (response.success) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Berhasil!',
                        text: response.message || 'Data berhasil dihapus',
                        timer: 2000,
                        showConfirmButton: false
                    });
                    if (table) {
                        table.ajax.reload();
                    }
                    $('#checkAll').prop('checked', false);
                    updateHapusButton();
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal!',
                        text: response.message || 'Terjadi kesalahan saat menghapus data'
                    });
                }
            },
            error: function(xhr, status, error) {
                $('#overlay').hide();
                Swal.fire({
                    icon: 'error',
                    title: 'Error!',
                    text: 'Terjadi kesalahan pada server: ' + error
                });
            }
        });
    });

    // Inisialisasi awal
    updateHapusButton();
});
</script>