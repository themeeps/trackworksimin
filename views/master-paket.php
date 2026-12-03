<?php
if (!defined('website')) {include("index.php");die();}

if(isset($_POST['hapus-paket'])) {

    $tahun  = mysqli_real_escape_string($con,$_POST['tahun']);

    $del   = mysqli_query($con,"DELETE FROM tbl_paket_master WHERE user_created = '$_SESSION[userapp]' AND tahun = '$tahun'");

    if($del) {
        echo '<script>alert("Data berhasil dihapus");</script>';
    } else {
        echo '<script>alert("Data gagal dihapus");</script>';
    }
}

?>

<div class="content-wrapper">
	<section class="content-header">
  		<h1>Upload Master Paket<small><?php echo $subtitle; ?></small></h1>
		<ol class="breadcrumb">
			<li><a href="#"><i class="fa fa-book"></i> Master Paket</a></li>
			<li class="active">Upload Master Paket</li>
  		</ol>
	</section>

	<section class="content">
		<div class="box box-success">		
			<form role="form" action="" method="POST" enctype="multipart/form-data">	
				<div class="box-body">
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
                                    &nbsp;&nbsp;
                                    <select name="tahun" class="form-control select2" style="width:150px" required>
                                        <option value="">-- Pilih Tahun --</option>
                                        <?php for ($i = date('Y'); $i >= 2023; $i--) { ?>
                                            <option value="<?php echo $i; ?>"><?php echo $i; ?></option>
                                        <?php } ?>
                                    </select>
                                </td>
                                <td>&nbsp;</td>
                                <td><button type="submit" name="hapus-paket" class="btn btn-danger btn-sm" type="button"><i class="fa fa-trash"></i> Hapus</button></td>
                                <td>&nbsp;</td>
                                <td>&nbsp;</td>
                                <td><a href="<?php echo $BaseUrl; ?>/Template-import-paket.xlsx" class="btn btn-primary btn-sm" download><i class="fa fa-download"></i> Download Template Master Paket</a></td>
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
                                            <th>Customer</th>
                                            <th>Paket</th>
                                            <th>Periode</th>
                                            <th>Total Paket</th>
                                            <th>Total Bulanan</th>
                                            <th>Bulan</th>
                                            <th>Tahun</th>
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
            "ajax": {'url':'<?php echo $BaseUrl; ?>/master_paket_data.php'},
            "columns": [ 
                { data: "no", "width": '10%', "className": 'left' },
                { data: "customer", "width": '10%', "className": 'left' },
                { data: "paket", "width": '10%', "className": 'left' },
                { data: "periode", "width": '10%', "className": 'left' },
                { data: "total_paket", "width": '10%', "className": 'left' },
                { data: "total_bulanan", "width": '10%', "className": 'left' },
                { data: "bln", "width": '10%', "className": 'left' },
                { data: "thn", "width": '10%', "className": 'left' },
                { data: "userCreated", "width": '10%', "className": 'left' }
            ],
            "order": [[ 0, "asc" ]],
            "iDisplayLength": 10
        });
    });
</script>
