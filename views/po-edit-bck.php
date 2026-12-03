<?php
if (!defined('website')) {include("index.php");die();}

$kode = mysqli_real_escape_string($con,$_GET["edit"]);
$data = $database -> detailForecast($con,$kode);

if(!empty($po)) {
    if($po == 'true')
    {
        echo '
        <script>
            swal({
                text: "Data Master PO berhasil ditambahkan !!",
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
                title: "Data PO gagal ditambahkan, Kemungkinan PO telah diinput",
                text: "Silahkan cek kembali di List Data",
                icon: "error",
                type: "error"
            });
        </script>
        ';
    }
}

if(!empty($cari)) {
    if($cari == 'false')
    {
        echo '
        <script>
            swal({
                text: "No SO tidak ditemukan !!",
                icon: "error",
                type: "error"
            }).then(function() {
                window.location = "po&cari=true&token='.$token.'.php";
            });
        </script>
        ';
    }
}

?>

<div class="content-wrapper">
	<section class="content-header">
  		<h1>Input Master Customer <small><?php echo $subtitle; ?></small></h1>
		<ol class="breadcrumb">
			<li><a href="#"><i class="fa fa-book"></i> Master Customer</a></li>
			<li class="active">Input</li>
  		</ol>
	</section>

	<section class="content">
        <div class="row">
            <div class="col-md-2">
                <p><a href="po.php" class="btn btn-lg btn-block btn-flat btn-warning"><i class="fa fa-backward"></i> Kembali</a></p>
            </div>
            <div class="col-md-2">
                <?php 
                    if($_SESSION["role"]== 'MKT' || $_SESSION['role'] == 'ANALYST') {
                        echo'<a href="#" class="btn btn-lg btn-block btn-flat btn-secondary" style="color:grey;border:1px solid grey;cursor:no-drop"><i class="fa fa-plus"></i> Tambah Customer</a>';
                    } else {
                        echo '<p><a href="#" class="btn btn-lg btn-block btn-flat btn-success" data-toggle="modal" data-target="#tambah-master"><i class="fa fa-plus"></i> Tambah Customer</a></p>';
                    }
                ?>
            </div>
            <div class="col-md-2">
                <p><a href="<?php echo $BaseUrl.'/models/export-report-customer.php?bln='.$data['bln_forecast'].'&thn='.$data['thn_forecast'].''; ?>" class="btn btn-lg btn-block btn-flat btn-danger" onClick="return confirm('Apakah Anda yakin Tarik Data Master PO ?')"><i class="fa fa-refresh"></i> Download Master PO</a></p>
            </div>
            <div class="col-md-3">
                <p><a href="<?php echo $BaseUrl.'/models/export-report-customer-kwalitas.php?bln='.$data['bln_forecast'].'&thn='.$data['thn_forecast'].''; ?>" class="btn btn-lg btn-block btn-flat btn-default" onClick="return confirm('Apakah Anda yakin Tarik Data Master PO Kwalitas?')" style="background:#000;color:#fff"><i class="fa fa-refresh"></i> Download Master PO Kwalitas</a></p>
            </div>
            <div class="col-md-3">
                <p><a href="<?php echo $BaseUrl.'/models/export-report-customer-detail.php?bln='.$data['bln_forecast'].'&thn='.$data['thn_forecast'].''; ?>" class="btn btn-lg btn-block btn-flat btn-primary" onClick="return confirm('Apakah Anda yakin Tarik Data Master PO Detail ?')"><i class="fa fa-refresh"></i> Download Master PO Detail</a></p>
            </div>
        </div>

        <div class="box box-success">
            <div class="box-body">
                <div class="table-nowrap">
                    <div class="overflow-auto">
                        <table id="example4" class="table table-condensed table-striped table-responsive table-bordered">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Nama Customer</th>
                                    <th>Daerah</th>
                                    <th>Tujuan</th>
                                    <th>Forecast</th>
                                    <th>PO</th>
                                    <th>Realisasi</th>
                                    <th>Outstanding</th>
                                    <th>Add</th>
                                    <th>Delete</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $no=1;
                                $query = $database -> tampilPoCustomerEdit($con,$kode,$data['bln_forecast'],$data['thn_forecast'],$data['user_created']);
                                foreach($query as $cust)
                                {
                                    echo '<tr>';
                                    echo '<td>'.$no.'</td>';
                                    echo '<td>'.$cust["nama_customer"].'</td>';
                                    echo '<td>'.strtoupper($cust["nama_cabang"]).'</td>';
                                    echo '<td>'.$cust["tujuan"].'</td>';
                                    echo '<td>'.rupiah($cust["jmlForecast"]).'</td>';
                                    echo '<td>'.rupiah($cust["jmlPo"]).'</td>';
                                    echo '<td>'.rupiah($cust["jml_real"]).'</td>';
                                    if($cust['jml_out'] > 0) {
                                        echo '<td><b style="color:white;width:50px" class="btn btn-danger btn-xs">'.rupiah($cust["jml_out"]).'</b></td>';
                                    } else {
                                        echo '<td>'.rupiah($cust["jml_out"]).'</td>';
                                    }
                                    echo '
                                    <td style="width:50px;">
                                        <a href="po&tambahpo='.$cust["id_po"].'&cust='.$cust['id_po_detail'].'&token='.$token.'.php" class="btn btn-sm btn-flat bg-blue"><i class="fa fa-plus"></i> Detail PO</a>
                                    </td>
                                    <td style="width:50px;">
                                        <input type="hidden" class="hapus_id_value" value="'.$cust['id_po'].'">';
                                        if($_SESSION["role"]== 'MKT' || $_SESSION['role'] == 'ANALYST') {
                                            echo'<a href="#" class="btn btn btn-sm btn-flat bg-grey" style="color:grey;border:1px solid grey;cursor:no-drop"><i class="fa fa-trash"></i> Hapus</a>';
                                        } else {
                                            echo'<a href="'.$BaseUrl.'/hapus.php?poids='.$cust['id_po'].'&edit='.$cust['id_po_detail'].'&token='.$token.'" class="btn btn btn-sm btn-flat bg-red" onClick="return confirm(\'Apakah Anda yakin menghapus Data ini ?\')"><i class="fa fa-trash"></i> Hapus</a>';
                                        }
                                        echo '</td>
                                    </tr>';
                                    $no++;
                                }
                                ?>
                            </tbody>
                        </table>
                    </div>
                </div>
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
    			<h4 class="modal-title"><i class="fa fa-edit"></i> Tambah Gudang/Customer</h4>
  			</div>
			<div class="modal-body">
                <form role="form" action="" method="POST" enctype="multipart/form-data">	
                    <div class="box-body">
                        <div class="row">
                            <div class="col-md-6" style="margin-bottom:10px">
                                <label for="exampleInputEmail1">Tahun</label>
                                <input type="hidden" name="id_forecast" value="<?php echo $kode; ?>">
                                <input type="text" name="tahun" class='form-control' value="<?php echo $data['thn_forecast']; ?>" autocomplete="off" readonly>
                            </div>
                            <div class="col-md-6" style="margin-bottom:10px" >
                                <label for="exampleInputEmail1">Bulan</label>
                                <input type="text" name="bulan" class='form-control' value="<?php echo $data['bln_forecast']; ?>" autocomplete="off" readonly>
                            </div>
                            <div class="col-md-12" style="margin-bottom:10px" >
                                <label for="exampleInputEmail1">Daerah</label>
                                <select name="daerah" id="daerah" class="form-control select2" style="width:100%">
                                    <?php
                                    echo '<option value="">-- Pilih Daerah --</option>';
                                    $cabangs = $database->tampilCabang($con);
                                    foreach($cabangs as $cabang) {
                                        echo '<option value="'.$cabang['kode_cabang'].'">'.strtoupper($cabang['nama_cabang']).'</option>';
                                    }
                                    ?>
                                </select>
                            </div>
                            <div class="col-md-12" style="margin-bottom:10px" >
                                <label for="exampleInputEmail1">Tujuan</label>
                                <select name="tujuan" id="tujuan" class="form-control">
                                    <option value="GUDANG">GUDANG</option>
                                    <option value="BLK">BLK</option>
                                </select>
                            </div>
                            <div class="col-md-12" style="margin-bottom:10px" >
                                <label for="exampleInputEmail1">Customer</label>
                                <select class="form-control select2" name="customer" id="toko" style="width:100%;padding:5px;">
                                    <option value=''>-- Pilih Customer --</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="box-footer">
                        <button type="submit" name="simpan" class="btn btn-md btn-danger"><i class="fa fa-edit"></i> Simpan</button>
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
    $(document).ready(function() {

        $("#daerah").change(function() {

            var tujuan = $("#tujuan").val();
            
            if(tujuan == "GUDANG") {
                $("#toko").html('<div class="col-md-12" style="margin-bottom:10px">\
                            <label>Satuan</label>\
                            <select id="satuan" name="satuan" class="form-control" required>\
                                <option value="GUDANG">GUDANG</option>\
                            </select>\
                        </div>');
            } else {

                $('#toko').after('<span class="loading"></span>');
                $('#toko').load('act_toko.php?daerah=' + $(this).val(),function(responseTxt,statusTxt,xhr)
                {
                if(statusTxt=="success")
                    $('.loading').remove();
                });
                return false;
                }
        });

        $("#tujuan").change(function() {
            
            if($(this).val() == "GUDANG") {
                $("#toko").html('<div class="col-md-12" style="margin-bottom:10px">\
                            <label>Satuan</label>\
                            <select name="customer" id="toko" class="form-control" required>\
                                <option value="0">GUDANG</option>\
                            </select>\
                        </div>');
            } else {

                var daerah = $("#daerah").val();
                $('#toko').after('<span class="loading"></span>');
                $('#toko').load('act_toko.php?daerah=' + daerah,function(responseTxt,statusTxt,xhr)
                {
                if(statusTxt=="success")
                    $('.loading').remove();
                });
                return false;
                }
        });
    });
</script>