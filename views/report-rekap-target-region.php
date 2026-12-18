<?php
if (!defined('website')) {include("index.php");die();}
?>

<style>
.nestedTable {
    width: 100%;
    margin-top: 10px;
}
.nestedTable .detailTable {
    margin-top: 10px;
}
/* Tambahkan ini pada CSS Anda */
.control-label {
    text-align: left !important;
    padding-left: 0;
}

.form-horizontal .form-group {
    margin-left: 0 !important;
    margin-right: 0 !important;
}

.dataTables_processing {
    display: none !important;
}

.form-horizontal .control-label {
    padding-right: 5px;       /* kecilkan jarak kanan label */
    padding-left: 0;
    text-align: left;
}

.form-horizontal .form-group > div[class^="col-"] {
    padding-left: 5px;        /* kecilkan jarak kiri input */
}

</style>
<div class="content-wrapper">
	<section class="content-header">
  		<h1>Rekap Target Region<small><?php echo $subtitle; ?></small></h1>
		<ol class="breadcrumb">
			<li><a href="#"><i class="fa fa-book"></i> Rekap Target Region</a></li>
			<li class="active">Input</li>
  		</ol>
	</section>

	<section class="content">
        <div class="row">
            <div class="col-md-3">
                <input type="hidden" value="<?php echo $kode; ?>" id="kodeId" name="kodeId">
                <input type="hidden" value="<?php echo $data['user_created']; ?>" id="userapp" name="userapp">
                <a id="btn-download1" href="<?php echo $BaseUrl.'/models/export-report-rekap-target-region.php'; ?>" class="btn btn-lg btn-block btn-flat btn-success" type="button">Download</a>
            </div>
            <div class="col-md-3">
                <a id="btn-download2" href="<?php echo $BaseUrl.'/models/export-report-rekap-target-perukuran-region.php'; ?>" class="btn btn-lg btn-block btn-flat btn-warning" type="button">Download Target VS PO (Per Ukuran)</a>
            </div>
            <div class="col-md-3">
                <a id="btn-download3" href="<?php echo $BaseUrl.'/models/export-report-rekap-target-perukuran-poreal-region.php'; ?>" class="btn btn-lg btn-block btn-flat btn-primary" type="button">Download PO VS Real (Per Ukuran)</a>
            </div>
            <div class="col-md-3">
                <a id="btn-download4" href="<?php echo $BaseUrl.'/models/export-report-rekap-target-perukuran-targetreal-region.php'; ?>" class="btn btn-lg btn-block btn-flat btn-danger" type="button">Download Real VS Target (Per Ukuran)</a>
            </div>
        </div>  <br> <br>

        <div class="row">
            <div class="col-md-12">
                <form class="form-horizontal">
                    <div class="box-body">
                        <div class="row">

                            <!-- BAGIAN 1: Bulan & Tahun -->
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label class="col-sm-3 control-label text-left">Bulan</label>
                                    <div class="col-sm-9">
                                        <?php
                                        $nama_bulan = [
                                            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
                                            5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
                                            9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
                                        ];
                                        $bulan_sekarang = (int) date('n');
                                        ?>
                                        <select name="bulan" class="form-control select2" id="bulan" style="width:100%">
                                            <option value="">-- Pilih Bulan --</option>
                                            <?php foreach ($nama_bulan as $angka => $nama): ?>
                                                <option value="<?php echo $nama; ?>" <?php echo ($angka == $bulan_sekarang) ? 'selected' : ''; ?>>
                                                    <?php echo $nama; ?>
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="col-sm-3 control-label text-left">Tahun</label>
                                    <div class="col-sm-9">
                                        <select name="tahun" id="tahun" class="form-control select2" style="width:100%">
                                            <option value="">Pilih Tahun</option>
                                            <?php
                                            $tahun_awal   = date('Y') - 5;
                                            $tahun_akhir  = date('Y') + 5;
                                            $tahun_sekarang = date('Y');
                                            for ($i = $tahun_akhir; $i >= $tahun_awal; $i--) {
                                                $selected = ($i == $tahun_sekarang) ? "selected" : "";
                                                echo "<option value='$i' $selected>$i</option>";
                                            }
                                            ?>
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <!-- BAGIAN 2: Dus/Meter & Region -->
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label class="col-sm-3 control-label text-left">Dus/Meter</label>
                                    <div class="col-sm-9">
                                        <select name="satuan" id="satuan" class="form-control" style="width:100%">
                                            <option value="Dus">Dus</option>
                                            <option value="Meter">Meter</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="col-sm-3 control-label text-left">Region</label>
                                    <div class="col-sm-9">
                                        <select name="region[]" id="region" class="form-control select2-multiple" style="width:100%" required multiple>
                                            <option value="all">SEMUA REGION</option>
                                            <?php
                                                $region = mysqli_query($con, "SELECT kode_region, nama_region FROM tbl_region ORDER BY nama_region ASC");
                                                while ($data_region = mysqli_fetch_array($region)) {
                                                    echo "<option value='" . $data_region['kode_region'] . "'>" . strtoupper($data_region['nama_region']) . "</option>";
                                                }
                                            ?>
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <!-- BAGIAN 3: Daerah & Brand -->
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label class="col-sm-3 control-label text-left">Daerah</label>
                                    <div class="col-sm-9">
                                        <select name="daerah[]" id="daerah" class="form-control select2-multiple" style="width:100%" required multiple>
                                            <option value="all">SEMUA DAERAH</option>
                                            <?php
                                                $daerah = mysqli_query($con, "SELECT * FROM tbl_cabang ORDER BY nama_cabang ASC");
                                                while ($data_daerah = mysqli_fetch_array($daerah)) {
                                                    echo "<option value='" . $data_daerah['kode_cabang'] . "'>" . strtoupper($data_daerah['nama_cabang']) . "</option>";
                                                }
                                            ?>
                                        </select>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="col-sm-3 control-label text-left">Brand</label>
                                    <div class="col-sm-9">
                                        <select name="brand[]" id="brand" class="form-control select2-multiple" style="width:100%" required multiple>
                                            <option value="all">SEMUA BRAND</option>
                                            <?php
                                                $brand = mysqli_query($con, "SELECT kategori FROM tbl_ukuran GROUP BY kategori ORDER BY kategori ASC");
                                                while ($data_brand = mysqli_fetch_array($brand)) {
                                                    echo "<option value='" . $data_brand['kategori'] . "'>" . strtoupper($data_brand['kategori']) . "</option>";
                                                }
                                            ?>
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="form-group">
                                    <label class="col-sm-3 control-label text-left">User Created</label>
                                    <div class="col-sm-9">
                                        <select name="user_created[]" id="user_created"
                                            class="form-control select2-multiple"
                                            style="width:100%"
                                            multiple>

                                            <?php
                                                $users = mysqli_query($con, "
                                                    SELECT username
                                                    FROM tbl_users
                                                    WHERE role = 'USER'
                                                    AND status = 'Aktif'
                                                    ORDER BY username ASC
                                                ");

                                                while ($data_user = mysqli_fetch_assoc($users)) {
                                                    $username = htmlspecialchars($data_user['username']);

                                                    echo "<option value='{$username}'>"
                                                        . strtoupper($username) .
                                                    "</option>";
                                                }
                                            ?>
                                        </select>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                </form>
            </div>
        </div>

        <!-- VIEW -->
        <div class="box box-success">
            <div class="box-body">
                <div class="table-nowrap">
                    <div class="overflow-auto">
                        <table id="tabel-po" class="table table-striped table-bordered display">
                            <thead>
                                <tr>
                                    <th rowspan="2" style="background: #f3ee7c;"></th>
                                    <th rowspan="2" style="vertical-align: center;background: #f3ee7c;vertical-align: middle;">Tujuan</th>
                                    <th rowspan="2" style="background: #f3ee7c;vertical-align: middle;">Target</th>
                                    <th rowspan="2" style="background: #f3ee7c;vertical-align: middle;" id="po-header">PO (Dus)</th>
                                    <th rowspan="2" style="background: #f3ee7c;vertical-align: middle;" id="real-header">Realisasi (Dus)</th>
                                    <th colspan="2" style="text-align: center;background: #f3ee7c;">PO vs Target</th>
                                    <th colspan="2" style="text-align: center;background: #f3ee7c;">Real vs Target</th>
                                    <th colspan="2" style="text-align: center;background: #f3ee7c;">Real vs PO</th>
                                </tr>
                                <tr>
                                    <th style="background: #f3ee7c;">Qty</th>
                                    <th style="background: #b6f37c;">Percent</th>
                                    <th style="background: #f3ee7c;">Qty</th>
                                    <th style="background: #b6f37c;">Percent</th>
                                    <th style="background: #f3ee7c;">Qty</th>
                                    <th style="background: #b6f37c;">Percent</th>
                                </tr>
                            </thead>
                            <tbody>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Loading Overlay -->
        <div id="loading-overlay" style="display:none;position:fixed;top:0;left:0;width:100%;height:100%;background:rgba(0,0,0,0.4);z-index:9999;">
            <div style="position:absolute;top:50%;left:50%;transform:translate(-50%,-50%);text-align:center;">
                <i class="fa fa-spinner fa-spin fa-4x" style="color:#000000;"></i>
                <p style="margin-top:25px;font-weight:bold;margin-bottom:0;font-size:22px;color:#000000;">Mohon tunggu sebentar....</p>
            </div>
        </div>
    </section>
</div>

<!-- Edit Transaksi Modal -->
<div class="modal fade" id="edit_modal">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span></button>
                <h4 class="modal-title"><i class="fa fa-edit"></i> Detail Target Per Ukuran</h4>
            </div>
            <div class="modal-body">
                <form role="form" action="" method="POST" enctype="multipart/form-data">    
                    <div class="box-body">
                        <div class="hasil-data"></div>
                    </div>
                </form>
            </div>
        </div>
        <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
</div>
<!-- /.modal -->

<script>
$(document).ready(function () {
    $(document).ready(function () {
        $('#bulan').select2({
            placeholder: 'Pilih bulan',
            width: '100%'
        });
    });

    $(document).ready(function () {
        $('#tahun').select2({
            placeholder: 'Pilih tahun',
            width: '100%'
        });
    });

    $(document).ready(function () {
        $('#region').select2({
            placeholder: 'Pilih multiple region',
            width: '100%'
        });
    });

    $(document).ready(function () {
        $('#daerah').select2({
            placeholder: 'Pilih multiple daerah',
            width: '100%'
        });
    });

    $(document).ready(function () {
        $('#brand').select2({
            placeholder: 'Pilih multiple brand',
            width: '100%'
        });

        $('#user_created').select2({
            placeholder: 'Pilih data',
            allowClear: true,
            width: '100%'
        });
    });
});

$(document).ready(function() {

    const formatRupiah = (money) => {
        return new Intl.NumberFormat('id-ID', { 
            maximumFractionDigits: 0 
        }).format(money);
    };

    // var kodeId = $("#kodeId").val();
    // var userapp = $("#userapp").val();

    var reloadTimer;

    function reloadWithDelay() {
        clearTimeout(reloadTimer);
        reloadTimer = setTimeout(function () {
            table.ajax.reload();
        });
    }

    // Select tunggal -> langsung reload
    $('#bulan, #tahun').change(function () {
        table.ajax.reload();
    });

    // Select multiple -> tunggu selesai memilih dulu (debounce)
    $('#region, #daerah, #brand, #user_created').change(function () {
        reloadWithDelay();
    });

    var table = $('#tabel-po').DataTable({
        processing: true,
        ajax: {
            url: '<?php echo $BaseUrl; ?>/report_rekap_target_detail_data_region.php',
            dataSrc: '',
            data: function (d) {
                d.bulan = $('#bulan').val();
                d.tahun = $('#tahun').val();
                d.satuan = $('#satuan').val();
                d.region = $('#region').val();
                d.daerah = $('#daerah').val();
                d.brand = $('#brand').val();
                d.user_created = $('#user_created').val();
            },
        },
        columns: [
            { 
                data: 'nested',
                render: function(data, type, row) {
                    return '<button class="show-details btn btn-xs btn-primary"><i class="fa fa-plus"></i></button>';
                }
            },
            { data: 'tujuan' },
            { 
                data: "total_target", 
                width: '10%', 
                className: 'left',
                render: function(data, type, row) {
                    const formattedTotalTarget = formatRupiah(data);
                    const btnClass = data < 0 ? 'btn btn-danger btn-xs' : '';
                    return `<span class='font-weight-bold text-danger ${btnClass}'>${formattedTotalTarget}</span>`;
                }
            },
            { 
                data: "total_po", 
                width: '10%', 
                className: 'left',
                render: function(data, type, row) {
                    const formattedTotalPO = formatRupiah(data);
                    const btnClass = data < 0 ? 'btn btn-danger btn-xs' : '';
                    return `<span class='font-weight-bold text-danger ${btnClass}'>${formattedTotalPO}</span>`;
                }
            },
            { 
                data: "total_real", 
                width: '10%', 
                className: 'left',
                render: function(data, type, row) {
                    const formattedTotalRealisasi = formatRupiah(data);
                    const btnClass = data < 0 ? 'btn btn-danger btn-xs' : '';
                    return `<span class='font-weight-bold text-danger ${btnClass}'>${formattedTotalRealisasi}</span>`;
                }
            },
            { 
                data: "povstarget", 
                width: '10%', 
                className: 'left',
                render: function(data, type, row) {
                    const formattedTotalPovstarget = formatRupiah(data);
                    const btnClass = data < 0 ? 'btn btn-danger btn-xs' : '';
                    return `<span class='font-weight-bold text-danger ${btnClass}'>${formattedTotalPovstarget}</span>`;
                }
            },
            { 
                data: "po_percent", 
                width: '10%', 
                className: 'left',
                render: function(data, type, row) {
                    const formattedTotalPovstargetPercent = formatRupiah(data);
                    const btnClass = data < 0 ? 'btn btn-danger btn-xs' : '';
                    return `<span class='font-weight-bold text-danger ${btnClass}'>${formattedTotalPovstargetPercent}%</span>`;
                }
            },
            { 
                data: "realvstarget", 
                width: '10%', 
                className: 'left',
                render: function(data, type, row) {
                    const formattedTotalRealvstarget = formatRupiah(data);
                    const btnClass = data < 0 ? 'btn btn-danger btn-xs' : '';
                    return `<span class='font-weight-bold text-danger ${btnClass}'>${formattedTotalRealvstarget}</span>`;
                }
            },
            { 
                data: "real_percent", 
                width: '10%', 
                className: 'left',
                render: function(data, type, row) {
                    const formattedTotalRealvstargetPercent = formatRupiah(data);
                    const btnClass = data < 0 ? 'btn btn-danger btn-xs' : '';
                    return `<span class='font-weight-bold text-danger ${btnClass}'>${formattedTotalRealvstargetPercent}%</span>`;
                }
            },
            { 
                data: "realvspo", 
                width: '10%', 
                className: 'left',
                render: function(data, type, row) {
                    const formattedTotalrealvspo = formatRupiah(data);
                    const btnClass = data < 0 ? 'btn btn-danger btn-xs' : '';
                    return `<span class='font-weight-bold text-danger ${btnClass}'>${formattedTotalrealvspo}</span>`;
                }
            },
            { 
                data: "realvspo_percent", 
                width: '10%', 
                className: 'left',
                render: function(data, type, row) {
                    const formattedTotalrealvstargetPercent = formatRupiah(data);
                    const btnClass = data < 0 ? 'btn btn-danger btn-xs' : '';
                    return `<span class='font-weight-bold text-danger ${btnClass}'>${formattedTotalrealvstargetPercent}%</span>`;
                }
            }
        ]

    });

    // Tampilkan/sembunyikan notifikasi saat proses ajax berjalan
    $('#tabel-po').on('processing.dt', function (e, settings, processing) {
        if (processing) {
            $('#loading-overlay').show();
        } else {
            $('#loading-overlay').hide();
        }
    });

    // Fungsi untuk memperbarui judul kolom berdasarkan pilihan satuan
    function updateColumnHeader() {
        var satuan = $('#satuan').val();
        $('#target-header').text('Target (' + satuan + ')');
        $('#po-header').text('PO (' + satuan + ')');
        $('#real-header').text('Real (' + satuan + ')');
    }

    // Panggil fungsi pertama kali saat halaman dimuat
    updateColumnHeader();

    // Event listener untuk perubahan pada dropdown
    $('#satuan').on('change', function () {
        updateColumnHeader();
        table.ajax.reload();
    });

    // Event untuk menangani klik pada tombol "Lihat Detail"
    $('#tabel-po tbody').on('click', '.show-details', function () {
        var tr = $(this).closest('tr');
        var row = table.row(tr);

        if (row.child.isShown()) {
            // Jika child row sudah terbuka, tutup
            row.child.hide();
            tr.removeClass('shown');
        } else {
            // Jika child row belum terbuka, tampilkan
            var nestedData = row.data().nested; // Use the row's data directly
            var nestedTable = '<table class="nestedTable table table-bordered"><tr>\
                                    <th rowspan="2" style="background: #f3ee7c;"></th>\
                                    <th rowspan="2" style="vertical-align: center;background: #f3ee7c;vertical-align: middle;">Region</th>\
                                    <th rowspan="2" style="background: #f3ee7c;vertical-align: middle;">Target</th>\
                                    <th rowspan="2" style="background: #f3ee7c;vertical-align: middle;">PO</th>\
                                    <th rowspan="2" style="background: #f3ee7c;vertical-align: middle;">Realisasi</th>\
                                    <th colspan="2" style="text-align: center;background: #f3ee7c;">PO vs Target</th>\
                                    <th colspan="2" style="text-align: center;background: #f3ee7c;">Real vs Target</th>\
                                    <th colspan="2" style="text-align: center;background: #f3ee7c;">Real vs PO</th>\
                                </tr>\
                                <tr>\
                                    <th style="background: #f3ee7c;">Qty</th>\
                                    <th style="background: #b6f37c;">Percent</th>\
                                    <th style="background: #f3ee7c;">Qty</th>\
                                    <th style="background: #b6f37c;">Percent</th>\
                                    <th style="background: #f3ee7c;">Qty</th>\
                                    <th style="background: #b6f37c;">Percent</th>\
                                </tr><tbody>';
            $.each(nestedData, function(index, item) {
                nestedTable += '<tr class="nested-item"><td style="cursor: pointer"><i class="fa fa-plus"></i></td>\
                        <td>' + item.nama_customer + '</td>\
                        <td>' + (item.total_target < 0 ? '<span class="btn btn-danger btn-xs">' + formatRupiah(item.total_target) + '</span>' : formatRupiah(item.total_target)) + '</td>\
                        <td>' + (item.total_po < 0 ? '<span class="btn btn-danger btn-xs">' + formatRupiah(item.total_po) + '</span>' : formatRupiah(item.total_po)) + '</td>\
                        <td>' + (item.total_real < 0 ? '<span class="btn btn-danger btn-xs">' + formatRupiah(item.total_real) + '</span>' : formatRupiah(item.total_real)) + '</td>\
                        <td>' + (item.povstarget < 0 ? '<span class="btn btn-danger btn-xs">' + formatRupiah(item.povstarget) + '</span>' : formatRupiah(item.povstarget)) + '</td>\
                        <td>' + item.po_percent + '%' + '</td>\
                        <td>' + (item.realvstarget < 0 ? '<span class="btn btn-danger btn-xs">' + formatRupiah(item.realvstarget) + '</span>' : formatRupiah(item.realvstarget)) + '</td>\
                        <td>' + item.real_percent + '%' + '</td>\
                        <td>' + (item.realvspo < 0 ? '<span class="btn btn-danger btn-xs">' + formatRupiah(item.realvspo) + '</span>' : formatRupiah(item.realvspo)) + '</td>\
                        <td>' + item.realvspo_percent + '%' + '</td>\
                    </tr>';

                nestedTable += '<tr class="details-row" style="display:none;"><td colspan="11">';
                nestedTable += '<table class="detailTable table table-bordered"><tr>\
                                    <th rowspan="2" style="background: #f3ee7c;"></th>\
                                    <th rowspan="2" style="vertical-align: center;background: #f3ee7c;vertical-align: middle;">Cabang</th>\
                                    <th rowspan="2" style="background: #f3ee7c;vertical-align: middle;">Target</th>\
                                    <th rowspan="2" style="background: #f3ee7c;vertical-align: middle;">PO</th>\
                                    <th rowspan="2" style="background: #f3ee7c;vertical-align: middle;">Realisasi</th>\
                                    <th colspan="2" style="text-align: center;background: #f3ee7c;">PO vs Target</th>\
                                    <th colspan="2" style="text-align: center;background: #f3ee7c;">Real vs Target</th>\
                                    <th colspan="2" style="text-align: center;background: #f3ee7c;">Real vs PO</th>\
                                    <th rowspan="2" style="background: #f3ee7c;"></th>\
                                </tr>\
                                <tr>\
                                    <th style="background: #f3ee7c;">Qty</th>\
                                    <th style="background: #b6f37c;">Percent</th>\
                                    <th style="background: #f3ee7c;">Qty</th>\
                                    <th style="background: #b6f37c;">Percent</th>\
                                    <th style="background: #f3ee7c;">Qty</th>\
                                    <th style="background: #b6f37c;">Percent</th>\
                                </tr><tbody>';
                $.each(item.details, function(idx, detail) {
                    nestedTable += '<tr><td></td>\
                        <td>' + detail.nama_cabang + '</td>\
                        <td>' + (detail.tot_target < 0 ? '<span class="btn btn-danger btn-xs">' + formatRupiah(detail.tot_target) + '</span>' : formatRupiah(detail.tot_target)) + '</td>\
                        <td>' + (detail.tot_po < 0 ? '<span class="btn btn-danger btn-xs">' + formatRupiah(detail.tot_po) + '</span>' : formatRupiah(detail.tot_po)) + '</td>\
                        <td>' + (detail.tot_real < 0 ? '<span class="btn btn-danger btn-xs">' + formatRupiah(detail.tot_real) + '</span>' : formatRupiah(detail.tot_real)) + '</td>\
                        <td>' + (detail.povstarget < 0 ? '<span class="btn btn-danger btn-xs">' + formatRupiah(detail.povstarget) + '</span>' : formatRupiah(detail.povstarget)) + '</td>\
                        <td>' + detail.po_percent + '%' + '</td>\
                        <td>' + (detail.realvstarget < 0 ? '<span class="btn btn-danger btn-xs">' + formatRupiah(detail.realvstarget) + '</span>' : formatRupiah(detail.realvstarget)) + '</td>\
                        <td>' + detail.real_percent + '%' + '</td>\
                        <td>' + (detail.realvspo < 0 ? '<span class="btn btn-danger btn-xs">' + formatRupiah(detail.realvspo) + '</span>' : formatRupiah(detail.realvspo)) + '</td>\
                        <td>' + detail.realvspo_percent + '%' + '</td>\
                        <td><a href="#edit_modal" class="btn btn-success btn-xs" data-id="'+detail.kode_cabang+'" data-nama="'+detail.nama_cabang+'" data-tujuan="'+detail.tujuan+'" data-toggle="modal"><i class="fa fa-edit"></i> Lihat Detail Per Ukuran</a></td>\
                    </tr>';

                });
                nestedTable += '</tbody></table></td></tr>';
            });
            nestedTable += '</tbody></table>';

            row.child(nestedTable).show();
            tr.addClass('shown');

            // Event untuk menangani klik pada item nested
            $('.nested-item').off('click').on('click', function () {
                var detailsRow = $(this).next('.details-row');
                detailsRow.toggle(); // Toggle visibility of details row
            });
        }
    });

    // Handle modal show event
    $('#edit_modal').on('show.bs.modal', function(e) {
        var idx      = $(e.relatedTarget).data('id');       // kode_cabang
        var cabangName = $(e.relatedTarget).data('nama');
        var tujuan   = $(e.relatedTarget).data('tujuan');

        // Ambil nilai filter terbaru dari form
        var bulan  = $('#bulan').val();
        var tahun  = $('#tahun').val();
        var satuan = $('#satuan').val();
        var brand  = $('#brand').val();    // array (multiple)

        // Gabungkan array menjadi string dipisah koma agar aman dikirim via query string
        var brandStr  = Array.isArray(brand)  ? brand.join(',')  : (brand  || '');

        // Menggunakan ajax untuk pengambilan data
        $.ajax({
            type: 'post',
            url: '<?php echo $BaseUrl ?>/modal-report-rekap-target-region.php' + '?idx=' + encodeURIComponent(tujuan) + '&satuan=' + encodeURIComponent(satuan) + '&brand='  + encodeURIComponent(brandStr) + '&bulan='  + encodeURIComponent(bulan) + '&tahun='  + encodeURIComponent(tahun), 
            data: {'idx': idx, 'tujuan': tujuan, 'brand': brand, 'bulan': bulan, 'tahun': tahun, 'satuan': satuan},
            success: function(data) {
                $('.hasil-data').html(data);
                $('#cabangName').text(cabangName); // Menampilkan data ke dalam modal
            }
        });
    });

    function updateDownloadLinks() {

        $('#btn-download1').on('click', function (e) {
            e.preventDefault();

            var satuan = $('#satuan').val() || 'Dus';
            var tahun = $('#tahun').val() || '';
            var bulan = $('#bulan').val() || '';

            var brand = $('#brand').val() || [];
            var region = $('#region').val() || [];
            var daerah = $('#daerah').val() || [];
            var user_created = $('#user_created').val() || [];

            var brandStr  = Array.isArray(brand)  ? brand.join(',')  : brand;
            var regionStr = Array.isArray(region) ? region.join(',') : region;
            var daerahStr = Array.isArray(daerah) ? daerah.join(',') : daerah;
            var userCreatedStr = Array.isArray(user_created) ? user_created.join(',') : user_created;

            var url = '<?php echo $BaseUrl; ?>/models/export-report-rekap-target-region.php'
                + '?bln=' + encodeURIComponent(bulan)
                + '&thn=' + encodeURIComponent(tahun)
                + '&satuan=' + encodeURIComponent(satuan)
                + '&brand=' + encodeURIComponent(brandStr)
                + '&region=' + encodeURIComponent(regionStr)
                + '&daerah=' + encodeURIComponent(daerahStr)
                + '&user_created=' + encodeURIComponent(userCreatedStr);

            window.location.href = url;
        });

        $('#btn-download2').on('click', function (e) {
            e.preventDefault();

            var satuan = $('#satuan').val() || 'Dus';
            var tahun  = $('#tahun').val()  || '';
            var bulan  = $('#bulan').val()  || '';

            var brand  = $('#brand').val()  || [];
            var region = $('#region').val() || [];
            var daerah = $('#daerah').val() || [];
            var user_created = $('#user_created').val() || [];

            var brandStr  = Array.isArray(brand)  ? brand.join(',')  : brand;
            var regionStr = Array.isArray(region) ? region.join(',') : region;
            var daerahStr = Array.isArray(daerah) ? daerah.join(',') : daerah;
            var userCreatedStr = Array.isArray(user_created) ? user_created.join(',') : user_created;

            var url = '<?php echo $BaseUrl; ?>/models/export-report-rekap-target-perukuran-region.php'
                + '?bln='    + encodeURIComponent(bulan)
                + '&thn='    + encodeURIComponent(tahun)
                + '&satuan=' + encodeURIComponent(satuan)
                + '&brand='  + encodeURIComponent(brandStr)
                + '&region=' + encodeURIComponent(regionStr)
                + '&daerah=' + encodeURIComponent(daerahStr)
                + '&user_created=' + encodeURIComponent(userCreatedStr);

            window.location.href = url;
        });

        $('#btn-download3').on('click', function (e) {
            e.preventDefault();

            var satuan = $('#satuan').val() || 'Dus';
            var tahun  = $('#tahun').val()  || '';
            var bulan  = $('#bulan').val()  || '';
            var user_created = $('#user_created').val() || [];

            var brand  = $('#brand').val()  || [];
            var region = $('#region').val() || [];
            var daerah = $('#daerah').val() || [];

            var brandStr  = Array.isArray(brand)  ? brand.join(',')  : brand;
            var regionStr = Array.isArray(region) ? region.join(',') : region;
            var daerahStr = Array.isArray(daerah) ? daerah.join(',') : daerah;
            var userCreatedStr = Array.isArray(user_created) ? user_created.join(',') : user_created;

            var url = '<?php echo $BaseUrl; ?>/models/export-report-rekap-target-perukuran-poreal-region.php'
                + '?bln='    + encodeURIComponent(bulan)
                + '&thn='    + encodeURIComponent(tahun)
                + '&satuan=' + encodeURIComponent(satuan)
                + '&brand='  + encodeURIComponent(brandStr)
                + '&region=' + encodeURIComponent(regionStr)
                + '&daerah=' + encodeURIComponent(daerahStr)
                + '&user_created=' + encodeURIComponent(userCreatedStr);

            window.location.href = url;
        });

        $('#btn-download4').on('click', function (e) {
            e.preventDefault();

            var satuan = $('#satuan').val() || 'Dus';
            var tahun  = $('#tahun').val()  || '';
            var bulan  = $('#bulan').val()  || '';

            var brand  = $('#brand').val()  || [];
            var region = $('#region').val() || [];
            var daerah = $('#daerah').val() || [];
            var user_created = $('#user_created').val() || [];

            var brandStr  = Array.isArray(brand)  ? brand.join(',')  : brand;
            var regionStr = Array.isArray(region) ? region.join(',') : region;
            var daerahStr = Array.isArray(daerah) ? daerah.join(',') : daerah;
            var userCreatedStr = Array.isArray(user_created) ? user_created.join(',') : user_created;

            var url = '<?php echo $BaseUrl; ?>/models/export-report-rekap-target-perukuran-targetreal-region.php'
                + '?bln='    + encodeURIComponent(bulan)
                + '&thn='    + encodeURIComponent(tahun)
                + '&satuan=' + encodeURIComponent(satuan)
                + '&brand='  + encodeURIComponent(brandStr)
                + '&region=' + encodeURIComponent(regionStr)
                + '&daerah=' + encodeURIComponent(daerahStr)
                + '&user_created=' + encodeURIComponent(userCreatedStr);

            window.location.href = url;
        });
    }

    updateDownloadLinks();

    $('#satuan, #brand, #region, #daerah, #tahun, #bulan, #user_created').on('change', function () {
        updateDownloadLinks();
    });
});
</script>