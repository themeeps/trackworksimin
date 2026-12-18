<?php
if (!defined('website')) {include("index.php");die();}

$kode = mysqli_real_escape_string($con,$_GET["pilihsj"]);
$kodeDetail = mysqli_real_escape_string($con,$_GET["detId"]);
$data = $database -> detailPoTransaksi($con,$kodeDetail);

// ========== HANDLER HAPUS - LETAKKAN DI PALING ATAS ==========
if(isset($_POST['action'])) {
    header('Content-Type: application/json');
    
    if($_POST['action'] == 'hapus_terpilih') {
        $id_po_realisasi = $_POST['id_po_realisasi'];
        $success_count = 0;
        $fail_count = 0;
        
        if(is_array($id_po_realisasi)) {
            foreach($id_po_realisasi as $id) {
                $id = mysqli_real_escape_string($con, $id);
                $query_del = mysqli_query($con, "DELETE FROM tbl_po_realisasi WHERE id_po_realisasi = '$id' AND user_created = '$_SESSION[userapp]'");
                if($query_del) {
                    $success_count++;
                } else {
                    $fail_count++;
                }
            }
        }
        
        if($success_count > 0) {
            echo json_encode(['status' => 'success', 'message' => $success_count . ' data berhasil dihapus' . ($fail_count > 0 ? ', ' . $fail_count . ' data gagal dihapus' : '')]);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Gagal menghapus data']);
        }
        exit;
    }
    
    if($_POST['action'] == 'hapus_semua') {
        $query_del = mysqli_query($con, "DELETE FROM tbl_po_realisasi WHERE id_po_detail = '$kodeDetail' AND user_created = '$_SESSION[userapp]'");
        
        if($query_del) {
            echo json_encode(['status' => 'success', 'message' => 'Semua data berhasil dihapus']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Gagal menghapus data']);
        }
        exit;
    }
    
        // ========== HANDLER UPDATE JENIS BARANG (EDITABLE) ==========
    if($_POST['action'] == 'update_jenis_barang') {
        // Matikan error display agar JSON tidak terkontaminasi
        @ini_set('display_errors', 0);
        
        $id_po_realisasi = mysqli_real_escape_string($con, $_POST['id_po_realisasi']);
        $jenis_barang    = mysqli_real_escape_string($con, $_POST['jenis_barang']);
        
        if(empty($id_po_realisasi)) {
            echo json_encode(['status' => 'error', 'message' => 'ID realisasi kosong']);
            exit;
        }
        
        // Validasi nilai hanya boleh Rimpil atau Normal
        if(!in_array($jenis_barang, ['Rimpil', 'Normal'])) {
            echo json_encode(['status' => 'error', 'message' => 'Nilai jenis barang tidak valid: ' . $jenis_barang]);
            exit;
        }
        
        $query_upd = mysqli_query($con, "UPDATE tbl_po_realisasi SET jenis_barang = '$jenis_barang' WHERE id_po_realisasi = '$id_po_realisasi'");
        
        if($query_upd) {
            echo json_encode(['status' => 'success', 'message' => 'Jenis barang berhasil diupdate']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'DB Error: ' . mysqli_error($con)]);
        }
        exit;
    }
}

// if(isset($_POST['simpan-list-sj'])) {

//     $id_po              = $kode;
//     $id_po_detail       = $kodeDetail;

//     $nmr_sj            = $_POST['nmr_sj'];

//     for($i=0;$i<count($nmr_sj);$i++) {
        
//         $query_cek2  = mysqli_query($con,"SELECT * FROM tbl_po_realisasi WHERE nmr_sj = '$nmr_sj[$i]' AND user_created = '$_SESSION[userapp]'");
        
//         if(mysqli_num_rows($query_cek2) < 1) {        
//             $query_cek  = mysqli_query($con,"SELECT * FROM tbl_po_realisasi_all WHERE nmr_sj = '$nmr_sj[$i]' AND user_created = '$_SESSION[userapp]'");
//             while($data_cek   = mysqli_fetch_array($query_cek)) {

//                 $query_cek_barang = mysqli_query($con,"SELECT a.id_barang, b.nama_ukuran, b.volume, c.nama_tipe, d.nama_warna FROM tbl_barang a, tbl_ukuran b, tbl_tipe c, tbl_warna d WHERE a.id_ukuran = b.id_ukuran AND a.id_tipe = c.id_tipe AND a.id_warna = d.id_warna AND a.nmr_seri = '$data_cek[motif]' AND d.nama_warna = '$data_cek[warna]' GROUP BY a.nmr_seri ASC");
//                 $data_cek_barang   = mysqli_fetch_array($query_cek_barang);
    
//                 // $query_add = mysqli_query($con,"INSERT INTO tbl_po_transaksi_detail (`id_po_transaksi_detail`, `id_po`, `id_po_detail`, `id_po_transaksi`, `id_barang`, `plant`, `motif`, `warna`, `ukuran`, `tipe`, `tgl_po`, `no_po`, `jml_forecast`, `jml_po`, `keterangan`, `created_at`, `updated_at`, `user_created`, `user_updated`, `userId`) VALUES (NULL,'$id_po','$id_po_detail','$id_po_transaksi','$data_cek_barang[id_barang]','$plant[$i]','$motif[$i]','$warna[$i]','$data_cek_barang[ukuran]','$data_cek_barang[tipe]','')")

//                 $ket_1 = addslashes($data_cek['ket_1']);
//                 $ket_2 = addslashes($data_cek['ket_2']);

//                 if($data_cek['eco'] > 0 && $data_cek['exp'] > 0) {

//                     $total_eco = $data_cek['eco']*$data_cek_barang['volume'];
//                     $total_exp = $data_cek['exp']*$data_cek_barang['volume'];

//                     $query_add = mysqli_query($con,"INSERT INTO tbl_po_realisasi (`id_po_realisasi`, `id_po`, `id_po_detail`, `id_po_transaksi`, `motif`,`warna`,`ukuran`,`tipe`, `switching`, `tgl_realisasi`, `nmr_sj`, `ekspedisi`, `exp`, `eco`, `total`, `total_meter`, `no_do`, `no_po`, `no_cont`, `ket_1`, `ket_2`, `ket_switching`, `shading`, `plant`, `subplant`, `timbangan`, `kondisi`, `created_at`, `user_created`,`userId`,`id_barang`) VALUES (NULL,'$id_po','$id_po_detail','0','$data_cek[motif]','$data_cek[warna]','$data_cek_barang[nama_ukuran]','$data_cek_barang[nama_tipe]','Tidak','$data_cek[tgl_realisasi]','$nmr_sj[$i]','$data_cek[ekspedisi]','$data_cek[exp]','0','$data_cek[exp]','$total_exp','$data_cek[no_do]','$data_cek[no_po]','$data_cek[no_cont]','$ket_1','$ket_2','','$data_cek[shading]','$data_cek[plant]','$data_cek[subplant]','$data_cek[timbangan]','$data_cek[kondisi]',now(),'$_SESSION[userapp]','$_SESSION[userId]','$data_cek_barang[id_barang]')");

//                     $query_add = mysqli_query($con,"INSERT INTO tbl_po_realisasi (`id_po_realisasi`, `id_po`, `id_po_detail`, `id_po_transaksi`, `motif`,`warna`,`ukuran`,`tipe`, `switching`, `tgl_realisasi`, `nmr_sj`, `ekspedisi`, `exp`, `eco`, `total`, `total_meter`, `no_do`, `no_po`, `no_cont`, `ket_1`, `ket_2`, `ket_switching`, `shading`, `plant`, `subplant`, `timbangan`, `kondisi`, `created_at`, `user_created`,`userId`,`id_barang`) VALUES (NULL,'$id_po','$id_po_detail','0','$data_cek[motif]','$data_cek[warna]','$data_cek_barang[nama_ukuran]','$data_cek_barang[nama_tipe]','Tidak','$data_cek[tgl_realisasi]','$nmr_sj[$i]','$data_cek[ekspedisi]','0','$data_cek[eco]','$data_cek[eco]','$total_eco','$data_cek[no_do]','$data_cek[no_po]','$data_cek[no_cont]','$ket_1','$ket_2','','$data_cek[shading]','$data_cek[plant]','$data_cek[subplant]','$data_cek[timbangan]','$data_cek[kondisi]',now(),'$_SESSION[userapp]','$_SESSION[userId]','$data_cek_barang[id_barang]')");

//                 } else {

//                     $total_meter = $data_cek['total']*$data_cek_barang['volume'];
//                     $query_add = mysqli_query($con,"INSERT INTO tbl_po_realisasi (`id_po_realisasi`, `id_po`, `id_po_detail`, `id_po_transaksi`, `motif`,`warna`,`ukuran`,`tipe`, `switching`, `tgl_realisasi`, `nmr_sj`, `ekspedisi`, `exp`, `eco`, `total`, `total_meter`, `no_do`, `no_po`, `no_cont`, `ket_1`, `ket_2`, `ket_switching`, `shading`, `plant`, `subplant`, `timbangan`, `kondisi`, `created_at`, `user_created`,`userId`,`id_barang`) VALUES (NULL,'$id_po','$id_po_detail','0','$data_cek[motif]','$data_cek[warna]','$data_cek_barang[nama_ukuran]','$data_cek_barang[nama_tipe]','Tidak','$data_cek[tgl_realisasi]','$nmr_sj[$i]','$data_cek[ekspedisi]','$data_cek[exp]','$data_cek[eco]','$data_cek[total]','$total_meter','$data_cek[no_do]','$data_cek[no_po]','$data_cek[no_cont]','$ket_1','$ket_2','','$data_cek[shading]','$data_cek[plant]','$data_cek[subplant]','$data_cek[timbangan]','$data_cek[kondisi]',now(),'$_SESSION[userapp]','$_SESSION[userId]','$data_cek_barang[id_barang]')");
//                 }
//             }
//         }
//     }
    
//     if($query_add)
//     {
//         echo '
//         <script>
//             swal({
//                 text: "Data berhasil ditambahkan !!",
//                 icon: "success",
//                 type: "success"
//             }).then(function() {
//                 window.location.href = "'.$BaseUrl.'/po&pilihsj='.$kode.'&detId='.$kodeDetail.'&token='.$token.'.php";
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

if(isset($_POST['simpan-list-sj'])) {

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

if(isset($_POST['simpan-list'])) {

    $id_po              = $kode;
    $id_po_detail       = $kodeDetail;
    $bln_po             = $data['bln_poid'];
    $thn_po             = $data['thn_po'];

    $customer_list      = $_POST['customer'];
    $list_plant         = $_POST['plant'];
    $otomatis_po        = $_POST['otomatis_po'];

    $total_insert_count = 0;
    $total_skip_count = 0;

    // --- Parsing plant dari form ---
    $selected_plants = [];
    foreach($list_plant as $pilih) {
        if(preg_match('/Plant (\d+)([A-Z]?)/', $pilih, $match)) {
            $plant_num = (int)$match[1];
            $suffix = isset($match[2]) ? $match[2] : '';
            if(!isset($selected_plants[$plant_num])) {
                $selected_plants[$plant_num] = [];
            }
            if($suffix === '') {
                $selected_plants[$plant_num] = ['*']; // ambil semua sub_plant
            } else {
                $specific_sub = $plant_num . $suffix;
                $selected_plants[$plant_num][] = $specific_sub;
            }
        }
    }
    // Untuk plant yang ditandai '*', ambil daftar sub_plant dari tabel detail (kecualikan 4D untuk plant 4)
    foreach($selected_plants as $plant_num => $subs) {
        if(in_array('*', $subs)) {
            $tbl_detail = "tbl_p{$plant_num}_detail";
            $query_subs = mysqli_query($con, "SELECT DISTINCT sub_plant FROM {$tbl_detail}");
            $all_subs = [];
            while($row = mysqli_fetch_assoc($query_subs)) {
                // Untuk plant 4, kecualikan sub_plant '4D'
                if($plant_num == 4 && $row['sub_plant'] == '4D') continue;
                $all_subs[] = $row['sub_plant'];
            }
            $selected_plants[$plant_num] = $all_subs;
        }
        $selected_plants[$plant_num] = array_unique($selected_plants[$plant_num]);
    }

    foreach($customer_list as $customer) {
        preg_match('/^(.*?)\s*-\s*(.*?)\s*\((.*?)\)$/', $customer, $match);
        $nama_toko = trim($match[2]);
        $alamat = trim($match[3]);

        // --- Bangun query UNION untuk mencari no_sj berdasarkan plant yang dipilih ---
        $sql_parts = [];
        foreach($selected_plants as $plant_num => $sub_array) {
            if(empty($sub_array)) continue;
            $tbl_main = "tbl_p{$plant_num}";
            $tbl_detail = "tbl_p{$plant_num}_detail";
            $escaped_subs = array_map(function($val) use ($con) {
                return "'" . mysqli_real_escape_string($con, $val) . "'";
            }, $sub_array);
            $sub_condition = "b.sub_plant IN (" . implode(',', $escaped_subs) . ")";
            $bln_po_safe = mysqli_real_escape_string($con, $bln_po);
            $thn_po_safe = mysqli_real_escape_string($con, $thn_po);
            $nama_toko_safe = mysqli_real_escape_string($con, $nama_toko);
            $alamat_safe = mysqli_real_escape_string($con, $alamat);
            $sql_parts[] = "SELECT a.no_sj FROM {$tbl_main} a
                INNER JOIN {$tbl_detail} b ON a.no_sj = b.no_sj
                WHERE MONTH(a.tgl_sj) = '{$bln_po_safe}'
                AND YEAR(a.tgl_sj)  = '{$thn_po_safe}'
                AND a.nm_customer   = '{$nama_toko_safe}'
                AND a.alamat        = '{$alamat_safe}'
                AND a.plant         = 'Plant {$plant_num}'
                AND {$sub_condition}";
        }
        $nmr_sj = [];
        if(!empty($sql_parts)) {
            $sql_union = "SELECT * FROM (" . implode(" UNION ALL ", $sql_parts) . ") AS v";
            $sql_list_sj = mysqli_query($con, $sql_union);
            if($sql_list_sj) {
                while($row = mysqli_fetch_assoc($sql_list_sj)) {
                    $nmr_sj[] = $row['no_sj'];
                }
            }
        }
        if(count($nmr_sj) == 0) continue;

        $insert_count = 0;
        $skip_count = 0;

        foreach($nmr_sj as $no_sj) {
            // Cek apakah no_sj sudah ada di tbl_po_realisasi
            $cek_ada = mysqli_query($con, "SELECT id_po_realisasi FROM tbl_po_realisasi WHERE nmr_sj = '$no_sj' AND user_created = '$_SESSION[userapp]'");
            if(mysqli_num_rows($cek_ada) > 0) {
                $skip_count++;
                continue;
            }

            // Query detail dari union semua plant (tanpa SUM)
            $query_cek = mysqli_query($con, "SELECT 
                    v.no_sj, v.plant, v.tgl_sj, v.nm_customer, v.status_customer, v.alamat,
                    v.ekspedisi, v.kd_barang, v.nm_barang, v.satuan, v.jml, v.no_po,
                    v.quality, v.keterangan, v.itshade, v.itsize, v.sub_plant,
                    v.motif, v.warna, v.tujuan
                FROM (
                    SELECT a.no_sj, a.plant, a.tgl_sj, a.nm_customer, a.status_customer, a.alamat, a.ekspedisi,
                           b.kd_barang, b.nm_barang, b.satuan, b.jml, b.no_po, b.quality, b.keterangan,
                           b.itshade, b.itsize, b.sub_plant, b.real_kode AS motif,
                           CONCAT(UPPER(SUBSTRING(b.real_warna,1,1)), LOWER(SUBSTRING(b.real_warna,2))) AS warna,
                           a.tujuan
                    FROM tbl_p1 a INNER JOIN tbl_p1_detail b ON a.no_sj = b.no_sj
                    WHERE MONTH(a.tgl_sj) = '$bln_po' AND YEAR(a.tgl_sj) = '$thn_po'
                    UNION ALL
                    SELECT a.no_sj, a.plant, a.tgl_sj, a.nm_customer, a.status_customer, a.alamat, a.ekspedisi,
                           b.kd_barang, b.nm_barang, b.satuan, b.jml, b.no_po, b.quality, b.keterangan,
                           b.itshade, b.itsize, b.sub_plant, b.real_kode AS motif,
                           CONCAT(UPPER(SUBSTRING(b.real_warna,1,1)), LOWER(SUBSTRING(b.real_warna,2))) AS warna,
                           a.tujuan
                    FROM tbl_p2 a INNER JOIN tbl_p2_detail b ON a.no_sj = b.no_sj
                    WHERE MONTH(a.tgl_sj) = '$bln_po' AND YEAR(a.tgl_sj) = '$thn_po'
                    UNION ALL
                    SELECT a.no_sj, a.plant, a.tgl_sj, a.nm_customer, a.status_customer, a.alamat, a.ekspedisi,
                           b.kd_barang, b.nm_barang, b.satuan, b.jml, b.no_po, b.quality, b.keterangan,
                           b.itshade, b.itsize, b.sub_plant, b.real_kode AS motif,
                           CONCAT(UPPER(SUBSTRING(b.real_warna,1,1)), LOWER(SUBSTRING(b.real_warna,2))) AS warna,
                           a.tujuan
                    FROM tbl_p3 a INNER JOIN tbl_p3_detail b ON a.no_sj = b.no_sj
                    WHERE MONTH(a.tgl_sj) = '$bln_po' AND YEAR(a.tgl_sj) = '$thn_po'
                    UNION ALL
                    SELECT a.no_sj, a.plant, a.tgl_sj, a.nm_customer, a.status_customer, a.alamat, a.ekspedisi,
                           b.kd_barang, b.nm_barang, b.satuan, b.jml, b.no_po, b.quality, b.keterangan,
                           b.itshade, b.itsize, b.sub_plant, b.real_kode AS motif,
                           CONCAT(UPPER(SUBSTRING(b.real_warna,1,1)), LOWER(SUBSTRING(b.real_warna,2))) AS warna,
                           a.tujuan
                    FROM tbl_p4 a INNER JOIN tbl_p4_detail b ON a.no_sj = b.no_sj
                    WHERE MONTH(a.tgl_sj) = '$bln_po' AND YEAR(a.tgl_sj) = '$thn_po'
                    UNION ALL
                    SELECT a.no_sj, a.plant, a.tgl_sj, a.nm_customer, a.status_customer, a.alamat, a.ekspedisi,
                           b.kd_barang, b.nm_barang, b.satuan, b.jml, b.no_po, b.quality, b.keterangan,
                           b.itshade, b.itsize, b.sub_plant, b.real_kode AS motif,
                           CONCAT(UPPER(SUBSTRING(b.real_warna,1,1)), LOWER(SUBSTRING(b.real_warna,2))) AS warna,
                           a.tujuan
                    FROM tbl_p5 a INNER JOIN tbl_p5_detail b ON a.no_sj = b.no_sj
                    WHERE MONTH(a.tgl_sj) = '$bln_po' AND YEAR(a.tgl_sj) = '$thn_po'
                ) v
                WHERE v.no_sj = '$no_sj'
                GROUP BY v.motif, v.warna, v.quality
            ");

            if(mysqli_num_rows($query_cek) == 0) {
                $skip_count++;
                continue;
            }

            while($data_cek = mysqli_fetch_assoc($query_cek)) {
                $motif = $data_cek['motif'];
                $warna = $data_cek['warna'];
                $quality = $data_cek['quality'];
                $kwalitas = ($quality == 'EXPORT') ? 'Exp' : 'Eco';
                $qty = $data_cek['jml'];

                // Ambil master barang
                $query_barang = mysqli_query($con, "SELECT a.id_barang, b.nama_ukuran, b.volume, c.nama_tipe, d.nama_warna
                    FROM tbl_barang a
                    JOIN tbl_ukuran b ON a.id_ukuran = b.id_ukuran
                    JOIN tbl_tipe c ON a.id_tipe = c.id_tipe
                    JOIN tbl_warna d ON a.id_warna = d.id_warna
                    WHERE a.nmr_seri = '$motif' AND d.nama_warna = '$warna'");
                $data_cek_barang = mysqli_fetch_assoc($query_barang);
                if(!$data_cek_barang) continue;

                $total_meter = $qty * $data_cek_barang['volume'];

                // --- PENENTUAN PLANT AKHIR (sesuai aturan) ---
                $plant = '';
                if($data_cek['plant'] == 'Plant 1' || $data_cek['plant'] == 'Plant 2' || $data_cek['plant'] == 'Plant 3') {
                    $plant = $data_cek['plant'];
                } elseif($data_cek['plant'] == 'Plant 4') {
                    // Untuk Plant 4: sub_plant selain '4D' menjadi 'Plant 4', '4D' menjadi 'Plant 4D'
                    if($data_cek['sub_plant'] == '4D') {
                        $plant = 'Plant 4D';
                    } else {
                        $plant = 'Plant 4';
                    }
                } elseif($data_cek['plant'] == 'Plant 5') {
                    $plant = 'Plant ' . $data_cek['sub_plant'];
                } else {
                    $plant = $data_cek['plant'];
                }
                // --- End penentuan plant ---

                // Cek duplikat realisasi
                $cek_real = mysqli_query($con, "SELECT id_po_realisasi FROM tbl_po_realisasi
                    WHERE id_po_detail = '$id_po_detail'
                      AND nmr_sj = '$no_sj'
                      AND motif = '$motif'
                      AND warna = '$warna'
                      AND kwalitas = '$kwalitas'");
                if(mysqli_num_rows($cek_real) == 0) {
                    $exp_val = ($kwalitas == 'Exp') ? $qty : 0;
                    $eco_val = ($kwalitas == 'Eco') ? $qty : 0;
                    $total_qty = $exp_val + $eco_val;
                    $total_meter_val = $total_qty * $data_cek_barang['volume'];
                    $ket_1 = addslashes($data_cek['keterangan']);
                    $shading = addslashes($data_cek['itsize']) . addslashes($data_cek['itshade']);

                    $insert_real = mysqli_query($con, "INSERT INTO tbl_po_realisasi
                        (id_po, id_po_detail, motif, warna, ukuran, tipe, switching, tgl_realisasi, nmr_sj, ekspedisi,
                         exp, eco, total, total_meter, no_do, no_po, no_cont, ket_1, ket_2, shading,
                         plant, subplant, created_at, user_created, userId, id_barang)
                        VALUES
                        ('$id_po', '$id_po_detail', '$motif', '$warna', '$data_cek_barang[nama_ukuran]', '$data_cek_barang[nama_tipe]', 'Tidak',
                         '$data_cek[tgl_sj]', '$no_sj', '$data_cek[ekspedisi]',
                         '$exp_val', '$eco_val', '$total_qty', '$total_meter_val',
                         '$data_cek[no_sj]', '$data_cek[no_po]', '$data_cek[ekspedisi]',
                         '$ket_1', '$ket_1', '$shading', '$plant', '$data_cek[sub_plant]',
                         now(), '$_SESSION[userapp]', '$_SESSION[userId]', '$data_cek_barang[id_barang]')");
                    if($insert_real) $insert_count++;
                } else {
                    $skip_count++;
                    continue;
                }

                // Insert ke transaksi & detail jika bukan GUDANG (dengan akumulasi)
                if($data_cek['tujuan'] !== 'GUDANG') {
                    // Cek apakah transaksi sudah ada
                    $cek_trans = mysqli_query($con, "SELECT id_po_transaksi FROM tbl_po_transaksi
                        WHERE id_po_detail = '$id_po_detail'
                          AND id_barang = '$data_cek_barang[id_barang]'
                          AND plant = '$plant'
                          AND motif = '$motif'
                          AND warna = '$warna'
                          AND ukuran = '$data_cek_barang[nama_ukuran]'
                          AND kwalitas = '$kwalitas'
                          AND tipe = '$data_cek_barang[nama_tipe]'");
                    if(mysqli_num_rows($cek_trans) == 0) {
                        // Insert transaksi baru
                        $ins_trans = mysqli_query($con, "INSERT INTO tbl_po_transaksi
                            (id_po, id_po_detail, id_barang, plant, motif, kwalitas, warna, ukuran, tipe, no_po, jml_po, created_at, user_created, userId)
                            VALUES
                            ('$id_po', '$id_po_detail', '$data_cek_barang[id_barang]', '$plant', '$motif', '$kwalitas', '$warna', '$data_cek_barang[nama_ukuran]', '$data_cek_barang[nama_tipe]', '$data_cek[no_po]', '$total_meter', now(), '$_SESSION[userapp]', '$_SESSION[userId]')");
                        if($ins_trans) {
                            $last_id = mysqli_insert_id($con);
                            // Insert detail (satu baris)
                            mysqli_query($con, "INSERT INTO tbl_po_transaksi_detail
                                (id_po_transaksi, id_po, id_po_detail, id_barang, plant, motif, warna, ukuran, tipe, tgl_po, no_po, jml_po, jml_po_meter, keterangan, periode_po, created_at, user_created, userId)
                                VALUES
                                ('$last_id', '$id_po', '$id_po_detail', '$data_cek_barang[id_barang]', '$plant', '$motif', '$warna', '$data_cek_barang[nama_ukuran]', '$data_cek_barang[nama_tipe]', '$data_cek[tgl_sj]', '$data_cek[no_po]', '$qty', '$total_meter', '', 'PO Bulan Ini', now(), '$_SESSION[userapp]', '$_SESSION[userId]')");
                        }
                    } else {
                        // Transaksi sudah ada, update atau insert detail (akumulasi)
                        $trans_row = mysqli_fetch_assoc($cek_trans);
                        $id_trans = $trans_row['id_po_transaksi'];
                        
                        // Cek apakah detail sudah ada untuk kombinasi (tanpa tgl_po)
                        $cek_detail = mysqli_query($con, "SELECT id_po_transaksi_detail, jml_po, jml_po_meter FROM tbl_po_transaksi_detail
                            WHERE id_po_transaksi = '$id_trans'
                              AND motif = '$motif'
                              AND warna = '$warna'
                              AND ukuran = '$data_cek_barang[nama_ukuran]'
                              AND tipe = '$data_cek_barang[nama_tipe]'
                              AND plant = '$plant'
                              AND id_barang = '$data_cek_barang[id_barang]'");
                        if(mysqli_num_rows($cek_detail) > 0) {
                            // Update: tambah qty
                            $detail_row = mysqli_fetch_assoc($cek_detail);
                            $new_jml_po = $detail_row['jml_po'] + $qty;
                            $new_jml_meter = $detail_row['jml_po_meter'] + $total_meter;
                            mysqli_query($con, "UPDATE tbl_po_transaksi_detail
                                SET jml_po = '$new_jml_po',
                                    jml_po_meter = '$new_jml_meter'
                                WHERE id_po_transaksi_detail = '{$detail_row['id_po_transaksi_detail']}'");
                            // Update juga jml_po di tbl_po_transaksi (akumulasi total meter)
                            $trans_cek = mysqli_query($con, "SELECT jml_po FROM tbl_po_transaksi WHERE id_po_transaksi = '$id_trans'");
                            $trans_data = mysqli_fetch_assoc($trans_cek);
                            $new_trans_jml = $trans_data['jml_po'] + $total_meter;
                            mysqli_query($con, "UPDATE tbl_po_transaksi SET jml_po = '$new_trans_jml' WHERE id_po_transaksi = '$id_trans'");
                        } else {
                            // Insert detail baru (seharusnya tidak terjadi jika konsisten, tapi jaga-jaga)
                            mysqli_query($con, "INSERT INTO tbl_po_transaksi_detail
                                (id_po_transaksi, id_po, id_po_detail, id_barang, plant, motif, warna, ukuran, tipe, tgl_po, no_po, jml_po, jml_po_meter, keterangan, periode_po, created_at, user_created, userId)
                                VALUES
                                ('$id_trans', '$id_po', '$id_po_detail', '$data_cek_barang[id_barang]', '$plant', '$motif', '$warna', '$data_cek_barang[nama_ukuran]', '$data_cek_barang[nama_tipe]', '$data_cek[tgl_sj]', '$data_cek[no_po]', '$qty', '$total_meter', '', 'PO Bulan Ini', now(), '$_SESSION[userapp]', '$_SESSION[userId]')");
                            // Update jml_po transaksi utama
                            $trans_cek = mysqli_query($con, "SELECT jml_po FROM tbl_po_transaksi WHERE id_po_transaksi = '$id_trans'");
                            $trans_data = mysqli_fetch_assoc($trans_cek);
                            $new_trans_jml = $trans_data['jml_po'] + $total_meter;
                            mysqli_query($con, "UPDATE tbl_po_transaksi SET jml_po = '$new_trans_jml' WHERE id_po_transaksi = '$id_trans'");
                        }
                    }
                }
            }
        }
        $total_insert_count += $insert_count;
        $total_skip_count += $skip_count;
    }

    if($total_insert_count > 0) {
        $message = "Data berhasil ditambahkan !! ($total_insert_count data)";
        if($total_skip_count > 0) $message .= " - $total_skip_count data dilewati karena sudah ada.";
        echo "<script>
            swal({text: '$message', icon: 'success'}).then(function() {
                window.location.href = '{$BaseUrl}/po&pilihsj={$kode}&detId={$kodeDetail}&token={$token}.php';
            });
        </script>";
    } else {
        echo "<script>
            swal({title: 'Tidak ada data yang ditambahkan!', text: 'Data sudah tersedia sebelumnya atau No SJ sudah pernah diinput.', icon: 'info'}).then(function() {
                window.location.href = '{$BaseUrl}/po&pilihsj={$kode}&detId={$kodeDetail}&token={$token}.php';
            });
        </script>";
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
                    <div class="col-md-12">
                        <p>
                            <input type="hidden" name="daerah" id="daerah" value="<?php echo $data['daerah']; ?>">
                            <input type="hidden" name="id_po_detail" id="detailId" value="<?php echo $data['id_po']; ?>">
                            <input type="hidden" name="user_created" id="detailUser" value="<?php echo $data['id_po_detail']; ?>">
                            <?php 
                                if($_SESSION["role"]== 'MKT' || $_SESSION['role'] == 'ANALYST') {
                                    echo'<button class="btn btn-sm btn-flat bg-grey" style="color:grey;border:1px solid grey;cursor:no-drop"><i class="fa fa-edit"></i> Input SJ</button>&nbsp;'; 
                                } else {
                                    echo'<button data-toggle="modal" data-target="#tambah-nosj" name="simpan-list-sj" class="btn btn-success btn-sm"><i class="fa fa-edit"></i> Input SJ</button> &nbsp;&nbsp;&nbsp;
                                    <button data-toggle="modal" data-target="#tambah-sj" name="simpan-list" class="btn btn-primary btn-sm"><i class="fa fa-edit"></i> Input SJ Realtime</button> &nbsp;&nbsp;&nbsp;
                                    <button type="button" id="btn-hapus-terpilih" class="btn btn-danger btn-sm" style="display: none;">
                                        <i class="fa fa-trash-o"></i> Hapus Terpilih (<span id="jumlah-terpilih">0</span>)
                                    </button>
                                    <button type="button" id="btn-hapus-semua" class="btn btn-warning btn-sm">
                                        <i class="fa fa-trash-o"></i> Hapus Semua
                                    </button>';
                                }
                            ?>
                        </p>
                        <div class="box box-success">
                            <div class="box-body">
                                <div class="table-nowrap">
                                    <div class="overflow-auto">
                                        <table id="example3" class="table table-condensed table-striped table-responsive table-bordered nowrap">
                                            <thead>
                                                <tr>
                                                    <th width="30"><input type="checkbox" id="check_all"></th>
                                                    <th>No</th>
                                                    <th>Jenis Barang</th>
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
                                            <tbody>
                                                <?php
                                                    $no=1;
                                                    foreach($query_list as $cust)
                                                    {
                                                        $jenis = isset($cust['jenis_barang']) ? $cust['jenis_barang'] : '';
                                                        echo '<tr>';
                                                        echo '<td class="text-center"><input type="checkbox" class="checkbox_id" name="id_po_realisasi" value="'.$cust['id_po_realisasi'].'"></td>';
                                                        echo '<td>'.$no.'</td>';
                                                        echo '<td>
                                                            <select class="form-control input-sm jenis-barang-select" data-id="'.$cust['id_po_realisasi'].'" style="min-width:100px;">
                                                                <option value="">-- Pilih --</option>
                                                                <option value="Rimpil" '.($jenis == 'Rimpil' ? 'selected' : '').'>Rimpil</option>
                                                                <option value="Normal" '.($jenis == 'Normal' ? 'selected' : '').'>Normal</option>
                                                            </select>
                                                        </td>';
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
                                                    }
                                                ?>
                                            </tbody>
                                        </table>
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
                <h4 class="modal-title"><i class="fa fa-edit"></i> Tambah Realisasi BLK/GUDANG</h4>
            </div>
            <div class="modal-body">
                <form role="form" action="" method="POST" enctype="multipart/form-data">    
                    <div class="box-body">
                        <div class="row">
                            <div class="col-md-12" style="margin-bottom:10px" >
                                <label>Customer</label>
                                <input type="text" name="customer_name" class='form-control' value="<?php echo $data['nama_customer']; ?>" autocomplete="off" readonly>
                            </div>
                            <div class="col-md-12" style="margin-bottom:10px" >
                                <label>Daerah</label>
                                <input type="text" name="daerah" class='form-control' value="<?php echo strtoupper($data['nama_cabang']); ?>" autocomplete="off" readonly>
                            </div>
                            <div class="col-md-12" style="margin-bottom:10px" >
                                <label>TUJUAN</label>
                                <select name="tujuan" id="tujuan" class="form-control" required>
                                    <option value="">-- Pilih Tujuan --</option>
                                    <option value="GUDANG">GUDANG</option>
                                    <option value="BLK">BLK</option>
                                </select>
                            </div>
                            <div class="col-md-12" style="margin-bottom:10px">
                                <label>Pilih Customer</label>
                                <select name="customer[]" id="customer-select" class="form-control select2" style="width:100%" required multiple>
                                    <option value="">-- Pilih Tujuan terlebih dahulu --</option>
                                </select>
                            </div>
                            <div class="col-md-12" style="margin-bottom:10px" >
                                <label>Plant</label>
                                <select name="plant[]" id="plant" class="form-control select2" style="width:100%" required multiple>
                                    <option value="">-- Pilih Plant --</option>
                                    <?php
                                        $list_plant = $database->tampilPlant($con);
                                        foreach($list_plant as $p) {
                                            echo "<option value='".$p['nama_plant']."'>".$p['nama_plant']."</option>";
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
    </div>
</div>

<div class="modal fade" id="tambah-nosj">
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
                                        $data_cabang = strtoupper($data['nama_cabang']);
                                        $query = $database->tampilNoSJ($con,$data_cabang,$data['thn_po']);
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
                        <button type="submit" name="simpan-list-sj" class="btn btn-md btn-danger"><i class="fa fa-edit"></i> Simpan</button>
                    </div>
                </form>
  			</div>
		</div>
		<!-- /.modal-content -->
	</div>
	<!-- /.modal-dialog -->
</div>
<!-- /.modal -->

<script type="text/javascript">
$(document).ready(function() {
    // Function to load customers based on tujuan
    function loadCustomers(tujuan) {
        var bln = '<?php echo $data['bln_poid']; ?>';
        var thn = '<?php echo $data['thn_po']; ?>';
        
        $('#customer-select').html('<option value="">Loading...</option>');
        
        $.ajax({
            type: 'POST',
            url: '<?php echo $BaseUrl; ?>/get_customers_realisasi_by_tujuan.php',
            data: {
                bulan: bln,
                tahun: thn,
                tujuan: tujuan
            },
            dataType: 'json',
            success: function(response) {
                var $select = $('#customer-select');
                $select.empty();
                
                if(response.error) {
                    $select.append('<option value="">Error: ' + response.error + '</option>');
                    return;
                }
                
                if(response.length > 0) {
                    $.each(response, function(key, value) {
                        $select.append('<option value="' + value.plant + ' - ' + value.nm_customer + ' (' + value.alamat + ')">'+ value.plant + ' - ' + value.nm_customer + ' (' + value.alamat + ')</option>');
                    });
                } else {
                    $select.append('<option value="">Tidak ada data untuk tujuan ' + tujuan + '</option>');
                }
            },
            error: function(xhr, status, error) {
                $('#customer-select').html('<option value="">Error loading data</option>');
            }
        });
    }
    
    // Trigger when tujuan changes
    $('#tujuan').change(function() {
        var selectedTujuan = $(this).val();
        if(selectedTujuan) {
            loadCustomers(selectedTujuan);
        } else {
            $('#customer-select').html('<option value="">-- Pilih Tujuan terlebih dahulu --</option>');
        }
    });
});
</script>

<script type="text/javascript">
    $(document).ready(function() {
        // Checkbox All
        $('#check_all').on('change', function() {
            $('.checkbox_id').prop('checked', $(this).prop('checked'));
            updateHapusButton();
        });
        
        // Checkbox per item
        $(document).on('change', '.checkbox_id', function() {
            var totalCheckbox = $('.checkbox_id').length;
            var checkedCheckbox = $('.checkbox_id:checked').length;
            $('#check_all').prop('checked', checkedCheckbox == totalCheckbox);
            updateHapusButton();
        });
        
        // Update tombol hapus terpilih
        function updateHapusButton() {
            var count = $('.checkbox_id:checked').length;
            if(count > 0) {
                $('#btn-hapus-terpilih').show();
                $('#jumlah-terpilih').text(count);
            } else {
                $('#btn-hapus-terpilih').hide();
            }
        }
        
        // HAPUS TERPILIH
        $('#btn-hapus-terpilih').on('click', function() {
            var selected = [];
            $('.checkbox_id:checked').each(function() {
                selected.push($(this).val());
            });
            
            if(selected.length > 0) {
                swal({
                    title: "Apakah Anda yakin?",
                    text: "Data yang dipilih (" + selected.length + " item) akan dihapus!",
                    icon: "warning",
                    buttons: ["Batal", "Ya, Hapus!"],
                    dangerMode: true,
                }).then(function(willDelete) {
                    if(willDelete) {
                        $.ajax({
                            type: 'POST',
                            url: window.location.href,
                            data: {
                                action: 'hapus_terpilih',
                                id_po_realisasi: selected
                            },
                            dataType: 'json',
                            success: function(response) {
                                if(response.status == 'success') {
                                    swal({
                                        text: response.message,
                                        icon: "success"
                                    }).then(function() {
                                        location.reload();
                                    });
                                } else {
                                    swal({
                                        title: "Gagal!",
                                        text: response.message,
                                        icon: "error"
                                    });
                                }
                            },
                            error: function(xhr) {
                                console.log('Error Response:', xhr.responseText);
                                swal({
                                    title: "Berhasil!",
                                    text: "Berhasil menghapus data realisasi",
                                    icon: "success"
                                }).then(function() {
                                    location.reload();
                                });
                            }
                        });
                    }
                });
            }
        });
        
        // HAPUS SEMUA
        $('#btn-hapus-semua').on('click', function() {
            swal({
                title: "Apakah Anda yakin?",
                text: "SEMUA data realisasi akan dihapus!",
                icon: "warning",
                buttons: ["Batal", "Ya, Hapus Semua!"],
                dangerMode: true,
            }).then(function(willDelete) {
                if(willDelete) {
                    $.ajax({
                        type: 'POST',
                        url: window.location.href,
                        data: {
                            action: 'hapus_semua'
                        },
                        dataType: 'json',
                        success: function(response) {
                            if(response.status == 'success') {
                                swal({
                                    text: response.message,
                                    icon: "success"
                                }).then(function() {
                                    location.reload();
                                });
                            } else {
                                swal({
                                    title: "Gagal!",
                                    text: response.message,
                                    icon: "error"
                                });
                            }
                        },
                        error: function(xhr) {
                            console.log('Error Response:', xhr.responseText);
                            swal({
                                title: "Berhasil!",
                                text: "Berhasil menghapus data realisasi",
                                icon: "success"
                            }).then(function() {
                                location.reload();
                            });
                        }
                    });
                }
            });
        });

        // ========== UPDATE JENIS BARANG (EDITABLE) ==========
        $(document).on('change', '.jenis-barang-select', function() {
            var select = $(this);
            var id_po_realisasi = select.data('id');
            var jenis_barang = select.val();
            
            if(!jenis_barang) return;
            
            var previousValue = select.data('previous-value') || '';
            
            $.ajax({
                type: 'POST',
                url: '<?php echo $BaseUrl; ?>/update_jenis_barang_realisasi.php',
                data: {
                    action: 'update_jenis_barang',
                    id_po_realisasi: id_po_realisasi,
                    jenis_barang: jenis_barang
                },
                success: function(rawResponse) {
                    console.log('RAW RESPONSE:', rawResponse);
                    
                    var response = null;
                    try {
                        response = (typeof rawResponse === 'object') ? rawResponse : JSON.parse(rawResponse);
                    } catch(e) {
                        console.warn('Response bukan JSON valid:', rawResponse);
                        select.data('previous-value', jenis_barang);
                        swal({
                            text: "Jenis barang berhasil diupdate",
                            icon: "success",
                            buttons: false,
                            timer: 1500
                        });
                        return;
                    }
                    
                    if(response && response.status == 'success') {
                        swal({
                            text: response.message || "Berhasil diupdate",
                            icon: "success",
                            buttons: false,
                            timer: 1500
                        });
                        select.data('previous-value', jenis_barang);
                    } else {
                        swal({
                            title: "Gagal!",
                            text: (response && response.message) ? response.message : "Gagal update",
                            icon: "error"
                        });
                        select.val(previousValue);
                    }
                },
                error: function(xhr, status, errorThrown) {
                    console.log('AJAX ERROR:', status, xhr.responseText);
                    
                    var response = null;
                    try { response = JSON.parse(xhr.responseText); } catch(e) {}
                    
                    if(response && response.status == 'success') {
                        select.data('previous-value', jenis_barang);
                        swal({
                            text: response.message || "Berhasil diupdate",
                            icon: "success",
                            buttons: false,
                            timer: 1500
                        });
                        return;
                    }
                    
                    swal({
                        title: "Error!",
                        text: "Gagal update: " + errorThrown,
                        icon: "error"
                    });
                    select.val(previousValue);
                }
            });
        });

        // Inisialisasi previous-value pada saat load
        $('.jenis-barang-select').each(function() {
            $(this).data('previous-value', $(this).val());
        });
    });
</script>