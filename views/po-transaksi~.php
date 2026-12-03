<?php
if (!defined('website')) {include("index.php");die();}

$kode = mysqli_real_escape_string($con,$_GET["tambahpo"]);
$kodeDetail = mysqli_real_escape_string($con,$_GET["cust"]);
$data = $database -> detailPoTransaksi($con,$kodeDetail);

// if(!empty($transaksi)) {
//     if($transaksi == 'true')
//     {
//         echo '
//         <script>
//             swal({
//                 text: "Data berhasil ditambahkan !!",
//                 icon: "success",
//                 type: "success"
//             });
//         </script>
//         ';
//     }
//     else    
//     {
//         echo '
//         <script>
//             swal({
//                 title: "Data gagal ditambahkan !!",
//                 text: "Silahkan cek kembali di List Data",
//                 icon: "error",
//                 type: "error"
//             });
//         </script>
//         ';
//     }
// }

if(isset($_POST['simpan-master'])) {

    $plant      = mysqli_real_escape_string($con,$_POST["plant"]);
    $tahun      = mysqli_real_escape_string($con,$_POST["tahun"]);
    $bulan      = mysqli_real_escape_string($con,$_POST["bulan"]);
    $motif      = $_POST["motif"];

    // $query_cek  = mysqli_query($con,"SELECT * FROM tbl_forecast WHERE thn_forecast = '$tahun' AND bln_forecast = '$bulan' AND plant = '$plant'");
    // $data_cek   = mysqli_fetch_array($query_cek);
    // if(mysqli_num_rows($query_cek) > 0) {

    //     $dataArrayMotif = array_unique($motif);

    //     for($i=0;$i<count($motif);$i++) {

    //         $QueryMotif = mysqli_query($con, "SELECT a.*, b.nama_warna, c.nama_ukuran, d.nama_tipe FROM tbl_barang a, tbl_warna b, tbl_ukuran c, tbl_tipe d WHERE a.id_warna = b.id_warna AND a.id_ukuran = c.id_ukuran AND a.id_tipe = d.id_tipe AND a.id_barang = '$dataArrayMotif[$i]'");
	// 		$data_motif = mysqli_fetch_array($QueryMotif);

    //         $add = mysqli_query($con,"INSERT INTO tbl_po_transaksi (`id_po_transaksi`, `id_po`, `id_po_detail`, `id_barang`, `plant`, `motif`, `warna`, `ukuran`, `tipe`, `created_at`, `user_created`, `userId`) VALUES (NULL,'$data[id_po]','$data[id_po_detail]','$motif[$i]','$plant','$data_motif[nmr_seri]','$data_motif[nama_warna]','$data_motif[nama_ukuran]','$data_motif[nama_tipe]',now(),'$_SESSION[userapp]','$_SESSION[userId]')");

    //     }    
    // } else {
       
    $dataArrayMotif = array_unique($motif);

    for($i=0;$i<count($motif);$i++) {

        $QueryMotif = mysqli_query($con, "SELECT a.*, b.nama_warna, c.nama_ukuran, d.nama_tipe FROM tbl_barang a, tbl_warna b, tbl_ukuran c, tbl_tipe d WHERE a.id_warna = b.id_warna AND a.id_ukuran = c.id_ukuran AND a.id_tipe = d.id_tipe AND a.id_barang = '$dataArrayMotif[$i]'");
        $data_motif = mysqli_fetch_array($QueryMotif);

        $add = mysqli_query($con,"INSERT INTO tbl_po_transaksi (`id_po_transaksi`, `id_po`, `id_po_detail`, `id_barang`, `plant`, `motif`, `warna`, `ukuran`, `tipe`, `created_at`, `user_created`, `userId`) VALUES (NULL,'$data[id_po]','$data[id_po_detail]','$motif[$i]','$plant','$data_motif[nmr_seri]','$data_motif[nama_warna]','$data_motif[nama_ukuran]','$data_motif[nama_tipe]',now(),'$_SESSION[userapp]','$_SESSION[userId]')");

    }
    // }

    if($add) {
        echo '
        <script>
            swal({
                text: "Data berhasil ditambahkan !!",
                icon: "success",
                type: "success"
            });
        </script>
        ';
    }
    else    
    {
        echo '
        <script>
            swal({
                title: "Data gagal ditambahkan !!",
                text: "Silahkan cek kembali di List Data",
                icon: "error",
                type: "error"
            });
        </script>
        ';
    }
} 

if(isset($_POST['simpan-master-barang'])) {

    $tgl_po         = mysqli_real_escape_string($con,$_POST["tgl_po"]);
    $no_po          = mysqli_real_escape_string($con,$_POST["no_po"]);
    $jml_po         = mysqli_real_escape_string($con,$_POST["jml_po"]);
    $id_po_transaksi = mysqli_real_escape_string($con,$_POST["id_po_transaksi"]);

    $tgl = explode("/",$tgl_po);
    $new_tgl = $tgl[2]."-".$tgl[1]."-".$tgl[0];

    $query = mysqli_query($con,"SELECT * FROM tbl_po_transaksi WHERE id_po_transaksi = '$id_po_transaksi'");
    $data  = mysqli_fetch_array($query);

    $add = mysqli_query($con,"INSERT INTO tbl_po_transaksi_detail (`id_po_transaksi_detail`, `id_po_transaksi`, `id_po`, `id_po_detail`, `id_barang`, `plant`, `motif`, `warna`, `ukuran`, `tipe`, `created_at`, `user_created`, `userId`,`tgl_po`,`no_po`,`jml_po`) VALUES (NULL,'$id_po_transaksi','$data[id_po]','$data[id_po_detail]','$data[id_barang]','$data[plant]','$data[motif]','$data_motif[warna]','$data_motif[ukuran]','$data[tipe]',now(),'$data[created_at]','$data[userId]','$new_tgl','$no_po','$jml_po')");

    if($add) {
        echo '
        <script>
            swal({
                text: "Data berhasil ditambahkan !!",
                icon: "success",
                type: "success"
            });
        </script>
        ';
    }
    else    
    {
        echo '
        <script>
            swal({
                title: "Data gagal ditambahkan !!",
                text: "Silahkan cek kembali di List Data",
                icon: "error",
                type: "error"
            });
        </script>
        ';
    }
} 

$query_list = mysqli_query($con, "SELECT * FROM tbl_po_transaksi WHERE id_po_detail = '$data[id_po_detail]' AND user_created = '$data[user_created]' ORDER BY plant, motif ASC");

$query_total = mysqli_query($con,"SELECT a.jmlForecast, a.jmlPo, b.tot FROM (
SELECT SUM(jml_forecast) AS jmlForecast, SUM(jml_po) AS jmlPo, id_po_detail FROM tbl_po_transaksi WHERE id_po_detail = '".$kodeDetail."'
) AS a LEFT JOIN (
SELECT SUM(b.total) AS tot,a.id_po_detail FROM tbl_po_transaksi a, tbl_po_realisasi b WHERE a.id_po_transaksi = b.id_po_transaksi AND a.id_po_detail = '".$kodeDetail."'
) AS b ON a.id_po_detail = b.id_po_detail");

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
  		<h1>Input Master PO <small><?php echo $subtitle; ?></small></h1>
		<ol class="breadcrumb">
			<li><a href="#"><i class="fa fa-book"></i> Master PO</a></li>
			<li class="active">Input</li>
  		</ol>
	</section>

	<section class="content">
        <div class="row">
            <div class="col-md-6">
                <p><a href="po&edit=<?php echo $data['id_forecast']; ?>&token=75cc41e32087882305e1b1f750f0aa07.php" class="btn btn-lg btn-block btn-flat btn-warning"><i class="fa fa-backward"></i> Kembali</a></p>
            </div>
            <div class="col-md-6">
                <?php if(mysqli_num_rows($query_list) > 0) {?>
                    <button type="button" name="generate" class="btn btn-lg btn-block btn-flat" style="background:grey;color:#fff;cursor:not-allowed"><i class="fa fa-refresh"></i> Generate Rencana Produksi</button>
                    <input type="hidden" name="id_po_detail" id="detailId" value="<?php echo $data['id_po_detail']; ?>">
                    <input type="hidden" name="user_created" id="detailUser" value="<?php echo $data['user_created']; ?>">
                <?php } else { ?>
                    <form action="<?php echo $BaseUrl.'/po&polist=true&token='.$token.'.php';?>" id="myForm" method="POST">
                        <input type="hidden" name="id_po" value="<?php echo $data['id_po']; ?>">
                        <input type="hidden" name="id_po_detail" id="detailId" value="<?php echo $data['id_po_detail']; ?>">
                        <input type="hidden" name="user_created" id="detailUser" value="<?php echo $data['user_created']; ?>">
                        <input type="hidden" name="bln_po" value="<?php echo $data['bln_po']; ?>">
                        <input type="hidden" name="thn_po" value="<?php echo $data['thn_po']; ?>">
                        <button type="submit" name="generate" class="btn btn-lg btn-block btn-flat btn-success"><i class="fa fa-refresh"></i> Generate Rencana Produksi</button>
                    </form>
                <?php } ?>
            </div>
        </div>
		<div class="box box-success">		
            <div class="box-body">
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
                                <td> : <?php echo $data["user_created"]; ?></td>
                            </tr>
                            <tr>
                                <td style="width:150px;font-weight:bold">Created</td>
                                <td> : <?php echo $data["created_at"]; ?></td>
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
                            <div class="col-md-12 nopadding">
                            <form method="post" id="update_form">
                                <section class="content">
                                    <p>
                                        <button type="button" class="btn btn-sm bg-green" data-toggle="modal" data-target="#tambah-master"><i class="fa fa-plus-circle"></i> Tambah Motif</button>
                                        <button type="submit" name="multiple_update" id="multiple_update" class="btn btn-danger btn-sm">
                                            <i class="fa fa-save"></i> Simpan</button>
                                    </p>
                                    <div class="box">
                                        <div class="box-body">
                                            <div class="table-wrap">
                                                <table id="example-child" class="table table-condensed table-striped table-responsive table-bordered wrap">
                                                    <thead>
                                                        <tr>
                                                            <th></th>
                                                            <th>No</th>
                                                            <th>Plant</th>
                                                            <th>Motif</th>
                                                            <th>Warna</th>
                                                            <th>Ukuran</th>
                                                            <th>Forecast</th>
                                                            <th>PO</th>
                                                            <th>Realisasi</th>
                                                            <th>Outstanding</th>
                                                            <th>Switching</th>
                                                            <th>Aksi</th>
                                                            <th style="text-align:center"><i class="fa fa-trash-o"></i></th>
                                                        </tr> 
                                                    </thead>
                                                    <tbody></tbody>
                                                </table>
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

<div class="modal fade" id="tambah-master">
	<div class="modal-dialog modal-md">
		<div class="modal-content">
  			<div class="modal-header">
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
      			<span aria-hidden="true">&times;</span></button>
    			<h4 class="modal-title"><i class="fa fa-edit"></i> Tambah Rencana Produksi / Motif</h4>
  			</div>
			<div class="modal-body">
                <form role="form" action="" method="POST" enctype="multipart/form-data">	
                    <div class="box-body">
                        <div class="row">
                            <div class="col-md-12" style="margin-bottom:10px">
                                <label for="exampleInputEmail1">Plant</label>
                                <select name="plant" class="form-control select2" id="keyword2" style="width:100%" required>
                                    <option value="">-- Pilih Plant --</option>
                                    <option value="Plant 1">Plant 1</option>
                                    <option value="Plant 2">Plant 2</option>
                                    <option value="Plant 3">Plant 3</option>
                                    <option value="Plant 4">Plant 4</option>
                                    <option value="Plant 5">Plant 5</option>
                                    <option value="Plant 5B">Plant 5B</option>
                                    <option value="Plant 5C">Plant 5C</option>
                                </select>
                            </div>
                            <div class="col-md-12" style="margin-bottom:10px" >
                                <label for="exampleInputEmail1">Tahun</label>
                                <input type="text" name="tahun" class='form-control' value="<?php echo $data['thn_po']; ?>" autocomplete="off" readonly>
                            </div>
                            <div class="col-md-12" style="margin-bottom:10px" >
                                <label for="exampleInputEmail1">Bulan</label>
                                <input type="text" name="bulan" class='form-control' value="<?php echo $data['bln_po']; ?>" autocomplete="off" readonly>
                            </div>
                            <div class="col-md-12" style="margin-bottom:10px">
                                <label for="exampleInputEmail1">Motif</label>
                                <select name="motif[]" class="form-control select2" style="width:100%" multiple required>
                                    <?php
                                        $query = $database->tampilBarang($con);
                                        echo "<option>-- Pilih Motif --</option>";
                                        foreach ($query as $barang) {
                                            echo "<option value='".$barang['id_barang']."'>".$barang['nmr_seri']." - ".strtoupper($barang['nama_warna'])."</option>";
                                        }
                                    ?>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="box-footer">
                        <button type="submit" name="simpan-master" class="btn btn-md btn-danger"><i class="fa fa-edit"></i> Simpan</button>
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
    /* Formatting function for row details - modify as you need */
    function format ( d ) {
        // // `d` is the original data object for the row
        console.log(d.childed);

        var trs=''; //just a variable to construct
        $.each($(d.childed),function(key,value){
            trs+='<tr><td width="5%"><center><i class="fa fa-chevron-right"></i></center></td><td>'+d.childed['motif_child']+'</td><td>'+d.childed['warna_child']+'</td><td>'+d.childed['ukuran_child']+'</td><td>'+d.childed['tipe_child']+'</td><td>'+d.childed['jml_po_child']+'</td><td><center><i class="fa fa-times"></i></center></td></tr>';
            //loop through each product and append it to trs and am hoping that number of price 
            //values in array will be equal to number of products

            trs+= '<div class="modal fade" id="tambah-master-barang'+d.childed['id_po_transaksi']+'">\
                <div class="modal-dialog modal-md">\
                    <div class="modal-content">\
                        <div class="modal-header">\
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">\
                            <span aria-hidden="true">&times;</span></button>\
                            <h4 class="modal-title"><i class="fa fa-edit"></i> Tambah PO Barang / Motif</h4>\
                        </div>\
                        <div class="modal-body">\
                            <form role="form" action="" method="POST" enctype="multipart/form-data">\
                                <div class="box-body">\
                                    <div class="row">\
                                        <div class="col-md-12" style="margin-bottom:10px" >\
                                            <label for="exampleInputEmail1">Tgl PO</label>\
                                            <input type="hidden" name="id_po_transaksi" value="'+d.childed['id_po_transaksi']+'" class="form-control">\
                                            <input type="date" name="tgl_po" class="form-control" autocomplete="off" style="width:100%">\
                                        </div>\
                                        <div class="col-md-12" style="margin-bottom:10px" >\
                                            <label for="exampleInputEmail1">No PO</label>\
                                            <input type="text" name="no_po" class="form-control" autocomplete="off" style="width:100%">\
                                        </div>\
                                        <div class="col-md-12" style="margin-bottom:10px" >\
                                            <label for="exampleInputEmail1">Jml PO</label>\
                                            <input type="text" name="jml_po" class="form-control money" autocomplete="off" style="width:100%">\
                                        </div>\
                                    </div>\
                                </div>\
                                <div class="box-footer">\
                                    <button type="submit" name="simpan-master-barang" class="btn btn-md btn-danger"><i class="fa fa-edit"></i> Simpan</button>\
                                </div>\
                            </form>\
                        </div>\
                    </div>\
                    <!-- /.modal-content -->\
                </div>\
                <!-- /.modal-dialog -->\
            </div>\
            <!-- /.modal -->';
        });

        //`d` is the original data object for the row
        return '<table id="#example3" class="table table-condensed table-striped table-responsive table-bordered wrap" cellpadding="5" cellspacing="0" border="0" style="padding-left:50px;">'+
            '<thead>'+
                '<tr>'+
                    '<th><center><a href="" data-toggle="modal" data-target="#tambah-master-barang'+d.childed['id_po_transaksi']+'"><i class="fa fa-plus-circle"></i></a></center></th>'+
                    '<th style="color:green;font-weight:bold">Motif</th>'+
                    '<th style="color:green;font-weight:bold">Warna</th>'+
                    '<th style="color:green;font-weight:bold">Ukuran</th>'+
                    '<th style="color:green;font-weight:bold">Tipe</th>'+
                    '<th style="color:green;font-weight:bold">PO</th>'+
                    '<th></th>'+
                '</tr>'+
            '</thead>'+
            '<tbody>' 
                + trs +
            '</tbody></table>';
    }

    $(document).ready(function() {

        const formatRupiah = (money) => {
            return new Intl.NumberFormat('id-ID',
                ('en-IN', { maximumSignificantDigits: 3 })
            ).format(money);
        }

        var detailId    = $("#detailId").val();
        var detailUser  = $("#detailUser").val();
        var table       = $('#example-child').DataTable({
            "bAutoWidth": true,
            "ordering": false,
            "searching": true,
            "processing":true,
            "serverSide": true,
            'serverMethod': 'post',
            'ajax': {'url':'<?php echo $BaseUrl; ?>/po_transaksi_data.php?id='+detailId+'&usr='+detailUser+''},
            'columns': [
                {
                    'className':      'details-control',
                    'orderable':      false,
                    'data':           null,
                    'defaultContent': ''
                },
                { 'data': 'no' },
                { 'data': 'plant' },
                { 'data': 'motif' },
                { 'data': 'warna' },
                { 'data': 'ukuran' },
                {
                  data: "forecast", "data": null, "orderable": true, "searchable": false, "width": '5%', "className": 'center',
                  "render": function(data, type, row) {
                    
                    var frm = "<input type=\"text\" class=\"form-control\" name=\"jml_forecast[]\" value=\""+formatRupiah(data["forecast"])+"\" size=\"10\">\
                    <input type=\"hidden\" class=\"form-control\" name=\"hidden_id[]\" value=\""+data["id_po_transaksi"]+"\" size=\"10\">";
                    return frm;
                  } 
                },
                { 'data': 'po' },
                { 'data': 'realisasi' },
                { 'data': 'outstanding' },
                { 'data': 'outstanding' },
                {
                    data: "id_po_transaksi", "data": null, "orderable": true, "searchable": false, "width": '5%', "className": 'center',"render": function(data, type, row) {
                    
                    var btn = "<a href=\"<?php echo $BaseUrl; ?>/po&kd="+data['id_po']+"&cust="+data['id_po_detail']+"&realisasi="+data['id_po_transaksi']+"&token=<?php echo $token ?>.php\" type=\"button\" class=\"btn btn-primary btn-xs\"><i class=\"fa fa-forward\"></i> Realisasi</a>";
                    return btn;
                  } 
                },
                {
                  data: "id_po_transaksi", "data": null, "orderable": true, "searchable": false, "width": '5%', "className": 'center',
                  "render": function(data, type, row) {
                    
                    var btn = "<center><a href=\"<?php echo $BaseUrl ?>/hapus.php?kd="+data['id_po']+"&cust="+data['id_po_detail']+"&transId="+data['id_po_transaksi']+"\" class=\"btn btn-danger btn-xs\" onclick=\"return confirm('Apakah Anda yakin menghapus data ini ?')\"><i class=\"fa fa-trash-o\"></i></a></center>";
                    return btn;
                  } 
                }

            ],
            "order": [[ 0, "asc" ]],
            "iDisplayLength": 10
        });

        // Add event listener for opening and closing details
        $('#example-child tbody').on('click', 'td.details-control', function(){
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
        $('#btn-show-all-children').on('click', function(){
            // Enumerate all rows
            table.rows().every(function(){
                // If row has details collapsed
                if(!this.child.isShown()){
                    // Open this row
                    this.child(format(this.data())).show();
                    $(this.node()).addClass('shown');
                }
            });
        });

        // Handle click on "Collapse All" button
        $('#btn-hide-all-children').on('click', function(){
            // Enumerate all rows
            table.rows().every(function(){
                // If row has details expanded
                if(this.child.isShown()){
                    // Collapse row details
                    this.child.hide();
                    $(this.node()).removeClass('shown');
                }
            });
        });

        $('#update_form').on('submit', function(event){
            event.preventDefault();
            $.ajax({
                url:"<?php echo $BaseUrl; ?>/multiple_update.php",
                method:"POST",
                data:$(this).serialize(),
                success:function(data){
                    alert('Data Berhasil Diubah');
                    fetch_data();
                }
            })
        });
    });

</script>