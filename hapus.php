<?php

	include "config.php";
	session_start();

	if(!empty($_GET['kd'])) {

		$kd 		= $_GET['kd'];
		$cust 		= $_GET['cust'];
		$transId 	= $_GET['transId'];
		$query  = mysqli_query($con, "DELETE FROM tbl_po_transaksi WHERE id_po_transaksi = '$transId'");
		$query  = mysqli_query($con, "DELETE FROM tbl_po_transaksi_detail WHERE id_po_transaksi = '$transId'");

		echo "<script>window.location.href='".$BaseUrl."/po&tambahpo=".$kd."&cust=".$cust."&token=".$token.".php'</script>";
	}

	else if(!empty($_GET['users'])) {

		if(isset($_POST['hapus_btn_set'])) {

			$hapus_id 	= $_POST['hapus_id'];
			$query  = mysqli_query($con, "DELETE FROM tbl_users WHERE id_user = '$hapus_id'");
			$query2  = mysqli_query($con, "DELETE FROM `tbl_permission` WHERE id_user = '$hapus_id'");

// 			echo "<script>window.location.href='".$BaseUrl."/users.php'</script>";
// 			echo "sukses";

            if ($query && $query2) {
				echo "sukses";
			}
			else {
				echo "gagal";
			}
		} else {
			echo "gagal";
		}
	}
	
	else if(!empty($_GET['users-toko'])) {

		if(isset($_POST['hapus_btn_set'])) {

			$hapus_id 	= $_POST['hapus_id'];
			$query  = mysqli_query($con, "DELETE FROM tbl_users_toko WHERE id_users_toko = '$hapus_id'");

			if ($query) {
				echo "sukses";
			}
			else {
				echo "gagal";
			}
		} else {
			echo "gagal";
		}
	}
	
	else if(!empty($_GET['sales'])) {

		if(isset($_POST['hapus_btn_set'])) {

			$hapus_id 	= $_POST['hapus_id'];
			$query  = mysqli_query($con, "DELETE FROM tbl_sales WHERE id_sales = '$hapus_id'");

			if ($query) {
				echo "sukses";
			}
			else {
				echo "gagal";
			}
		} else {
			echo "gagal";
		}
	}
	
	else if(!empty($_GET['plant'])) {

		if(isset($_POST['hapus_btn_set'])) {

			$hapus_id 	= $_POST['hapus_id'];
			$query  = mysqli_query($con, "DELETE FROM tbl_plant WHERE id_plant = '$hapus_id'");

			if ($query) {
				echo "sukses";
			}
			else {
				echo "gagal";
			}
		} else {
			echo "gagal";
		}
	}

	else if(!empty($_GET['region'])) {

		if(isset($_POST['hapus_btn_set'])) {

			$hapus_id 	= $_POST['hapus_id'];
			$query  = mysqli_query($con, "DELETE FROM tbl_region WHERE id_region = '$hapus_id'");

			if ($query) {
				echo "sukses";
			}
			else {
				echo "gagal";
			}
		} else {
			echo "gagal";
		}
	}

	else if(!empty($_GET['cabang'])) {

		if(isset($_POST['hapus_btn_set'])) {

			$hapus_id 	= $_POST['hapus_id'];
			$query  = mysqli_query($con, "DELETE FROM tbl_cabang WHERE id_cabang = '$hapus_id'");

			if ($query) {
				echo "sukses";
			}
			else {
				echo "gagal";
			}
		} else {
			echo "gagal";
		}
	}
	
	else if(!empty($_GET['ukuran'])) {

		if(isset($_POST['hapus_btn_set'])) {

			$hapus_id 	= $_POST['hapus_id'];
			$query  = mysqli_query($con, "DELETE FROM tbl_ukuran WHERE id_ukuran = '$hapus_id'");

			if ($query) {
				echo "sukses";
			}
			else {
				echo "gagal";
			}
		} else {
			echo "gagal";
		}
	}

	else if(!empty($_GET['tipe'])) {

		if(isset($_POST['hapus_btn_set'])) {

			$hapus_id 	= $_POST['hapus_id'];
			$query  = mysqli_query($con, "DELETE FROM tbl_tipe WHERE id_tipe = '$hapus_id'");

			if ($query) {
				echo "sukses";
			}
			else {
				echo "gagal";
			}
		} else {
			echo "gagal";
		}
	}

	else if(!empty($_GET['warna'])) {

		if(isset($_POST['hapus_btn_set'])) {

			$hapus_id 	= $_POST['hapus_id'];
			$query  = mysqli_query($con, "DELETE FROM tbl_warna WHERE id_warna = '$hapus_id'");

			if ($query) {
				echo "sukses";
			}
			else {
				echo "gagal";
			}
		} else {
			echo "gagal";
		}
	}
	
	else if(!empty($_GET['barang'])) {

		if(isset($_POST['hapus_btn_set'])) {

			$hapus_id 	= $_POST['hapus_id'];
			$query  = mysqli_query($con, "DELETE FROM tbl_barang WHERE id_barang = '$hapus_id'");

			if ($query) {
				echo "sukses";
			}
			else {
				echo "gagal";
			}
		} else {
			echo "gagal";
		}
	}

	else if(!empty($_GET['list-motif'])) {

        if(isset($_POST['hapus_btn_set'])) {
    
            $hapus_id = mysqli_real_escape_string($con, $_POST['hapus_id']);
    
            $query = mysqli_query($con, "DELETE FROM tbl_motif_point WHERE id_motif_point = '$hapus_id'");
    
            if ($query) {
                echo "sukses";
            } else {
                echo "gagal: " . mysqli_error($con);
            }
        } else {
            echo "gagal";
        }
    }

	else if(!empty($_GET['poId'])) {

		$poId 		= $_GET['poId'];
		$podetId 	= $_GET['podetId'];
		$transId 	= $_GET['transId'];
		$query  = mysqli_query($con, "DELETE FROM tbl_po_transaksi_detail WHERE id_po_transaksi_detail = '$transId'");

		echo "<script>window.location.href='".$BaseUrl."/po&tambahpo=".$poId."&cust=".$podetId."&token=".$token.".php'</script>";
	}

	// else if(!empty($_GET['real'])) {

	// 	$poId 		= $_GET['poReal'];
	// 	$podetId 	= $_GET['podetReal'];
	// 	$transId 	= $_GET['real'];
	// 	$query  = mysqli_query($con, "DELETE FROM tbl_po_realisasi WHERE id_po_realisasi = '$transId'");

	// 	echo "<script>window.location.href='".$BaseUrl."/po&pilihsj=".$poId."&detId=".$podetId."&token=".$token.".php'</script>";
	// }

	else if(!empty($_GET['realisasi'])) {

		$kd 			= $_GET['code'];
		$cust 			= $_GET['cust'];
		$transId 		= $_GET['transId'];
		$realisasiId 	= $_GET['realisasi'];

// 		$cek   			= mysqli_query($con, "SELECT nmr_sj FROM tbl_po_realisasi WHERE id_po_realisasi = '$realisasiId'");
// 		$data_cek 		= mysqli_fetch_array($cek);
		$query  = mysqli_query($con, "DELETE FROM tbl_po_realisasi WHERE id_po_realisasi = '$realisasiId'");

		echo "<script>window.location.href='".$BaseUrl."/po&pilihsj=".$kd."&detId=".$cust."&token=".$token.".php'</script>";
	}

	else if(!empty($_GET['poids'])) {

		$kd 			= $_GET['poid'];
		$kd_detail 		= $_GET['edit'];
		$query  = mysqli_query($con, "DELETE FROM tbl_po_detail WHERE id_po_detail = '$kd_detail'");
		$query  = mysqli_query($con, "DELETE FROM tbl_po_transaksi WHERE id_po_detail = '$kd_detail'");
		$query  = mysqli_query($con, "DELETE FROM tbl_po_transaksi_detail WHERE id_po_detail = '$kd_detail'");
		$query  = mysqli_query($con, "DELETE FROM tbl_po_realisasi WHERE id_po_detail = '$kd_detail'");

		echo "<script>window.location.href='".$BaseUrl."/po&edit=".$kd."&token=".$token.".php'</script>";
	}

	else if(!empty($_GET['forecast'])) {

		if(isset($_POST['hapus_btn_set'])) {

			$hapus_id 	= $_POST['hapus_id'];
			$value_id 	= md5($_POST['value_pass']);

			if($_SESSION['user_pass'] == $value_id) {

				$query_cek = mysqli_query($con,"SELECT * FROM tbl_forecast WHERE id_forecast = '$hapus_id'");
				$data_cek  = mysqli_fetch_array($query_cek);

				$query  = mysqli_query($con, "DELETE FROM tbl_forecast WHERE bln_forecast = '$data_cek[bln_forecast]' AND thn_forecast = '$data_cek[thn_forecast]' AND user_created='$data_cek[user_created]'");

				$query_cek2 = mysqli_query($con,"SELECT * FROM tbl_forecast WHERE bln_forecast = '$data_cek[bln_forecast]' AND thn_forecast = '$data_cek[thn_forecast]' AND user_created='$data_cek[user_created]'");
				while($data_cek2  = mysqli_fetch_array($query_cek2)) {
					$query  = mysqli_query($con, "DELETE FROM tbl_forecast_detail WHERE id_forecast = '$data_cek2[id_forecast]'");
				}

				$query  = mysqli_query($con, "DELETE FROM tbl_po WHERE bln_po = '$data_cek[bln_forecast]' AND thn_po = '$data_cek[thn_forecast]' AND user_created='$data_cek[user_created]'");
				$query  = mysqli_query($con, "DELETE FROM tbl_po_detail WHERE bln_po = '$data_cek[bln_forecast]' AND thn_po = '$data_cek[thn_forecast]' AND user_created='$data_cek[user_created]'");

				echo "sukses";
			} else {
				echo "gagal";
			}
		}
	}
	
	else if(isset($_GET['real-pabrik']) && $_GET['real-pabrik'] == 'true'){
        $hapus_id = isset($_POST['hapus_id']) ? intval($_POST['hapus_id']) : 0;
        
        if($hapus_id == 0) {
            echo 'gagal';
            exit;
        }
        
        // Mulai transaction
        mysqli_begin_transaction($con);
        
        try {
            // 1. Hapus sub realisasi terlebih dahulu
            $query_hapus_sub = "DELETE FROM tb_subrealisasi WHERE id_realisasi = $hapus_id";
            $result_sub = mysqli_query($con, $query_hapus_sub);
            
            // 2. Hapus data realisasi
            $query_hapus_real = "DELETE FROM tb_realisasi WHERE id_realisasi = $hapus_id";
            $result_real = mysqli_query($con, $query_hapus_real);
            
            if($result_sub && $result_real){
                mysqli_commit($con);
                echo 'sukses';
            } else {
                mysqli_rollback($con);
                echo 'gagal';
            }
        } catch (Exception $e) {
            mysqli_rollback($con);
            echo 'gagal';
        }
        exit;
    }

?>