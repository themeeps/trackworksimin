<?php
if (!defined('website')) {include("index.php");die();}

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
  		<h1>Input Master PO <small><?php echo $subtitle; ?></small></h1>
		<ol class="breadcrumb">
			<li><a href="#"><i class="fa fa-book"></i> Master PO</a></li>
			<li class="active">Input</li>
  		</ol>
	</section>

	<section class="content">
		<p><a href="po.php" class="btn btn-lg btn-block btn-flat btn-warning"><i class="fa fa-backward"></i> Kembali</a></p>
		<div class="box box-success">		
			<form role="form" action="" method="POST" enctype="multipart/form-data">	
				<div class="box-body">
                    <div class="form-group">
                        <label>Tahun</label>
                        <input type="text" name="tahun" class='form-control' value="<?php echo date('Y'); ?>" autocomplete="off" readonly>
                    </div>
                    <div class="form-group">
                        <label>Bulan</label>
                        <select name="bulan" class="form-control select2" id="keyword2">
                            <option value="">-- Pilih Bulan --</option>
                            <?php
                                $SQLbulan= mysqli_query($con,"SELECT * FROM tbl_forecast GROUP BY bln_forecast ASC");
                                while($dbulan = mysqli_fetch_array($SQLbulan)){

                                    echo '<option value="'.$dbulan['bln_forecast'].'"> '.$dbulan['bln_forecast'].'</option>';
                                }
                            ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <div class="row">
                            <div class="col-md-12 nopadding">
                                <div class="field_wrapper">
                                    <div class="col-sm-3">
                                        <label>Daerah</label>
                                    </div>
                                    <div class="col-sm-7">
                                        <label>Nama Customer</label>
                                    </div>
                                    <div class="col-sm-2">
                                        <label>Tujuan</label>
                                    </div>
                                </div>
                                <?php for($i=1;$i<11;$i++) { ?>
                                <div class="container-fluid" style="padding-bottom:10px;padding-left:0">
                                    <div class="col-sm-3">
                                        <select name="daerah[]" id="daerah<?php echo $i; ?>" class="form-control select2">
                                            <?php
                                            echo '<option value="">-- Pilih Daerah --</option>';
                                            $cabangs = $database->tampilCabang($con);
                                            foreach($cabangs as $cabang) {
                                                echo '<option value="'.$cabang['kode_cabang'].'">'.strtoupper($cabang['nama_cabang']).'</option>';
                                            }
                                            ?>
                                        </select>
                                    </div>
                                    <div class="col-sm-7">
                                        <select class="form-control select2" name="customer[]" id="toko<?php echo $i; ?>" style="width:100%;padding:5px;">
                                            <option value=''>-- Pilih Customer --</option>
                                        </select>
                                    </div>
                                    <div class="col-sm-2">
                                        <select name="tujuan[]" class="form-control">
                                            <option value="">-- Pilih Tujuan --</option>
                                            <option value="GUDANG">GUDANG</option>
                                            <option value="BLK">BLK</option>
                                        </select>
                                    </div>
                                </div>
                                <script type="text/javascript">
                                    $(function() { 
                                        $('#daerah<?php echo $i; ?>').change(function(){
                                        $('#toko<?php echo $i; ?>').after('<span class="loading"></span>');
                                        $('#toko<?php echo $i; ?>').load('act_toko.php?daerah=' + $(this).val(),function(responseTxt,statusTxt,xhr)
                                        {
                                            if(statusTxt=="success")
                                                $('.loading').remove();
                                            });
                                            return false;
                                        });
                                    });
                                </script>   
                                <?php } ?>
                            </div>
                        </div>
                    </div>
                </div>


				<div class="box-footer">
					<button type="submit" name="simpan" class="btn btn-md btn-danger"><i class="fa fa-edit"></i> Simpan</button>
				</div>
			</form>
		</div>
		<div class="callout callout-info">
			<p>Isilah data dengan benar, sesuai dengan petunjuk administrator maupun manajemen perusahaan.</p>
		</div>
	</section>
</div>