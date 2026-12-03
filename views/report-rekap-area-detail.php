<?php
if (!defined('website')) {include("index.php");die();}

$kode = mysqli_real_escape_string($con,$_GET["detail"]);
$data = $database -> detailForecast($con,$kode);

?>

<div class="content-wrapper">
	<section class="content-header">
  		<h1>Detail Rekap Area <small><?php echo $subtitle; ?></small></h1>
		<ol class="breadcrumb">
			<li><a href="#"><i class="fa fa-book"></i> Rekap Area</a></li>
			<li class="active">Input</li>
  		</ol>
	</section>

	<section class="content">
        <div class="row">
            <div class="col-md-4">
                <input type="hidden" value="<?php echo $kode; ?>" id="kodeId" name="kodeId">
                <input type="hidden" value="<?php echo $data['user_created']; ?>" id="userapp" name="userapp">
                <p><a href="rekap-area.php" class="btn btn-lg btn-block btn-flat btn-warning"><i class="fa fa-backward"></i> Kembali</a></p>
            </div>
            <div class="col-md-4">
                <button id="btn-show-all-children" class="btn btn-lg btn-block btn-flat btn-primary" type="button">Expand All / Collapse All</button>
            </div>
            <div class="col-md-4">
                <a href="javascript:void(0);" 
                    class="btn btn-lg btn-block btn-flat btn-success" 
                    id="downloadButton" 
                    onClick="confirmDownload()"><i class="fa fa-download"></i> Download</a>
            </div>
        </div>  

        <!-- Full-page overlay for loading spinner -->
        <div id="overlay" style="display: none;">
            <div id="loader">
                <i class="fa fa-spinner fa-spin"></i> Sabar ya SIMIN lagi proses download ...
            </div>
        </div>

        <!-- Hidden iframe to trigger the download -->
        <iframe id="downloadFrame" style="display: none;" src="" width="0" height="0"></iframe>
        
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
                    </div>
                </form>
            </div>
        </div>

        <!-- VIEW -->
        <div class="box box-success">
            <div class="box-body">
                <div class="table-nowrap">
                    <div class="overflow-auto">
                        <table id="tabel-po" class="table table-striped table-bordered">
                            <thead>
                                <tr>
                                    <th></th>
                                    <th>Region</th>
                                    <th id="gudang-header">Gudang</th>
                                    <th id="blk-header">BLK</th>
                                    <th id="total-header">Total</th>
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
    <div class="modal-dialog modal-md">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span></button>
                <h4 class="modal-title"><i class="fa fa-edit"></i> Detail PO dan Realisasi Per Plant</h4>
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

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
<script>
    const formatRupiah = (money) => {
        return new Intl.NumberFormat('id-ID', { 
            maximumFractionDigits: 0 
        }).format(money);
    };

    var globalData; 

    function format(d) {

        var satuan = $('#satuan').val();
        globalData = d; // Simpan data di variabel global
        var trs = '';
        for (var i = 0; i < d.childed.length; i++) {
            trs += '<tr><td></td><td style="color:red">' + d.childed[i].nama_cabang + '</td>' +
                    '<td style="color:red">' + formatRupiah(d.childed[i].tot_gudang_cabang) + '</td>' +
                    '<td style="color:red">' + formatRupiah(d.childed[i].tot_blk_cabang) + '</td>' +
                    '<td style="color:red">' + formatRupiah(d.childed[i].tot_cabang) + '</td>' +
                    '<td><a href="#edit_modal" class="btn btn-success btn-xs" data-id="'+d.childed[i].kode_cabang+'" data-nama="'+d.childed[i].nama_cabang+'" data-satuan="'+satuan+'" data-toggle="modal"><i class="fa fa-edit"></i> Lihat Detail Per Plant</a></td></tr>';
        }

        var trs2 = '<table class="table table-condensed table-striped table-responsive table-bordered wrap child-table" cellpadding="5" cellspacing="0" border="0" style="padding-left:50px;">' +
            '<thead>' +
                '<tr>' +
                    '<th style="color:green;font-weight:bold;width:3%"></th>' + 
                    '<th style="color:green;font-weight:bold;width:17.5%">Nama Cabang</th>' +
                    '<th style="color:green;font-weight:bold;width:15%">Gudang</th>' +
                    '<th style="color:green;font-weight:bold;width:13%">BLK</th>' +
                    '<th style="color:green;font-weight:bold;width:22%">Total</th>' +
                    '<th style="color:green;font-weight:bold;width:5%"></th>' +
                '</tr>' +
            '</thead>' +
            '<tbody>';

        return trs2 + trs + '</tbody></table>';
    }

    $(document).ready(function() { 

        const formatRupiah = (money) => {
            return new Intl.NumberFormat('id-ID', { 
                maximumFractionDigits: 0 
            }).format(money);
        };
        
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
            "ajax": {
                url: '<?php echo $BaseUrl; ?>/report_rekap_area_detail_data.php?edit=' + kodeId + '&userapp=' + userapp,
                data: function (d) {
                    d.satuan = $('#satuan').val(); // pastikan ID ini sesuai dengan elemen pilihan satuan
                },
            },
            "columns": [
                {
                    'className': 'details-control',
                    'width': '2%',
                    'orderable': false,
                    'data': null,
                    'defaultContent': ''
                },
                { 'data': "nama_customer", "width": '10%', "className": 'left fw-bold' },
                { 'data': "tot_gudang", "width": '10%', "className": 'left',
                    render: function(data, type, row) {
                        const formattedTotalGudang = formatRupiah(data);
                        return `<span class='font-weight-bold text-danger'>${formattedTotalGudang}</span>`;
                    }
                 },
                { 'data': "tot_blk", "width": '10%', "className": 'left',
                    render: function(data, type, row) {
                        const formattedTotalBlk = formatRupiah(data);
                        return `<span class='font-weight-bold text-danger'>${formattedTotalBlk}</span>`;
                    }
                 },
                { 'data': "total", "width": '10%', "className": 'left',
                    render: function(data, type, row) {
                        const formattedTotal = formatRupiah(data);
                        return `<span class='font-weight-bold text-danger'>${formattedTotal}</span>`;
                    }
                 }
            ],
            "order": [[0, "asc"]],
            "iDisplayLength": 15
        });

        // Fungsi untuk memperbarui judul kolom berdasarkan pilihan satuan
        function updateColumnHeader() {
            var satuan = $('#satuan').val();
            $('#total-header').text('Total (' + satuan + ')');
            $('#gudang-header').text('Gudang (' + satuan + ')');
            $('#blk-header').text('BLK (' + satuan + ')');
        }

        // Panggil fungsi pertama kali saat halaman dimuat
        updateColumnHeader();

        // Event listener untuk perubahan pada dropdown
        $('#satuan').on('change', function () {
            updateColumnHeader();
            table.ajax.reload(null, false); // null, false mencegah reset halaman tabel ke halaman pertama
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
            var satuan = $('#satuan').val();

            // Menggunakan ajax untuk pengambilan data
            $.ajax({
                type: 'post',
                url: '<?php echo $BaseUrl ?>/modal-report-rekap-area.php?kode=<?php echo $kode.'&bln='.$data['bln_forecast'].'&thn='.$data['thn_forecast']; ?>',
                data: 'idx=' + idx+'&satuan=' + satuan,
                success: function(data) {
                    $('.hasil-data').html(data);
                    $('#cabangName').text(cabangName); // Menampilkan data ke dalam modal
                }
            });
        });
    });
</script>

<script>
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
        // Ask for user confirmation before downloading
        var isConfirmed = window.confirm("Apakah Anda yakin Download Report per Area ?");
        
        if (isConfirmed) {
            // Proceed with the download if confirmed
            downloadFile();
        } else {
            // If the user cancels, do nothing
            console.log("Download dibatalkan.");
        }
    }

    // Function to trigger the download and handle the overlay
    function downloadFile() {
        // Show the loader (overlay)
        showLoader();

        // URL to the server for downloading the file
        const url = '<?php echo $BaseUrl.'/models/export-report-rekap-area.php?kode='.$kode.'&bln='.$data['bln_forecast'].'&thn='.$data['thn_forecast'].''; ?>';

        // Fetch the file from the server
        fetch(url)
            .then(response => response.blob())  // Get the file as a Blob
            .then(blob => {
                // Create an object URL for the Blob
                const downloadUrl = window.URL.createObjectURL(blob);

                // Create a link element to trigger the download
                const link = document.createElement('a');
                link.href = downloadUrl;
                link.download = 'report_customer_detail.csv'; // Set the file name

                // Programmatically click the link to start the download
                link.click();

                // Hide the loader (overlay) after the download has started
                hideLoader();
            })
            .catch(error => {
                console.error('Download failed:', error);
                hideLoader(); // Hide the loader in case of an error
            });
    }
</script>