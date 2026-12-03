<?php
if (!defined('website')) {include("index.php");die();}

$kode = mysqli_real_escape_string($con,$_GET["detail"]);
$data = $database -> detailForecast($con,$kode);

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

</style>
<div class="content-wrapper">
	<section class="content-header">
  		<h1>Detail Rekap Target <small><?php echo $subtitle; ?></small></h1>
		<ol class="breadcrumb">
			<li><a href="#"><i class="fa fa-book"></i> Rekap Target</a></li>
			<li class="active">Input</li>
  		</ol>
	</section>

	<section class="content">
        <div class="row">
            <div class="col-md-1">
                <input type="hidden" value="<?php echo $kode; ?>" id="kodeId" name="kodeId">
                <input type="hidden" value="<?php echo $data['user_created']; ?>" id="userapp" name="userapp">
                <p><a href="rekap-target.php" class="btn btn-lg btn-block btn-flat btn-warning"><i class="fa fa-backward"></i> Kembali</a></p>
            </div>
            <div class="col-md-2">
                <a id="btn-download1" href="<?php echo $BaseUrl.'/models/export-report-rekap-target-v1.php?kode='.$kode.'&bln='.$data['bln_forecast'].'&thn='.$data['thn_forecast'].''; ?>" class="btn btn-lg btn-block btn-flat btn-success" type="button">Download</a>
            </div>
            <div class="col-md-3">
                <a id="btn-download2" href="<?php echo $BaseUrl.'/models/export-report-rekap-target-perukuran-v1.php?kode='.$kode.'&bln='.$data['bln_forecast'].'&thn='.$data['thn_forecast'].''; ?>" class="btn btn-lg btn-block btn-flat btn-warning" type="button">Download Target VS PO (Per Ukuran)</a>
            </div>
            <div class="col-md-3">
                <a id="btn-download3" href="<?php echo $BaseUrl.'/models/export-report-rekap-target-perukuran-poreal-v1.php?kode='.$kode.'&bln='.$data['bln_forecast'].'&thn='.$data['thn_forecast'].''; ?>" class="btn btn-lg btn-block btn-flat btn-primary" type="button">Download PO VS Real (Per Ukuran)</a>
            </div>
            <div class="col-md-3">
                <a id="btn-download4" href="<?php echo $BaseUrl.'/models/export-report-rekap-target-perukuran-targetreal-v1.php?kode='.$kode.'&bln='.$data['bln_forecast'].'&thn='.$data['thn_forecast'].''; ?>" class="btn btn-lg btn-block btn-flat btn-danger" type="button">Download Real VS Target (Per Ukuran)</a>
            </div>
        </div>  
        
        <div class="row">
            <div class="col-md-12">
                <table class="table table-striped">
                    <tr>
                        <td style="width:150px;font-weight:bold">Bulan</td>
                        <td> : <?php echo $data["bln_forecast"]; ?></td>
                    </tr>
                    <tr>
                        <td style="width:150px;font-weight:bold">Tahun</td>
                        <td> : <?php echo $data["thn_forecast"]; ?></td>
                    </tr>
                    <tr>
                        <td style="width:150px;font-weight:bold">User</td>
                        <td> : <?php echo ucwords($data["user_created"]); ?></td>
                    </tr>
                    <tr>
                        <td style="width:150px;font-weight:bold">Created</td>
                        <td> : <?php echo $data["created_at"]; ?></td>
                    </tr>
                    <tr>
                        <td style="width:150px;font-weight:bold">Updated</td>
                        <td> : <?php echo $data["updated_at"]; ?></td>
                    </tr>
                </table>
            </div>
        </div>

        <div class="row">
            <div class="col-md-12">
                <form class="form-horizontal">
                    <div class="box-body">
                        <div class="form-group">
                            <label for="inputEmail3" class="col-sm-1 control-label text-left">Dus/Meter</label>
                            <div class="col-sm-2">
                                <select name="satuan" id="satuan" class="form-control">
                                    <option value="Dus">Dus</option>
                                    <option value="Meter">Meter</option>
                                </select>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="inputEmail3" class="col-sm-1 control-label text-left">Brand</label>
                            <div class="col-sm-2">
                                <select name="brand[]" id="brand" class="form-control select2-multiple" required multiple>
                                    <option value="all">SEMUA BRAND</option>
                                    <?php
                                        $brand = mysqli_query($con, "SELECT kategori FROM tbl_ukuran GROUP BY kategori ORDER BY kategori ASC");
                                        while ($data_brand = mysqli_fetch_array($brand)) {
                                            echo "<option value='" . $data_brand['kategori'] . "'>" . strtoupper($data_brand['kategori']) . "</option>";
                                        }
                                    ?>
                                </select>
                                <small class="help-block">Hold Ctrl untuk pilih multiple brand</small>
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
    $('#brand').select2({
        placeholder: 'Pilih brand',
        width: '100%'
    });
});

$(document).ready(function() {

    const formatRupiah = (money) => {
        return new Intl.NumberFormat('id-ID', { 
            maximumFractionDigits: 0 
        }).format(money);
    };

    var kodeId = $("#kodeId").val();
    var userapp = $("#userapp").val();

    $('#brand').change(function () {
        //console.log("Brand :", $(this).val());
        table.ajax.reload();
    });

    var table = $('#tabel-po').DataTable({
        ajax: {
            url: '<?php echo $BaseUrl; ?>/report_rekap_target_detail_data_v1.php?edit=' + kodeId + '&userapp=' + userapp,
            dataSrc: '',
            data: function (d) {
                d.satuan = $('#satuan').val(); // pastikan ID ini sesuai dengan elemen pilihan satuan
                d.brand = $('#brand').val();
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
        table.ajax.reload(null, false); // null, false mencegah reset halaman tabel ke halaman pertama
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
        var idx = $(e.relatedTarget).data('id');
        var cabangName = $(e.relatedTarget).data('nama');
        var tujuan = $(e.relatedTarget).data('tujuan');
        var satuan = $('#satuan').val();
        var brand = $('#brand').val();

        // Menggunakan ajax untuk pengambilan data
        $.ajax({
            type: 'post',
            url: '<?php echo $BaseUrl ?>/modal-report-rekap-target-v1.php?kode=<?php echo $kode.'&bln='.$data['bln_forecast'].'&thn='.$data['thn_forecast']; ?>'+'&idx=' + tujuan + '&satuan=' + satuan, 
            data: {'idx': idx, 'tujuan': tujuan, 'brand': brand},
            success: function(data) {
                $('.hasil-data').html(data);
                $('#cabangName').text(cabangName); // Menampilkan data ke dalam modal
            }
        });
    });

    function updateDownloadLinks() {

        var satuan = $('#satuan').val();
        var brand  = $('#brand').val() || [];

        var params = new URLSearchParams();
        params.append('satuan', satuan);

        brand.forEach(function(item){
            params.append('brand[]', item);
        });

        var query = params.toString();

        $('#btn-download1').attr(
            'href',
            '<?php echo $BaseUrl; ?>/models/export-report-rekap-target-v1.php?kode=<?php echo $kode; ?>&bln=<?php echo $data["bln_forecast"]; ?>&thn=<?php echo $data["thn_forecast"]; ?>&' + query
        );

        $('#btn-download2').attr(
            'href',
            '<?php echo $BaseUrl; ?>/models/export-report-rekap-target-perukuran-v1.php?kode=<?php echo $kode; ?>&bln=<?php echo $data["bln_forecast"]; ?>&thn=<?php echo $data["thn_forecast"]; ?>&' + query
        );

        $('#btn-download3').attr(
            'href',
            '<?php echo $BaseUrl; ?>/models/export-report-rekap-target-perukuran-poreal-v1.php?kode=<?php echo $kode; ?>&bln=<?php echo $data["bln_forecast"]; ?>&thn=<?php echo $data["thn_forecast"]; ?>&' + query
        );

        $('#btn-download4').attr(
            'href',
            '<?php echo $BaseUrl; ?>/models/export-report-rekap-target-perukuran-targetreal-v1.php?kode=<?php echo $kode; ?>&bln=<?php echo $data["bln_forecast"]; ?>&thn=<?php echo $data["thn_forecast"]; ?>&' + query
        );
    }

    updateDownloadLinks();

    $('#satuan, #brand').on('change', function () {
        updateDownloadLinks();
    });
});
</script>


<!-- <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
<script>
    const formatRupiah = (money) => {
        return new Intl.NumberFormat('id-ID', { maximumSignificantDigits: 5 }).format(money);
    }

    var globalData; 

    function format(d) {

        globalData = d; // Simpan data di variabel global
        var trs = '';
        for (var i = 0; i < d.childed.length; i++) {
            trs += '<tr><td></td><td style="color:red">' + d.childed[i].nama_cabang + '</td>' +
                    '<td style="color:red">' + formatRupiah(d.childed[i].tot_target) + '</td>' +
                    '<td style="color:red">' + formatRupiah(d.childed[i].tot_po) + '</td>' +
                    '<td style="color:red">' + formatRupiah(d.childed[i].tot_real) + '</td>' +
                    '<td style="color:red">' + formatRupiah(d.childed[i].povstarget) + '</td>' +
                    '<td style="color:red">' + formatRupiah(d.childed[i].realvstarget) + '</td>' +
                    '<td style="color:red">' + formatRupiah(d.childed[i].realvspo) + '</td>'+
                    '<td><a href="#edit_modal" class="btn btn-success btn-xs" data-id="'+d.childed[i].kode_cabang+'" data-nama="'+d.childed[i].nama_cabang+'" data-toggle="modal"><i class="fa fa-edit"></i> Lihat Detail Per Ukuran</a></td></tr>';
        }

        var trs2 = '<table class="table table-condensed table-striped table-responsive table-bordered wrap child-table" cellpadding="5" cellspacing="0" border="0" style="padding-left:50px;">' +
            '<thead>' +
                '<tr>' +
                    '<th style="color:green;font-weight:bold;width:3%"></th>' + 
                    '<th style="color:green;font-weight:bold;width:17.5%">Nama Cabang</th>' +
                    '<th style="color:green;font-weight:bold;width:15%">Target</th>' +
                    '<th style="color:green;font-weight:bold;width:13%">PO</th>' +
                    '<th style="color:green;font-weight:bold;width:10%">Realisasi</th>' +
                    '<th style="color:green;font-weight:bold;width:15%">PO vs Target</th>' +
                    '<th style="color:green;font-weight:bold;width:15%">Real vs Target</th>' +
                    '<th style="color:green;font-weight:bold;width:15%">Real vs PO</th>' +
                    '<th style="color:green;font-weight:bold;width:5%"></th>' +
                '</tr>' +
            '</thead>' +
            '<tbody>';

        return trs2 + trs + '</tbody></table>';
    }

    $(document).ready(function() { 

        const formatRupiah = (money) => {
            return new Intl.NumberFormat('id-ID', { maximumSignificantDigits: 5 }).format(money);
        }
        var kodeId = $("#kodeId").val();
        var userapp = $("#userapp").val();

        // Initiate dataTables plugin
        var table = $('#tabel-po').DataTable({
            "bAutoWidth": true,
            "ordering": false,
            "searching": true,
            "processing": true,
            "serverSide": true,
            'serverMethod': 'post',
            "ajax": {'url': '<?php //echo $BaseUrl; ?>/report_rekap_target_detail_data.php?edit=' + kodeId + '&userapp=' + userapp},
            "columns": [
                {
                    'className': 'details-control',
                    'width': '2%',
                    'orderable': false,
                    'data': null,
                    'defaultContent': ''
                },
                { 'data': "nama_customer", "width": '10%', "className": 'left fw-bold' },
                { 'data': "total_target", "width": '10%', "className": 'left',
                    render: function(data, type, row) {
                        const formattedTotalTarget = formatRupiah(data);
                        return `<span class='font-weight-bold text-danger'>${formattedTotalTarget}</span>`;
                    }
                 },
                { 'data': "total_po", "width": '10%', "className": 'left',
                    render: function(data, type, row) {
                        const formattedTotalPO = formatRupiah(data);
                        return `<span class='font-weight-bold text-danger'>${formattedTotalPO}</span>`;
                    }
                 },
                { 'data': "total_real", "width": '10%', "className": 'left',
                    render: function(data, type, row) {
                        const formattedTotalRealisasi = formatRupiah(data);
                        return `<span class='font-weight-bold text-danger'>${formattedTotalRealisasi}</span>`;
                    }
                },
                { 'data': "povstarget", "width": '10%', "className": 'left',
                    render: function(data, type, row) {
                        const formattedTotalPovstarget = formatRupiah(data);
                        return `<span class='font-weight-bold text-danger'>${formattedTotalPovstarget}</span>`;
                    }
                },
                { 'data': "0", "width": '10%', "className": 'left',
                    render: function(data, type, row) {
                        const formattedTotalPovstargetPercent = formatRupiah(data);
                        return `<span class='font-weight-bold text-danger'>${formattedTotalPovstargetPercent}</span>`;
                    }
                },
                { 'data': "realvstarget", "width": '10%', "className": 'left',
                    render: function(data, type, row) {
                        const formattedTotalrealvstarget = formatRupiah(data);
                        return `<span class='font-weight-bold text-danger'>${formattedTotalrealvstarget}</span>`;
                    }
                },
                { 'data': "0", "width": '10%', "className": 'left',
                    render: function(data, type, row) {
                        const formattedTotalrealvstargetPercent = formatRupiah(data);
                        return `<span class='font-weight-bold text-danger'>${formattedTotalrealvstargetPercent}</span>`;
                    }
                },
                { 'data': "realvspo", "width": '10%', "className": 'left',
                    render: function(data, type, row) {
                        const formattedTotalrealvspo = formatRupiah(data);
                        return `<span class='font-weight-bold text-danger'>${formattedTotalrealvspo}</span>`;
                    }
                },
                { 'data': "0", "width": '10%', "className": 'left',
                    render: function(data, type, row) {
                        const formattedTotalrealvstargetPercent = formatRupiah(data);
                        return `<span class='font-weight-bold text-danger'>${formattedTotalrealvstargetPercent}</span>`;
                    }
                },

            ],
            "order": [[0, "asc"]],
            "iDisplayLength": 15
        });

        // Add event listener for opening and closing details
        $('#tabel-po tbody').on('click', 'td.details-control', function() {
            var tr = $(this).closest('tr');
            var row = table.row(tr);

            if (row.child.isShown()) {
                // This row is already open - close it
                row.child.hide();
                tr.removeClass('shown');
            } else {
                // Open this row
                row.child(format(row.data())).show();
                tr.addClass('shown');
            }
        });

        // Handle click on "Expand All" button
        $('#btn-show-all-children').on('click', function() {
            table.rows().every(function() {
                if (!this.child.isShown()) {
                    this.child(format(this.data())).show();
                    $(this.node()).addClass('shown');
                }
            });
        });

        // Handle click on "Collapse All" button
        $('#btn-hide-all-children').on('click', function() {
            table.rows().every(function() {
                if (this.child.isShown()) {
                    this.child.hide();
                    $(this.node()).removeClass('shown');
                }
            });
        });

        // Handle modal show event
        $('#edit_modal').on('show.bs.modal', function(e) {
            var idx = $(e.relatedTarget).data('id');
            var cabangName = $(e.relatedTarget).data('nama');

            // Menggunakan ajax untuk pengambilan data
            $.ajax({
                type: 'post',
                url: '<?php //echo $BaseUrl ?>/modal-report-rekap-target.php?kode=<?php //echo $kode.'&bln='.$data['bln_forecast'].'&thn='.$data['thn_forecast']; ?>',
                data: 'idx=' + idx,
                success: function(data) {
                    $('.hasil-data').html(data);
                    $('#cabangName').text(cabangName); // Menampilkan data ke dalam modal
                }
            });
        });
    });
</script> -->
