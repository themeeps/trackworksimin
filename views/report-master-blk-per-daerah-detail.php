<?php
if (!defined('website')) {include("index.php");die();}

// $kode = mysqli_real_escape_string($con,$_GET["detail"]);
// $data = $database -> detailForecast($con,$kode);

?>

<div class="content-wrapper">
	<section class="content-header">
  		<h1>Detail Master BLK Per Daerah <small><?php echo $subtitle; ?></small></h1>
		<ol class="breadcrumb">
			<li><a href="#"><i class="fa fa-book"></i> Master BLK Per Daerah</a></li>
			<li class="active">Input</li>
  		</ol>
	</section>

	<section class="content">
        <div class="row">
            <div class="col-md-4">
                <input type="hidden" value="<?php echo $kode; ?>" id="kodeId" name="kodeId">
                <input type="hidden" value="<?php echo $data['user_created']; ?>" id="userapp" name="userapp">
                <p><a href="rekap-master-blk.php" class="btn btn-lg btn-block btn-flat btn-warning"><i class="fa fa-backward"></i> Kembali</a></p>
            </div>
            <div class="col-md-4">
                <button id="btn-show-all-children" class="btn btn-lg btn-block btn-flat btn-primary" type="button">Expand All / Collapse All</button>
            </div>
            <div class="col-md-4">
                <a href="#" id="btn-download" target="_blank" class="btn btn-lg btn-block btn-flat btn-success">Download</a>
            </div>
        </div> <br>

        <div class="row">
            <div class="col-md-12">
                <form class="form-horizontal">
                    <div class="box-body">
                        <div class="row">
                            <!-- BAGIAN 1: Bulan & Tahun -->
                            <div class="col-md-4">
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
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label class="col-sm-3 control-label text-left">Dus/Meter</label>
                                    <div class="col-sm-9">
                                        <select name="satuan" id="satuan" class="form-control satuan">
                                            <option value="Dus">Dus</option>
                                            <option value="Meter">Meter</option>
                                        </select>
                                    </div>
                                </div>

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
                            </div>

                            <!-- BAGIAN 3: Daerah & Brand -->
                            <div class="col-md-4">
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
                                    <th colspan="24" style="background: #f3ee7c;vertical-align: middle;text-align: center;" id="bln-header">Ukuran</th>
                                    <th style="background: #f3ee7c;vertical-align: middle;" id="thn-header"><?php echo date('Y'); ?></th>
                                </tr>
                                <tr>
                                    <th style="background: #f3ee7c;">ADI 40x40</th>
                                    <th style="background: #f3ee7c;">ARW 40x40</th>
                                    <th style="background: #f3ee7c;">ADR 40x40</th>
                                    <th style="background: #f3ee7c;">ARR 40x40</th>
                                    <th style="background: #f3ee7c;">UDR 50x50</th>
                                    <th style="background: #f3ee7c;">UDR 40x40</th>
                                    <th style="background: #f3ee7c;">UDR 30x60</th>
                                    <th style="background: #f3ee7c;">UDR 60x60</th>
                                    <th style="background: #f3ee7c;">UNO 60x60</th>
                                    <th style="background: #f3ee7c;">UNO 40x40</th>
                                    <th style="background: #f3ee7c;">UNO 25x40</th>
                                    <th style="background: #f3ee7c;">UNO 25x25</th>
                                    <th style="background: #f3ee7c;">UND 50x50</th>
                                    <th style="background: #f3ee7c;">UND 40x40</th>
                                    <th style="background: #f3ee7c;">UND 30x60</th>
                                    <th style="background: #f3ee7c;">UND 25x50</th>
                                    <th style="background: #f3ee7c;">UND 25x40</th>
                                    <th style="background: #f3ee7c;">UND 25x25</th>
                                    <th style="background: #f3ee7c;">ANS 60x60</th>
                                    <th style="background: #f3ee7c;">ANS 60x120</th>
                                    <th style="background: #f3ee7c;">ANR 60x60</th>
                                    <th style="background: #f3ee7c;">GLO 25x40</th>
                                    <th style="background: #f3ee7c;">GLO 50x50</th>
                                    <th style="background: #f3ee7c;">GLO 60x60</th>
                                    <th style="background: #f3ee7c;">TARGET</th>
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

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
<script>

    $(document).ready(function () {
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
        });
    });

    const formatRupiah = (money) => {
        return new Intl.NumberFormat('id-ID', { 
            maximumFractionDigits: 0 
        }).format(money);
    };

    function format(d) {

        var satuan = $('#satuan').val();
        // Ambil nilai yang dipilih dari select multiple
        var selectedBrands = $('#brand').val(); // Ini mengembalikan array dari nilai yang dipilih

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
                        '<td>'+ formatRupiah(d.childed[i].bln_22_child)+'</td>'+
                        '<td>'+ formatRupiah(d.childed[i].bln_8_child)+'</td>'+
                        '<td>'+ formatRupiah(d.childed[i].bln_9_child)+'</td>'+
                        '<td>'+ formatRupiah(d.childed[i].bln_10_child)+'</td>'+
                        '<td>'+ formatRupiah(d.childed[i].bln_11_child)+'</td>'+
                        '<td>'+ formatRupiah(d.childed[i].bln_12_child)+'</td>'+
                        '<td>'+ formatRupiah(d.childed[i].bln_13_child)+'</td>'+
                        '<td>'+ formatRupiah(d.childed[i].bln_14_child)+'</td>'+
                        '<td>'+ formatRupiah(d.childed[i].bln_15_child)+'</td>'+
                        '<td>'+ formatRupiah(d.childed[i].bln_16_child)+'</td>'+
                        '<td>'+ formatRupiah(d.childed[i].bln_17_child)+'</td>'+
                        '<td>'+ formatRupiah(d.childed[i].bln_18_child)+'</td>'+
                        '<td>'+ formatRupiah(d.childed[i].bln_23_child)+'</td>'+
                        '<td>'+ formatRupiah(d.childed[i].bln_19_child)+'</td>'+
                        '<td>'+ formatRupiah(d.childed[i].bln_20_child)+'</td>'+
                        '<td>'+ formatRupiah(d.childed[i].bln_21_child)+'</td>'+
                        '<td>'+ formatRupiah(d.childed[i].bln_24_child)+'</td>'+
                        '<td>'+ formatRupiah(d.childed[i].target_blk_child)+'</td>'+
                    '</tr>';
            
                    var trId = d.childed[i].id_child;
        }

        var trs2 = '<table class="table table-condensed table-striped table-responsive table-bordered wrap child-table" cellpadding="5" cellspacing="0" border="0" style="padding-left:50px;">' +
            '<thead>' +
                '<tr>' +
                    '<th style="color:green;font-weight:bold;">Daerah</th>' +
                    '<th style="color:green;font-weight:bold;">Nama Customer</th>' +
                    '<th style="color:green;font-weight:bold;">ADI 40x40</th>' +
                    '<th style="color:green;font-weight:bold;">ARW 40x40</th>' +
                    '<th style="color:green;font-weight:bold;">ADR 40x40</th>' +
                    '<th style="color:green;font-weight:bold;">ARR 40x40</th>' +
                    '<th style="color:green;font-weight:bold;">UDR 50x50</th>' +
                    '<th style="color:green;font-weight:bold;">UDR 40x40</th>' + 
                    '<th style="color:green;font-weight:bold;">UDR 30x60</th>' +
                    '<th style="color:green;font-weight:bold;">UDR 60x60</th>' +
                    '<th style="color:green;font-weight:bold;">UNO 60x60</th>' +
                    '<th style="color:green;font-weight:bold;">UNO 40x40</th>' +
                    '<th style="color:green;font-weight:bold;">UNO 25x40</th>' +
                    '<th style="color:green;font-weight:bold;">UNO 25x25</th>' +
                    '<th style="color:green;font-weight:bold;">UND 50x50</th>' +
                    '<th style="color:green;font-weight:bold;">UND 40x40</th>' +
                    '<th style="color:green;font-weight:bold;">UND 30x60</th>' +
                    '<th style="color:green;font-weight:bold;">UND 25x50</th>' +
                    '<th style="color:green;font-weight:bold;">UND 25x40</th>' +
                    '<th style="color:green;font-weight:bold;">UND 25x25</th>' +
                    '<th style="color:green;font-weight:bold;">ANS 60x60</th>' +
                    '<th style="color:green;font-weight:bold;">ANS 60x120</th>' +
                    '<th style="color:green;font-weight:bold;">ANR 60x60</th>' +
                    '<th style="color:green;font-weight:bold;">GLO 25x40</th>' +
                    '<th style="color:green;font-weight:bold;">GLO 50x50</th>' +
                    '<th style="color:green;font-weight:bold;">GLO 60x60</th>' +
                    '<th style="color:green;font-weight:bold;">Target</th>' +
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
                url:'<?php echo $BaseUrl; ?>/report_master_blk_per_daerah_detail_data.php?id='+kodeId+'&usr='+userapp,
                data: function (d) {
                    d.satuan = $('#satuan').val(); // pastikan ID ini sesuai dengan elemen pilihan satuan
                    d.brand = $('#brand').val();
                    d.daerah = $('#daerah').val();
                    d.bulan = $('#bulan').val();
                    d.tahun = $('#tahun').val();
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
                { 'data': "bln_22", "className": 'left',
                    render: function(data, type, row) {
                        const bln_22 = formatRupiah(data);
                        return `${bln_22}`;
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
                { 'data': "bln_13", "className": 'left',
                    render: function(data, type, row) {
                        const bln_13 = formatRupiah(data);
                        return `${bln_13}`;
                    }
                },
                { 'data': "bln_14", "className": 'left',
                    render: function(data, type, row) {
                        const bln_14 = formatRupiah(data);
                        return `${bln_14}`;
                    }
                },
                { 'data': "bln_15", "className": 'left',
                    render: function(data, type, row) {
                        const bln_15 = formatRupiah(data);
                        return `${bln_15}`;
                    }
                },
                { 'data': "bln_16", "className": 'left',
                    render: function(data, type, row) {
                        const bln_16 = formatRupiah(data);
                        return `${bln_16}`;
                    }
                },
                { 'data': "bln_17", "className": 'left',
                    render: function(data, type, row) {
                        const bln_17 = formatRupiah(data);
                        return `${bln_17}`;
                    }
                },
                { 'data': "bln_18", "className": 'left',
                    render: function(data, type, row) {
                        const bln_18 = formatRupiah(data);
                        return `${bln_18}`;
                    }
                },
                { 'data': "bln_23", "className": 'left',
                    render: function(data, type, row) {
                        const bln_23 = formatRupiah(data);
                        return `${bln_23}`;
                    }
                },
                { 'data': "bln_19", "className": 'left',
                    render: function(data, type, row) {
                        const bln_19 = formatRupiah(data);
                        return `${bln_19}`;
                    }
                },
                { 'data': "bln_20", "className": 'left',
                    render: function(data, type, row) {
                        const bln_20 = formatRupiah(data);
                        return `${bln_20}`;
                    }
                },
                { 'data': "bln_21", "className": 'left',
                    render: function(data, type, row) {
                        const bln_21 = formatRupiah(data);
                        return `${bln_21}`;
                    }
                },
                { 'data': "bln_24", "className": 'left',
                    render: function(data, type, row) {
                        const bln_24 = formatRupiah(data);
                        return `${bln_24}`;
                    }
                },
                { 'data': "target_blk", "className": 'left',
                    render: function(data, type, row) {
                        const target_blk = formatRupiah(data);
                        return `${target_blk}`;
                    }
                }
            ],
            "order": [[ 0, "asc" ]],
            "iDisplayLength": 10
        });

        // Fungsi untuk memperbarui judul kolom berdasarkan pilihan satuan
        function updateColumnHeader() {
            var satuan = $('#satuan').val();
            var bulan  = $('#bulan').val();
            var tahun  = $('#tahun').val();

            // fallback ke bulan/tahun sekarang jika belum dipilih
            var namaBulan = ['Januari','Februari','Maret','April','Mei','Juni',
                            'Juli','Agustus','September','Oktober','November','Desember'];
            if (!bulan) bulan = namaBulan[new Date().getMonth()];
            if (!tahun) tahun = new Date().getFullYear();

            $('#bln-header').text('Total (dalam Satuan ' + satuan + ') Periode Januari s/d ' + bulan + ' ' + tahun);
            $('#thn-header').text(tahun);
        }

        // Panggil fungsi pertama kali saat halaman dimuat
        updateColumnHeader();

        // Event listener untuk perubahan pada dropdown
        $('#satuan').on('change', function () {
            updateColumnHeader();
            table.ajax.reload(null, false); // null, false mencegah reset halaman tabel ke halaman pertama
        });

        $('#daerah').on('change', function () {
            table.ajax.reload(null, false);
        });        

        $('#brand').on('change', function () {
            table.ajax.reload(null, false); 
        });

        $('#bulan').on('change', function () {
            updateColumnHeader();
            table.ajax.reload(null, false); 
        });

        $('#tahun').on('change', function () {
            updateColumnHeader();
            table.ajax.reload(null, false); 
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

        var baseExport = '<?php echo $BaseUrl; ?>/models/export-report-master-blk-per-daerah.php';

        $('#btn-download').on('click', function(e) {
            e.preventDefault();

            var params = $.param({
                kode   : kodeId,
                usr    : userapp,
                satuan : $('#satuan').val(),
                bulan  : $('#bulan').val(),   
                tahun  : $('#tahun').val(),   
                daerah : $('#daerah').val() || [],   
                brand  : $('#brand').val()  || []
            });

            window.open(baseExport + '?' + params, '_blank');
        });
    });
</script>