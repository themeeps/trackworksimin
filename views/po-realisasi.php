<?php
if (!defined('website')) {include("index.php");die();}

$kode = mysqli_real_escape_string($con,$_GET["kd"]);
$kodeDetail = mysqli_real_escape_string($con,$_GET["cust"]);
$transId = mysqli_real_escape_string($con,$_GET["realisasi"]);
$data = $database -> detailPoRealisasi($con,$kodeDetail,$transId);

if(isset($_POST['simpan-realisasi'])) {

    $tgl_po             = mysqli_real_escape_string($con,$_POST["tgl_po"]);
    $no_po_customer     = mysqli_real_escape_string($con,$_POST["no_po_customer"]);
    $tgl_realisasi      = mysqli_real_escape_string($con,$_POST["tgl_realisasi"]);
    $nmr_sj             = mysqli_real_escape_string($con,$_POST["nmr_sj"]);
    $ekspedisi          = mysqli_real_escape_string($con,$_POST["ekspedisi"]);
    $exp                = str_replace(".","",mysqli_real_escape_string($con,$_POST["exp"]));
    $eco                = str_replace(".","",mysqli_real_escape_string($con,$_POST["eco"]));
    $total              = $exp + $eco;
    $no_do              = mysqli_real_escape_string($con,$_POST["no_do"]);
    $no_po              = mysqli_real_escape_string($con,$_POST["no_po"]);
    $no_cont            = mysqli_real_escape_string($con,$_POST["no_cont"]);
    $ket_1              = mysqli_real_escape_string($con,$_POST["ket_1"]);
    $ket_2              = mysqli_real_escape_string($con,$_POST["ket_2"]);
    $ket_3              = mysqli_real_escape_string($con,$_POST["ket_3"]);
    $shading            = mysqli_real_escape_string($con,$_POST["shading"]);
    $subplant           = mysqli_real_escape_string($con,$_POST["subplant"]);
    $timbangan          = mysqli_real_escape_string($con,$_POST["timbangan"]);
    $kondisi            = mysqli_real_escape_string($con,$_POST["kondisi"]);
    $switching          = mysqli_real_escape_string($con,$_POST["switching"]);

    $tgl = explode("/",$tgl_realisasi);
    $tgl_new = $tgl[2].'-'.$tgl[1].'-'.$tgl[0];

    $tgl2 = explode("/",$tgl_po);
    $tgl_new2 = $tgl2[2].'-'.$tgl2[1].'-'.$tgl2[0];

    $add = mysqli_query($con,"INSERT INTO `tbl_po_realisasi` (`id_po_realisasi`,`id_po`,`id_po_detail`, `id_po_transaksi`, `tgl_realisasi`, `nmr_sj`, `ekspedisi`, `exp`, `eco`, `total`, `no_do`, `no_po`, `no_cont`, `ket_1`, `ket_2`, `ket_switching`, `shading`, `subplant`, `timbangan`, `kondisi`, `created_at`, `user_created`,`userId`,`switching`) VALUES (NULL,'$kode','$kodeDetail','$transId','$tgl_new','$nmr_sj','$ekspedisi','$exp','$eco','$total','$no_do','$no_po','$no_cont','$ket_1','$ket_2','$ket_3','$shading','$subplant','$timbangan','$kondisi',now(),'$_SESSION[userapp]','$_SESSION[userId]','$switching')");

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

else if(isset($_POST['edit-realisasi'])) {

    $id_po_realisasi    = mysqli_real_escape_string($con,$_POST["id_po_realisasi"]);
    $tgl_realisasi      = mysqli_real_escape_string($con,$_POST["tgl_realisasi"]);
    $nmr_sj             = mysqli_real_escape_string($con,$_POST["nmr_sj"]);
    $ekspedisi          = mysqli_real_escape_string($con,$_POST["ekspedisi"]);
    $exp                = str_replace(".","",mysqli_real_escape_string($con,$_POST["exp"]));
    $eco                = str_replace(".","",mysqli_real_escape_string($con,$_POST["eco"]));
    $total              = $exp + $eco;
    $no_do              = mysqli_real_escape_string($con,$_POST["no_do"]);
    $no_po              = mysqli_real_escape_string($con,$_POST["no_po"]);
    $no_cont            = mysqli_real_escape_string($con,$_POST["no_cont"]);
    $ket_1              = mysqli_real_escape_string($con,$_POST["ket_1"]);
    $ket_2              = mysqli_real_escape_string($con,$_POST["ket_2"]);
    $ket_3              = mysqli_real_escape_string($con,$_POST["ket_3"]);
    $shading            = mysqli_real_escape_string($con,$_POST["shading"]);
    $plant              = mysqli_real_escape_string($con,$_POST["plant"]);
    $subplant           = mysqli_real_escape_string($con,$_POST["subplant"]);
    $timbangan          = mysqli_real_escape_string($con,$_POST["timbangan"]);
    $kondisi            = mysqli_real_escape_string($con,$_POST["kondisi"]);
    $switching          = mysqli_real_escape_string($con,$_POST["switching"]);

    $tgl = explode("/",$tgl_realisasi);
    $tgl_new = $tgl[2].'-'.$tgl[1].'-'.$tgl[0];

    $tgl2 = explode("/",$tgl_po);
    $tgl_new2 = $tgl2[2].'-'.$tgl2[1].'-'.$tgl2[0];

    $add = mysqli_query($con,"UPDATE tbl_po_realisasi SET id_po = '$kode', id_po_detail = '$kodeDetail', tgl_realisasi = '$tgl_new', nmr_sj='$nmr_sj', ekspedisi='$ekspedisi', exp='$exp', eco='$eco', total='$total', no_do='$no_do', no_po='$no_po', no_cont='$no_cont', ket_1='$ket_1', ket_2='$ket_2', ket_switching='$ket_3', shading='$shading', subplant='$subplant', timbangan='$timbangan', kondisi='$kondisi', updated_at=now(), user_updated='$_SESSION[userapp]', switching = '$switching' WHERE id_po_realisasi = '$id_po_realisasi' ");

    if($add) {
        echo '
        <script>
            swal({
                text: "Data berhasil diubah !!",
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
                title: "Data gagal diubah !!",
                text: "Silahkan cek kembali di List Data",
                icon: "error",
                type: "error"
            });
        </script>
        ';
    }
} 

$query_list = mysqli_query($con, "SELECT * FROM tbl_po_realisasi WHERE id_po_transaksi = '$transId' ORDER BY id_po_realisasi");

$query_realisasi = mysqli_query($con,"SELECT SUM(total) as tot_real FROM tbl_po_realisasi WHERE id_po_transaksi = '$transId'");
$data_realisasi  = mysqli_fetch_array($query_realisasi);

$query_expeco = mysqli_query($con, "SELECT SUM(EXP) AS jml_exp , SUM(eco) AS jml_eco FROM tbl_po_realisasi WHERE id_po_transaksi = '".$transId."'");
$data_expeco  = mysqli_fetch_array($query_expeco);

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
  		<h1>Input Realisasi <small><?php echo $subtitle; ?></small></h1>
		<ol class="breadcrumb">
			<li><a href="#"><i class="fa fa-book"></i> Master Realisasi</a></li>
			<li class="active">Input</li>
  		</ol>
	</section>

	<section class="content">
        <div class="row">
            <div class="col-md-12">
                <p><a href="po&tambahpo=<?php echo $_GET['kd']; ?>&cust=<?php echo $_GET['cust']; ?>&token=75cc41e32087882305e1b1f750f0aa07.php" class="btn btn-lg btn-block btn-flat btn-warning"><i class="fa fa-backward"></i> Kembali</a></p>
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
                                <td> : <?php echo ucwords($data["user_created"]); ?></td>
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
                                <td style="width:150px;font-weight:bold">Motif</td>
                                <td> : <?php echo $data["motif"]; ?></td>
                            </tr>
                            <tr>
                                <td style="width:150px;font-weight:bold">Warna</td>
                                <td> : <?php echo $data["warna"]; ?></td>
                            </tr>
                            <tr>
                                <td style="width:150px;font-weight:bold">Ukuran</td>
                                <td> : <?php echo ucwords($data["ukuran"]); ?></td>
                            </tr>
                            <tr>
                                <td style="width:150px;font-weight:bold">Tipe</td>
                                <td> : <?php echo $data["tipe"]; ?></td>
                            </tr>
                            <tr>
                                <td style="width:150px;font-weight:bold">Total Realisasi</td>
                                <td> : <?php echo rupiah($data_realisasi["tot_real"]); ?></td>
                            </tr>
                            <tr>
                                <td style="width:150px;font-weight:bold">Total EXP</td>
                                <td> : <?php echo rupiah($data_expeco["jml_exp"]); ?></td>
                            </tr>
                            <tr>
                                <td style="width:150px;font-weight:bold">Total ECO</td>
                                <td> : <?php echo rupiah($data_expeco["jml_eco"]); ?></td>
                            </tr>
                        </table>
                    </div>
                </div>

                <!-- result -->
                <?php
                    echo '<div class="row">
                        <div class="col-md-12 nopadding">
                            <section class="content">
                                <p><button class="btn btn-sm bg-green" data-toggle="modal" data-target="#tambah-master">Tambah Realisasi</button></p>
                                <form role="form" action="" method="POST" enctype="multipart/form-data">
                                    <div class="box">
                                        <div class="box-body">
                                            <div class="table-wrap">
                                                <table id="example3" class="table table-condensed table-striped table-responsive table-bordered wrap">
                                                <thead>
                                                    <tr>
                                                        <th>No</th>
                                                        <th>Tgl Realisasi</th>
                                                        <th>Nmr SJ</th>
                                                        <th>Ekspedisi</th>
                                                        <th>EXP</th>
                                                        <th>ECO</th>
                                                        <th>DO</th>
                                                        <th>PO</th>
                                                        <th>No Cont</th>
                                                        <th>Switching</th>
                                                        <th style="text-align:center"><i class="fa fa-edit"></i></th>
                                                        <th style="text-align:center"><i class="fa fa-trash-o"></i></th>
                                                    </tr> 
                                                </thead>
                                                <tbody>';
                                                        $no=1;
                                                        foreach($query_list as $cust)
                                                        {
                                                            echo '<tr>';
                                                            echo '<td>'.$no.'</td>';
                                                            echo '<td>'.$cust["tgl_realisasi"].'</td>';
                                                            echo '<td>'.$cust["nmr_sj"].'</td>';
                                                            echo '<td>'.$cust["ekspedisi"].'</td>';
                                                            echo '<td>'.rupiah($cust["exp"]).'</td>';
                                                            echo '<td>'.rupiah($cust["eco"]).'</td>';
                                                            echo '<td>'.$cust["no_do"].'</td>';
                                                            echo '<td>'.$cust["no_po"].'</td>';
                                                            echo '<td>'.$cust["no_cont"].'</td>';
                                                            echo '<td style="color:red;font-weight:bold;">'.$cust['ket_switching'].'</td>';
                                                            echo '<td><center><a href="" type="button" class="btn btn-primary btn-sm" data-toggle="modal" data-target="#edit-master'.$cust['id_po_realisasi'].'"><i class="fa fa-edit"></i></a></center></td>';
                                                            echo '<td><center><a href="'.$BaseUrl.'/hapus.php?code='.$kode.'&cust='.$kodeDetail.'&transId='.$cust['id_po_transaksi'].'&realisasi='.$cust['id_po_realisasi'].'&token='.$token.'.php" class="btn btn-danger btn-sm" onClick="return confirm(\'Apakah Anda yakin menghapus data ini ? \')"><i class="fa fa-trash-o"></i></a></center></td>';
                                                            echo '</tr>';
                                                            $no++;

                                                            echo '
                                                                <div class="modal fade" id="edit-master'.$cust['id_po_realisasi'].'">
                                                                <div class="modal-dialog modal-lg">
                                                                    <div class="modal-content">
                                                                        <div class="modal-header">
                                                                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                                            <span aria-hidden="true">&times;</span></button>
                                                                            <h4 class="modal-title"><i class="fa fa-edit"></i> Edit Realisasi</h4>
                                                                        </div>
                                                                        <div class="modal-body">
                                                                            <form role="form" action="" method="POST" enctype="multipart/form-data">	
                                                                                <div class="box-body">
                                                                                    <div class="row">
                                                                                        <div class="col-md-6">
                                                                                            <div class="col-md-12" style="margin-bottom:10px" >
                                                                                                <label for="exampleInputEmail1">Tgl Realisasi</label>
                                                                                                <input type="text" name="tgl_realisasi" class="form-control datepickeradd" value="'.date('d/m/Y',strtotime($cust['tgl_realisasi'])).'" autocomplete="off">
                                                                                            </div>
                                                                                            <div class="col-md-12" style="margin-bottom:10px" >
                                                                                                <label for="exampleInputEmail1">Nomor SJ</label>
                                                                                                <input type="hidden" name="id_po_realisasi" class="form-control" value="'.$cust['id_po_realisasi'].'" autocomplete="off">
                                                                                                <input type="text" name="nmr_sj" class="form-control" value="'.$cust['nmr_sj'].'" onkeyup="this.value = this.value.toUpperCase()" autocomplete="off">
                                                                                            </div>
                                                                                            <div class="col-md-12" style="margin-bottom:10px" >
                                                                                                <label for="exampleInputEmail1">EXP</label>
                                                                                                <input type="text" name="exp" class="form-control money" value="'.rupiah($cust['exp']).'" autocomplete="off">
                                                                                            </div>
                                                                                            <div class="col-md-12" style="margin-bottom:10px" >
                                                                                                <label for="exampleInputEmail1">ECO</label>
                                                                                                <input type="text" name="eco" class="form-control money" value="'.rupiah($cust['eco']).'" autocomplete="off">
                                                                                            </div>
                                                                                            <div class="col-md-12" style="margin-bottom:10px" >
                                                                                                <label for="exampleInputEmail1">Sub Plant</label>
                                                                                                <select name="subplant" class="form-control">
                                                                                                    <option value="'.$cust['subplant'].'">'.$cust['subplant'].'</option>
                                                                                                    <option value="">-- Pilih Subplant --</option>
                                                                                                    <option value="A">A</option>
                                                                                                    <option value="B">B</option>
                                                                                                    <option value="C">C</option>
                                                                                                </select>
                                                                                            </div>
                                                                                            <div class="col-md-12" style="margin-bottom:10px" >
                                                                                                <label for="exampleInputEmail1">Switching</label>
                                                                                                <select name="switching" class="form-control">
                                                                                                    <option value="'.$cust['switching'].'">'.$cust['switching'].'</option>
                                                                                                    <option value="Tidak">Tidak</option>
                                                                                                    <option value="Ya">Ya</option>
                                                                                                </select>
                                                                                            </div>
                                                                                            <div class="col-md-12" style="margin-bottom:10px" >
                                                                                                <label for="exampleInputEmail1">Ket Switching</label>
                                                                                                <textarea name="ket_3" class="form-control">'.$cust['ket_switching'].'</textarea>
                                                                                            </div>
                                                                                            <div class="col-md-12" style="margin-bottom:10px" >
                                                                                                <label for="exampleInputEmail1">Keterangan 1</label>
                                                                                                <textarea name="ket_1" class="form-control">'.$cust['ket_1'].'</textarea>
                                                                                            </div>
                                                                                        </div>
                                                                                        <div class="col-md-6">
                                                                                            <div class="col-md-12" style="margin-bottom:10px" >
                                                                                                <label for="exampleInputEmail1">Keterangan 2</label>
                                                                                                <textarea name="ket_2" class="form-control">'.$cust['ket_2'].'</textarea>
                                                                                            </div>
                                                                                            <div class="col-md-12" style="margin-bottom:10px" >
                                                                                                <label for="exampleInputEmail1">Ekspedisi</label>
                                                                                                <input type="text" name="ekspedisi" class="form-control" value="'.$cust['ekspedisi'].'" autocomplete="off">
                                                                                            </div>
                                                                                            <div class="col-md-12" style="margin-bottom:10px" >
                                                                                                <label for="exampleInputEmail1">No DO</label>
                                                                                                <input type="text" name="no_do" class="form-control" value="'.$cust['no_do'].'" autocomplete="off">
                                                                                            </div>
                                                                                            <div class="col-md-12" style="margin-bottom:10px" >
                                                                                                <label for="exampleInputEmail1">No PO</label>
                                                                                                <input type="text" name="no_po" class="form-control" value="'.$cust['no_po'].'" autocomplete="off">
                                                                                            </div>
                                                                                            <div class="col-md-12" style="margin-bottom:10px" >
                                                                                                <label for="exampleInputEmail1">No Cont</label>
                                                                                                <input type="text" name="no_cont" class="form-control" value="'.$cust['no_cont'].'" autocomplete="off">
                                                                                            </div>
                                                                                            <div class="col-md-12" style="margin-bottom:10px" >
                                                                                                <label for="exampleInputEmail1">Shading</label>
                                                                                                <input type="text" name="shading" class="form-control" value="'.$cust['shading'].'" autocomplete="off">
                                                                                            </div>
                                                                                            <div class="col-md-12" style="margin-bottom:10px" >
                                                                                                <label for="exampleInputEmail1">Timbangan</label>
                                                                                                <input type="hidden" name="subplant" class="form-control" value="A">
                                                                                                <input type="text" name="timbangan" class="form-control" value="'.$cust['timbangan'].'" autocomplete="off">
                                                                                            </div>
                                                                                            <div class="col-md-12" style="margin-bottom:10px" >
                                                                                                <label for="exampleInputEmail1">Kondisi</label>
                                                                                                <input type="text" name="kondisi" class="form-control" value="'.$cust['kondisi'].'" autocomplete="off">
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="box-footer">
                                                                                    <button type="submit" name="edit-realisasi" class="btn btn-md btn-danger"><i class="fa fa-edit"></i> Simpan</button>
                                                                                </div>
                                                                            </form>
                                                                        </div>
                                                                    </div>
                                                                    <!-- /.modal-content -->
                                                                </div>
                                                                <!-- /.modal-dialog -->
                                                                </div>
                                                                <!-- /.modal -->
                                                            ';
                                                        }
                                                echo '
                                                </tbody>
                                            </table>
                                            </div>
                                        </div>
                                    </div>
                                </form>
                            </section>
                        </div>
                    </div>';                                        
                ?>
            </div>
			
		</div>
	</section>
</div>

<div class="modal fade" id="tambah-master">
	<div class="modal-dialog modal-lg">
		<div class="modal-content">
  			<div class="modal-header">
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
      			<span aria-hidden="true">&times;</span></button>
    			<h4 class="modal-title"><i class="fa fa-edit"></i> Tambah Realisasi</h4>
  			</div>
			<div class="modal-body">
                <form role="form" action="" method="POST" enctype="multipart/form-data">	
                    <div class="box-body">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="col-md-12" style="margin-bottom:10px" >
                                    <label for="exampleInputEmail1"><span style="color:red">*</span> Tgl Realisasi</label>
                                    <input type="text" name="tgl_realisasi" class='form-control datepickeradd' autocomplete="off" required>
                                </div>
                                <div class="col-md-12" style="margin-bottom:10px" >
                                    <label for="exampleInputEmail1"><span style="color:red">*</span> Nomor SJ</label>
                                    <input type="text" name="nmr_sj" onkeyup="isi_otomatis()" id="nmr_sj" class="form-control" onkeyup="this.value = this.value.toUpperCase()" autocomplete="off" required>
                                    <input type="hidden" name="motif" id="motif" value="<?php echo $data['motif']; ?>"  class="form-control" autocomplete="off">
                                    <input type="hidden" name="warna" id="warna" value="<?php echo strtoupper($data['warna']); ?>" class="form-control" autocomplete="off">
                                </div>
                                <div class="col-md-12" style="margin-bottom:10px" >
                                    <label for="exampleInputEmail1"> EXP</label>
                                    <input type="text" name="exp" class="form-control money" autocomplete="off">
                                </div>
                                <div class="col-md-12" style="margin-bottom:10px" >
                                    <label for="exampleInputEmail1"> ECO</label>
                                    <input type="text" name="eco" class="form-control money" autocomplete="off">
                                </div>
                                <div class="col-md-12" style="margin-bottom:10px" >
                                    <label for="exampleInputEmail1">Sub Plant</label>
                                    <select name="subplant" class="form-control">
                                        <option value="">-- Pilih Subplant --</option>
                                        <option value="A">A</option>
                                        <option value="B">B</option>
                                        <option value="C">C</option>
                                    </select>
                                </div>
                                <div class="col-md-12" style="margin-bottom:10px" >
                                    <label for="exampleInputEmail1">Switching</label>
                                    <select name="switching" class="form-control">
                                        <option value="Tidak">Tidak</option>
                                        <option value="Ya">Ya</option>
                                    </select>
                                </div>
                                <div class="col-md-12" style="margin-bottom:10px" >
                                    <label for="exampleInputEmail1">Ket Switching</label>
                                    <textarea name="ket_3" class="form-control"></textarea>
                                </div>
                                <div class="col-md-12" style="margin-bottom:10px" >
                                    <label for="exampleInputEmail1">Keterangan 1</label>
                                    <textarea name="ket_1" class="form-control"></textarea>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="col-md-12" style="margin-bottom:10px" >
                                    <label for="exampleInputEmail1">Keterangan 2</label>
                                    <textarea name="ket_2" class="form-control"></textarea>
                                </div>
                                <div class="col-md-12" style="margin-bottom:10px" >
                                    <label for="exampleInputEmail1">Ekspedisi</label>
                                    <input type="text" name="ekspedisi" id="ekspedisi" class="form-control" autocomplete="off">
                                </div>
                                
                                <div class="col-md-12" style="margin-bottom:10px" >
                                    <label for="exampleInputEmail1">DO</label>
                                    <input type="text" name="no_do" id="no_do" class="form-control" autocomplete="off">
                                </div>
                                <div class="col-md-12" style="margin-bottom:10px" >
                                    <label for="exampleInputEmail1">PO</label>
                                    <input type="text" name="no_po" id="no_po" class="form-control" autocomplete="off">
                                </div>
                                <div class="col-md-12" style="margin-bottom:10px" >
                                    <label for="exampleInputEmail1">No Cont</label>
                                    <input type="text" name="no_cont" id="no_cont" class="form-control" autocomplete="off">
                                </div>
                                <div class="col-md-12" style="margin-bottom:10px" >
                                    <label for="exampleInputEmail1">Shading</label>
                                    <input type="text" name="shading" id="shading" class="form-control" autocomplete="off">
                                </div>
                                <div class="col-md-12" style="margin-bottom:10px" >
                                    <label for="exampleInputEmail1">Timbangan</label>
                                    <input type="text" name="timbangan" id="timbangan" class="form-control" autocomplete="off">
                                </div>
                                <div class="col-md-12" style="margin-bottom:10px" >
                                    <label for="exampleInputEmail1">Kondisi</label>
                                    <input type="text" name="kondisi" id="kondisi" class="form-control" autocomplete="off">
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="box-footer">
                        <button type="submit" name="simpan-realisasi" class="btn btn-md btn-danger"><i class="fa fa-edit"></i> Simpan</button>
                    </div>
                </form>

                <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.12.4/jquery.min.js"></script>
                <script>
                    function isi_otomatis(){
                        var nmr_sj    = $("#nmr_sj").val();
                        var motif     = $("#motif").val();
                        var warna     = $("#warna").val();

                        $.ajax({
                            url: '<?php echo $BaseUrl; ?>/proses-ajax.php',
                            data:"nmr_sj="+nmr_sj+"&motif="+motif+"&warna="+warna ,
                        }).success(function (data) {
                            var json = data,
                            obj = JSON.parse(json);
                            $('#ekspedisi').val(obj.ekspedisi);
                            $('#exp').val(obj.exp);
                            $('#eco').val(obj.eco);
                            $('#no_do').val(obj.no_do);
                            $('#no_po').val(obj.no_po);
                            $('#no_cont').val(obj.no_cont);
                            $('#shading').val(obj.shading);
                            $('#timbangan').val(obj.timbangan);
                            $('#kondisi').val(obj.kondisi);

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

