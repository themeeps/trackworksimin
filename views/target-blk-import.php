<?php
if (!defined('website')) {include("index.php");die();}

if(isset($_POST['hapus-target'])) {

    $bulan  = mysqli_real_escape_string($con,$_POST['bulan']);
    $tahun  = mysqli_real_escape_string($con,$_POST['tahun']);

    $del   = mysqli_query($con,"DELETE FROM tbl_target_blk WHERE bulan = '$bulan' AND tahun = '$tahun'");

    if($del) {
        echo '<script>alert("Data berhasil dihapus");</script>';
    } else {
        echo '<script>alert("Data gagal dihapus");</script>';
    }
}

?>

<div class="content-wrapper">
	<section class="content-header">
  		<h1>Upload Target BLK<small><?php echo $subtitle; ?></small></h1>
		<ol class="breadcrumb">
			<li><a href="#"><i class="fa fa-book"></i> Target BLK</a></li>
			<li class="active">Upload Target BLK</li>
  		</ol>
	</section>

	<section class="content">
		<p><a href="target-blk.php" class="btn btn-lg btn-block btn-flat btn-warning"><i class="fa fa-backward"></i> Master Target BLK</a></p>

        <!-- <div class="box box-warning">
            <div class="box-header with-border">
                <h3 class="box-title">Warning</h3>
            </div>
            <div class="box-body">
                Contoh file Upload Realisasi <a href="" style="font-weight:bold;color:red">Download Disini</a>
            </div>
        </div> -->

		<div class="box box-success">		
			<form role="form" action="" method="POST" enctype="multipart/form-data">	
				<div class="box-body">
                    <div class="form-group">
                        <label>Bulan</label>
                        <select name="bulan" class="form-control select2" required>
                            <option value="">-- Pilih Bulan --</option>
                            <option value="Januari">Januari</option>
                            <option value="Februari">Februari</option>
                            <option value="Maret">Maret</option>
                            <option value="April">April</option>
                            <option value="Mei">Mei</option>
                            <option value="Juni">Juni</option>
                            <option value="Juli">Juli</option>
                            <option value="Agustus">Agustus</option>
                            <option value="September">September</option>
                            <option value="Oktober">Oktober</option>
                            <option value="November">November</option>
                            <option value="Desember">Desember</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Tahun</label>
                        <select name="tahun" class="form-control select2" required>
                            <option value="">-- Pilih Tahun --</option>
                            <?php for ($i = date('Y'); $i >= 2023; $i--) { ?>
                                <option value="<?php echo $i; ?>"><?php echo $i; ?></option>
                            <?php } ?>
                        </select>
                    </div>
					<div class="form-group">
			  			<label>File Upload</label>
			  			<input type="file" name="file" class="form-control" autocomplete="off" accept=".csv, application/vnd.openxmlformats-officedocument.spreadsheetml.sheet, application/vnd.ms-excel" required>
					</div>
				</div>
				<div class="box-footer">
					<button type="submit" name="import" class="btn btn-md btn-primary"><i class="fa fa-edit"></i> Simpan</button>
				</div>
			</form>
		</div>
        
        <div class="row">
            <!-- VIEW -->
            <div class="col-md-12">
                <form action="" method="POST">
                    <table cellspacing="5" cellpadding="5" border="0">
                        <tbody>
                            <tr>
                                <td>
                                    <select name="bulan" class="form-control select2" style="width:150px" required>
                                        <option value="">-- Pilih Bulan --</option>
                                        <option value="1">Januari</option>
                                        <option value="2">Februari</option>
                                        <option value="3">Maret</option>
                                        <option value="4">April</option>
                                        <option value="5">Mei</option>
                                        <option value="6">Juni</option>
                                        <option value="7">Juli</option>
                                        <option value="8">Agustus</option>
                                        <option value="9">September</option>
                                        <option value="10">Oktober</option>
                                        <option value="11">November</option>
                                        <option value="12">Desember</option>
                                    </select>
                                </td>
                                <td>
                                    &nbsp;&nbsp;
                                    <select name="tahun" class="form-control select2" style="width:150px" required>
                                        <option value="">-- Pilih Tahun --</option>
                                        <?php for ($i = date('Y'); $i >= 2023; $i--) { ?>
                                            <option value="<?php echo $i; ?>"><?php echo $i; ?></option>
                                        <?php } ?>
                                    </select>
                                </td>
                                <td>&nbsp;</td>
                                <td><button type="submit" name="hapus-target" class="btn btn-danger btn-sm" type="button"><i class="fa fa-trash"></i> Hapus</button></td>
                                <td>&nbsp;</td>
                                <td>&nbsp;</td>
                                <td><a href="<?php echo $BaseUrl; ?>/Template-Target-BLK.xlsx" class="btn btn-primary btn-sm" download><i class="fa fa-download"></i> Download Template File Target BLK</a></td>
                                <td>&nbsp;</td>
                                <td>&nbsp;</td>
                                <td><a href="<?php echo $BaseUrl; ?>/export_master_data.php" class="btn btn-success btn-sm"><i class="fa fa-database"></i> Download Master Customer & Ukuran</a></td>
                            </tr>
                        </tbody>
                    </table>
                </form>
                <br>

                <div class="box box-success">
                    <div class="box-body">
                        <div class="table-nowrap">
                            <div class="overflow-auto">
                                <table id="tabel-list" class="table table-condensed table-striped table-bordered nowrap">
                                    <thead>
                                        <tr>
                                            <th>No</th>
                                            <th>Nama Cabang</th>
                                            <th>Tujuan</th>
                                            <th>Nama Ukuran</th>
                                            <th>Bulan</th>
                                            <th>Tahun</th>
                                            <th>Qty</th>
                                            <th>User Created</th>
                                        </tr> 
                                    </thead>
                                    <tbody></tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>


<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
<script>
    $(document).ready(function() { 
        
        $('#tabel-list').DataTable( {
            "bAutoWidth": true,
            "ordering": false,
            "searching": true,
            "processing":true,
            "serverSide": true,
            'serverMethod': 'post',
            "ajax": {'url':'<?php echo $BaseUrl; ?>/target_blk_import_data.php'},
            "columns": [ 
                { data: "no", "width": '10%', "className": 'left' },
                { data: "nama_customer", "width": '10%', "className": 'left' },
                { data: "tujuan", "width": '10%', "className": 'left' },
                { data: "nama_ukuran", "width": '10%', "className": 'left' },
                { data: "bulan", "width": '10%', "className": 'left' },
                { data: "tahun", "width": '10%', "className": 'left' },
                { data: "qty", "width": '10%', "className": 'left' },
                { data: "userCreated", "width": '10%', "className": 'left' }
            ],
            "order": [[ 0, "asc" ]],
            "iDisplayLength": 10
        });
    });
</script>
