<?php
if (!defined('website')) {include("index.php");die();}

$kode = mysqli_real_escape_string($con,$_GET["tambahpo"]);
$kodeDetail = mysqli_real_escape_string($con,$_GET["cust"]);
$data = $database -> detailPoTransaksi($con,$kodeDetail);

if(isset($_POST['simpan-master'])) {

    $plant      = mysqli_real_escape_string($con,$_POST["plant"]);
    $tahun      = mysqli_real_escape_string($con,$_POST["tahun"]);
    $bulan      = mysqli_real_escape_string($con,$_POST["bulan"]);
    $motif      = $_POST["motif"];
    $kwalitas   = mysqli_real_escape_string($con,$_POST["kwalitas"]);
    $status_barang = mysqli_real_escape_string($con,$_POST["status_barang"]);

    $dataArrayMotif = array_unique($motif);

    for($i=0;$i<count($motif);$i++) {

        $QueryMotif = mysqli_query($con, "SELECT a.*, b.nama_warna, c.nama_ukuran, d.nama_tipe FROM tbl_barang a, tbl_warna b, tbl_ukuran c, tbl_tipe d WHERE a.id_warna = b.id_warna AND a.id_ukuran = c.id_ukuran AND a.id_tipe = d.id_tipe AND a.id_barang = '$dataArrayMotif[$i]'");
        $data_motif = mysqli_fetch_array($QueryMotif);

        $query_cek = mysqli_query($con, "SELECT * FROM tbl_po_transaksi WHERE motif = '$data_motif[nmr_seri]' AND plant = '$plant' AND warna = '$data_motif[nama_warna]' AND kwalitas = '$kwalitas' AND id_po_detail = '$kodeDetail'");
        if(mysqli_num_rows($query_cek) < 1) {

            $add = mysqli_query($con,"INSERT INTO tbl_po_transaksi (`id_po_transaksi`, `id_po`, `id_po_detail`, `id_barang`, `kwalitas`,`plant`, `motif`, `warna`, `ukuran`, `tipe`, `created_at`, `user_created`, `userId`, `status_barang`) VALUES (NULL,'$data[id_po]','$data[id_po_detail]','$motif[$i]','$kwalitas','$plant','$data_motif[nmr_seri]','$data_motif[nama_warna]','$data_motif[nama_ukuran]','$data_motif[nama_tipe]',now(),'$_SESSION[userapp]','$_SESSION[userId]','$status_barang')");
        }

    }
    
    if($_GET['ver'] == 'old') {
        if($add) {
            echo '
            <script>
                swal({
                    text: "Data berhasil ditambahkan !!",
                    icon: "success",
                    type: "success"
                }).then(function() {
                    window.location.href = "'.$BaseUrl.'/po&tambahpo='.$kode.'&cust='.$kodeDetail.'&ver=old&token='.$token.'.php";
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
    } else {
        if($add) {
            echo '
            <script>
                swal({
                    text: "Data berhasil ditambahkan !!",
                    icon: "success",
                    type: "success"
                }).then(function() {
                    window.location.href = "'.$BaseUrl.'/po&tambahpo='.$kode.'&cust='.$kodeDetail.'&token='.$token.'.php";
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
} 

if(isset($_POST['edit-master'])) {

    $plant      = mysqli_real_escape_string($con,$_POST["plant"]);
    $tahun      = mysqli_real_escape_string($con,$_POST["tahun"]);
    $bulan      = mysqli_real_escape_string($con,$_POST["bulan"]);
    $idx        = mysqli_real_escape_string($con,$_POST["idx"]);
    $kwalitas   = mysqli_real_escape_string($con,$_POST["kwalitas"]);
    $status_barang = mysqli_real_escape_string($con,$_POST["status_barang"]);

    $add = mysqli_query($con,"UPDATE tbl_po_transaksi SET 
        kwalitas = '$kwalitas', 
        plant = '$plant', 
        status_barang = '$status_barang',
        updated_at = now() 
        WHERE id_po_transaksi = '$idx'");

    $add2 = mysqli_query($con,"UPDATE tbl_po_transaksi_detail SET 
        plant = '$plant', 
        updated_at = now() 
        WHERE id_po_transaksi = '$idx'");
    
    if($_GET['ver'] == 'old') {
        if($add) {
            echo '
            <script>
                swal({
                    text: "Data berhasil diubah !!",
                    icon: "success",
                    type: "success"
                }).then(function() {
                    window.location.href = "'.$BaseUrl.'/po&tambahpo='.$kode.'&cust='.$kodeDetail.'&ver=old&token='.$token.'.php";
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
    } else {
        if($add) {
            echo '
            <script>
                swal({
                    text: "Data berhasil diubah !!",
                    icon: "success",
                    type: "success"
                }).then(function() {
                    window.location.href = "'.$BaseUrl.'/po&tambahpo='.$kode.'&cust='.$kodeDetail.'&token='.$token.'.php";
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
}

if(isset($_POST['simpan-master2'])) {

    $tgl_po         = mysqli_real_escape_string($con,$_POST["tgl_po"]);
    $no_po          = mysqli_real_escape_string($con,$_POST["no_po"]);
    $jml_po         = mysqli_real_escape_string($con,$_POST["jml_po"]);
    $harga          = mysqli_real_escape_string($con,$_POST["harga"]);
    $id_po_transaksi = mysqli_real_escape_string($con,$_POST["id_po_transaksi"]);
    $keterangan     = mysqli_real_escape_string($con,$_POST["keterangan"]);
    $periode_po     = mysqli_real_escape_string($con,$_POST["periode_po"]);

    $query = mysqli_query($con,"SELECT * FROM tbl_po_transaksi WHERE id_po_transaksi = '$id_po_transaksi'");
    $data  = mysqli_fetch_array($query);

    $query_cek_barang = mysqli_query($con,"SELECT a.id_barang, b.nama_ukuran, b.volume, c.nama_tipe, d.nama_warna FROM tbl_barang a, tbl_ukuran b, tbl_tipe c, tbl_warna d WHERE a.id_ukuran = b.id_ukuran AND a.id_tipe = c.id_tipe AND a.id_warna = d.id_warna AND a.nmr_seri = '$data[motif]' AND d.nama_warna = '$data[warna]' GROUP BY a.nmr_seri ASC");
    $data_cek_barang   = mysqli_fetch_array($query_cek_barang);

    $jml_meter = $jml_po * $data_cek_barang['volume'];

    $add = mysqli_query($con,"INSERT INTO tbl_po_transaksi_detail (`id_po_transaksi_detail`, `id_po_transaksi`, `id_po`, `id_po_detail`, `id_barang`, `plant`, `motif`, `warna`, `ukuran`, `tipe`, `created_at`, `user_created`, `userId`,`tgl_po`,`no_po`,`jml_po`,`jml_po_meter`,`harga`,`keterangan`,`periode_po`) VALUES (NULL,'$id_po_transaksi','$data[id_po]','$data[id_po_detail]','$data[id_barang]','$data[plant]','$data[motif]','$data[warna]','$data[ukuran]','$data[tipe]',now(),'$data[user_created]','$data[userId]','$tgl_po','$no_po','$jml_po','$jml_meter','$harga','$keterangan','$periode_po')");

    if($_GET['ver'] == 'old') {
        if($add) {
            echo '
            <script>
                swal({
                    text: "Data berhasil ditambahkan !!",
                    icon: "success",
                    type: "success"
                }).then(function() {
                    window.location.href = "'.$BaseUrl.'/po&tambahpo='.$data['id_po'].'&cust='.$data['id_po_detail'].'&ver=old&token='.$token.'.php";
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
    } else {
        if($add) {
            echo '
            <script>
                swal({
                    text: "Data berhasil ditambahkan !!",
                    icon: "success",
                    type: "success"
                }).then(function() {
                    window.location.href = "'.$BaseUrl.'/po&tambahpo='.$data['id_po'].'&cust='.$data['id_po_detail'].'&token='.$token.'.php";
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
} 

if(isset($_POST['edit-master2'])) {

    $id_po_transaksi        = mysqli_real_escape_string($con,$_POST["idx"]);
    $tgl_po                 = mysqli_real_escape_string($con,$_POST["tgl_po"]);
    $no_po                  = mysqli_real_escape_string($con,$_POST["no_po"]);
    $jml_po                 = mysqli_real_escape_string($con,$_POST["jml_po"]);
    $harga                  = mysqli_real_escape_string($con,$_POST["harga"]);
    $id_po_transaksi_detail = mysqli_real_escape_string($con,$_POST["id_po_transaksi_detail"]);
    $keterangan             = mysqli_real_escape_string($con,$_POST["keterangan"]);
    $periode_po             = mysqli_real_escape_string($con,$_POST["periode_po"]);

    $tambahpo = mysqli_real_escape_string($con,$_GET["tambahpo"]);
    $cust = mysqli_real_escape_string($con,$_GET["cust"]);

    $query = mysqli_query($con,"SELECT * FROM tbl_po_transaksi WHERE id_po_transaksi = '$id_po_transaksi'");
    $data  = mysqli_fetch_array($query);

    $query_cek_barang = mysqli_query($con,"SELECT a.id_barang, b.nama_ukuran, b.volume, c.nama_tipe, d.nama_warna FROM tbl_barang a, tbl_ukuran b, tbl_tipe c, tbl_warna d WHERE a.id_ukuran = b.id_ukuran AND a.id_tipe = c.id_tipe AND a.id_warna = d.id_warna AND a.nmr_seri = '$data[motif]' AND d.nama_warna = '$data[warna]' GROUP BY a.nmr_seri ASC");
    $data_cek_barang   = mysqli_fetch_array($query_cek_barang);

    $jml_meter = $jml_po*$data_cek_barang['volume'];

    $add = mysqli_query($con,"UPDATE tbl_po_transaksi_detail SET tgl_po = '$tgl_po', no_po = '$no_po', jml_po = '$jml_po', jml_po_meter = '$jml_meter', keterangan = '$keterangan', periode_po = '$periode_po', harga = '$harga' WHERE id_po_transaksi_detail = '$id_po_transaksi_detail'");

    if($_GET['ver'] == 'old') {    
        if($add) {
            echo '
            <script>
                swal({
                    text: "Data berhasil diubah !!!",
                    icon: "success",
                    type: "success"
                }).then(function() {
                    window.location.href = "'.$BaseUrl.'/po&tambahpo='.$tambahpo.'&cust='.$cust.'&ver=old&token='.$token.'.php";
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
    } else {
        if($add) {
            echo '
            <script>
                swal({
                    text: "Data berhasil diubah !!!",
                    icon: "success",
                    type: "success"
                }).then(function() {
                    window.location.href = "'.$BaseUrl.'/po&tambahpo='.$tambahpo.'&cust='.$cust.'&token='.$token.'.php";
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
}

$query_list = mysqli_query($con, "SELECT * FROM tbl_po_transaksi WHERE id_po_detail = '$data[id_po_detail]' AND user_created = '$data[user_created]' ORDER BY plant, motif ASC");

$query_total = mysqli_query($con,"SELECT a.jmlForecast, b.jmlPo, IFNULL(c.tot,'0')+IFNULL(p.tot,'0') as tot, d.jml_exp, e.jml_eco, IFNULL(f.total_target,'0') AS total_target, f.customer, g.target_arwana_uno, g.target_arna, g.target_gloria FROM (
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
) AS e ON d.id_po_detail = e.id_po_detail LEFT JOIN (
    SELECT id_po_detail, MAX(customer) AS customer, SUM(total_target) AS total_target FROM (
		SELECT a.`id_po_detail`, c.nm_cabang AS customer, c.qty AS total_target 
		FROM `tbl_po_detail` a
		JOIN `tbl_cabang` b ON a.`daerah` = b.`kode_cabang`
		JOIN `tbl_target` c ON b.`nama_cabang` = c.`nm_cabang`
		WHERE a.`id_po_detail` = '".$kodeDetail."'
		AND a.tujuan = 'GUDANG'
		AND c.bulan = '".$data[bln_poid]."' 
		AND c.tahun = '".$data[thn_po]."' 
		UNION ALL
		SELECT a.`id_po_detail`, c.nm_customer AS customer, c.qty AS total_target 
		FROM `tbl_po_detail` a
		JOIN `tbl_customer` b ON a.`daerah` = b.`kode_cabang`
		JOIN `tbl_target_blk` c ON b.id_customer = c.id_customer
		WHERE a.`id_po_detail` = '".$kodeDetail."'
		AND a.tujuan = 'BLK'
		AND c.bulan = '".$data[bln_poid]."' 
		AND c.tahun = '".$data[thn_po]."'
        AND c.id_customer = '".$data[id_customer]."'
	) AS z 
	WHERE id_po_detail IS NOT NULL
	GROUP BY id_po_detail
) AS f ON a.id_po_detail = f.id_po_detail LEFT JOIN (
	SELECT a.id_po_detail, MAX(a.customer) AS customer, IFNULL(a.total_target, 0) AS target_arwana_uno, IFNULL(b.total_target, 0) AS target_arna, IFNULL(c.total_target, 0) AS target_gloria, a.tujuan FROM (
		SELECT id_po_detail, MAX(customer) AS customer, SUM(total_target) AS total_target, tujuan FROM (
			SELECT a.`id_po_detail`, c.nm_cabang AS customer, c.qty AS total_target, a.tujuan 
			FROM `tbl_po_detail` a
			JOIN `tbl_cabang` b ON a.`daerah` = b.`kode_cabang`
			JOIN `tbl_target` c ON b.`nama_cabang` = c.`nm_cabang`
			JOIN tbl_ukuran d ON c.`nama_ukuran` = d.`nama_ukuran`
			WHERE a.`id_po_detail` = '".$kodeDetail."'
			AND a.tujuan = 'GUDANG'
			AND c.bulan = '".$data[bln_poid]."' 
			AND c.tahun = '".$data[thn_po]."'
			AND d.`kategori` IN ('Arwana','UNO')
			
			UNION ALL
			
			SELECT a.`id_po_detail`, c.nm_customer AS customer, c.qty AS total_target, a.tujuan 
			FROM `tbl_po_detail` a
			JOIN `tbl_customer` b ON a.`daerah` = b.`kode_cabang`
			JOIN `tbl_target_blk` c ON b.id_customer = c.id_customer
			JOIN tbl_ukuran d ON c.`nama_ukuran` = d.`nama_ukuran`
			WHERE a.`id_po_detail` = '".$kodeDetail."'
			AND a.tujuan = 'BLK'
			AND c.bulan = '".$data[bln_poid]."' 
			AND c.tahun = '".$data[thn_po]."'
			AND d.`kategori` IN ('Arwana','UNO')
            AND c.id_customer = '".$data[id_customer]."'
		) AS arwana_uno 
	) AS a LEFT JOIN (
		SELECT id_po_detail, MAX(customer) AS customer, SUM(total_target) AS total_target, tujuan FROM (
			SELECT a.`id_po_detail`, c.nm_cabang AS customer, c.qty AS total_target, a.tujuan 
			FROM `tbl_po_detail` a
			JOIN `tbl_cabang` b ON a.`daerah` = b.`kode_cabang`
			JOIN `tbl_target` c ON b.`nama_cabang` = c.`nm_cabang`
			JOIN tbl_ukuran d ON c.`nama_ukuran` = d.`nama_ukuran`
			WHERE a.`id_po_detail` = '".$kodeDetail."'
			AND a.tujuan = 'GUDANG'
			AND c.bulan = '".$data[bln_poid]."' 
			AND c.tahun = '".$data[thn_po]."'
			AND d.`kategori` IN ('ARNA')
			
			UNION ALL
			
			SELECT a.`id_po_detail`, c.nm_customer AS customer, c.qty AS total_target, a.tujuan 
			FROM `tbl_po_detail` a
			JOIN `tbl_customer` b ON a.`daerah` = b.`kode_cabang`
			JOIN `tbl_target_blk` c ON b.id_customer = c.id_customer
			JOIN tbl_ukuran d ON c.`nama_ukuran` = d.`nama_ukuran`
			WHERE a.`id_po_detail` = '".$kodeDetail."'
			AND a.tujuan = 'BLK'
			AND c.bulan = '".$data[bln_poid]."' 
			AND c.tahun = '".$data[thn_po]."'
			AND d.`kategori` IN ('ARNA')
            AND c.id_customer = '".$data[id_customer]."'
		) AS arna 
	) AS b ON a.id_po_detail = b.id_po_detail LEFT JOIN (
		SELECT id_po_detail, MAX(customer) AS customer, SUM(total_target) AS total_target, tujuan FROM (
			SELECT a.`id_po_detail`, c.nm_cabang AS customer, c.qty AS total_target, a.tujuan 
			FROM `tbl_po_detail` a
			JOIN `tbl_cabang` b ON a.`daerah` = b.`kode_cabang`
			JOIN `tbl_target` c ON b.`nama_cabang` = c.`nm_cabang`
			JOIN tbl_ukuran d ON c.`nama_ukuran` = d.`nama_ukuran`
			WHERE a.`id_po_detail` = '".$kodeDetail."'
			AND a.tujuan = 'GUDANG'
			AND c.bulan = '".$data[bln_poid]."' 
			AND c.tahun = '".$data[thn_po]."'
			AND d.`kategori` IN ('Gloria')
			
			UNION ALL
			
			SELECT a.`id_po_detail`, c.nm_customer AS customer, c.qty AS total_target, a.tujuan 
			FROM `tbl_po_detail` a
			JOIN `tbl_customer` b ON a.`daerah` = b.`kode_cabang`
			JOIN `tbl_target_blk` c ON b.id_customer = c.id_customer
			JOIN tbl_ukuran d ON c.`nama_ukuran` = d.`nama_ukuran`
			WHERE a.`id_po_detail` = '".$kodeDetail."'
			AND a.tujuan = 'BLK'
			AND c.bulan = '".$data[bln_poid]."' 
			AND c.tahun = '".$data[thn_po]."'
			AND d.`kategori` IN ('Gloria')
            AND c.id_customer = '".$data[id_customer]."'
		) AS gloria
	) AS c ON a.id_po_detail = c.id_po_detail
	WHERE a.id_po_detail IS NOT NULL
	GROUP BY a.id_po_detail
) AS g ON a.id_po_detail = g.id_po_detail");

$data_total = mysqli_fetch_array($query_total);

?>

<script type="text/javascript" src="<?php echo $BaseUrl; ?>/themes/jquery.js"></script>
<script type="text/javascript" src="<?php echo $BaseUrl; ?>/themes/jquery-1.2.3.js"></script>
<script type="text/javascript">
$(document).ready(function() {
  // Hapus atau komentari event handler #myForm yang lama karena akan diganti dengan modal
  /*
  $('#myForm').click(function() {
    $.ajax({
      type: 'POST',
      url: $(this).attr('action'),
      data: $(this).serialize(),
      beforeSend: function(){
        $("#loader").show();
       },
      success: function(data) {
        $('#result').html(data);
      },
      complete:function(data){
        $("#loader").hide();
       }
    })
    return false;
  });
  */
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
            <div class="col-md-4">
                <?php if($_GET['ver'] == 'old') { ?>
                    <p><a href="po&edit=<?php echo $data['id_forecast']; ?>&token=75cc41e32087882305e1b1f750f0aa07.php" class="btn btn-lg btn-block btn-flat btn-warning"><i class="fa fa-backward"></i> Kembali</a></p> 
                <?php } else { ?>
                    <p><a href="master-realisasi-admin&detail=<?php echo $data['id_forecast']; ?>&area=<?php echo $data['nama_cabang']; ?>&tujuan=<?php echo $data['tujuan']; ?>&token=75cc41e32087882305e1b1f750f0aa07.php" class="btn btn-lg btn-block btn-flat btn-warning"><i class="fa fa-backward"></i> Kembali</a></p>
                <?php } ?>
            </div>
            <div class="col-md-4">
                <?php if(mysqli_num_rows($query_list) > 0) {?>
                    <button type="button" name="generate" class="btn btn-lg btn-block btn-flat" style="background:grey;color:#fff;cursor:not-allowed"><i class="fa fa-refresh"></i> Generate Motif</button>
                    <input type="hidden" name="id_po_detail" id="detailId" value="<?php echo $data['id_po_detail']; ?>">
                    <input type="hidden" name="user_created" id="detailUser" value="<?php echo $data['user_created']; ?>">
                <?php } else { ?>
                    <form action="<?php echo $BaseUrl.'/po&polist=true&token='.$token.'.php';?>" method="POST" id="myForm">
                        <input type="hidden" name="id_po" value="<?php echo $data['id_po']; ?>">
                        <input type="hidden" name="id_po_detail" id="detailId" value="<?php echo $data['id_po_detail']; ?>">
                        <input type="hidden" name="user_created" id="detailUser" value="<?php echo $data['user_created']; ?>">
                        <input type="hidden" name="bln_po" value="<?php echo $data['bln_po']; ?>">
                        <input type="hidden" name="thn_po" value="<?php echo $data['thn_po']; ?>">
                        <button type="button" name="generate" id="btnGenerateMotif" class="btn btn-lg btn-block btn-flat btn-success"><i class="fa fa-refresh"></i> Generate Motif</button>
                    </form>
                <?php } ?>
            </div>
            
            <div class="col-md-4">
                <p><a href="po&pilihsj=<?php echo $data['id_po']; ?>&detId=<?php echo $data['id_po_detail']; ?>&token=75cc41e32087882305e1b1f750f0aa07.php" class="btn btn-lg btn-block btn-flat btn-primary"><i class="fa fa-check-square"></i> Realisasi</a></p>
            </div>
        </div>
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
                        <div class="row">
                            <div class="col-md-6">
                                <table class="table table-striped">
                                    <tr>
                                        <td style="width:150px;font-weight:bold">Total Forecast</td>
                                        <td> : <?php echo rupiah($data_total["jmlForecast"]); ?></td>
                                    </tr>
                                    <tr>
                                        <td style="width:150px;font-weight:bold">Total Target</td>
                                        <td> : <?php echo rupiah($data_total["total_target"]); ?></td>
                                    </tr>
                                    <tr>
                                        <td style="width:150px;font-weight:bold">Target Arwana & UNO</td>
                                        <td> : <?php echo rupiah($data_total["target_arwana_uno"]); ?></td>
                                    </tr>
                                    <tr>
                                        <td style="width:150px;font-weight:bold">Target ARNA</td>
                                        <td> : <?php echo rupiah($data_total["target_arna"]); ?></td>
                                    </tr>
                                    <tr>
                                        <td style="width:150px;font-weight:bold">Target Gloria</td>
                                        <td> : <?php echo rupiah($data_total["target_gloria"]); ?></td>
                                    </tr>
                                </table>                                    
                            </div>
                            <div class="col-md-6">
                                <table class="table table-striped">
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
                        <div class="row">
                            <div class="col-md-12">
                                <div class="box box-danger">
                                    <div class="box-header with-border" style="padding:7px;color:red;font-weight:bold">
                                        <h3 class="box-title"><b>Perhatian</b> (Motif berikut ini belum ada PO)</h3>
                                        <div class="box-tools pull-right">
                                            <button class="btn btn-box-tool" data-widget="collapse"><i class="fa fa-minus"></i>
                                            </button>
                                        </div>
                                    </div>
                                    <div class="box-body" style="float:right">
                                    <?php                                                
                                            $query_m = mysqli_query($con, "SELECT DISTINCT a.plant, a.motif, a.warna, b.motif AS remind, b.warna AS colors, a.id_po_detail, a.exp, a.eco FROM(SELECT DISTINCT a.plant, a.motif, a.warna, a.id_po_detail, a.exp, a.eco 
FROM tbl_po_realisasi a WHERE a.id_po_detail = '$kodeDetail') AS a LEFT JOIN (SELECT DISTINCT b.plant, b.motif, b.warna, b.id_po_detail 
FROM tbl_po_transaksi b WHERE b.id_po_detail = '$kodeDetail') b ON a.motif = b.motif AND a.warna = b.warna AND a.plant = b.plant");
                                            $no=1;
                                            if(mysqli_num_rows($query_m) > 0) {
                                                while($data_m=mysqli_fetch_array($query_m)) {
                                                    if($data_m['exp'] !== '0') { 
                                                        $cek_motif = mysqli_query($con, "SELECT * FROM tbl_po_transaksi WHERE id_po_detail = '$kodeDetail' AND motif = '$data_m[motif]' AND warna = '$data_m[warna]' AND plant = '$data_m[plant]' AND kwalitas = 'Exp'");
                                                        if(mysqli_num_rows($cek_motif) < 1) {                                                            
                                                            echo '<b>'.$no++.'. '.$data_m['plant'].' | '.$data_m['motif'].' | Exp | '.$data_m['warna'].'</b><br>';
                                                        }
                                                    }
                                                    
                                                    if($data_m['eco'] !== '0') {
                                                        $cek_motif2 = mysqli_query($con, "SELECT * FROM tbl_po_transaksi WHERE id_po_detail = '$kodeDetail' AND motif = '$data_m[motif]' AND warna = '$data_m[warna]' AND plant = '$data_m[plant]' AND kwalitas = 'Eco'");
                                                        if(mysqli_num_rows($cek_motif2) < 1) {                                                            
                                                            echo '<b>'.$no++.'. '.$data_m['plant'].' | '.$data_m['motif'].' | Eco | '.$data_m['warna'].'</b><br>';
                                                        }
                                                    }
                                                }
                                            } else {
                                                echo 'Tidak ada data';
                                            }
                                        ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- result -->
                <?php
                    $query_po_cek = mysqli_query($con, "SELECT * FROM tbl_po_transaksi WHERE id_po_detail = '$data[id_po_detail]' ORDER BY plant ASC");

                    if(mysqli_num_rows($query_po_cek) > 0) {
                        echo '<div class="row">
                            <div class="col-md-12 p-3">
                            <form method="post" id="update_form">
                                <section class="content">';
                                    if($_SESSION["role"]== 'MKT' || $_SESSION['role'] == 'ANALYST') {
                                        echo'<a href="#" class="btn btn-sm btn-flat bg-grey" style="color:grey;border:1px solid grey;cursor:no-drop"><i class="fa fa-pluus-circle"></i> Tambah Motif PO</a>&nbsp;';
                            
                                        echo'<a href="#" class="btn btn-sm btn-flat bg-grey" style="color:grey;border:1px solid grey;cursor:no-drop"><i class="fa fa-save"></i> Simpan Forecast</a>';
                                    } else {
                                        echo '<button type="button" class="btn btn-sm bg-green" data-toggle="modal" data-target="#tambah-master"><i class="fa fa-plus-circle"></i> Tambah Motif PO</button>
                                        <button type="button" class="btn btn-sm btn-info" id="btnCekDuplikasi" style="margin-left:5px"><i class="fa fa-copy"></i> Cek Duplikasi Motif</button>
                                        <button type="submit" name="multiple_update" id="multiple_update" class="btn_simpan_forecast btn btn-danger btn-sm" style="margin-left:5px">
                                        <i class="fa fa-save"></i> Simpan Forecast</button>';
                                    }
                                        
                                    echo '<br><br>
                                    <div>
                                        <div class="card">
                                            <div class="table-nowrap">
                                                <div class="overflow-auto">
                                                    <table id="example-child" class="table table-condensed table-striped table-responsive table-bordered wrap">
                                                        <thead>
                                                            <tr>
                                                                <th></th>
                                                                <th>No</th>
                                                                <th width="200" style="text-align:center"><i class="fa fa-trash-o"></i></th>
                                                                <th>Status</th>
                                                                <th>Ket Status</th>
                                                                <th>Plant</th>
                                                                <th>Motif</th>
                                                                <th>Kwalitas</th>
                                                                <th>Warna</th>
                                                                <th>Ukuran</th>
                                                                <th>Tipe</th>
                                                                <th>PO (Dus)</th>
                                                                <th>PO (M<sup>2</sup>)</th>
                                                                <th>Real (Dus)</th>
                                                                <th>Real (M<sup>2</sup>)</th>
                                                                <th>OS (Dus)</th>
                                                                <th>Available</th>
                                                                <th>Produksi</th>
                                                                <th>Switching</th>
                                                                <th>No PO</th>
                                                             </tr>
                                                        </thead>
                                                        <tbody></tbody>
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

<!-- Modal Cek Duplikasi Motif -->
<div class="modal fade" id="modalCekDuplikasi" tabindex="-1" role="dialog" aria-labelledby="modalCekDuplikasiLabel">
  <div class="modal-dialog modal-lg" role="document" style="width: 90%; max-width: 1300px;">
    <div class="modal-content" style="border-radius: 16px;">
      <div class="modal-header" style="background: linear-gradient(135deg, #ff9800 0%, #f57c00 100%); border-radius: 16px 16px 0 0; padding: 20px 24px;">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close" style="color: white; opacity: 0.9;">
          <span aria-hidden="true">&times;</span>
        </button>
        <h4 class="modal-title" style="color: white; font-weight: 600;">
          <i class="fa fa-copy" style="margin-right: 10px;"></i> Daftar Motif yang Muncul di Lebih dari 1 Plant
        </h4>
      </div>
      <div class="modal-body" style="padding: 20px;">
        <div class="alert alert-info">
          <i class="fa fa-info-circle"></i> Berikut adalah motif yang terdaftar di <b>lebih dari satu plant</b> untuk customer ini:
        </div>
        <div class="table-responsive" id="duplikasiTableContainer" style="max-height: 500px; overflow-y: auto;">
          <table class="table table-bordered table-striped table-hover" id="tableDuplikasi" style="font-size: 13px;">
            <thead style="background-color: #f8f9fa; position: sticky; top: 0; z-index: 10;">
              <tr>
                <th rowspan="2">No</th>
                <th rowspan="2">Motif</th>
                <th rowspan="2">Warna</th>
                <th rowspan="2">Kualitas</th>
                <th rowspan="2">Plant</th>
                <th colspan="4" style="text-align:center">PO</th>
              </tr>
              <tr style="background-color: #e9ecef;">
                <th style="text-align:center">Jumlah PO</th>
                <th style="text-align:center">Volume (Dus)</th>
                <th style="text-align:center">Volume (M²)</th>
              <tr>
            </thead>
            <tbody>
              <?php
              // Query untuk mengambil motif yang muncul di lebih dari 1 plant dengan detail per plant
              $query_duplikasi = mysqli_query($con, "
                SELECT 
                  a.motif, 
                  a.warna, 
                  a.kwalitas,
                  a.plant,
                  a.ukuran,
                  COUNT(DISTINCT b.id_po_transaksi_detail) as jumlah_po,
                  COALESCE(SUM(b.jml_po), 0) as total_po_dus,
                  COALESCE(SUM(b.jml_po_meter), 0) as total_po_meter
                FROM tbl_po_transaksi a
                LEFT JOIN tbl_po_transaksi_detail b ON a.id_po_transaksi = b.id_po_transaksi
                WHERE a.id_po_detail = '$kodeDetail'
                GROUP BY a.motif, a.warna, a.kwalitas, a.plant, a.ukuran
              ");
              
              // Array untuk mengelompokkan data per motif
              $motif_data = [];
              while($row = mysqli_fetch_array($query_duplikasi)) {
                $key = $row['motif'] . '|' . $row['warna'] . '|' . $row['kwalitas'];
                if(!isset($motif_data[$key])) {
                  $motif_data[$key] = [
                    'motif' => $row['motif'],
                    'warna' => $row['warna'],
                    'kwalitas' => $row['kwalitas'],
                    'plants' => []
                  ];
                }
                
                // Cek apakah plant sudah ada
                $plant_exists = false;
                foreach($motif_data[$key]['plants'] as &$plant) {
                  if($plant['plant'] == $row['plant']) {
                    $plant['jumlah_po'] += $row['jumlah_po'];
                    $plant['total_po_dus'] += $row['total_po_dus'];
                    $plant['total_po_meter'] += $row['total_po_meter'];
                    $plant_exists = true;
                    break;
                  }
                }
                
                if(!$plant_exists) {
                  $motif_data[$key]['plants'][] = [
                    'plant' => $row['plant'],
                    'jumlah_po' => $row['jumlah_po'],
                    'total_po_dus' => $row['total_po_dus'],
                    'total_po_meter' => $row['total_po_meter']
                  ];
                }
              }
              
              // Filter hanya yang memiliki lebih dari 1 plant
              $filtered_data = array_filter($motif_data, function($item) {
                return count($item['plants']) > 1;
              });
              
              if(count($filtered_data) > 0) {
                $no = 1;
                foreach($filtered_data as $motif) {
                  $rowspan = count($motif['plants']);
                  $first = true;
                  
                  foreach($motif['plants'] as $idx => $plant_detail) {
                    echo '<tr>';
                    if($first) {
                      echo '<td rowspan="'.$rowspan.'" style="vertical-align:middle; background-color:#fff3e0; text-align:center;"><b>'.$no++.'</b></td>';
                      echo '<td rowspan="'.$rowspan.'" style="vertical-align:middle; background-color:#fff3e0;"><b>'.$motif['motif'].'</b></b></td>';
                      echo '<td rowspan="'.$rowspan.'" style="vertical-align:middle; background-color:#fff3e0;">'.$motif['warna'].'</b></td>';
                      echo '<td rowspan="'.$rowspan.'" style="vertical-align:middle; background-color:#fff3e0;"><span class="label label-default">'.$motif['kwalitas'].'</span></b></td>';
                      $first = false;
                    }
                    
                    echo '<td><span class="label label-primary" style="background-color:#3c8dbc;">'.$plant_detail['plant'].'</span></td>';
                    echo '<td style="text-align:center;">'.number_format($plant_detail['jumlah_po'], 0, ',', '.').'</b></td>';
                    echo '<td style="text-align:right;">'.number_format($plant_detail['total_po_dus'], 0, ',', '.').'</b></b></td>';
                    echo '<td style="text-align:right;">'.number_format($plant_detail['total_po_meter'], 0, ',', '.').'</b> </b></td>';
                    echo '</tr>';
                  }
                }
              } else {
                echo '<tr><td colspan="8" class="text-center">Tidak ada motif yang terdaftar di lebih dari 1 plant</b></td></tr>';
              }
              ?>
            </tbody>
            <?php
            // Hitung total keseluruhan dalam Dus dan M2
            $query_total_all = mysqli_query($con, "
              SELECT 
                a.motif, 
                a.warna, 
                a.kwalitas,
                a.plant,
                COALESCE(SUM(b.jml_po), 0) as total_po_dus,
                COALESCE(SUM(b.jml_po_meter), 0) as total_po_meter
              FROM tbl_po_transaksi a
              LEFT JOIN tbl_po_transaksi_detail b ON a.id_po_transaksi = b.id_po_transaksi
              WHERE a.id_po_detail = '$kodeDetail'
              GROUP BY a.motif, a.warna, a.kwalitas, a.plant
            ");
            
            $grand_total_dus = 0;
            $grand_total_meter = 0;
            $motif_groups = [];
            while($row = mysqli_fetch_array($query_total_all)) {
              $key = $row['motif'] . '|' . $row['warna'] . '|' . $row['kwalitas'];
              if(!isset($motif_groups[$key])) {
                $motif_groups[$key] = ['dus' => 0, 'meter' => 0];
              }
              $motif_groups[$key]['dus'] += $row['total_po_dus'];
              $motif_groups[$key]['meter'] += $row['total_po_meter'];
            }
            
            foreach($motif_groups as $key => $total) {
              if($total['dus'] > 0) {
                $grand_total_dus += $total['dus'];
                $grand_total_meter += $total['meter'];
              }
            }
            ?>
            <tfoot style="background-color: #f5f5f5; font-weight: bold;">
              <tr>
                <td colspan="6" style="text-align:right; font-size:14px;"><b>GRAND TOTAL</b></td>
                <td style="text-align:right; font-size:14px; background-color:#ff9800; color:white;"><b><?php echo number_format($grand_total_dus, 0, ',', '.'); ?> Dus</b></td>
                <td style="text-align:right; font-size:14px; background-color:#4caf50; color:white;"><b><?php echo number_format($grand_total_meter, 0, ',', '.'); ?> M²</b></td>
              </tr>
            </tfoot>
          </table>
        </div>
        
        <!-- Summary Card -->
        <div class="row" style="margin-top: 20px;">
          <div class="col-md-3">
            <div class="small-box bg-yellow" style="border-radius: 10px;">
              <div class="inner">
                <h3><?php echo count($filtered_data); ?></h3>
                <p>Jumlah Motif Duplikasi</p>
              </div>
              <div class="icon">
                <i class="fa fa-copy"></i>
              </div>
            </div>
          </div>
          <div class="col-md-3">
            <div class="small-box bg-green" style="border-radius: 10px;">
              <div class="inner">
                <h3><?php 
                  $total_plants_affected = 0;
                  foreach($filtered_data as $motif) {
                    $total_plants_affected += count($motif['plants']);
                  }
                  echo $total_plants_affected;
                ?></h3>
                <p>Total Plant Terlibat</p>
              </div>
              <div class="icon">
                <i class="fa fa-building"></i>
              </div>
            </div>
          </div>
          <div class="col-md-3">
            <div class="small-box bg-red" style="border-radius: 10px;">
              <div class="inner">
                <h3><?php echo number_format($grand_total_dus, 0, ',', '.'); ?></h3>
                <p>Total Volume (Dus)</p>
              </div>
              <div class="icon">
                <i class="fa fa-cubes"></i>
              </div>
            </div>
          </div>
          <div class="col-md-3">
            <div class="small-box bg-blue" style="border-radius: 10px; background-color: #2196f3 !important;">
              <div class="inner">
                <h3><?php echo number_format($grand_total_meter, 0, ',', '.'); ?></h3>
                <p>Total Volume (M²)</p>
              </div>
              <div class="icon">
                <i class="fa fa-arrows-alt"></i>
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="modal-footer" style="border-top: 1px solid #e9ecef; padding: 16px 24px;">
        <button type="button" class="btn btn-default" data-dismiss="modal">
          <i class="fa fa-times"></i> Tutup
        </button>
      </div>
    </div>
  </div>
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
                                    <?php
                                    echo '<option value="">-- Pilih Plant --</option>';
                                    $plants = $database->tampilPlant($con);
                                    foreach($plants as $plant) {
                                        echo '<option value="'.$plant['nama_plant'].'">'.ucwords($plant['nama_plant']).'</option>';
                                    }
                                    ?>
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
                            <div class="col-md-12" style="margin-bottom:10px" >
                                <label for="exampleInputEmail1">Kwalitas</label>
                                <select name="kwalitas" class='form-control'>
                                    <option value="Exp">Exp</option>
                                    <option value="Eco">Eco</option>
                                </select>
                            </div>
                            <div class="col-md-12" style="margin-bottom:10px" >
                                <label for="exampleInputEmail1">Status Barang</label>
                                <select name="status_barang" class='form-control'>
                                    <option value="Ready">Ready</option>
                                    <option value="Tidak Produksi">Tidak Produksi</option>
                                    <option value="Tidak ada Stok">Tidak ada Stok</option>
                                    <option value="Rencana Produksi">Rencana Produksi</option>
                                    <option value="Lewat Jadwal Produksi">Lewat Jadwal Produksi</option>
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

<!-- Modal Generate Motif - Modern & Large -->
<div class="modal fade" id="modalGenerateMotif" tabindex="-1" role="dialog" aria-labelledby="modalGenerateMotifLabel">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content" style="border-radius: 16px; box-shadow: 0 20px 35px -8px rgba(0,0,0,0.2); border: none;">
      <div class="modal-header" style="border-bottom: 1px solid #e9ecef; background: linear-gradient(135deg, #00050b 0%, #212f88 100%); border-radius: 16px 16px 0 0; padding: 20px 24px;">
        <button type="button" class="close" data-dismiss="modal" aria-label="Close" style="color: white; opacity: 0.9;">
          <span aria-hidden="true">&times;</span>
        </button>
        <h4 class="modal-title" id="modalGenerateMotifLabel" style="color: white; font-weight: 600; font-size: 1.5rem;">
          <i class="fa fa-magic" style="margin-right: 10px;"></i> Generate Motif
        </h4>
      </div>
      <div class="modal-body" style="padding: 30px 28px; background: #fff;">
        <form id="formGenerateOptions">
          <div class="form-group" style="margin-bottom: 28px;">
            <label style="font-weight: 600; font-size: 1.5rem; color: #2c3e50; display: block; margin-bottom: 15px;">
              <i class="fa fa-history" style="margin-right: 8px; color: #28a745;"></i> Ambil Outstanding PO sebelumnya?
            </label>
            <div style="display: flex; gap: 30px;">
              <label class="radio-inline" style="cursor: pointer; background: #f8f9fa; padding: 10px 24px; border-radius: 40px; transition: all 0.2s;">
                <input type="radio" name="ambil_po_sebelumnya" value="ya" checked style="margin-right: 8px;"> Ya
              </label>
              <label class="radio-inline" style="cursor: pointer; background: #f8f9fa; padding: 10px 24px; border-radius: 40px; transition: all 0.2s;">
                <input type="radio" name="ambil_po_sebelumnya" value="tidak" style="margin-right: 8px;"> Tidak
              </label>
            </div>
            <small class="form-text text-muted" style="margin-top: 10px;">Pilih "Ya" untuk mengambil motif dari Outstanding PO periode sebelumnya (bulan/tahun lalu)</small>
          </div>

          <div class="form-group" style="margin-bottom: 20px;">
            <label style="font-weight: 600; font-size: 1.5rem; color: #2c3e50; display: block; margin-bottom: 15px;">
              <i class="fa fa-filter" style="margin-right: 8px; color: #28a745;"></i> Filter jumlah Outstanding PO
            </label>
            <div style="display: flex; gap: 30px;">
              <label class="radio-inline" style="cursor: pointer; background: #f8f9fa; padding: 10px 24px; border-radius: 40px;">
                <input type="radio" name="filter_po" value=">0" checked style="margin-right: 8px;"> > 0 (Semua)
              </label>
              <label class="radio-inline" style="cursor: pointer; background: #f8f9fa; padding: 10px 24px; border-radius: 40px;">
                <input type="radio" name="filter_po" value=">=40" style="margin-right: 8px;"> ≥ 40 (Minimal 40 dus)
              </label>
            </div>
            <small class="form-text text-muted" style="margin-top: 10px;">Filter motif berdasarkan total PO yang tercatat</small>
          </div>
        </form>

        <!-- Preview info tambahan (opsional) -->
        <div class="alert alert-info" style="margin-top: 20px; border-radius: 12px; background: #e8f4fd; border-left: 4px solid #17a2b8;">
          <i class="fa fa-info-circle"></i> <strong>Informasi</strong><br>
          Proses generate akan menambahkan motif ke dalam daftar PO saat ini berdasarkan pilihan Anda.
        </div>
      </div>
      <div class="modal-footer" style="border-top: 1px solid #e9ecef; padding: 16px 24px;">
        <button type="button" class="btn btn-outline-secondary" data-dismiss="modal" style="border-radius: 40px; padding: 8px 24px;">
          <i class="fa fa-times"></i> Batal
        </button>
        <button type="button" id="confirmGenerate" class="btn btn-success" style="border-radius: 40px; padding: 8px 28px; background: linear-gradient(135deg, #28a745 0%, #1e7e34 100%); border: none; font-weight: 600;">
          <i class="fa fa-check-circle"></i> Proses Generate
        </button>
      </div>
    </div>
  </div>
</div>

<!-- Edit Transaksi Modal -->
<div class="modal fade" id="edit_modal">
    <div class="modal-dialog modal-md">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span></button>
                <h4 class="modal-title"><i class="fa fa-edit"></i> Edit Rencana Produksi / Motif</h4>
            </div>
            <div class="modal-body">
                <form role="form" action="" method="POST" enctype="multipart/form-data">    
                    <div class="box-body">
                        <div class="hasil-data"></div>
                    </div>
                    <div class="box-footer">
                        <button type="submit" name="edit-master" class="btn btn-md btn-danger"><i class="fa fa-edit"></i> Simpan</button>
                    </div>
                </form>
            </div>
        </div>
        <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
</div>
<!-- /.modal -->

<!-- Edit Transaksi Modal -->
<div class="modal fade" id="edit_modal_transaksi">
    <div class="modal-dialog modal-md">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span></button>
                <h4 class="modal-title"><i class="fa fa-edit"></i> Edit PO Barang / Motif</h4>
            </div>
            <div class="modal-body">
                <form role="form" action="" method="POST" enctype="multipart/form-data">    
                    <div class="box-body">
                        <div class="hasil-data"></div>
                    </div>
                    <div class="box-footer">
                        <button type="submit" name="edit-master2" class="btn btn-md btn-danger"><i class="fa fa-edit"></i> Simpan</button>
                    </div>
                </form>
            </div>
        </div>
        <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
</div>
<!-- /.modal -->

<div class="modal fade" id="my_modal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                <h4 class="modal-title" id="myModalLabel">Detail Realisasi</h4>
            </div>
            <div class="modal-body">
                <div class="table-nowrap">
                    <div class="overflow-auto">
                        <table id="example3" class="table table-condensed table-striped table-responsive table-bordered nowrap">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Nmr SJ</th>
                                    <th>Motif</th>
                                    <th>Warna</th>
                                    <th>Exp</th>
                                    <th>Eco</th>
                                    <th>Total</th>
                                    <th>Switching</th>
                                 </tr>
                            </thead>
                            <tbody>
                            <?php
                                $query_real = mysqli_query($con,"SELECT * FROM tbl_po_realisasi WHERE id_po = '$kode' AND id_po_detail='$kodeDetail' ORDER BY motif ASC");
                                $no=1;
                                $tot=0;
                                while($data_real=mysqli_fetch_array($query_real)) {
                                    echo '<tr>';
                                    echo '<td>'.$no++.''.'</td>';
                                    echo '<td>'.$data_real['nmr_sj'].''.'</td>';
                                    echo '<td>'.$data_real['motif'].''.'</td>';
                                    echo '<td>'.$data_real['warna'].''.'</td>';
                                    echo '<td>'.rupiah($data_real['exp']).''.'</td>';
                                    echo '<td>'.rupiah($data_real['eco']).''.'</td>';
                                    echo '<td>'.rupiah($data_real['total']).''.'</td>';
                                    echo '<td>'.$data_real['switching'].''.'</td>';
                                    echo '</tr>';
                                    $tot += $data_real['total'];
                                }
                            ?>
                            </tbody>
                         </table>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">OK</button>
            </div>
        </div>
    </div>
</div>


<!-- Loader Global untuk Generate Motif -->
<div id="globalLoader" style="position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.6); z-index: 10000; display: none; justify-content: center; align-items: center; flex-direction: column;">
    <div style="background: #f1f1f1; padding: 30px 40px; border-radius: 16px; text-align: center; box-shadow: 0 20px 35px -8px rgba(0,0,0,0.3); min-width: 280px;">
        <!-- Ganti dengan gambar loader Anda -->
        <img src="<?php echo $BaseUrl; ?>/reload.gif" width="70px" style="margin-bottom: 20px;">
        <h4 style="margin: 0 0 8px; color: #2c3e50; font-weight: 600;">Sedang memproses...</h4>
        <p style="margin: 0; color: #6c757d;">Generate motif PO, mohon tunggu.</p>
    </div>
</div>

<!-- CSS untuk Status Dropdown -->
<style>
.label-purple { background-color: #8e44ad !important; color: #fff; }
.status-dropdown-wrapper {
    display: inline-block;
    position: relative;
    min-width: 120px;
}
.status-select {
    display: none;
    min-width: 120px;
    padding: 2px 5px !important;
    height: 28px !important;
    font-size: 12px !important;
    border-radius: 4px;
    border: 1px solid #d2d6de;
}
.status-select:focus {
    border-color: #3c8dbc;
    outline: none;
    box-shadow: 0 0 5px rgba(60, 141, 188, 0.3);
}
.status-label {
    cursor: pointer;
    display: inline-block;
    padding: 3px 10px;
    font-size: 12px;
    font-weight: bold;
}
.status-label:hover {
    opacity: 0.8;
    transform: scale(1.02);
    transition: all 0.2s;
}
.status-label.label-success {
    background-color: #5cb85c;
    color: white;
}
.status-label.label-warning {
    background-color: #f0ad4e;
    color: white;
}
.status-label.label-danger {
    background-color: #d9534f;
    color: white;
}
.status-label.label-default {
    background-color: #777;
    color: white;
}

/* CSS untuk Keterangan Status */
.keterangan-wrapper {
    display: inline-block;
    position: relative;
    width: 100%;
    cursor: pointer; /* Tambahkan cursor pointer untuk seluruh area */
    padding: 2px 0; /* Tambahkan padding agar area lebih besar */
    min-height: 30px; /* Tambahkan min-height */
}
.keterangan-wrapper:hover {
    background-color: #f5f5f5; /* Efek hover seluruh area */
    border-radius: 3px;
}
.keterangan-input {
    min-width: 150px;
    padding: 2px 5px !important;
    height: 28px !important;
    font-size: 12px !important;
    border-radius: 4px;
    border: 1px solid #3c8dbc;
    background-color: white;
    width: 100%;
    display: none; /* Hidden by default */
}
.keterangan-input:focus {
    border-color: #3c8dbc;
    outline: none;
    box-shadow: 0 0 5px rgba(60, 141, 188, 0.3);
}
.keterangan-label {
    display: inline-block;
    padding: 3px 8px;
    font-size: 12px;
    min-height: 24px;
    width: 100%;
    text-align: left;
    border-radius: 3px;
    background-color: transparent;
    border: 1px solid transparent;
    transition: all 0.2s ease;
}
.keterangan-label:hover {
    background-color: transparent; /* Hapus background hover di label */
}
.keterangan-label.empty {
    color: #999;
    font-style: italic;
}
</style>

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
<script>
    const formatRupiah = (money) => {
        return new Intl.NumberFormat('id-ID', { 
            maximumFractionDigits: 0 
        }).format(money);
    };

    function format ( d ) {
        // // `d` is the original data object for the row
        console.log(d.childed);

        var trs=''; //just a variable to construct
        // $.each($(d.childed),function(key,value){
        for (var i = 0; i < d.childed.length; i++) {
            trs+='<tr><td width="5%"><center><i class="fa fa-chevron-right"></i></center></td><td style="color:red">'+d.childed[i].tgl_po+'</td><td style="color:red">'+d.childed[i].no_po+'</td><td style="color:red">'+formatRupiah(d.childed[i].jml_po_child)+'</td><td style="color:red">'+formatRupiah(d.childed[i].jml_po_meter_child)+'</td><td style="color:red">'+formatRupiah(d.childed[i].harga_child)+'</td><td style="color:red">'+d.childed[i].periode_child+'</td><td style="color:red">'+d.childed[i].ket_child+'</td><td>';
            if(d.childed[i].role == 'MKT' || d.childed[i].role == 'ANALYST') {
                trs+='<center><a href="#" style="color:grey;cursor:no-drop;"><i class="fa fa-trash-o"></i></a></center>';
            } else {
                trs+='<center><a href="#edit_modal_transaksi" class="btn btn-success btn-xs rounded-circle" data-id="'+d.childed[i].id_po_transaksi_detail+'" data-toggle="modal" style="border-radius: 60%;"><i class="fa fa-edit"></i></a> &nbsp;&nbsp; <a href="hapus.php?poId='+d.childed[i].id_po+'&podetId='+d.childed[i].id_po_detail+'&transId='+d.childed[i].id_po_transaksi_detail+'" class="btn btn-danger btn-xs rounded-circle" onclick="return confirm(\'Apakah Anda yakin menghapus data ini ?\');" style="border-radius: 60%;"><i class="fa fa-trash-o"></i></a></center>';
            }
            
            trs+='</td></tr>';
            //loop through each product and append it to trs and am hoping that number of price 
            //values in array will be equal to number of products

            var trId = d.childed[i].id_po_transaksi;
            var role = d.childed[i].role;
            var motif = d.childed[i].motif_child;
            var warna = d.childed[i].warna_child;
            var ukuran = d.childed[i].ukuran_child;
            var tipe = d.childed[i].tipe_child;
            var kwalitas = d.childed[i].kwalitas_child;
        }

        //`d` is the original data object for the row
        var trs2 = '';
        var data_bulan = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
        var bulanSekarang = data_bulan[new Date().getMonth()]; // bulan berjalan (0-11)
        trs2 = '<table id="#example3" class="table table-condensed table-striped table-responsive table-bordered wrap" cellpadding="5" cellspacing="0" border="0" style="padding-left:50px;">'+
            '<thead>'+
                '<tr>'+
                    '<th>';
                    if(role=='MKT' || role =='ANALYST'){
                        trs2 += '<center><a href="#" style="color:grey;cursor:no-drop"><i class="fa fa-plus-circle"></i></a></center>';
                    } else {
                        trs2 += '<center><a href="" data-toggle="modal" data-target="#tambah-master-barang'+trId+'"><i class="fa fa-plus-circle"></i></a></center>';
                    }
                    
                    trs2 +='</th>'+
                    '<th style="color:green;font-weight:bold">Tgl PO</th>'+
                    '<th style="color:green;font-weight:bold">No PO</th>'+
                    '<th style="color:green;font-weight:bold">PO (Dus)</th>'+
                    '<th style="color:green;font-weight:bold">PO (M<sup>2</sup>)</th>'+
                    '<th style="color:green;font-weight:bold">HARRGA</th>'+
                    '<th style="color:green;font-weight:bold">PERIODE PO</th>'+
                    '<th style="color:green;font-weight:bold">KETERANGAN</th>'+
                    '<th></th>'+
                '</tr>'+
            '</thead>'+
            '<tbody>'; 
            return ''
                + trs2 +''+trs +
            '</tbody></table>\
            <div class="modal fade" id="tambah-master-barang'+trId+'">\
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
                                        <div class="col-md-3" style="margin-bottom:10px" >\
                                            <input type="text" value="'+ motif +'" class="form-control" readonly>\
                                        </div>\
                                        <div class="col-md-1" style="margin-bottom:10px" >\
                                            <input type="text" value="'+ kwalitas +'" class="form-control" readonly>\
                                        </div>\
                                        <div class="col-md-2" style="margin-bottom:10px" >\
                                            <input type="text" value="'+ warna +'" class="form-control" readonly>\
                                        </div>\
                                        <div class="col-md-2" style="margin-bottom:10px" >\
                                            <input type="text" value="'+ ukuran +'" class="form-control" readonly>\
                                        </div>\
                                        <div class="col-md-2" style="margin-bottom:10px" >\
                                            <input type="text" value="'+ tipe +'" class="form-control" readonly>\
                                        </div>\
                                        <div class="col-md-12" style="margin-bottom:10px" >\
                                            <label for="exampleInputEmail1">Tgl PO</label>\
                                            <input type="hidden" name="id_po_transaksi" id="potransId" value="'+trId+'" class="form-control">\
                                            <input type="date" name="tgl_po" id="potglId" class="form-control" autocomplete="off" style="width:100%">\
                                        </div>\
                                        <div class="col-md-12" style="margin-bottom:10px" >\
                                            <label for="exampleInputEmail1">No PO</label>\
                                            <input type="text" name="no_po" id="nopoId" class="form-control" autocomplete="off" style="width:100%">\
                                        </div>\
                                        <div class="col-md-12" style="margin-bottom:10px" >\
                                            <label for="exampleInputEmail1">Jml PO</label>\
                                            <input type="text" name="jml_po" id="pojmlId" class="form-control money" autocomplete="off" style="width:100%">\
                                        </div>\
                                        <div class="col-md-12" style="margin-bottom:10px" >\
                                            <label for="exampleInputEmail1">Harga</label>\
                                            <input type="text" name="harga" id="harga" class="form-control money" autocomplete="off" style="width:100%">\
                                        </div>\
                                        <div class="col-md-12" style="margin-bottom:10px">\
                                            <label for="exampleInputEmail1">Periode PO</label>\
                                            <select name="periode_po" class="form-control" style="width:100%" required>\
                                                <option value="'+ bulanSekarang +'">'+ bulanSekarang +'</option>\
                                                <option value="">-- Pilih Periode --</option>\
                                                <option value="Januari">Januari</option>\
                                                <option value="Februari">Februari</option>\
                                                <option value="Maret">Maret</option>\
                                                <option value="April">April</option>\
                                                <option value="Mei">Mei</option>\
                                                <option value="Juni">Juni</option>\
                                                <option value="Juli">Juli</option>\
                                                <option value="Agustus">Agustus</option>\
                                                <option value="September">September</option>\
                                                <option value="Oktober">Oktober</option>\
                                                <option value="November">November</option>\
                                                <option value="Desember">Desember</option>\
                                            </select>\
                                        </div>\
                                        <div class="col-md-12" style="margin-bottom:10px" >\
                                            <label for="exampleInputEmail1">Keterangan</label>\
                                            <textarea name="keterangan" class="form-control" style="width:100%"></textarea>\
                                        </div>\
                                    </div>\
                                </div>\
                                <div class="box-footer">\
                                    <button type="submit" name="simpan-master2" class="btn btn-md btn-danger"><i class="fa fa-edit"></i> Simpan</button>\
                                </div>\
                            </form>\
                        </div>\
                    </div>\
                    <!-- /.modal-content -->\
                </div>\
                <!-- /.modal-dialog -->\
            </div><!-- /.modal -->';
    }

    $(document).ready(function() {
        var detailId    = $("#detailId").val();
        var detailUser  = $("#detailUser").val();
        var table       = $('#example-child').DataTable({
            "bAutoWidth": true,
            "ordering": false,
            "searching": true,
            "processing":true,
            "serverSide": true,
            "StateSave": true,
            'serverMethod': 'post',
            'ajax': {'url':'<?php echo $BaseUrl; ?>/po_transaksi_data.php?id='+detailId+'&usr='+detailUser+''},
            'columns': [
                {
                    'className':'details-control',
                    'orderable':false,
                    'data':null,
                    'defaultContent': ''
                },
                { 'data': 'no',"width": '1%' },
                {
                    data: "id_po_transaksi", "data": null,
                    "width": '3%', 
                    "className": 'center',
                    "render": function(data, type, row) {
                        if(row['role'] == 'MKT' || row['role'] == 'ANALYST') {
                            var btn = "<center><a href=\"\" class=\"btn btn-warning btn-xs\" id=\"btnMyTest001\" data-toggle=\"modal\" data-age=\""+row['id_po_transaksi']+"\" data-target=\"#my_modal\"><i class=\"fa fa-eye\"></i></a> &nbsp;&nbsp;<a href=\"#\" style=\"color:grey;cursor:no-drop;\"><i class=\"fa fa-trash-o\"></i></a></center>";
                        } else {
                            var btn = `
                                <div class="text-center">
                                    <a href="" class="btn btn-warning btn-xs"
                                       id="btnMyTest001"
                                       data-toggle="modal"
                                       data-age="${row['id_po_transaksi']}"
                                       data-target="#my_modal">
                                       <i class="fa fa-eye"></i>
                                    </a>
                                
                                    <a href="#edit_modal"
                                       class="btn btn-primary btn-xs"
                                       data-id="${row['id_po_transaksi']}"
                                       data-toggle="modal"
                                       style="margin-top:2px;">
                                       <i class="fa fa-edit"></i>
                                    </a>
                                
                                    <a href="<?php echo $BaseUrl ?>/hapus.php?kd=${row['id_po']}&cust=${row['id_po_detail']}&transId=${row['id_po_transaksi']}"
                                       class="btn btn-danger btn-xs"
                                       style="margin-top:2px;"
                                       onclick="return confirm('Apakah Anda yakin menghapus data ini ?')">
                                       <i class="fa fa-trash-o"></i>
                                    </a>
                                </div>`;
                        }
                        return btn;
                    } 
                },
                { 
                    data: "status_barang", 
                    "data": null, 
                    "orderable": true, 
                    "searchable": true, 
                    "width": '5%', 
                    "className": 'center',
                    "render": function(data, type, row) {
                        var role = row['role'] || '';
                        var id_po_transaksi = row['id_po_transaksi'] || '';
                        
                        // Ambil status dengan benar
                        var currentStatus = 'Ready';
                        if (typeof data === 'object' && data !== null) {
                            currentStatus = data.status_barang || data.value || 'Ready';
                        } else if (typeof data === 'string') {
                            currentStatus = data;
                        } else {
                            currentStatus = 'Ready';
                        }
                        
                        // Pastikan status valid
                        if (currentStatus !== 'Ready' && currentStatus !== 'Tidak Produksi' && currentStatus !== 'Tidak ada Stok' && currentStatus !== 'Rencana Produksi' && currentStatus !== 'Lewat Jadwal Produksi') {
                            currentStatus = 'Ready';
                        }
                        
                        // Tentukan class badge
                        var labelClass = 'label-default';
                        if(currentStatus == 'Ready') labelClass = 'label-success';
                        else if(currentStatus == 'Tidak Produksi') labelClass = 'label-warning';
                        else if(currentStatus == 'Tidak ada Stok') labelClass = 'label-danger';
                        else if(currentStatus == 'Rencana Produksi') labelClass = 'label-info';
                        else if(currentStatus == 'Lewat Jadwal Produksi') labelClass = 'label-purple';

                        // Untuk role lain: tampilkan badge, tapi dengan data attribute untuk double click
                        var html = '<div class="status-dropdown-wrapper">';
                        // Select option (hidden by default)
                        html += '<select class="form-control status-select input-sm" data-id="'+id_po_transaksi+'" style="display:none;min-width:120px;padding:2px 5px;height:28px;font-size:12px;">';
                        var statuses = ['Ready', 'Tidak Produksi', 'Tidak ada Stok', 'Rencana Produksi', 'Lewat Jadwal Produksi'];
                        for(var i = 0; i < statuses.length; i++) {
                            var selected = (statuses[i] == currentStatus) ? 'selected' : '';
                            html += '<option value="'+statuses[i]+'" '+selected+'>'+statuses[i]+'</option>';
                        }
                        html += '</select>';
                        // Badge (visible by default)
                        html += '<span class="status-label label '+labelClass+'" data-id="'+id_po_transaksi+'">'+currentStatus+'</span>';
                        html += '</div>';
                        return html;
                    } 
                },
                { 
                    data: "keterangan_status", 
                    "orderable": true, 
                    "searchable": true, 
                    "width": '5%', 
                    "className": 'center',
                    "render": function(data, type, row) {
                        var role = row['role'] || '';
                        var id_po_transaksi = row['id_po_transaksi'] || '';
                        
                        // PASTIKAN data adalah string
                        var keterangan = '';
                        if (data) {
                            keterangan = data.toString();
                        }
                        
                        // Untuk role lain: tampilkan editable
                        var html = '<div class="keterangan-wrapper">';
                        // Input text (hidden by default)
                        html += '<input type="text" class="form-control keterangan-input input-sm" data-id="'+id_po_transaksi+'" value="'+keterangan.replace(/"/g, '&quot;')+'" style="display:none;min-width:150px;padding:2px 5px;height:28px;font-size:12px;">';
                        // Text display (visible by default)
                        var displayText = keterangan || '-';
                        var emptyClass = (keterangan === '') ? 'empty' : '';
                        html += '<span class="keterangan-label '+emptyClass+'" data-id="'+id_po_transaksi+'">'+displayText+'</span>';
                        html += '</div>';
                        return html;
                    } 
                },
                { 'data': 'plant' },
                { 'data': 'motif' },
                { 'data': 'kwalitas' },
                { 'data': 'warna' },
                { 'data': 'ukuran' },
                { 'data': 'tipe',"width": '8%' },
                { 
                    data: "po", "data": null, "orderable": true, "searchable": true, "width": '5%', "className": 'center',
                    "render": function(data, type, row) {
                    var jmlpo = ""+formatRupiah(data["po"])+"";
                    return jmlpo;
                    }  
                },
                { 
                    data: "po_meter", "data": null, "orderable": true, "searchable": true, "width": '5%', "className": 'center',
                    "render": function(data, type, row) {
                    var jmlpo = ""+formatRupiah(data["po_meter"])+"";
                    return jmlpo;
                    }  
                },
                { 
                    data: "realisasi", "data": null, "orderable": true, "searchable": true, "width": '6%', "className": 'center',
                    "render": function(data, type, row) {
                    var realisasi = ""+formatRupiah(data["realisasi"])+"";
                    return realisasi;
                    }  
                },
                { 
                    data: "realisasi_meter", "data": null, "orderable": true, "searchable": true, "width": '6%', "className": 'center',
                    "render": function(data, type, row) {
                    var realisasi = ""+formatRupiah(data["realisasi_meter"])+"";
                    return realisasi;
                    }  
                },
                { 
                    data: "outstanding", "data": null, "orderable": true, "searchable": true, "width": '5%', "className": 'center',
                    "render": function(data, type, row) {
                    if(data['outstanding'] > 0) 
                        var outstanding = "<b style='color:white;width:50px' class='btn btn-danger btn-xs'>"+formatRupiah(data["outstanding"])+"</b>";
                    else 
                        var outstanding = ""+formatRupiah(data["outstanding"])+"";
                        return outstanding;
                    }
                },
                { 'data': "available"},
                { 'data': "tgl_info"},
                {
                    data: "switching", "data": null, "orderable": true, "searchable": false, "width": '15%', "className": 'center',
                    "render": function(data, type, row) {
                    if(data['switching'] !== null) {
                        var switching = "<i style='font-size:12px;color:red'>"+data['switching']+"</i>";
                    } else {
                        var switching = "-";
                    }
                    return switching;
                    }
                },
                { 'data': "nopo"}
            ],
            "order": [[ 0, "asc" ]],
            "iDisplayLength": 50,
            "language": {
                "search": "Cari Motif / NO PO : ",
                "searchPlaceholder": "Ketik disini ya .."
            }
        });

        $('#example-child tbody').on('click', 'td.details-control', function(){
            var tr = $(this).closest('tr');
            var row = table.row( tr );
            if(row.child.isShown()){
                row.child.hide();
                tr.removeClass('shown');
            } else {
                row.child(format(row.data())).show();
                tr.addClass('shown');
            }
        });

        $(".btn_simpan_forecast").click(function() {
            $('#update_form').on('submit', function(event){
                event.preventDefault();
                $.ajax({
                    url:"<?php echo $BaseUrl; ?>/multiple_update.php",
                    type:"POST",
                    data:$(this).serialize(),
                    success:function(data){
                        location.reload();
                    }
                })
            })
        });

        // ========== HANDLE UPDATE STATUS ==========
        // Saat dropdown berubah
        $(document).on('change', '.status-select', function() {
            var select = $(this);
            var id_po_transaksi = select.data('id');
            var newStatus = select.val();
            var wrapper = select.closest('.status-dropdown-wrapper');
            var label = wrapper.find('.status-label');
            
            // Tampilkan loading
            select.css('opacity', '0.5');
            select.prop('disabled', true);
            
            // Kirim AJAX untuk update
            $.ajax({
                url: '<?php echo $BaseUrl; ?>/update_status_barang.php',
                type: 'POST',
                data: {
                    id_po_transaksi: id_po_transaksi,
                    status_barang: newStatus
                },
                dataType: 'json',
                success: function(response) {
                    if(response.success) {
                        // Update visual - ubah badge warna
                        var labelClass = 'label-default';
                        if(newStatus == 'Ready') labelClass = 'label-success';
                        else if(newStatus == 'Tidak Produksi') labelClass = 'label-warning';
                        else if(newStatus == 'Tidak ada Stok') labelClass = 'label-danger';
                        else if(newStatus == 'Rencana Produksi') labelClass = 'label-info';
                        else if(newStatus == 'Lewat Jadwal Produksi') labelClass = 'label-purple';

                        label.text(newStatus);
                        label.removeClass('label-default label-success label-warning label-danger label-info label-primary label-purple');
                        label.addClass(labelClass);
                        
                        // Tampilkan pesan sukses
                        Swal.fire({
                            icon: 'success',
                            title: 'Berhasil!',
                            text: 'Status barang berhasil diupdate menjadi "' + newStatus + '"',
                            timer: 1500,
                            showConfirmButton: false
                        });
                    } else {
                        // Kembalikan ke status sebelumnya
                        var currentText = label.text();
                        select.val(currentText);
                        Swal.fire({
                            icon: 'error',
                            title: 'Gagal!',
                            text: response.message || 'Terjadi kesalahan saat update status'
                        });
                    }
                },
                error: function(xhr, status, error) {
                    var currentText = label.text();
                    select.val(currentText);
                    Swal.fire({
                        icon: 'error',
                        title: 'Error!',
                        text: 'Terjadi kesalahan pada server: ' + error
                    });
                },
                complete: function() {
                    select.css('opacity', '1');
                    select.prop('disabled', false);
                }
            });
        });

        // Double click pada badge untuk menampilkan dropdown
        $(document).on('dblclick', '.status-label', function(e) {
            e.stopPropagation();
            var label = $(this);
            var wrapper = label.closest('.status-dropdown-wrapper');
            var select = wrapper.find('.status-select');
            
            // Sembunyikan badge, tampilkan select
            label.hide();
            select.show();
            select.focus();
        });

        // Ketika dropdown berubah (pilih status)
        $(document).on('change', '.status-select', function() {
            var select = $(this);
            var id_po_transaksi = select.data('id');
            var newStatus = select.val();
            var wrapper = select.closest('.status-dropdown-wrapper');
            var label = wrapper.find('.status-label');
            
            // Tampilkan loading
            select.css('opacity', '0.5');
            select.prop('disabled', true);
            
            // Kirim AJAX untuk update
            $.ajax({
                url: '<?php echo $BaseUrl; ?>/update_status_barang.php',
                type: 'POST',
                data: {
                    id_po_transaksi: id_po_transaksi,
                    status_barang: newStatus
                },
                dataType: 'json',
                success: function(response) {
                    if(response.success) {
                        // Update badge
                        var labelClass = 'label-default';
                        if(newStatus == 'Ready') labelClass = 'label-success';
                        else if(newStatus == 'Tidak Produksi') labelClass = 'label-warning';
                        else if(newStatus == 'Tidak ada Stok') labelClass = 'label-danger';
                        else if(newStatus == 'Rencana Produksi') labelClass = 'label-info';
                        else if(newStatus == 'Lewat Jadwal Produksi') labelClass = 'label-purple';

                        label.text(newStatus);
                        label.removeClass('label-default label-success label-warning label-danger label-info label-primary label-purple');
                        label.addClass(labelClass);
                        
                        // Sembunyikan select, tampilkan badge
                        select.hide();
                        label.show();
                        
                        // Tampilkan notifikasi sukses
                        Swal.fire({
                            icon: 'success',
                            title: 'Berhasil!',
                            text: 'Status barang berhasil diupdate menjadi "' + newStatus + '"',
                            timer: 1500,
                            showConfirmButton: false
                        });
                    } else {
                        // Kembalikan ke status sebelumnya
                        var currentText = label.text();
                        select.val(currentText);
                        select.hide();
                        label.show();
                        
                        Swal.fire({
                            icon: 'error',
                            title: 'Gagal!',
                            text: response.message || 'Terjadi kesalahan saat update status'
                        });
                    }
                },
                error: function(xhr, status, error) {
                    var currentText = label.text();
                    select.val(currentText);
                    select.hide();
                    label.show();
                    
                    Swal.fire({
                        icon: 'error',
                        title: 'Error!',
                        text: 'Terjadi kesalahan pada server: ' + error
                    });
                },
                complete: function() {
                    select.css('opacity', '1');
                    select.prop('disabled', false);
                }
            });
        });

        // Ketika klik di luar dropdown, sembunyikan select dan tampilkan badge
        $(document).on('blur', '.status-select', function() {
            var select = $(this);
            var wrapper = select.closest('.status-dropdown-wrapper');
            var label = wrapper.find('.status-label');
            
            // Jika status berubah, update label
            var value = select.val();
            var currentLabelText = label.text();
            
            if (value !== currentLabelText) {
                // Update label dengan value yang dipilih
                label.text(value);
                var labelClass = 'label-default';
                if(value == 'Ready') labelClass = 'label-success';
                else if(value == 'Tidak Produksi') labelClass = 'label-warning';
                else if(value == 'Tidak ada Stok') labelClass = 'label-danger';
                else if(value == 'Rencana Produksi') labelClass = 'label-info';
                else if(value == 'Lewat Jadwal Produksi') labelClass = 'label-purple';
                label.removeClass('label-default label-success label-warning label-danger label-info label-primary');
                label.addClass(labelClass);
            }
            
            // Sembunyikan select, tampilkan badge
            select.hide();
            label.show();
        });

        // Klik ESC untuk batal
        $(document).on('keydown', '.status-select', function(e) {
            if (e.keyCode === 27) { // ESC key
                var select = $(this);
                var wrapper = select.closest('.status-dropdown-wrapper');
                var label = wrapper.find('.status-label');
                
                // Kembalikan ke value awal
                var currentText = label.text();
                select.val(currentText);
                
                // Sembunyikan select, tampilkan badge
                select.hide();
                label.show();
            }
        });

        // ========== MODAL GENERATE MOTIF ==========
        $('#btnGenerateMotif').click(function(e) {
            e.preventDefault();
            $('#modalGenerateMotif').modal('show');
        });

        $('#confirmGenerate').off('click').on('click', function() {
            var ambilPoSebelumnya = $('input[name="ambil_po_sebelumnya"]:checked').val();
            var filterPo = $('input[name="filter_po"]:checked').val();
            
            var $form = $('#myForm');
            $form.find('input[name="ambil_po_sebelumnya"]').remove();
            $form.find('input[name="filter_po"]').remove();
            $form.append('<input type="hidden" name="ambil_po_sebelumnya" value="' + ambilPoSebelumnya + '">');
            $form.append('<input type="hidden" name="filter_po" value="' + filterPo + '">');
            
            $('#modalGenerateMotif').modal('hide');
            $('#globalLoader').show();
            $form.submit();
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
            $.ajax({
                type : 'post',
                url : '<?php echo $BaseUrl ?>/edit-modal-transaksi.php',
                data :  'idx='+ idx,
                success : function(data){
                    $('.hasil-data').html(data);
                }
            });
        });
    });
</script>

<script type="text/javascript">
    $(document).ready(function(){
        $('#edit_modal_transaksi').on('show.bs.modal', function (e) {
            var idx = $(e.relatedTarget).data('id');
            $.ajax({
                type : 'post',
                url : '<?php echo $BaseUrl ?>/edit-modal-transaksi-detail.php',
                data :  'idx='+ idx,
                success : function(data){
                    $('.hasil-data').html(data);
                }
            });
        });
    });
</script>

<script>
    // Script untuk modal cek duplikasi
    $(document).ready(function() {
        // Tombol Cek Duplikasi
        $('#btnCekDuplikasi').click(function(e) {
            e.preventDefault();
            $('#modalCekDuplikasi').modal('show');
        });
        
        // Export ke Excel
        $('#btnExportDuplikasi').click(function() {
            // Ambil data dari tabel
            var tableData = [];
            $('#tableDuplikasi tbody tr').each(function() {
                var row = [];
                $(this).find('td').each(function() {
                    row.push($(this).text().trim());
                });
                if(row.length > 0 && row[0] !== 'Tidak ada motif yang terdaftar di lebih dari 1 plant') {
                    tableData.push(row);
                }
            });
            
            if(tableData.length === 0) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Tidak Ada Data',
                    text: 'Tidak ada motif duplikasi untuk diexport'
                });
                return;
            }
            
            // Buat worksheet
            var wsData = [['No', 'Motif', 'Warna', 'Kualitas', 'Plant Yang Digunakan', 'Jumlah Plant']];
            wsData = wsData.concat(tableData);
            
            // Konversi ke sheet
            var ws = XLSX.utils.aoa_to_sheet(wsData);
            var wb = XLSX.utils.book_new();
            XLSX.utils.book_append_sheet(wb, ws, 'Duplikasi Motif');
            
            // Download
            XLSX.writeFile(wb, 'duplikasi_motif_' + new Date().getTime() + '.xlsx');
            
            Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: 'File berhasil didownload',
                timer: 1500,
                showConfirmButton: false
            });
        });
    });
</script>

<script>
    // Double click pada seluruh area kolom keterangan untuk menampilkan input
    $(document).on('dblclick', '.keterangan-wrapper', function(e) {
        e.stopPropagation();
        var wrapper = $(this);
        var label = wrapper.find('.keterangan-label');
        var input = wrapper.find('.keterangan-input');
        var currentText = label.text();
        
        // Jika teksnya '-', kosongkan input
        if (currentText === '-') {
            input.val('');
        } else {
            input.val(currentText);
        }
        
        // Sembunyikan label, tampilkan input
        label.hide();
        input.show();
        input.focus();
        input.select();
    });

    // Ketika input selesai (blur)
    $(document).on('blur', '.keterangan-input', function() {
        var input = $(this);
        // Cek apakah input masih visible (belum di-save)
        if (input.is(':visible')) {
            saveKeterangan(input);
        }
    });

    // Enter untuk save
    $(document).on('keydown', '.keterangan-input', function(e) {
        if (e.keyCode === 13) { // Enter
            e.preventDefault();
            saveKeterangan($(this));
        } else if (e.keyCode === 27) { // ESC
            e.preventDefault();
            var input = $(this);
            var wrapper = input.closest('.keterangan-wrapper');
            var label = wrapper.find('.keterangan-label');
            
            // Kembalikan ke teks awal
            var currentText = label.text();
            if (currentText === '-') {
                input.val('');
            } else {
                input.val(currentText);
            }
            
            // Sembunyikan input, tampilkan label
            input.hide();
            label.show();
        }
    });

    // Fungsi untuk save keterangan
    function saveKeterangan(input) {
        var id_po_transaksi = input.data('id');
        var newKeterangan = input.val().trim();
        var wrapper = input.closest('.keterangan-wrapper');
        var label = wrapper.find('.keterangan-label');
        
        // Tampilkan loading
        input.css('opacity', '0.5');
        input.prop('disabled', true);
        
        // Kirim AJAX untuk update
        $.ajax({
            url: '<?php echo $BaseUrl; ?>/update_keterangan_status.php',
            type: 'POST',
            data: {
                id_po_transaksi: id_po_transaksi,
                keterangan_status: newKeterangan
            },
            dataType: 'json',
            success: function(response) {
                if(response.success) {
                    // Update label
                    var displayText = newKeterangan || '-';
                    label.text(displayText);
                    if (newKeterangan === '') {
                        label.addClass('empty');
                    } else {
                        label.removeClass('empty');
                    }
                    
                    // Sembunyikan input, tampilkan label
                    input.hide();
                    label.show();
                    
                    // Notifikasi sukses (opsional, bisa diaktifkan jika perlu)
                    // Swal.fire({
                    //     icon: 'success',
                    //     title: 'Berhasil!',
                    //     text: 'Keterangan status berhasil diupdate',
                    //     timer: 1000,
                    //     showConfirmButton: false
                    // });
                } else {
                    // Kembalikan ke teks awal
                    var currentText = label.text();
                    if (currentText === '-') {
                        input.val('');
                    } else {
                        input.val(currentText);
                    }
                    input.hide();
                    label.show();
                    
                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal!',
                        text: response.message || 'Terjadi kesalahan saat update keterangan'
                    });
                }
            },
            error: function(xhr, status, error) {
                var currentText = label.text();
                if (currentText === '-') {
                    input.val('');
                } else {
                    input.val(currentText);
                }
                input.hide();
                label.show();
                
                Swal.fire({
                    icon: 'error',
                    title: 'Error!',
                    text: 'Terjadi kesalahan pada server: ' + error
                });
            },
            complete: function() {
                input.css('opacity', '1');
                input.prop('disabled', false);
            }
        });
    }
</script>