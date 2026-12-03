<?php
if (!defined('website')) {include("index.php");die();}

$kode = mysqli_real_escape_string($con,$_GET["detail"]);
$data = $database -> detailForecast($con,$kode);

?>

<div class="content-wrapper">
	<section class="content-header">
  		<h1>Detail Point <small><?php echo $subtitle; ?></small></h1>
		<ol class="breadcrumb">
			<li><a href="#"><i class="fa fa-book"></i> Point</a></li>
			<li class="active">Input</li>
  		</ol>
	</section>

	<section class="content">
        <div class="row">
            <div class="col-md-4">
                <input type="hidden" value="<?php echo $kode; ?>" id="kodeId" name="kodeId">
                <input type="hidden" value="<?php echo $data['user_created']; ?>" id="userapp" name="userapp">
                <p><a href="rekap-point.php" class="btn btn-lg btn-block btn-flat btn-warning"><i class="fa fa-backward"></i> Kembali</a></p>
            </div>
            <div class="col-md-4">
                <button id="btn-show-all-children" class="btn btn-lg btn-block btn-flat btn-primary" type="button">Expand All / Collapse All</button>
            </div>
            <div class="col-md-4">
                <a href="<?php echo $BaseUrl.'/models/export-report-rekap-area.php?kode='.$kode.'&bln='.$data['bln_forecast'].'&thn='.$data['thn_forecast'].''; ?>" class="btn btn-lg btn-block btn-flat btn-success" type="button">Download</a>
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
                            <label for="inputEmail3" class="col-sm-1 control-label text-left">Total By</label>
                            <div class="col-sm-2">
                                <select name="total_by" id="kategori" class="form-control select2" multiple>
                                    <option value="Arwana">Arwana</option>
                                    <option value="ARNA">ARNA</option>
                                    <option value="UNO">UNO</option>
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
                                    <th colspan="12" style="background: #f3ee7c;vertical-align: middle;text-align: center;">Bulan</th>
                                    <th style="background: #f3ee7c;vertical-align: middle;"><?php echo date('Y'); ?></th>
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
<div class="modal fade" id="tambah-point">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span></button>
                <h4 class="modal-title"><i class="fa fa-edit"></i> Kontrol Point</h4>
            </div>
            <div class="modal-body">
                <form role="form" action="" method="POST" enctype="multipart/form-data">    
                    <div class="box-body">
                        <div class="hasil-data"></div>
                    </div>
                    <div class="box-footer">
                        <button type="submit" name="simpan" class="btn btn-md btn-danger"><i class="fa fa-edit"></i> Simpan</button>
                    </div>
                </form>

                <script>
                    function toggleCheckbox(checkbox, rowId) {
                        // Mendapatkan semua checkbox dalam baris tertentu menggunakan rowId
                        var checkboxes = document.querySelectorAll(`#${rowId} .checkbox`);

                        checkboxes.forEach(function(item) {
                            if (item !== checkbox && item.checked) {
                                // Jika checkbox lain sudah tercentang, hapus centangnya
                                item.checked = false;
                            }
                        });
                    }
                </script>

            </div>
        </div>
        <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
</div>
<!-- /.modal -->

<!-- Overlay and Loader -->
<div id="overlay" style="display: none;">
    <div id="loader">
        <img src="https://i.gifer.com/ZZ5H.gif" alt="Loading..." /> <!-- You can use any loader image -->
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
                        '<td><a href="#tambah-point" class="btn btn-success btn-xs rounded-circle" data-id="'+d.childed[i].id_child+'" data-brand="'+brandString+'" data-toggle="modal" style="border-radius: 60%;"><i class="fa fa-edit"></i></a></td>'+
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
                    '<th style="color:green;font-weight:bold;">Detail</th>' +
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
                url:'<?php echo $BaseUrl; ?>/report_point_detail_data.php?id='+kodeId+'&usr='+userapp,
                data: function (d) {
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
                }
            ],
            "order": [[ 0, "asc" ]],
            "iDisplayLength": 25
        });

        // Event listener untuk perubahan kategori
        $('#kategori').on('change', function () {
            table.ajax.reload(); // Correct reference to the DataTable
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
    });
</script>

<script type="text/javascript">
    $(document).ready(function(){
        // Display loader overlay when modal is shown
        $('#tambah-point').on('show.bs.modal', function (e) {
            var idx = $(e.relatedTarget).data('id');
            var brand = $(e.relatedTarget).data('brand'); // Mengambil data-brand
            var token = <?php echo json_encode($_GET['token']); ?>; // Gunakan json_encode untuk memastikan nilai token aman
            
            // Show the overlay and loader
            $('#overlay').fadeIn();

            // Using ajax to load modal content
            $.ajax({
                type: 'post',
                url: '<?php echo $BaseUrl ?>/modal-tambah-point.php',
                data: { idx: idx, token: token, brand: brand}, // Pass token data
                success: function(data) {
                    $('.hasil-data').html(data); // Display data in the modal

                    // Initialize DataTable
                    var table = $('#example').DataTable({
                        "paging": false,
                        "scrollY": "300px",
                        "scrollCollapse": true,
                        "columnDefs": [
                            {
                                "targets": 0, // Kolom pertama
                                "width": "100px", // Set lebar kolom pertama ke 100px
                                "className": "dt-center" // Menambahkan kelas center untuk kolom ini (opsional)
                            },
                            {
                                "targets": 1, // Kolom kedua
                                "width": "150px", // Set lebar kolom kedua ke 150px
                            },
                            {
                                "targets": 2, // Kolom ketiga
                                "width": "200px", // Set lebar kolom ketiga ke 200px
                            },
                            {
                                "targets": 3, // Kolom keempat
                                "width": "100px", // Set lebar kolom keempat ke 100px
                            }
                        ],
                        "language": {
                            "search": "Cari Nmr SJ / Motif: ", // Label untuk kolom pencarian
                            "searchPlaceholder": "Ketik disini ya .." // Placeholder untuk input pencarian
                        }
                    });

                    // Set autofocus on the search input field after DataTable is initialized
                    $('#example_filter input').focus();
                },
                complete: function() {
                    // Hide the loader once the content is loaded
                    $('#overlay').fadeOut();
                }
            });
        });


        // Handle form submission with Ajax
        $('form').on('submit', function(e) {
            e.preventDefault(); // Prevent default form submission

            var formData = $(this).serialize(); // Serialize form data

            // Show the overlay loader before sending the request
            $('#overlay').fadeIn();

            // Ajax request to save the data
            $.ajax({
                type: 'POST',
                url: '<?php echo $BaseUrl ?>/models/point.php',
                data: formData,
                dataType: 'json',
                success: function(response) {
                    if (response.status === 'success') {
                        // Show success SweetAlert
                        swal({
                            title: "Berhasil",
                            text: response.message,
                            icon: "success",
                            buttons: ["Tutup", "Ok"],
                            dangerMode: false
                        }).then((result) => {
                            if (result) {
                                // Action after successful confirmation
                                location.reload();
                            }
                        });

                        $('#tambah-point').modal('hide'); // Close the modal
                    } else {
                        // Show error alert
                        alert('Error: ' + response.message);
                    }
                },
                error: function() {
                    alert('An error occurred while saving the data.');
                },
                complete: function() {
                    // Hide the loader after the request completes
                    $('#overlay').fadeOut();
                }
            });
        });
    });
</script>
