<?php
if (!defined('website')) {include("index.php");die();}

$kode = mysqli_real_escape_string($con,$_GET["detail"]);
$data = $database -> detailForecast($con,$kode);

?>

<div class="content-wrapper">
	<section class="content-header">
  		<h1>Detail List BLK <small><?php echo $subtitle; ?></small></h1>
		<ol class="breadcrumb">
			<li><a href="#"><i class="fa fa-book"></i> List BLK</a></li>
			<li class="active">Input</li>
  		</ol>
	</section>

	<section class="content">
        <div class="row">
            <div class="col-md-3">
                <input type="hidden" value="<?php echo $kode; ?>" id="kodeId" name="kodeId">
                <input type="hidden" value="<?php echo $data['user_created']; ?>" id="userapp" name="userapp">
                <p><a href="listblk.php" class="btn btn-lg btn-block btn-flat btn-warning"><i class="fa fa-backward"></i> Kembali</a></p>
            </div>
            <div class="col-md-3">
                <button id="btn-show-all-children" class="btn btn-lg btn-block btn-flat btn-primary" type="button">Expand All / Collapse All</button>
            </div>
            <div class="col-md-3">
                <a href="<?php echo $BaseUrl.'/models/export-report-rekap-area.php?kode='.$kode.'&bln='.$data['bln_forecast'].'&thn='.$data['thn_forecast'].''; ?>" class="btn btn-lg btn-block btn-flat btn-success" type="button">Download</a>
            </div>
            <div class="col-md-3">
                <button id="btn-cetak-terpilih" class="btn btn-lg btn-block btn-flat btn-danger" type="button">
                    <i class="fa fa-print"></i> Cetak Terpilih
                </button>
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
                                <select name="satuan" id="satuan" class="form-control satuan">
                                    <option value="Dus">Dus</option>
                                    <option value="Meter">Meter</option>
                                </select>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="inputEmail3" class="col-sm-1 control-label text-left">Total By</label>
                            <div class="col-sm-2">
                                <select name="total_by" id="kategori" class="form-control select2" multiple>
                                    <option value="Arwana">Arwana</option>
                                    <option value="ARNA">ARNA</option>
                                    <option value="UNO">UNO</option>
                                    <option value="Gloria">Gloria</option>
                                </select>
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
                                    <th rowspan="2" style="vertical-align: center;background: #f3ee7c;vertical-align: middle;">Daerah</th>
                                    <th rowspan="2" style="background: #f3ee7c;vertical-align: middle;">Nama Customer</th>
                                    <th colspan="12" style="background: #f3ee7c;vertical-align: middle;text-align: center;" id="bln-header">Bulan</th>
                                    <th style="background: #f3ee7c;vertical-align: middle;"><?php echo date('Y'); ?></th>
                                    <th style="background: #f3ee7c;vertical-align: middle;">Total</th>
                                </tr>
                                <tr>
                                    <th style="background: #f3ee7c;">Jan</th>
                                    <th style="background: #f3ee7c;">Feb</th>
                                    <th style="background: #f3ee7c;">Mar</th>
                                    <th style="background: #f3ee7c;">Apr</th>
                                    <th style="background: #f3ee7c;">Mei</th>
                                    <th style="background: #f3ee7c;">Jun</th>
                                    <th style="background: #f3ee7c;">Jul</th>
                                    <th style="background: #f3ee7c;">Agt</th>
                                    <th style="background: #f3ee7c;">Sep</th>
                                    <th style="background: #f3ee7c;">Okt</th>
                                    <th style="background: #f3ee7c;">Nov</th>
                                    <th style="background: #f3ee7c;">Des</th>
                                    <th style="background: #b6f37c;">Jan - <?php echo $data['bln_forecast']; ?></th>
                                    <th style="background: #f3ee7c;">AVG</th>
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
<div class="modal fade" id="tambah-paket">
    <div class="modal-dialog modal-md">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span></button>
                <h4 class="modal-title"><i class="fa fa-edit"></i> Tambah Paket</h4>
            </div>
            <div class="modal-body">
                <form role="form" action="<?php echo $BaseUrl.'/models/paket.php'; ?>" method="POST" enctype="multipart/form-data">    
                    <div class="box-body">
                        <div class="hasil-data"></div>
                    </div>
                    <div class="box-footer">
                        <button type="submit" name="simpan" class="btn btn-md btn-danger"><i class="fa fa-edit"></i> Cetak</button>
                    </div>
                </form>
            </div>
        </div>
        <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
</div>
<!-- /.modal -->

<!-- Edit Transaksi Modal Multiple -->
<div class="modal fade" id="cetak-terpilih-modal">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span></button>
                <h4 class="modal-title"><i class="fa fa-print"></i> Cetak Terpilih</h4>
            </div>
            <div class="modal-body">
                <form role="form" action="<?php echo $BaseUrl.'/models/paket-multiple.php'; ?>" method="POST" enctype="multipart/form-data">
                    <div class="box-body">
                        <div class="hasil-data-terpilih"></div>
                    </div>
                    <div class="box-footer">
                        <button type="submit" name="simpan" class="btn btn-md btn-danger"><i class="fa fa-print"></i> Cetak Semua</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
<script>

    const formatRupiah = (money) => {
        return new Intl.NumberFormat('id-ID', { 
            maximumFractionDigits: 0 
        }).format(money);
    };

    function format(d) {

        var satuan = $('#satuan').val();
        // Ambil nilai yang dipilih dari select multiple
        var selectedBrands = $('#kategori').val(); // Ini mengembalikan array dari nilai yang dipilih

        var trs = '';
        for (var i = 0; i < d.childed.length; i++) {

            // Menggabungkan array selectedBrands menjadi string jika ada beberapa pilihan
            var brandString = selectedBrands ? selectedBrands.join(', ') : '';
            trs += '<tr>'+
                        '<td>'+ d.childed[i].nama_cabang_child +'</td>'+
                        '<td>'+ d.childed[i].nama_customer+'</td>'+
                        '<td>'+ formatRupiah(d.childed[i].bln_1_child)+'</td>'+
                        '<td>'+ formatRupiah(d.childed[i].bln_2_child)+'</td>'+
                        '<td>'+ formatRupiah(d.childed[i].bln_3_child)+'</td>'+
                        '<td>'+ formatRupiah(d.childed[i].bln_4_child)+'</td>'+
                        '<td>'+ formatRupiah(d.childed[i].bln_5_child)+'</td>'+
                        '<td>'+ formatRupiah(d.childed[i].bln_6_child)+'</td>'+
                        '<td>'+ formatRupiah(d.childed[i].bln_7_child)+'</td>'+
                        '<td>'+ formatRupiah(d.childed[i].bln_8_child)+'</td>'+
                        '<td>'+ formatRupiah(d.childed[i].bln_9_child)+'</td>'+
                        '<td>'+ formatRupiah(d.childed[i].bln_10_child)+'</td>'+
                        '<td>'+ formatRupiah(d.childed[i].bln_11_child)+'</td>'+
                        '<td>'+ formatRupiah(d.childed[i].bln_12_child)+'</td>'+
                        '<td>'+ formatRupiah(d.childed[i].total_child)+'</td>'+
                        '<td>'+ formatRupiah(d.childed[i].total_avg_child)+'</td>'+
                        '<td><a href="#tambah-paket" class="btn btn-success btn-xs rounded-circle" data-id="'+d.childed[i].id_child+'" data-brand="'+brandString+'" data-satuan="'+satuan+'" data-toggle="modal" style="border-radius: 60%;"><i class="fa fa-edit"></i></a></td>'+
                        '<td style="text-align:center">'+
                            '<input type="checkbox" class="chk-cust" '+
                                'value="'+ d.childed[i].id_child +'" '+
                                'data-daerah="'+ d.childed[i].nama_cabang_child +'" '+
                                'data-customer="'+ d.childed[i].nama_customer +'">'+
                        '</td>'+
                    '</tr>';
            
                    var trId = d.childed[i].id_child;
        }

        var trs2 = '<table class="table table-condensed table-striped table-responsive table-bordered wrap child-table" cellpadding="5" cellspacing="0" border="0" style="padding-left:50px;">' +
            '<thead>' +
                '<tr>' +
                    '<th style="color:green;font-weight:bold;">Daerah</th>' +
                    '<th style="color:green;font-weight:bold;">Nama Customer</th>' +
                    '<th style="color:green;font-weight:bold;">Jan</th>' +
                    '<th style="color:green;font-weight:bold;">Feb</th>' +
                    '<th style="color:green;font-weight:bold;">Mar</th>' +
                    '<th style="color:green;font-weight:bold;">Apr</th>' +
                    '<th style="color:green;font-weight:bold;">Mei</th>' +
                    '<th style="color:green;font-weight:bold;">Jun</th>' +
                    '<th style="color:green;font-weight:bold;">Jul</th>' +
                    '<th style="color:green;font-weight:bold;">Agt</th>' +
                    '<th style="color:green;font-weight:bold;">Sep</th>' +
                    '<th style="color:green;font-weight:bold;">Okt</th>' +
                    '<th style="color:green;font-weight:bold;">Nov</th>' +
                    '<th style="color:green;font-weight:bold;">Des</th>' +
                    '<th style="color:green;font-weight:bold;">Total</th>' +
                    '<th style="color:green;font-weight:bold;">Avg</th>' +
                    '<th style="color:green;font-weight:bold;">Print</th>' +
                    '<th style="color:green;font-weight:bold;">Pilih</th>'+
                '</tr>' +
            '</thead>' +
            '<tbody>';

            return ''
                + trs2 +''+trs +
            '</tbody></table>';
    }
        
    $(document).ready(function() {

        const formatRupiah = (money) => {
            return new Intl.NumberFormat('id-ID', { 
                maximumFractionDigits: 0 
            }).format(money);
        };

        var kodeId = $("#kodeId").val();
        var userapp = $("#userapp").val();

        // initiate dataTables plugin
        var table = $('#tabel-po').DataTable( {
            "bAutoWidth": true,
            "ordering": false,
            "searching": true,
            "processing":true,
            "serverSide": true,
            'serverMethod': 'post',
            "ajax": {
                url:'<?php echo $BaseUrl; ?>/report_listblk_detail_data.php?id='+kodeId+'&usr='+userapp,
                data: function (d) {
                    d.satuan = $('#satuan').val(); // pastikan ID ini sesuai dengan elemen pilihan satuan
                    d.kategori = $('#kategori').val(); // Kirim nilai filter total_by
                },
            },
            "columns": [ 
                {
                    'className':'details-control',
                    'orderable':false,
                    'data':null,
                    'defaultContent': ''
                },
                { 'data': 'nama_cabang'},
                { 'data': 'daerah' },
                { 'data': "bln_1", "className": 'left',
                    render: function(data, type, row) {
                        const bln_1 = formatRupiah(data);
                        return `${bln_1}`;
                    }
                },
                { 'data': "bln_2", "className": 'left',
                    render: function(data, type, row) {
                        const bln_2 = formatRupiah(data);
                        return `${bln_2}`;
                    }
                },
                { 'data': "bln_3", "className": 'left',
                    render: function(data, type, row) {
                        const bln_3 = formatRupiah(data);
                        return `${bln_3}`;
                    }
                },
                { 'data': "bln_4", "className": 'left',
                    render: function(data, type, row) {
                        const bln_4 = formatRupiah(data);
                        return `${bln_4}`;
                    }
                },
                { 'data': "bln_5", "className": 'left',
                    render: function(data, type, row) {
                        const bln_5 = formatRupiah(data);
                        return `${bln_5}`;
                    }
                },
                { 'data': "bln_6", "className": 'left',
                    render: function(data, type, row) {
                        const bln_6 = formatRupiah(data);
                        return `${bln_6}`;
                    }
                },
                { 'data': "bln_7", "className": 'left',
                    render: function(data, type, row) {
                        const bln_7 = formatRupiah(data);
                        return `${bln_7}`;
                    }
                },
                { 'data': "bln_8", "className": 'left',
                    render: function(data, type, row) {
                        const bln_8 = formatRupiah(data);
                        return `${bln_8}`;
                    }
                },
                { 'data': "bln_9", "className": 'left',
                    render: function(data, type, row) {
                        const bln_9 = formatRupiah(data);
                        return `${bln_9}`;
                    }
                },
                { 'data': "bln_10", "className": 'left',
                    render: function(data, type, row) {
                        const bln_10 = formatRupiah(data);
                        return `${bln_10}`;
                    }
                },
                { 'data': "bln_11", "className": 'left',
                    render: function(data, type, row) {
                        const bln_11 = formatRupiah(data);
                        return `${bln_11}`;
                    }
                },
                { 'data': "bln_12", "className": 'left',
                    render: function(data, type, row) {
                        const bln_12 = formatRupiah(data);
                        return `${bln_12}`;
                    }
                },
                { 'data': "tot_bln", "className": 'left',
                    render: function(data, type, row) {
                        const tot_bln = formatRupiah(data);
                        return `${tot_bln}`;
                    }
                },
                { 'data': "tot_real", "className": 'left',
                    render: function(data, type, row) {
                        const tot_real = formatRupiah(data);
                        return `${tot_real}`;
                    }
                }
            ],
            "order": [[ 0, "asc" ]],
            "iDisplayLength": 25
        });

        // Fungsi untuk memperbarui judul kolom berdasarkan pilihan satuan
        function updateColumnHeader() {
            var satuan = $('#satuan').val();
            $('#bln-header').text('Total (dalam Satuan ' + satuan + ')');
        }

        // Panggil fungsi pertama kali saat halaman dimuat
        updateColumnHeader();

        // Event listener untuk perubahan pada dropdown
        $('#satuan').on('change', function () {
            updateColumnHeader();
            table.ajax.reload(null, false); // null, false mencegah reset halaman tabel ke halaman pertama
        });

        // Event listener untuk perubahan kategori
        $('#kategori').on('change', function () {
            $('#satuan').trigger('change'); // Memastikan satuan diperbarui saat kategori berubah
            dataTable.ajax.reload(); // Reload DataTable dengan filter terbaru
        });

        // Add event listener for opening and closing details
        $('#tabel-po tbody').on('click', 'td.details-control', function(){
            var tr = $(this).closest('tr');
            var row = table.row( tr );

            if(row.child.isShown()){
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

        $('#btn-cetak-terpilih').on('click', function() {
            var ids = [];
            $('.chk-cust:checked').each(function() {
                ids.push($(this).val());
            });

            if (ids.length === 0) {
                alert('Pilih minimal satu customer terlebih dahulu.');
                return;
            }

            var satuan = $('#satuan').val();
            var brand  = $('#kategori').val() ? $('#kategori').val().join(', ') : '';
            var token  = <?php echo json_encode($_GET['token']); ?>;
            var lastId = <?php echo $kode; ?>;

            $.ajax({
                type: 'post',
                url: '<?php echo $BaseUrl ?>/modal-cetak-terpilih.php',
                data: { ids: ids, token: token, brand: brand, satuan: satuan, lastId: lastId },
                beforeSend: function() {
                    $('.hasil-data-terpilih').html('<p>Loading...</p>');
                },
                success: function(data) {
                    $('.hasil-data-terpilih').html(data);
                    $('#cetak-terpilih-modal').modal('show');

                    $('#cetak-terpilih-modal').find('.select2-anak').select2({
                        width: '100%',
                        placeholder: '- Pilih Anak Customer -',
                        allowClear: true,
                        dropdownParent: $('#cetak-terpilih-modal')
                    });
                }
            });
        });
    });
</script>

<script type="text/javascript">
    $(document).ready(function(){
        $('#tambah-paket').on('show.bs.modal', function (e) {

            var idx = $(e.relatedTarget).data('id');
            var brand = $(e.relatedTarget).data('brand'); // Mengambil data-brand
            var satuan = $(e.relatedTarget).data('satuan');
            var token = <?php echo json_encode($_GET['token']); ?>; // Gunakan json_encode untuk memastikan nilai token aman
            var lastId = <?php echo $kode; ?>;
            //menggunakan fungsi ajax untuk pengambilan data
            $.ajax({
                type: 'post',
                url: '<?php echo $BaseUrl ?>/modal-tambah-paket.php',
                data: { idx: idx, token: token, brand: brand, satuan: satuan, lastId: lastId }, // Tambahkan token ke data
                success: function(data) {
                    $('.hasil-data').html(data); //menampilkan data ke dalam modal
                }
            });
        });
    });
</script>