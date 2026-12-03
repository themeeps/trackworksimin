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
    $kwalitas   = mysqli_real_escape_string($con,$_POST["kwalitas"]);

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

        $query_cek = mysqli_query($con, "SELECT * FROM tbl_po_transaksi WHERE motif = '$data_motif[nmr_seri]' AND plant = '$plant' AND warna = '$data_motif[nama_warna]' AND kwalitas = '$kwalitas' AND id_po_detail = '$kodeDetail'");
        if(mysqli_num_rows($query_cek) < 1) {

            $add = mysqli_query($con,"INSERT INTO tbl_po_transaksi (`id_po_transaksi`, `id_po`, `id_po_detail`, `id_barang`, `kwalitas`,`plant`, `motif`, `warna`, `ukuran`, `tipe`, `created_at`, `user_created`, `userId`) VALUES (NULL,'$data[id_po]','$data[id_po_detail]','$motif[$i]','$kwalitas','$plant','$data_motif[nmr_seri]','$data_motif[nama_warna]','$data_motif[nama_ukuran]','$data_motif[nama_tipe]',now(),'$_SESSION[userapp]','$_SESSION[userId]')");
        }

    }
    // }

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

if(isset($_POST['edit-master'])) {

    $plant      = mysqli_real_escape_string($con,$_POST["plant"]);
    $tahun      = mysqli_real_escape_string($con,$_POST["tahun"]);
    $bulan      = mysqli_real_escape_string($con,$_POST["bulan"]);
    $idx      = mysqli_real_escape_string($con,$_POST["idx"]);
    $kwalitas   = mysqli_real_escape_string($con,$_POST["kwalitas"]);

    $add = mysqli_query($con,"UPDATE tbl_po_transaksi SET kwalitas = '$kwalitas' , plant = '$plant', updated_at = now() WHERE id_po_transaksi = '$idx'");

    $add2 = mysqli_query($con,"UPDATE tbl_po_transaksi_detail SET plant = '$plant', updated_at = now() WHERE id_po_transaksi = '$idx'");
    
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

    if($add) {
        echo '
        <script>
            swal({
                text: "Data berhasil diubah !!!'.$tgl_po.'",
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
  		<h1>Input Master PO <small><?php echo $subtitle; ?></small></h1>
		<ol class="breadcrumb">
			<li><a href="#"><i class="fa fa-book"></i> Master PO</a></li>
			<li class="active">Input</li>
  		</ol>
	</section>

	<section class="content">
        <div class="row">
            <div class="col-md-4">
                <?php // if($_SESSION['role'] == 'USER') {?>
                    <!-- <p><a href="po&edit=<?php //echo $data['id_forecast']; ?>&token=75cc41e32087882305e1b1f750f0aa07.php" class="btn btn-lg btn-block btn-flat btn-warning"><i class="fa fa-backward"></i> Kembali</a></p> -->
                <?php //} else { ?>
                    <p><a href="master-realisasi-admin&detail=<?php echo $data['id_forecast']; ?>&area=<?php echo $data['nama_cabang']; ?>&tujuan=<?php echo $data['tujuan']; ?>&token=75cc41e32087882305e1b1f750f0aa07.php" class="btn btn-lg btn-block btn-flat btn-warning"><i class="fa fa-backward"></i> Kembali</a></p>
                <?php //} ?>
            </div>
            <div class="col-md-4">
                <?php if(mysqli_num_rows($query_list) > 0) {?>
                    <button type="button" name="generate" class="btn btn-lg btn-block btn-flat" style="background:grey;color:#fff;cursor:not-allowed"><i class="fa fa-refresh"></i> Generate Motif</button>
                    <input type="hidden" name="id_po_detail" id="detailId" value="<?php echo $data['id_po_detail']; ?>">
                    <input type="hidden" name="user_created" id="detailUser" value="<?php echo $data['user_created']; ?>">
                <?php } else { ?>
                    <form action="<?php echo $BaseUrl.'/po&polist=true&token='.$token.'.php';?>" id="myForm" method="POST">
                        <input type="hidden" name="id_po" value="<?php echo $data['id_po']; ?>">
                        <input type="hidden" name="id_po_detail" id="detailId" value="<?php echo $data['id_po_detail']; ?>">
                        <input type="hidden" name="user_created" id="detailUser" value="<?php echo $data['user_created']; ?>">
                        <input type="hidden" name="bln_po" value="<?php echo $data['bln_po']; ?>">
                        <input type="hidden" name="thn_po" value="<?php echo $data['thn_po']; ?>">
                        <button type="submit" name="generate" class="btn btn-lg btn-block btn-flat btn-success"><i class="fa fa-refresh"></i> Generate Motif</button>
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
                            <tr>
                                <td colspan="2">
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
                                        <?php
                                            // // Query utama untuk menggabungkan tabel tbl_po_realisasi dan tbl_po_transaksi
                                            // $query_m = mysqli_query($con, "
                                            //     SELECT DISTINCT 
                                            //         a.plant, a.motif, a.warna, a.exp, a.eco,
                                            //         b.motif AS remind, b.warna AS colors
                                            //     FROM (
                                            //         SELECT DISTINCT plant, motif, warna, id_po_detail, exp, eco
                                            //         FROM tbl_po_realisasi 
                                            //         WHERE id_po_detail = '$kodeDetail'
                                            //     ) AS a
                                            //     LEFT JOIN (
                                            //         SELECT DISTINCT plant, motif, warna, id_po_detail 
                                            //         FROM tbl_po_transaksi
                                            //         WHERE id_po_detail = '$kodeDetail'
                                            //     ) b 
                                            //     ON a.motif = b.motif AND a.warna = b.warna AND a.plant = b.plant
                                            // ");

                                            // $no = 1;
                                            // if (mysqli_num_rows($query_m) > 0) {
                                            //     while ($data_m = mysqli_fetch_array($query_m)) {
                                            //         // Jika ada realisasi "Exp" tapi tidak ada transaksi dengan kualitas "Exp"
                                            //         if ($data_m['exp'] !== '0' && $data_m['remind'] == '') {
                                            //             $cek_motif = mysqli_query($con, "
                                            //                 SELECT * 
                                            //                 FROM tbl_po_transaksi 
                                            //                 WHERE id_po_detail = '$kodeDetail' 
                                            //                 AND motif = '{$data_m['motif']}' 
                                            //                 AND warna = '{$data_m['warna']}' 
                                            //                 AND plant = '{$data_m['plant']}' 
                                            //                 AND kwalitas = 'Exp'
                                            //             ");
                                            //             if (mysqli_num_rows($cek_motif) > 0) {
                                            //                 echo '<b>' . $no++ . '. ' . $data_m['plant'] . ' | ' . $data_m['motif'] . ' | Exp | ' . $data_m['warna'] . '</b><br>';
                                            //             }
                                            //         }

                                            //         // Jika ada realisasi "Eco" tapi tidak ada transaksi dengan kualitas "Eco"
                                            //         if ($data_m['eco'] !== '0' && $data_m['remind'] == null) {
                                            //             $cek_motif2 = mysqli_query($con, "
                                            //                 SELECT * 
                                            //                 FROM tbl_po_transaksi 
                                            //                 WHERE id_po_detail = '$kodeDetail' 
                                            //                 AND motif = '{$data_m['motif']}' 
                                            //                 AND warna = '{$data_m['warna']}' 
                                            //                 AND plant = '{$data_m['plant']}' 
                                            //                 AND kwalitas = 'Eco'
                                            //             ");
                                            //             if (mysqli_num_rows($cek_motif2) > 0) {
                                            //                 echo '<b>' . $no++ . '. ' . $data_m['plant'] . ' | ' . $data_m['motif'] . ' | Eco | ' . $data_m['warna'] . '</b><br>';
                                            //             }
                                            //         }
                                            //     }
                                            // } else {
                                            //     echo 'Tidak ada data';
                                            // }
                                            ?>

                                        </div>
                                    </div>
                                </td>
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
                            <form method="post" id="update_form">
                                <section class="content">';
                                    if($_SESSION["role"]== 'MKT' || $_SESSION['role'] == 'ANALYST') {
                                        echo'<a href="#" class="btn btn-sm btn-flat bg-grey" style="color:grey;border:1px solid grey;cursor:no-drop"><i class="fa fa-pluus-circle"></i> Tambah Motif PO</a>&nbsp;';
                            
                                        echo'<a href="#" class="btn btn-sm btn-flat bg-grey" style="color:grey;border:1px solid grey;cursor:no-drop"><i class="fa fa-save"></i> Simpan Forecast</a>';
                                    } else {
                                        echo '<button type="button" class="btn btn-sm bg-green" data-toggle="modal" data-target="#tambah-master"><i class="fa fa-plus-circle"></i> Tambah Motif PO</button>
                                        <button type="submit" name="multiple_update" id="multiple_update" class="btn_simpan_forecast btn btn-danger btn-sm">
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
                                                                <th>Plant</th>
                                                                <th>Motif</th>
                                                                <th>Kwalitas</th>
                                                                <th>Warna</th>
                                                                <th>Ukuran</th>
                                                                <th>Tipe</th>
                                                                <th>Forecast</th>
                                                                <th>PO (Dus)</th>
                                                                <th>PO (M<sup>2</sup>)</th>
                                                                <th>Real (Dus)</th>
                                                                <th>Real (M<sup>2</sup>)</th>
                                                                <th>Outstanding (Dus)</th>
                                                                <th>Switching</th>
                                                                <th>No PO</th>
                                                                <th style="text-align:center"><i class="fa fa-trash-o"></i></th>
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
                                while($data_real=mysqli_fetch_array($query_real)) {
                                    echo '<tr>';
                                    echo '<td>'.$no++.'</td>';
                                    echo '<td>'.$data_real['nmr_sj'].'</td>';
                                    echo '<td>'.$data_real['motif'].'</td>';
                                    echo '<td>'.$data_real['warna'].'</td>';
                                    echo '<td>'.rupiah($data_real['exp']).'</td>';
                                    echo '<td>'.rupiah($data_real['eco']).'</td>';
                                    echo '<td>'.rupiah($data_real['total']).'</td>';
                                    echo '<td>'.$data_real['switching'].'</td>';
                                    echo '</tr>';

                                    $tot += $data_real['total'];
                                }

                                // echo '<tr>';
                                // echo '<td colspan="5">Total</td>';
                                // echo '<td colspan="2">'.rupiah($tot).'</td>';
                                // echo '<td>&nbsp;</td>';
                                // echo '<td>&nbsp;</td>';
                                // echo '<td>&nbsp;</td>';
                                // echo '<td>&nbsp;</td>';
                                // echo '<td>&nbsp;</td>';
                                // echo '</tr>';

                            ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <!-- onclick="cancelRecord()" -->
                <button type="button" class="btn btn-default" data-dismiss="modal">OK</button>
            </div>
        </div>
    </div>
</div>

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
<script>
    /* Formatting function for row details - modify as you need */

    // const formatRupiah = (money) => {
    //     return new Intl.NumberFormat('id-ID',
    //         ('en-IN', { maximumSignificantDigits: 5 })
    //     ).format(money);
    // }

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
                                            <select name="periode_po" class="form-control" style="width:100%">\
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

        const formatRupiah = (money) => {
            return new Intl.NumberFormat('id-ID',
                ('en-IN', { maximumSignificantDigits: 5 })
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
                { 'data': 'plant' },
                { 'data': 'motif' },
                { 'data': 'kwalitas' },
                { 'data': 'warna' },
                { 'data': 'ukuran' },
                { 'data': 'tipe',"width": '8%' },
                {
                  data: "forecast", "data": null, "orderable": true, "searchable": false, "width": '5%', "className": 'center',
                  "render": function(data, type, row) {
                    
                    var frm = "<input type=\"text\" class=\"form-control\" name=\"jml_forecast[]\" id=\"jml_forecast\" value=\""+formatRupiah(data["forecast"])+"\" size=\"10\">\
                    <input type=\"hidden\" class=\"form-control\" name=\"hidden_id[]\" id=\"hidden_id\" value=\""+data["id_po_transaksi"]+"\" size=\"10\">";
                    return frm;
                  } 
                },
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
                    data: "realisasi", "data": null, "orderable": true, "searchable": true, "width": '5%', "className": 'center',
                    "render": function(data, type, row) {
                    
                    var realisasi = ""+formatRupiah(data["realisasi"])+"";
                    return realisasi;
                    }  
                },
                { 
                    data: "realisasi_meter", "data": null, "orderable": true, "searchable": true, "width": '5%', "className": 'center',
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
                { 'data': "nopo"}, // Kolom tersembunyi untuk pencarian child
                {
                    data: "id_po_transaksi", "data": null, "orderable": true, "searchable": false, "width": '15%', "className": 'center',
                    "render": function(data, type, row) {
                        
                        if(data['role'] == 'MKT' || data['role'] == 'ANALYST') {
                            var btn = "<center><a href=\"\" class=\"btn btn-warning btn-xs\" id=\"btnMyTest001\" data-toggle=\"modal\" data-age=\""+data['id_po_transaksi']+"\" data-target=\"#my_modal\"><i class=\"fa fa-eye\"></i></a> &nbsp;&nbsp;<a href=\"#\" style=\"color:grey;cursor:no-drop;\"><i class=\"fa fa-trash-o\"></i></a></center>";
                        } else {
                            var btn = "<center><a href=\"\" class=\"btn btn-warning btn-xs\" id=\"btnMyTest001\" data-toggle=\"modal\" data-age=\""+data['id_po_transaksi']+"\" data-target=\"#my_modal\"><i class=\"fa fa-eye\"></i></a> &nbsp;&nbsp;<a href=\"#edit_modal\" class=\"btn btn-primary btn-xs\" data-id=\""+data['id_po_transaksi']+"\" data-toggle=\"modal\"><i class=\"fa fa-edit\"></i></a> &nbsp;&nbsp;<a href=\"<?php echo $BaseUrl ?>/hapus.php?kd="+data['id_po']+"&cust="+data['id_po_detail']+"&transId="+data['id_po_transaksi']+"\" class=\"btn btn-danger btn-xs\" onclick=\"return confirm('Apakah Anda yakin menghapus data ini ?')\"><i class=\"fa fa-trash-o\"></i></a></center>";
                        }

                        return btn;
                    } 
                }
            ],
            "order": [[ 0, "asc" ]],
            "iDisplayLength": 50,
            "language": {
                "search": "Cari Motif / NO PO : ", // Label untuk kolom pencarian
                "searchPlaceholder": "Ketik disini ya .." // Placeholder untuk input pencarian
            }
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

        $(".btn_simpan_forecast").click(function() {
            $('#update_form').on('submit', function(event){
                event.preventDefault();
                var jml_forecast   = $("#jml_forecast").val();
                var hidden_id      = $("#hidden_id").val();

                var data = {
                    forecast: jml_forecast,
                    hiddenId: hidden_id
                }

                $.ajax({
                    url:"<?php echo $BaseUrl; ?>/multiple_update.php",
                    type:"POST",
                    data:$(this).serialize(),
                    success:function(data){
                        // alert('Data Berhasil Diubah');
                        location.reload();
                    }
                })
            })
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