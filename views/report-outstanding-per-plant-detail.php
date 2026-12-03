<?php
if (!defined('website')) {include("index.php");die();}

$kode = mysqli_real_escape_string($con,$_GET["tambahpo"]);
$kodeDetail = mysqli_real_escape_string($con,$_GET["cust"]);
$data = $database -> detailPoTransaksi($con,$kodeDetail);

$query_list = mysqli_query($con, "SELECT * FROM tbl_po_transaksi WHERE id_po_detail = '$data[id_po_detail]' AND user_created = '$data[user_created]' ORDER BY plant, motif ASC");

$query_total = mysqli_query($con,"SELECT a.jmlForecast, b.jmlPo, IFNULL(c.tot,'0')+IFNULL(p.tot,'0') as tot, d.jml_exp, e.jml_eco FROM (
SELECT SUM(jml_forecast) AS jmlForecast, id_po_detail FROM tbl_po_transaksi WHERE id_po_detail = '".$kodeDetail."'
) AS a LEFT JOIN ( SELECT SUM(jml_po) AS jmlPo, id_po_detail FROM tbl_po_transaksi_detail WHERE id_po_detail = '".$kodeDetail."'
) AS b ON a.id_po_detail = b.id_po_detail LEFT JOIN  (
SELECT tot AS tot,id_po_detail FROM(
SELECT SUM(IFNULL(b.exp,'0')) AS tot,a.id_po_detail FROM tbl_po_transaksi a, tbl_po_realisasi b WHERE a.id_po_detail = b.id_po_detail AND a.motif = b.motif AND a.warna = b.warna AND a.kwalitas = 'Exp' AND b.exp != '0' AND a.plant = b.plant AND a.id_po_detail = '".$kodeDetail."') 
AS v WHERE 1=1 GROUP BY id_po_detail
) AS c ON b.id_po_detail = c.id_po_detail LEFT JOIN (
SELECT tot AS tot,id_po_detail FROM(
SELECT IFNULL(SUM(b.eco),'0') AS tot,a.id_po_detail FROM tbl_po_transaksi a, tbl_po_realisasi b WHERE a.id_po_detail = b.id_po_detail AND a.motif = b.motif AND a.warna = b.warna AND a.kwalitas = 'Eco' AND b.eco != '0' AND a.plant = b.plant AND a.id_po_detail = '".$kodeDetail."') 
AS v WHERE 1=1 GROUP BY id_po_detail
) AS p ON b.id_po_detail = p.id_po_detail LEFT JOIN (
SELECT SUM(b.jml_po) AS jml_exp, a.id_po_detail FROM tbl_po_transaksi a, tbl_po_transaksi_detail b WHERE a.`id_po_transaksi` = b.`id_po_transaksi` AND a.id_po_detail = '".$kodeDetail."' AND a.kwalitas = 'Exp'
) AS d ON c.id_po_detail = d.id_po_detail LEFT JOIN (
SELECT SUM(b.jml_po) AS jml_eco, a.id_po_detail FROM tbl_po_transaksi a, tbl_po_transaksi_detail b WHERE a.`id_po_transaksi` = b.`id_po_transaksi` AND a.id_po_detail = '".$kodeDetail."' AND a.kwalitas = 'Eco'
) AS e ON d.id_po_detail = e.id_po_detail");

$data_total = mysqli_fetch_array($query_total);

?>

<script type="text/javascript" src="<?php echo $BaseUrl; ?>/themes/jquery.js"></script>
<script type="text/javascript" src="<?php echo $BaseUrl; ?>/themes/jquery-1.2.3.js"></script>
<script type="text/javascript">
$(document).ready(function() {

  $('#myForm').click(function() {
    $.ajax({
      type: 'POST',
      url: $(this).attr('action'),
      data: $(this).serialize(),
      beforeSend: function(){
        // Show image container
        $("#loader").show();
       },
      success: function(data) {
        $('#result').html(data);
      },
      complete:function(data){
        // Hide image container
        $("#loader").hide();
       }
    })
    return false;
  });
})
</script>

<div class="content-wrapper">
	<section class="content-header">
  		<h1>OUTSTANDING CSA <?php echo strtoupper($data["nama_cabang"]); ?><small><?php echo $subtitle; ?></small></h1>
		<ol class="breadcrumb">
			<li><a href="#"><i class="fa fa-book"></i> Outstanding</a></li>
			<li class="active">Input</li>
  		</ol>
	</section>

	<section class="content">
        <div class="row">
            <div class="col-md-12">
                <p><a href="outplant&edit=<?php echo $data['id_forecast']; ?>&token=75cc41e32087882305e1b1f750f0aa07.php" class="btn btn-lg btn-block btn-flat btn-warning"><i class="fa fa-backward"></i> Kembali</a></p>
            </div>
            <!--<div class="col-md-6">-->
            <!--    <a href="javascript:void(0);" -->
            <!--        class="btn btn-lg btn-block btn-flat btn-success" -->
            <!--        id="downloadButton" -->
            <!--        onClick="confirmDownload()"><i class="fa fa-download"></i> Download</a>-->
            <!--</div>-->
           
            <?php if(mysqli_num_rows($query_list) > 0) {?>
                <input type="hidden" name="id_po_detail" id="detailId" value="<?php echo $data['id_po_detail']; ?>">
                <input type="hidden" name="user_created" id="detailUser" value="<?php echo $data['user_created']; ?>">
            <?php } else { ?>
                <form action="<?php echo $BaseUrl.'/po&polist=true&token='.$token.'.php';?>" id="myForm" method="POST">
                    <input type="hidden" name="id_po" value="<?php echo $data['id_po']; ?>">
                    <input type="hidden" name="id_po_detail" id="detailId" value="<?php echo $data['id_po_detail']; ?>">
                    <input type="hidden" name="user_created" id="detailUser" value="<?php echo $data['user_created']; ?>">
                    <input type="hidden" name="bln_po" value="<?php echo $data['bln_po']; ?>">
                    <input type="hidden" name="thn_po" value="<?php echo $data['thn_po']; ?>">
                </form>
            <?php } ?>
        </div>

        <!-- Full-page overlay for loading spinner -->
        <div id="overlay" style="display: none;">
            <div id="loader">
                <i class="fa fa-spinner fa-spin"></i> Sabar ya SIMIN lagi proses download ...
            </div>
        </div>

        <!-- Hidden iframe to trigger the download -->
        <iframe id="downloadFrame" style="display: none;" src="" width="0" height="0"></iframe>
        
		<div class="box box-success">		
            <div class="card">
                <div class="row">
                    <div class="col-md-6">
                        <table class="table table-striped">
                            <tr>
                                <td style="width:150px;font-weight:bold">Bulan</td>
                                <td> : <?php echo $data["bln_po"]; ?></td>
                            </tr>
                            <tr>
                                <td style="width:150px;font-weight:bold">Tahun</td>
                                <td> : <?php echo $data["thn_po"]; ?></td>
                            </tr>
                            <tr>
                                <td style="width:150px;font-weight:bold">Customer</td>
                                <td> : <?php echo ucwords($data["nama_customer"]); ?></td>
                            </tr>
                            <tr>
                                <td style="width:150px;font-weight:bold">Tujuan</td>
                                <td> : <?php echo $data["tujuan"]; ?> - <?php echo strtoupper($data["nama_cabang"]); ?></td>
                            </tr>
                            <tr>
                                <td style="width:150px;font-weight:bold">User</td>
                                <td> : <?php echo ucwords($data["user_created"]); ?></td>
                            </tr>
                            <tr>
                                <td style="width:150px;font-weight:bold">Created</td>
                                <td> : <?php echo date('d F Y H:i:s',strtotime($data["created_at"])); ?></td>
                            </tr>
                        </table>
                    </div>

                    <div class="col-md-6">
                        <table class="table table-striped">
                            <tr>
                                <td style="width:150px;font-weight:bold">Total Forecast</td>
                                <td> : <?php echo rupiah($data_total["jmlForecast"]); ?></td>
                            </tr>
                            <tr>
                                <td style="width:150px;font-weight:bold">Total PO</td>
                                <td> : <?php echo rupiah($data_total["jmlPo"]); ?></td>
                            </tr>
                            <tr>
                                <td style="width:150px;font-weight:bold">Total PO EXP</td>
                                <td> : <?php echo rupiah($data_total["jml_exp"]); ?></td>
                            </tr>
                            <tr>
                                <td style="width:150px;font-weight:bold">Total PO ECO</td>
                                <td> : <?php echo rupiah($data_total["jml_eco"]); ?></td>
                            </tr>
                            <tr>
                                <td style="width:150px;font-weight:bold">Total Realisasi</td>
                                <td> : <?php echo rupiah($data_total["tot"]); ?></td>
                            </tr>
                            <tr>
                                <td style="width:150px;font-weight:bold">Outstanding</td>
                                <td> : <?php echo rupiah($data_total["jmlPo"]-$data_total["tot"]); ?></td>
                            </tr>
                        </table>
                    </div>
                </div>

                <!-- result -->
<?php
    $query_po_cek = mysqli_query($con, "SELECT * FROM tbl_po_transaksi WHERE id_po_detail = '$data[id_po_detail]' ORDER BY plant ASC");

    if(mysqli_num_rows($query_po_cek) > 0) {
        echo '<div class="row">
            <div class="col-md-12 p-3">
                <form method="post" id="update_form" class="form-inline">
                    <section class="content">
                        <div class="form-group">
                            <label>Filter Outstanding : &nbsp;</label>
                            <select id="outstandingFilter" class="form-control" style="width: 200px">
                                <option value="all">All</option>
                                <option value="less0">&lt; 0</option>
                                <option value="more0">&gt; 0</option>
                                <option value="less100">&lt; 100</option>
                                <option value="more100">&gt; 100</option>
                                <option value="equal0">= 0</option>
                            </select>
                            &nbsp;
                            <select id="satuan" class="form-control" style="width: 200px">
                                <option value="Dus">Dus</option>
                                <option value="Meter">Meter</option>
                            </select>
                        </div> <br><br>';                                        
                        echo '
                        <div>
                            <div class="card">
                                <div class="table-nowrap">
                                    <div class="overflow-auto">
                                        <table id="example-child" class="table table-striped table-bordered display">
                                            <thead>
                                                <tr>
                                                    <th width="2%"><i class="fa fa-plus"></i></th>
                                                    <th id="bln-header">Plant</th>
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
                </form>
            </div>
        </div>';
    } else {
        echo '<div id="result"></div>
        <center>
        <div id="loader" style="display: none;">
        <img src="'.$BaseUrl.'/reload.gif" width="32px" height="32px">
        </div>
        </center>';
    }
?>
</div>
</div>
</section>
</div>

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
<script>
    /* Formatting function for row details - modify as you need */
    const formatRupiah = (money) => {
        return new Intl.NumberFormat('id-ID', { 
            maximumFractionDigits: 0 
        }).format(money);
    };

    function format(d, outstandingFilter) {
        // Cek data childed
        console.log(d.childed);

        // Variabel untuk membangun isi tabel
        var trs = '';
        var tot_outstanding = 0;
        var tot_outstanding_meter = 0;

        // Loop untuk memfilter dan menampilkan data
        for (var i = 0; i < d.childed.length; i++) {
            var outstanding = parseFloat(d.childed[i].outstanding_child) || 0;
            var outstanding_meter = parseFloat(d.childed[i].outstanding_meter_child) || 0;

            // Filter berdasarkan outstanding (less than 100 atau lebih)
            if ((outstandingFilter === 'less0' && outstanding < 0) || 
                (outstandingFilter === 'more0' && outstanding > 0) || 
                (outstandingFilter === 'less100' && outstanding < 100) || 
                (outstandingFilter === 'more100' && outstanding > 100) || 
                (outstandingFilter === 'equal0' && outstanding  == 0) || 
                (outstandingFilter === 'all' && outstanding > 0)) {

                trs += '<tr>' +
                    '<td width="5%"><center><i class="fa fa-clone"></i></center></td>' +
                    '<td style="color:red">' + d.childed[i].ukuran_child + '</td>' +
                    '<td style="color:red">' + d.childed[i].motif_child + '</td>' +
                    '<td style="color:red">' + d.childed[i].warna_child + '</td>' +
                    '<td style="color:red">' + d.childed[i].kwalitas_child + '</td>' +
                    '<td style="color:red">' + formatRupiah(d.childed[i].jml_po_child) + '</td>' +
                    '<td style="color:red">' + formatRupiah(d.childed[i].total_child) + '</td>' +
                    '<td style="color:red">' + formatRupiah(outstanding) + '</td>' +   
                    '<td style="color:red">' + d.childed[i].no_po_child + '</td>' +
                    '</tr>';

                tot_outstanding += outstanding;
                tot_outstanding_meter += outstanding_meter;
            }
        }

        if (trs === '') {
            trs += '<tr><td colspan="11" style="text-align:center; color:red;">Tidak ada data</td></tr>';
        }

        // Menambahkan baris total jika ada data
        if (trs !== '<tr><td colspan="11" style="text-align:center; color:red;">Tidak ada data</td></tr>') {
            trs += '<tr><td colspan="8" style="text-align:right; color:#000;"><b>Total</b></td><td><b>' + formatRupiah(tot_outstanding) + '</b></td></tr>';
        }

        // Header tabel
        var trs2 = '<table id="example3" class="table table-condensed table-striped table-responsive table-bordered wrap" cellpadding="5" cellspacing="0" border="0" style="padding-left:50px;">' +
            '<thead>' +
                '<tr>' +
                    '<th style="background: #f3ee7c;"></th>' +
                    '<th style="vertical-align: center;background: #f3ee7c;vertical-align: middle;">Ukuran</th>' +
                    '<th style="background: #f3ee7c;vertical-align: middle;">Type</th>' +
                    '<th style="background: #f3ee7c;vertical-align: middle;">Warna</th>' +
                    '<th style="background: #f3ee7c;vertical-align: middle;">Kwalitas</th>' +
                    '<th style="background: #f3ee7c;vertical-align: middle;">Alokasi</th>' +
                    '<th style="background: #f3ee7c;vertical-align: middle;">Realisasi</th>' +
                    '<th style="background: #f3ee7c;vertical-align: middle;">Outstanding</th>' +
                    '<th style="background: #f3ee7c;vertical-align: middle;">No PO</th>' +
                '</tr>' +
            '</thead>' +
            '<tbody>' +
            trs + 
            '</tbody>' +
        '</table>';

        return trs2;
    }

    $(document).ready(function() {
        var detailId    = $("#detailId").val();
        var detailUser  = $("#detailUser").val();
        var table       = $('#example-child').DataTable({
            "bAutoWidth": true,
            "ordering": false,
            "searching": true,
            "processing": true,
            "serverSide": true,
            "serverMethod": 'post',
            "ajax": {
                url:'<?php echo $BaseUrl; ?>/report_outstanding_per_plant_data.php?id='+detailId+'&usr='+detailUser,
                data: function (d) {
                    d.satuan = $('#satuan').val(); // pastikan ID ini sesuai dengan elemen pilihan satuan
                }},
            "columns": [
                {
                    'className':'details-control',
                    'orderable':false,
                    'data':null,
                    'defaultContent': ''
                },
                { 
                    'data': 'plant',
                    'render': function(data, type, row) {
                        return `${data}`;  // (<b>${row.total || 0}</b>)
                    }
                }
            ],
            "order": [[ 0, "asc" ]],
            "iDisplayLength": 50
        });

        // Fungsi untuk memperbarui judul kolom berdasarkan pilihan satuan
        function updateColumnHeader() {
            var satuan = $('#satuan').val();
            $('#bln-header')
                .text('Total (dalam Satuan ' + satuan + ')')
                .css({
                    'color': 'red',       // Warna merah
                    'font-style': 'italic' // Gaya italic
                });
        }


        // Panggil fungsi pertama kali saat halaman dimuat
        updateColumnHeader();

        // Event listener untuk perubahan pada dropdown
        $('#satuan').on('change', function () {
            updateColumnHeader();
            table.ajax.reload(null, false); // null, false mencegah reset halaman tabel ke halaman pertama
        });

        // Add event listener for opening and closing details
        $('#example-child tbody').on('click', 'td.details-control', function(){
            var tr = $(this).closest('tr');
            var row = table.row(tr);

            if(row.child.isShown()){
                row.child.hide();
                tr.removeClass('shown');
            } else {
                var outstandingFilter = $('#outstandingFilter').val();  // Get the selected filter value
                row.child(format(row.data(), outstandingFilter)).show();
                tr.addClass('shown');
            }
        });

        // Filter by outstanding
        $.fn.dataTable.ext.search.push(function(settings, data, dataIndex) {
            var filter = $('#outstandingFilter').val();
            var outstanding = parseFloat(data[7]) || 0; // Change to the correct index for the "Outstanding" column

            // No filter selected (show all data)
            if (filter === "" || filter === "all") {
                return true;
            }

            // Filter less than 0
            if (filter === "less0" && outstanding < 0) {
                return true;
            }

            // Filter more than 0
            if (filter === "more0" && outstanding > 0) {
                return true;
            }

            // Filter less than or equal to 100
            if (filter === "less100" && outstanding <= 100) {
                return true;
            }

            // Filter more than 100
            if (filter === "more100" && outstanding > 100) {
                return true;
            }

            // Filter equal to 0
            if (filter === "equal0" && outstanding === 0) {
                return true;
            }

            return false;
        });

        // Apply filter on dropdown change
        $('#outstandingFilter').on('change', function() {
            table.draw();
        });

        // Handle click on "Expand All" button
        $('#btn-show-all-children').on('click', function(){
            table.rows().every(function(){
                if(!this.child.isShown()){
                    this.child(format(this.data(), $('#outstandingFilter').val())).show();
                    $(this.node()).addClass('shown');
                }
            });
        });

        // Handle click on "Collapse All" button
        $('#btn-hide-all-children').on('click', function(){
            table.rows().every(function(){
                if(this.child.isShown()){
                    this.child.hide();
                    $(this.node()).removeClass('shown');
                }
            });
        });
    });
</script>


<script>
    $(document).ready(function() {
        $(".btn_simpan_barang").click(function(e) {

            e.preventDefault();
            // console.log("Hello");

            // var potransId   = $("#potransId").val();
            // var potglId     = $("#potglId").val();
            // var nopoId      = $("#nopoId").val();
            // var pojmlId     = $("#pojmlId").val();

            swal({
                title: "Apakah Anda yakin menghapus data ini ?",
                text: "Setelah dihapus, Data tidak bisa dipulihkan kembali !",
                icon: "warning",
                buttons: true,
                dangerMode: true,
            }).then((willDelete) => {
                if (willDelete) {
                    
                    $.ajax({
                        type : "POST",
                        url : "<?php echo $BaseUrl; ?>/hapus.php?ss=true",
                        data : {
                            "hapus_btn_set":1,
                            "hapus_id":hapusid,
                        },
                        success: function(response) {
                            swal("Data berhasil dihapus", {
                                icon : "success",
                            }).then((result) => {
                                location.reload();
                            });
                        }

                    });
                }
            });
        });
    });

    // Get value from data table
    $(document).on("click", "#btnMyTest001", function (e) {
        $('#my_modal #age').attr("value", $(this).attr("data-age"));
    });
</script>

<script type="text/javascript">

    $(document).ready(function(){
        $('#edit_modal').on('show.bs.modal', function (e) {

            var idx = $(e.relatedTarget).data('id');
            //menggunakan fungsi ajax untuk pengambilan data
            $.ajax({
                type : 'post',
                url : '<?php echo $BaseUrl ?>/edit-modal-transaksi.php',
                data :  'idx='+ idx,
                success : function(data){
                $('.hasil-data').html(data);//menampilkan data ke dalam modal

                }
            });
        });
    });
</script>

<script type="text/javascript">

    $(document).ready(function(){
        $('#edit_modal_transaksi').on('show.bs.modal', function (e) {

            var idx = $(e.relatedTarget).data('id');
            //menggunakan fungsi ajax untuk pengambilan data
            $.ajax({
                type : 'post',
                url : '<?php echo $BaseUrl ?>/edit-modal-transaksi-detail.php',
                data :  'idx='+ idx,
                success : function(data){
                $('.hasil-data').html(data);//menampilkan data ke dalam modal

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
        var filter = $('#outstandingFilter').val();
        const url = '<?php echo $BaseUrl.'/models/export-report-outstanding-plant.php?kode='.$kodeDetail.'&usr='.$data['user_created'].'&filter=' ?>'+filter;

        // Fetch the file from the server
        fetch(url)
            .then(response => response.blob())  // Get the file as a Blob
            .then(blob => {
                // Create an object URL for the Blob
                const downloadUrl = window.URL.createObjectURL(blob);

                // Create a link element to trigger the download
                const link = document.createElement('a');
                link.href = downloadUrl;
                link.download = 'report_outstanding_plant.xls'; // Set the file name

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

