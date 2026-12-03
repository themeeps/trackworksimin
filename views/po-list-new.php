<?php
if (!defined('website')) {include("index.php");die();}

$kode = mysqli_real_escape_string($con,$_GET["pilihsj"]);
$kodeDetail = mysqli_real_escape_string($con,$_GET["detId"]);
$data = $database -> detailPoTransaksi($con,$kodeDetail);

if(!empty($transaksi)) {
    if($transaksi == 'true')
    {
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

if(isset($_POST['simpan-list'])) {

    $id_po              = $kode;
    $id_po_detail       = $kodeDetail;

    $nmr_sj            = $_POST['nmr_sj'];

    for($i=0;$i<count($nmr_sj);$i++) {
        
        $query_cek2  = mysqli_query($con,"SELECT * FROM tbl_po_realisasi WHERE nmr_sj = '$nmr_sj[$i]' AND user_created = '$_SESSION[userapp]'");
        
        if(mysqli_num_rows($query_cek2) < 1) {        
            $query_cek  = mysqli_query($con,"SELECT * FROM tbl_po_realisasi_all WHERE nmr_sj = '$nmr_sj[$i]' AND user_created = '$_SESSION[userapp]'");
            while($data_cek   = mysqli_fetch_array($query_cek)) {

                $query_cek_barang = mysqli_query($con,"SELECT a.id_barang, b.nama_ukuran, b.volume, c.nama_tipe, d.nama_warna FROM tbl_barang a, tbl_ukuran b, tbl_tipe c, tbl_warna d WHERE a.id_ukuran = b.id_ukuran AND a.id_tipe = c.id_tipe AND a.id_warna = d.id_warna AND a.nmr_seri = '$data_cek[motif]' AND d.nama_warna = '$data_cek[warna]' GROUP BY a.nmr_seri ASC");
                $data_cek_barang   = mysqli_fetch_array($query_cek_barang);

                $ket_1 = addslashes($data_cek['ket_1']);
                $ket_2 = addslashes($data_cek['ket_2']);

                if($data_cek['eco'] > 0 && $data_cek['exp'] > 0) {

                    $total_eco = $data_cek['eco']*$data_cek_barang['volume'];
                    $total_exp = $data_cek['exp']*$data_cek_barang['volume'];

                    $query_add = mysqli_query($con,"INSERT INTO tbl_po_realisasi (`id_po_realisasi`, `id_po`, `id_po_detail`, `id_po_transaksi`, `motif`,`warna`,`ukuran`,`tipe`, `switching`, `tgl_realisasi`, `nmr_sj`, `ekspedisi`, `exp`, `eco`, `total`, `total_meter`, `no_do`, `no_po`, `no_cont`, `ket_1`, `ket_2`, `ket_switching`, `shading`, `plant`, `subplant`, `timbangan`, `kondisi`, `created_at`, `user_created`,`userId`,`id_barang`) VALUES (NULL,'$id_po','$id_po_detail','0','$data_cek[motif]','$data_cek[warna]','$data_cek_barang[nama_ukuran]','$data_cek_barang[nama_tipe]','Tidak','$data_cek[tgl_realisasi]','$nmr_sj[$i]','$data_cek[ekspedisi]','$data_cek[exp]','0','$data_cek[exp]','$total_exp','$data_cek[no_do]','$data_cek[no_po]','$data_cek[no_cont]','$ket_1','$ket_2','','$data_cek[shading]','$data_cek[plant]','$data_cek[subplant]','$data_cek[timbangan]','$data_cek[kondisi]',now(),'$_SESSION[userapp]','$_SESSION[userId]','$data_cek_barang[id_barang]')");

                    $query_add = mysqli_query($con,"INSERT INTO tbl_po_realisasi (`id_po_realisasi`, `id_po`, `id_po_detail`, `id_po_transaksi`, `motif`,`warna`,`ukuran`,`tipe`, `switching`, `tgl_realisasi`, `nmr_sj`, `ekspedisi`, `exp`, `eco`, `total`, `total_meter`, `no_do`, `no_po`, `no_cont`, `ket_1`, `ket_2`, `ket_switching`, `shading`, `plant`, `subplant`, `timbangan`, `kondisi`, `created_at`, `user_created`,`userId`,`id_barang`) VALUES (NULL,'$id_po','$id_po_detail','0','$data_cek[motif]','$data_cek[warna]','$data_cek_barang[nama_ukuran]','$data_cek_barang[nama_tipe]','Tidak','$data_cek[tgl_realisasi]','$nmr_sj[$i]','$data_cek[ekspedisi]','0','$data_cek[eco]','$data_cek[eco]','$total_eco','$data_cek[no_do]','$data_cek[no_po]','$data_cek[no_cont]','$ket_1','$ket_2','','$data_cek[shading]','$data_cek[plant]','$data_cek[subplant]','$data_cek[timbangan]','$data_cek[kondisi]',now(),'$_SESSION[userapp]','$_SESSION[userId]','$data_cek_barang[id_barang]')");

                    // Insert into tbl_po_transaksi
                    $query_cek_transaksi = mysqli_query($con,"SELECT * FROM tbl_po_transaksi WHERE id_po_detail = '$id_po_detail' AND id_barang = '$data_cek_barang[id_barang]' AND plant = '$data_cek[plant]' AND motif = '$data_cek[motif]' AND warna = '$data_cek[warna]' AND ukuran = '$data_cek_barang[nama_ukuran]' AND kwalitas = 'Exp' AND tipe = '$data_cek_barang[nama_tipe]'");
                    $data_cek_transaksi = mysqli_fetch_array($query_cek_transaksi);

                    if(mysqli_num_rows($query_cek_transaksi) < 1) {

                        $query_add = mysqli_query($con,"INSERT INTO `tbl_po_transaksi`(`id_po_transaksi`, `id_po`, `id_po_detail`, `id_barang`, `plant`, `motif`, `kwalitas`, `warna`, `ukuran`, `tipe`, `tgl_po`, `no_po`, `jml_forecast`, `jml_po`, `created_at`, `user_created`, `userId`) VALUES (NULL,'$id_po','$id_po_detail','$data_cek_barang[id_barang]','$data_cek[plant]','$data_cek[motif]','Exp','$data_cek[warna]','$data_cek_barang[nama_ukuran]','$data_cek_barang[nama_tipe]','','$data_cek[no_po]','0','$total_exp',now(),'$_SESSION[userapp]','$_SESSION[userId]')");

                        if($data_cek['customer'] !== 'GUDANG') {
                            
                            $last_id = mysqli_insert_id($con);
                            $jml_meter = $data_cek['exp'] * $data_cek_barang['volume'];

                            $select_data = mysqli_query($con,"SELECT * FROM tbl_po_transaksi WHERE id_po_transaksi = '$last_id'");
                            $data_cek_select = mysqli_fetch_array($select_data);

                            $add = mysqli_query($con,"INSERT INTO tbl_po_transaksi_detail (`id_po_transaksi_detail`, `id_po_transaksi`, `id_po`, `id_po_detail`, `id_barang`, `plant`, `motif`, `warna`, `ukuran`, `tipe`, `created_at`, `user_created`, `userId`,`tgl_po`,`no_po`,`jml_po`,`jml_po_meter`,`keterangan`,`periode_po`) VALUES (NULL,'$last_id','$id_po','$id_po_detail','$data_cek_barang[id_barang]','$data_cek_select[plant]','$data_cek_select[motif]','$data_cek_select[warna]','$data_cek_select[ukuran]','$data_cek_select[tipe]',now(),'$_SESSION[userapp]','$_SESSION[userId]','$data_cek[tgl_realisasi]','','$data_cek[exp]','$jml_meter','','PO Bulan Ini')");
                        }
                    } else {

                        if($data_cek['customer'] !== 'GUDANG') {

                            $select_data = mysqli_query($con,"SELECT * FROM tbl_po_transaksi WHERE id_po_transaksi = '$data_cek_transaksi[id_po_transaksi]' AND motif = '$data_cek[motif]' AND warna = '$data_cek[warna]' AND ukuran = '$data_cek_barang[nama_ukuran]' AND kwalitas = 'Exp' AND tipe = '$data_cek_barang[nama_tipe]' AND plant = '$data_cek[plant]'");
                            $data_cek_select = mysqli_fetch_array($select_data);

                            if($data_cek_select['id_po_transaksi'] == $data_cek_transaksi['id_po_transaksi']) {
                                
                                $last_id = $data_cek_transaksi['id_po_transaksi'];
                                $jml_meter = $data_cek['exp'] * $data_cek_barang['volume'];

                                $add = mysqli_query($con,"INSERT INTO tbl_po_transaksi_detail (`id_po_transaksi_detail`, `id_po_transaksi`, `id_po`, `id_po_detail`, `id_barang`, `plant`, `motif`, `warna`, `ukuran`, `tipe`, `created_at`, `user_created`, `userId`,`tgl_po`,`no_po`,`jml_po`,`jml_po_meter`,`keterangan`,`periode_po`) VALUES (NULL,'$last_id','$id_po','$id_po_detail','$data_cek_barang[id_barang]','$data_cek_select[plant]','$data_cek_select[motif]','$data_cek_select[warna]','$data_cek_select[ukuran]','$data_cek_select[tipe]',now(),'$_SESSION[userapp]','$_SESSION[userId]','$data_cek[tgl_realisasi]','','$data_cek[exp]','$jml_meter','','PO Bulan Ini')");
                            }
                        }
                    }

                    // Insert into tbl_po_transaksi
                    $query_cek_transaksi2 = mysqli_query($con,"SELECT * FROM tbl_po_transaksi WHERE id_po_detail = '$id_po_detail' AND id_barang = '$data_cek_barang[id_barang]' AND plant = '$data_cek[plant]' AND motif = '$data_cek[motif]' AND warna = '$data_cek[warna]' AND ukuran = '$data_cek_barang[nama_ukuran]' AND kwalitas = 'Eco' AND tipe = '$data_cek_barang[nama_tipe]'");
                    $data_cek_transaksi2 = mysqli_fetch_array($query_cek_transaksi2);

                    if(mysqli_num_rows($query_cek_transaksi2) < 1) {

                        $query_add = mysqli_query($con,"INSERT INTO `tbl_po_transaksi`(`id_po_transaksi`, `id_po`, `id_po_detail`, `id_barang`, `plant`, `motif`, `kwalitas`, `warna`, `ukuran`, `tipe`, `tgl_po`, `no_po`, `jml_forecast`, `jml_po`, `created_at`, `user_created`, `userId`) VALUES (NULL,'$id_po','$id_po_detail','$data_cek_barang[id_barang]','$data_cek[plant]','$data_cek[motif]','Eco','$data_cek[warna]','$data_cek_barang[nama_ukuran]','$data_cek_barang[nama_tipe]','','$data_cek[no_po]','0','$total_eco',now(),'$_SESSION[userapp]','$_SESSION[userId]')");

                        if($data_cek['customer'] !== 'GUDANG') {
                            $last_id = mysqli_insert_id($con);

                            $select_data = mysqli_query($con,"SELECT * FROM tbl_po_transaksi WHERE id_po_transaksi = '$last_id'");
                            $data_cek_select = mysqli_fetch_array($select_data);

                            $jml_meter = $data_cek['eco'] * $data_cek_barang['volume'];

                            $add = mysqli_query($con,"INSERT INTO tbl_po_transaksi_detail (`id_po_transaksi_detail`, `id_po_transaksi`, `id_po`, `id_po_detail`, `id_barang`, `plant`, `motif`, `warna`, `ukuran`, `tipe`, `created_at`, `user_created`, `userId`,`tgl_po`,`no_po`,`jml_po`,`jml_po_meter`,`keterangan`,`periode_po`) VALUES (NULL,'$last_id','$id_po','$id_po_detail','$data_cek_barang[id_barang]','$data_cek_select[plant]','$data_cek_select[motif]','$data_cek_select[warna]','$data_cek_select[ukuran]','$data_cek_select[tipe]',now(),'$_SESSION[userapp]','$_SESSION[userId]','$data_cek[tgl_realisasi]','','$data_cek[eco]','$jml_meter','','PO Bulan Ini')");
                        }
                    } else {

                        if($data_cek['customer'] !== 'GUDANG') {
                            
                            $select_data = mysqli_query($con,"SELECT * FROM tbl_po_transaksi WHERE id_po_transaksi = '$data_cek_transaksi2[id_po_transaksi]' AND motif = '$data_cek[motif]' AND warna = '$data_cek[warna]' AND ukuran = '$data_cek_barang[nama_ukuran]' AND tipe = '$data_cek_barang[nama_tipe]' AND kwalitas = 'Eco' AND plant = '$data_cek[plant]'");
                            $data_cek_select = mysqli_fetch_array($select_data);

                            if($data_cek_select['id_po_transaksi'] == $data_cek_transaksi2['id_po_transaksi']) {
                                
                                $last_id = $data_cek_transaksi2['id_po_transaksi'];
                                $jml_meter = $data_cek['eco'] * $data_cek_barang['volume'];

                                $add = mysqli_query($con,"INSERT INTO tbl_po_transaksi_detail (`id_po_transaksi_detail`, `id_po_transaksi`, `id_po`, `id_po_detail`, `id_barang`, `plant`, `motif`, `warna`, `ukuran`, `tipe`, `created_at`, `user_created`, `userId`,`tgl_po`,`no_po`,`jml_po`,`jml_po_meter`,`keterangan`,`periode_po`) VALUES (NULL,'$last_id','$id_po','$id_po_detail','$data_cek_barang[id_barang]','$data_cek_select[plant]','$data_cek_select[motif]','$data_cek_select[warna]','$data_cek_select[ukuran]','$data_cek_select[tipe]',now(),'$_SESSION[userapp]','$_SESSION[userId]','$data_cek[tgl_realisasi]','','$data_cek[eco]','$jml_meter','','PO Bulan Ini')");
                            }
                        }
                    }

                } else {
                    
                    $total_eco = $data_cek['eco']*$data_cek_barang['volume'];
                    $total_exp = $data_cek['exp']*$data_cek_barang['volume'];

                    $total_meter = $data_cek['total']*$data_cek_barang['volume'];

                    $query_add = mysqli_query($con,"INSERT INTO tbl_po_realisasi (`id_po_realisasi`, `id_po`, `id_po_detail`, `id_po_transaksi`, `motif`,`warna`,`ukuran`,`tipe`, `switching`, `tgl_realisasi`, `nmr_sj`, `ekspedisi`, `exp`, `eco`, `total`, `total_meter`, `no_do`, `no_po`, `no_cont`, `ket_1`, `ket_2`, `ket_switching`, `shading`, `plant`, `subplant`, `timbangan`, `kondisi`, `created_at`, `user_created`,`userId`,`id_barang`) VALUES (NULL,'$id_po','$id_po_detail','0','$data_cek[motif]','$data_cek[warna]','$data_cek_barang[nama_ukuran]','$data_cek_barang[nama_tipe]','Tidak','$data_cek[tgl_realisasi]','$nmr_sj[$i]','$data_cek[ekspedisi]','$data_cek[exp]','$data_cek[eco]','$data_cek[total]','$total_meter','$data_cek[no_do]','$data_cek[no_po]','$data_cek[no_cont]','$ket_1','$ket_2','','$data_cek[shading]','$data_cek[plant]','$data_cek[subplant]','$data_cek[timbangan]','$data_cek[kondisi]',now(),'$_SESSION[userapp]','$_SESSION[userId]','$data_cek_barang[id_barang]')");

                    if($data_cek['eco'] > 0) {

                        // Insert into tbl_po_transaksi
                        $query_cek_transaksi = mysqli_query($con,"SELECT * FROM tbl_po_transaksi WHERE id_po_detail = '$id_po_detail' AND id_barang = '$data_cek_barang[id_barang]' AND plant = '$data_cek[plant]' AND motif = '$data_cek[motif]' AND warna = '$data_cek[warna]' AND ukuran = '$data_cek_barang[nama_ukuran]' AND kwalitas = 'Eco' AND tipe = '$data_cek_barang[nama_tipe]'");
                        $data_cek_transaksi = mysqli_fetch_array($query_cek_transaksi);
                        
                        if(mysqli_num_rows($query_cek_transaksi) < 1) {

                            $query_add = mysqli_query($con,"INSERT INTO `tbl_po_transaksi`(`id_po_transaksi`, `id_po`, `id_po_detail`, `id_barang`, `plant`, `motif`, `kwalitas`, `warna`, `ukuran`, `tipe`, `tgl_po`, `no_po`, `jml_forecast`, `jml_po`, `created_at`, `user_created`, `userId`) VALUES (NULL,'$id_po','$id_po_detail','$data_cek_barang[id_barang]','$data_cek[plant]','$data_cek[motif]','Eco','$data_cek[warna]','$data_cek_barang[nama_ukuran]','$data_cek_barang[nama_tipe]','','$data_cek[no_po]','0','$total_eco',now(),'$_SESSION[userapp]','$_SESSION[userId]')");

                            if($data_cek['customer'] !== 'GUDANG') {

                                $last_id = mysqli_insert_id($con);

                                $select_data = mysqli_query($con,"SELECT * FROM tbl_po_transaksi WHERE id_po_transaksi = '$last_id'");
                                $data_cek_select = mysqli_fetch_array($select_data);

                                $jml_meter = $data_cek['eco'] * $data_cek_barang['volume'];

                                $add = mysqli_query($con,"INSERT INTO tbl_po_transaksi_detail (`id_po_transaksi_detail`, `id_po_transaksi`, `id_po`, `id_po_detail`, `id_barang`, `plant`, `motif`, `warna`, `ukuran`, `tipe`, `created_at`, `user_created`, `userId`,`tgl_po`,`no_po`,`jml_po`,`jml_po_meter`,`keterangan`,`periode_po`) VALUES (NULL,'$last_id','$id_po','$id_po_detail','$data_cek_barang[id_barang]','$data_cek_select[plant]','$data_cek_select[motif]','$data_cek_select[warna]','$data_cek_select[ukuran]','$data_cek_select[tipe]',now(),'$_SESSION[userapp]','$_SESSION[userId]','$data_cek[tgl_realisasi]','','$data_cek[eco]','$jml_meter','','PO Bulan Ini')");
                            }

                        } else {

                            if($data_cek['customer'] !== 'GUDANG') {
                                
                                $last_id = $data_cek_transaksi['id_po_transaksi'];
                                $select_data = mysqli_query($con,"SELECT * FROM tbl_po_transaksi WHERE id_po_transaksi = '$data_cek_transaksi[id_po_transaksi]' AND motif = '$data_cek[motif]' AND warna = '$data_cek[warna]' AND ukuran = '$data_cek_barang[nama_ukuran]' AND kwalitas = 'Eco' AND tipe = '$data_cek_barang[nama_tipe]' AND plant = '$data_cek[plant]'");
                                $data_cek_select = mysqli_fetch_array($select_data);

                                if($data_cek_select['id_po_transaksi'] == $data_cek_transaksi['id_po_transaksi']) {
                                    
                                    $last_id = $data_cek_transaksi['id_po_transaksi'];
                                    $jml_meter = $data_cek['eco'] * $data_cek_barang['volume'];

                                    $add = mysqli_query($con,"INSERT INTO tbl_po_transaksi_detail (`id_po_transaksi_detail`, `id_po_transaksi`, `id_po`, `id_po_detail`, `id_barang`, `plant`, `motif`, `warna`, `ukuran`, `tipe`, `created_at`, `user_created`, `userId`,`tgl_po`,`no_po`,`jml_po`,`jml_po_meter`,`keterangan`,`periode_po`) VALUES (NULL,'$last_id','$id_po','$id_po_detail','$data_cek_barang[id_barang]','$data_cek_select[plant]','$data_cek_select[motif]','$data_cek_select[warna]','$data_cek_select[ukuran]','$data_cek_select[tipe]',now(),'$_SESSION[userapp]','$_SESSION[userId]','$data_cek[tgl_realisasi]','','$data_cek[eco]','$jml_meter','','PO Bulan Ini')");
                                }
                            }
                        }
                    }
                    if($data_cek['exp'] > 0) {
                        // Insert into tbl_po_transaksi
                        $query_cek_transaksi = mysqli_query($con,"SELECT * FROM tbl_po_transaksi WHERE id_po_detail = '$id_po_detail' AND id_barang = '$data_cek_barang[id_barang]' AND plant = '$data_cek[plant]' AND motif = '$data_cek[motif]' AND warna = '$data_cek[warna]' AND ukuran = '$data_cek_barang[nama_ukuran]' AND kwalitas = 'Exp' AND tipe = '$data_cek_barang[nama_tipe]'");
                        $data_cek_transaksi = mysqli_fetch_array($query_cek_transaksi);
                        
                        if(mysqli_num_rows($query_cek_transaksi) < 1) {
                            $query_add = mysqli_query($con,"INSERT INTO `tbl_po_transaksi`(`id_po_transaksi`, `id_po`, `id_po_detail`, `id_barang`, `plant`, `motif`, `kwalitas`, `warna`, `ukuran`, `tipe`, `tgl_po`, `no_po`, `jml_forecast`, `jml_po`, `created_at`, `user_created`, `userId`) VALUES (NULL,'$id_po','$id_po_detail','$data_cek_barang[id_barang]','$data_cek[plant]','$data_cek[motif]','Exp','$data_cek[warna]','$data_cek_barang[nama_ukuran]','$data_cek_barang[nama_tipe]','','$data_cek[no_po]','0','$total_exp',now(),'$_SESSION[userapp]','$_SESSION[userId]')");

                            if($data_cek['customer'] !== 'GUDANG') {
                                $last_id = mysqli_insert_id($con);

                                $select_data = mysqli_query($con,"SELECT * FROM tbl_po_transaksi WHERE id_po_transaksi = '$last_id'");
                                $data_cek_select = mysqli_fetch_array($select_data);

                                $jml_meter = $data_cek['exp'] * $data_cek_barang['volume'];

                                $add = mysqli_query($con,"INSERT INTO tbl_po_transaksi_detail (`id_po_transaksi_detail`, `id_po_transaksi`, `id_po`, `id_po_detail`, `id_barang`, `plant`, `motif`, `warna`, `ukuran`, `tipe`, `created_at`, `user_created`, `userId`,`tgl_po`,`no_po`,`jml_po`,`jml_po_meter`,`keterangan`,`periode_po`) VALUES (NULL,'$last_id','$id_po','$id_po_detail','$data_cek_barang[id_barang]','$data_cek_select[plant]','$data_cek_select[motif]','$data_cek_select[warna]','$data_cek_select[ukuran]','$data_cek_select[tipe]',now(),'$_SESSION[userapp]','$_SESSION[userId]','$data_cek[tgl_realisasi]','','$data_cek[exp]','$jml_meter','','PO Bulan Ini')");

                            }
                        } else {

                            if($data_cek['customer'] !== 'GUDANG') {

                                $select_data = mysqli_query($con,"SELECT * FROM tbl_po_transaksi WHERE id_po_transaksi = '$data_cek_transaksi[id_po_transaksi]' AND motif = '$data_cek[motif]' AND warna = '$data_cek[warna]' AND ukuran = '$data_cek_barang[nama_ukuran]' AND kwalitas = 'Exp' AND tipe = '$data_cek_barang[nama_tipe]' AND plant = '$data_cek[plant]'");
                                $data_cek_select = mysqli_fetch_array($select_data);

                                if($data_cek_select['id_po_transaksi'] == $data_cek_transaksi['id_po_transaksi']) {
                                    $last_id = $data_cek_transaksi['id_po_transaksi'];
                                    $jml_meter = $data_cek['exp'] * $data_cek_barang['volume'];

                                    $add = mysqli_query($con,"INSERT INTO tbl_po_transaksi_detail (`id_po_transaksi_detail`, `id_po_transaksi`, `id_po`, `id_po_detail`, `id_barang`, `plant`, `motif`, `warna`, `ukuran`, `tipe`, `created_at`, `user_created`, `userId`,`tgl_po`,`no_po`,`jml_po`,`jml_po_meter`,`keterangan`,`periode_po`) VALUES (NULL,'$last_id','$id_po','$id_po_detail','$data_cek_barang[id_barang]','$data_cek_select[plant]','$data_cek_select[motif]','$data_cek_select[warna]','$data_cek_select[ukuran]','$data_cek_select[tipe]',now(),'$_SESSION[userapp]','$_SESSION[userId]','$data_cek[tgl_realisasi]','','$data_cek[exp]','$jml_meter','','PO Bulan Ini')");
                                }
                            }
                        }
                    }
                    
                }
            }
        }
    }
    
    if($query_add)
    {
        echo '
        <script>
            swal({
                text: "Data berhasil ditambahkan !!",
                icon: "success",
                type: "success"
            }).then(function() {
                window.location.href = "'.$BaseUrl.'/po&pilihsj='.$kode.'&detId='.$kodeDetail.'&token='.$token.'.php";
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

else if(isset($_POST['hapus-list'])) {

    $id_po              = $kode;
    $id_po_detail       = $kodeDetail;

    $nmr_sj            = $_POST['nmr_sj'];

    for($i=0;$i<count($nmr_sj);$i++) {
        
        if($nmr_sj[$i] == 'ALL') {
            $query_del  = mysqli_query($con,"DELETE FROM tbl_po_realisasi WHERE id_po_detail = '$kodeDetail'");
        } else {
            $query_del  = mysqli_query($con,"DELETE FROM tbl_po_realisasi WHERE nmr_sj = '$nmr_sj[$i]' AND user_created = '$_SESSION[userapp]'");
        }
           
    }
    
    if($query_del)
    {
        echo '
        <script>
            swal({
                text: "Data berhasil dihapus !!",
                icon: "success",
                type: "success"
            }).then(function() {
                window.location.href = "'.$BaseUrl.'/po&pilihsj='.$kode.'&detId='.$kodeDetail.'&token='.$token.'.php";
            });
        </script>
        ';
    }
    else    
    {
        echo '
        <script>
            swal({
                title: "Data gagal dihapus !!",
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

$query_total = mysqli_query($con,"SELECT a.jmlForecast, b.jmlPo, c.tot, d.tot_exp, e.tot_eco FROM (
    SELECT SUM(jml_forecast) AS jmlForecast, id_po_detail FROM tbl_po_transaksi WHERE id_po_detail = '".$kodeDetail."'
    ) AS a LEFT JOIN ( SELECT SUM(jml_po) AS jmlPo, id_po_detail FROM tbl_po_transaksi_detail WHERE id_po_detail = '".$kodeDetail."'
    ) AS b ON a.id_po_detail = b.id_po_detail LEFT JOIN  (
    SELECT SUM(tot) AS tot,id_po_detail FROM(
    SELECT total AS tot,id_po_detail FROM tbl_po_realisasi) 
    AS v WHERE 1=1 GROUP BY id_po_detail
    ) AS c ON b.id_po_detail = c.id_po_detail LEFT JOIN (
    SELECT SUM(tot_exp) AS tot_exp,id_po_detail FROM(
    SELECT EXP AS tot_exp,id_po_detail FROM tbl_po_realisasi) 
    AS v WHERE 1=1 GROUP BY id_po_detail
    ) AS d ON c.id_po_detail = d.id_po_detail LEFT JOIN (
    SELECT SUM(tot_eco) AS tot_eco,id_po_detail FROM(
    SELECT eco AS tot_eco,id_po_detail FROM tbl_po_realisasi) 
    AS v WHERE 1=1 GROUP BY id_po_detail
    ) AS e ON d.id_po_detail = e.id_po_detail");

$data_total = mysqli_fetch_array($query_total);

$query_list = mysqli_query($con, "SELECT * FROM tbl_po_realisasi WHERE id_po_detail = '$kodeDetail' ORDER BY id_po_realisasi");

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
                <p><a href="po&tambahpo=<?php echo $data['id_po']; ?>&cust=<?php echo $data['id_po_detail']; ?>&token=75cc41e32087882305e1b1f750f0aa07.php" class="btn btn-lg btn-block btn-flat btn-warning"><i class="fa fa-backward"></i> Kembali</a></p>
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
                                <td style="width:150px;font-weight:bold">Total Realisasi</td>
                                <td> : <?php echo rupiah($data_total["tot"]); ?></td>
                            </tr>
                            <tr>
                                <td style="width:150px;font-weight:bold">Exp</td>
                                <td> : <?php echo rupiah($data_total["tot_exp"]); ?></td>
                            </tr>
                            <tr>
                                <td style="width:150px;font-weight:bold">Eco</td>
                                <td> : <?php echo rupiah($data_total["tot_eco"]); ?></td>
                            </tr>
                            <tr>
                                <td style="width:150px;font-weight:bold">Outstanding</td>
                                <td> : <?php echo rupiah($data_total["jmlPo"]-$data_total["tot"]); ?></td>
                            </tr>
                        </table>
                    </div>
                </div>

                <div class="row">
                    <!-- VIEW -->
                    <div class="col-md-12">
                        <p>
                            <input type="hidden" name="daerah" id="daerah" value="<?php echo $data['daerah']; ?>">
                            <input type="hidden" name="id_po_detail" id="detailId" value="<?php echo $data['id_po']; ?>">
                            <input type="hidden" name="user_created" id="detailUser" value="<?php echo $data['id_po_detail']; ?>">
                            <?php 
                                if($_SESSION["role"]== 'MKT' || $_SESSION['role'] == 'ANALYST') {
                                    echo'<button class="btn btn-sm btn-flat bg-grey" style="color:grey;border:1px solid grey;cursor:no-drop"><i class="fa fa-edit"></i> Input No SJ</button>&nbsp;'; 
                                } else {
                                    echo'<button data-toggle="modal" data-target="#tambah-sj" name="simpan-list" class="btn btn-success btn-sm"><i class="fa fa-edit"></i> Input No SJ</button> &nbsp;&nbsp;&nbsp;';
                                    echo'<button data-toggle="modal" data-target="#hapus-sj" name="simpan-list" class="btn btn-danger btn-sm"><i class="fa fa-trash-o"></i> Hapus No SJ</button>';
                                }
                            ?>
                            
                        </p>
                        <div class="box box-success">
                            <div class="box-body">
                                <div class="table-nowrap">
                                    <div class="overflow-auto">
                                        <?php 
                                        echo '
                                        <table id="example3" class="table table-condensed table-striped table-responsive table-bordered nowrap">
                                            <thead>
                                                <tr>
                                                    <th></th>
                                                    <th>No</th>
                                                    <th>Tgl Realisasi</th>
                                                    <th>Nmr SJ</th>
                                                    <th>Plant</th>
                                                    <th>Motif</th>
                                                    <th>Warna</th>
                                                    <th>Ekspedisi</th>
                                                    <th>EXP</th>
                                                    <th>ECO</th>
                                                    <th>TOTAL</th>
                                                    <th>KET 1</th>
                                                    <th>KET 2</th>
                                                    <th>Shading</th>
                                                    <th>Switching</th>
                                                </tr> 
                                            </thead>
                                            <tbody>';
                                                    $no=1;
                                                    foreach($query_list as $cust)
                                                    {
                                                        echo '<tr>';
                                                        echo '<td>';
                                                        if($_SESSION["role"]== 'MKT' || $_SESSION['role'] == 'ANALYST') {
                                                        echo '<center><a href="#" type="button" class="btn btn-grey btn-xs" style="color:grey;border:1px solid grey;cursor:no-drop"><i class="fa fa-edit"></i></a> &nbsp;&nbsp; <a href="#" class="btn btn-grey btn-xs" style="color:grey;border:1px solid grey;cursor:no-drop"><i class="fa fa-trash-o"></i></a></center>';
                                                        } else {
                                                        echo '<center><a href="" type="button" class="btn btn-primary btn-xs" data-toggle="modal" data-target="#edit-master'.$cust['id_po_realisasi'].'"><i class="fa fa-edit"></i></a> &nbsp;&nbsp; <a href="'.$BaseUrl.'/hapus.php?code='.$kode.'&cust='.$kodeDetail.'&transId='.$cust['id_po_transaksi'].'&realisasi='.$cust['id_po_realisasi'].'&token='.$token.'.php" class="btn btn-danger btn-xs" onClick="return confirm(\'Apakah Anda yakin menghapus data ini, Karna akan menghapus data dengan Nomor SJ yang sama ? \')"><i class="fa fa-trash-o"></i></a></center>';
                                                        }
                                                        
                                                        echo'</td>';
                                                        echo '<td>'.$no.'</td>';
                                                        echo '<td>'.$cust["tgl_realisasi"].'</td>';
                                                        echo '<td>'.$cust["nmr_sj"].'</td>';
                                                        echo '<td>'.$cust["plant"].'</td>';
                                                        echo '<td>'.$cust["motif"].'</td>';
                                                        echo '<td>'.$cust["warna"].'</td>';
                                                        echo '<td>'.$cust["ekspedisi"].'</td>';
                                                        echo '<td>'.rupiah($cust["exp"]).'</td>';
                                                        echo '<td>'.rupiah($cust["eco"]).'</td>';
                                                        echo '<td>'.rupiah($cust["total"]).'</td>';
                                                        echo '<td>'.$cust["ket_1"].'</td>';
                                                        echo '<td>'.$cust["ket_2"].'</td>';
                                                        echo '<td>'.$cust["shading"].'</td>';
                                                        echo '<td style="color:red;font-weight:bold;">'.$cust['ket_switching'].'</td>';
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
                                        </table>'; ?>
                                        
                                        <!--
                                        <table id="tabel-list" class="table table-condensed table-striped table-bordered nowrap">
                                            <thead>
                                                <tr>
                                                    <th><input type="checkbox" name="pilihall[]" class="minimal-red"></th>
                                                    <th>Tgl Realisasi</th>
                                                    <th>Nomor SJ</th>
                                                    <th>Motif</th>
                                                    <th>Warna</th>
                                                    <th>Ukuran</th>
                                                    <th>Tipe</th>
                                                    <th>Plant</th>
                                                    <th>Customer / Gudang</th>
                                                    <th>Daerah</th>
                                                    <th>Exp</th>
                                                    <th>Eco</th>
                                                    <th>Total</th>
                                                    <th>Ekspedisi</th>
                                                    <th>Ket 1</th>
                                                    <th>Ket 2</th>
                                                    <th>Shading</th>
                                                    <th>Subplant</th>
                                                </tr> 
                                            </thead>
                                        </table>
                                        -->
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
		</div>
	</section>
</div>


<div class="modal fade" id="tambah-sj">
	<div class="modal-dialog modal-md">
		<div class="modal-content">
  			<div class="modal-header">
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
      			<span aria-hidden="true">&times;</span></button>
    			<h4 class="modal-title"><i class="fa fa-edit"></i> Tambah Nomor SJ</h4>
  			</div>
			<div class="modal-body">
                <form role="form" action="" method="POST" enctype="multipart/form-data">	
                    <div class="box-body">
                        <div class="row">
                            <div class="col-md-12" style="margin-bottom:10px" >
                                <label for="exampleInputEmail1">Customer</label>
                                <input type="text" name="tahun" class='form-control' value="<?php echo $data['nama_customer']; ?>" autocomplete="off" readonly>
                            </div>
                            <div class="col-md-12" style="margin-bottom:10px" >
                                <label for="exampleInputEmail1">Daerah</label>
                                <input type="text" name="bulan" class='form-control' value="<?php echo strtoupper($data['nama_cabang']); ?>" autocomplete="off" readonly>
                            </div>
                            <div class="col-md-12" style="margin-bottom:10px">
                                <label for="exampleInputEmail1">Nomor SJ</label>
                                <select name="nmr_sj[]" class="form-control select2" style="width:100%" multiple required>
                                    <?php
                                        $query = $database->tampilNoSJ($con,$data['nama_cabang'],$data['thn_po']);
                                        echo "<option>-- Pilih No SJ --</option>";
                                        foreach ($query as $barang) {
                                            echo "<option value='".$barang['nmr_sj']."'>".$barang['nmr_sj']." </option>";
                                        }
                                    ?>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="box-footer">
                        <button type="submit" name="simpan-list" class="btn btn-md btn-danger"><i class="fa fa-edit"></i> Simpan</button>
                    </div>
                </form>
  			</div>
		</div>
		<!-- /.modal-content -->
	</div>
	<!-- /.modal-dialog -->
</div>
<!-- /.modal -->

<div class="modal fade" id="hapus-sj">
	<div class="modal-dialog modal-md">
		<div class="modal-content">
  			<div class="modal-header">
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
      			<span aria-hidden="true">&times;</span></button>
    			<h4 class="modal-title"><i class="fa fa-edit"></i> Hapus Nomor SJ</h4>
  			</div>
			<div class="modal-body">
                <form role="form" action="" method="POST" enctype="multipart/form-data">	
                    <div class="box-body">
                        <div class="row">
                            <div class="col-md-12" style="margin-bottom:10px" >
                                <label for="exampleInputEmail1">Customer</label>
                                <input type="text" name="tahun" class='form-control' value="<?php echo $data['nama_customer']; ?>" autocomplete="off" readonly>
                            </div>
                            <div class="col-md-12" style="margin-bottom:10px" >
                                <label for="exampleInputEmail1">Daerah</label>
                                <input type="text" name="bulan" class='form-control' value="<?php echo strtoupper($data['nama_cabang']); ?>" autocomplete="off" readonly>
                            </div>
                            <div class="col-md-12" style="margin-bottom:10px">
                                <label for="exampleInputEmail1">Nomor SJ</label>
                                <select name="nmr_sj[]" class="form-control select2" style="width:100%" multiple required>
                                    <?php
                                        $query = $database->tampilNoSJ($con,$data['nama_cabang'],$data['thn_po']);
                                        echo "<option value='ALL'>-- Hapus Semua No SJ --</option>";
                                        foreach ($query as $barang) {
                                            echo "<option value='".$barang['nmr_sj']."'>".$barang['nmr_sj']." </option>";
                                        }
                                    ?>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="box-footer">
                        <button type="submit" name="hapus-list" class="btn btn-md btn-danger"><i class="fa fa-edit"></i> Hapus</button>
                    </div>
                </form>
  			</div>
		</div>
		<!-- /.modal-content -->
	</div>
	<!-- /.modal-dialog -->
</div>
<!-- /.modal -->
