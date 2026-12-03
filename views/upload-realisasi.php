<?php
if (!defined('website')) {include("index.php");die();}

if(isset($_POST['hapus-real'])) {

    $bulan  = mysqli_real_escape_string($con,$_POST['bulan_hapus']);
    $userId = mysqli_real_escape_string($con,$_SESSION['userapp']);

    $del   = mysqli_query($con,"DELETE FROM tbl_po_realisasi_all WHERE bln = '$bulan' AND user_created = '$userId'");

    if($del) {
        echo '<script>alert("Data berhasil dihapus");</script>';
    } else {
        echo '<script>alert("Data gagal dihapus");</script>';
    }
}

?>

<div class="content-wrapper">
	<section class="content-header">
  		<h1>Upload Realisasi <small><?php echo $subtitle; ?></small></h1>
		<ol class="breadcrumb">
			<li><a href="#"><i class="fa fa-book"></i> Barang</a></li>
			<li class="active">Upload Realisasi All</li>
  		</ol>
	</section>

	<section class="content">
		<p><a href="po.php" class="btn btn-lg btn-block btn-flat btn-warning"><i class="fa fa-backward"></i> Master Realisasi</a></p>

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
                        <select name="bulan" class="form-control select2" id="keyword2" required>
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
                        <select name="tahun" id="tahun" class="form-control">
                            <?php 
                                $tahun = date('Y');
                                for ($i = $tahun; $i >= 2022; $i--) {
                                    echo '<option value="'.$i.'">'.$i.'</option>';
                                }
                            ?>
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
                <div class="row">
                    <div class="col-md-12">
                        <div class="box box-warning">
                            <div class="box-body">
                                <div class="alert alert-primary alert-dismissible">
                                    <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                                    <h4><i class="icon fa fa-ban"></i> Motif Baru Belum ada di Master Data <b style="color:red">HUBUNGI TIM IT</b></h4>
                                    <ul>
                                        <?php
                                            $query_cek_motif = mysqli_query($con, "SELECT b.id_barang, a.motif, a.warna, a.user_created FROM(SELECT a.motif, a.warna, a.user_created FROM tbl_po_realisasi_all a
                                        ) As a LEFT JOIN (
                                        SELECT a.nmr_seri, a.id_barang, b.nama_warna FROM tbl_barang a, tbl_warna b WHERE a.id_warna = b.id_warna
                                        ) As b ON a.motif = b.nmr_seri AND a.warna = b.nama_warna WHERE b.id_barang IS NULL");
                                            if(mysqli_num_rows($query_cek_motif)) {
                                                while($data_cek_motif = mysqli_fetch_array($query_cek_motif)){

                                                    echo '<li>'.$data_cek_motif['motif'].' '.$data_cek_motif['warna'].' - '.strtoupper($data_cek_motif['user_created']).'</li>';
                                                }
                                            } else {
                                                echo '<p>Belum ada data</p>';
                                            }
                                        ?>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <form action="" method="POST" id="form-hapus">
                    <input type="hidden" name="hapus-real" value="1">
                
                    <table cellspacing="5" cellpadding="5" border="0">
                        <tbody>
                            <tr>
                                <td>
                                    <select name="bulan_hapus" id="bulan_hapus" class="form-control select2" id="keyword2" style="width:150px" required>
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
                                </td>
                                <td>&nbsp;</td>
                                <td>
                                    <button id="btn-hapus" class="btn btn-danger btn-sm" type="button">
                                        <i class="fa fa-trash"></i> Hapus
                                    </button>
                                </td>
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
                                            <th>Tgl Realisasi</th>
                                            <th>Nomor SJ</th>
                                            <th>Motif</th>
                                            <th>Warna</th>
                                            <th>Plant</th>
                                            <th>Customer / Gudang</th>
                                            <th>Daerah</th>
                                            <th>Exp</th>
                                            <th>Eco</th>
                                            <th>Total</th>
                                            <th>Shading</th>
                                            <th>Ket 1</th>
                                            <th>Ket 2</th>
                                            <th>Subplant</th>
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
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    $(document).ready(function() { 
        
        $('#tabel-list').DataTable( {
            "bAutoWidth": true,
            "ordering": false,
            "searching": true,
            "processing":true,
            "serverSide": true,
            'serverMethod': 'post',
            "ajax": {'url':'<?php echo $BaseUrl; ?>/po_realisasi_all.php'},
            "columns": [ 
                { data: "no", "width": '10%', "className": 'left' },
                { data: "tgl_realisasi", "width": '10%', "className": 'left' },
                { data: "nmr_sj", "width": '10%', "className": 'left' },
                { data: "motif", "width": '10%', "className": 'left' },
                { data: "warna", "width": '10%', "className": 'left' },
                { data: "plant", "width": '10%', "className": 'left' },
                { data: "customer", "width": '10%', "className": 'left' },
                { data: "daerah", "width": '10%', "className": 'left' },
                { data: "exp", "width": '10%', "className": 'left' },
                { data: "eco", "width": '10%', "className": 'left' },
                { data: "total", "width": '10%', "className": 'left' },
                { data: "shading", "width": '10%', "className": 'left' },
                { data: "ket_1", "width": '10%', "className": 'left' },
                { data: "ket_2", "width": '10%', "className": 'left' },
                { data: "subplant", "width": '10%', "className": 'left' }
            ],
            "order": [[ 0, "asc" ]],
            "iDisplayLength": 10
        });
    });
</script>

<script>
    $("#btn-hapus").on("click", function() {
        let bulan = $("select[name='bulan_hapus']").val();

        if(bulan === ""){
            Swal.fire("Pilih bulan terlebih dahulu!", "", "warning");
            return;
        }

        Swal.fire({
            title: "Yakin ingin menghapus?",
            text: "Data realisasi bulan terpilih akan dihapus permanen.",
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: "Ya, hapus!"
        }).then((result) => {
            if (result.isConfirmed) {
                $("#form-hapus").submit();
            }
        });
    });
</script>