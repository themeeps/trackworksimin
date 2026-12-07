<?php
if (!defined('website')) {include("index.php");die();}

//CONTROLLERS
if(isset($_GET["modul"]))
{
	$modul = addslashes(mysqli_real_escape_string($con,strtoupper($_GET["modul"])));
	
	//MODUL DATABASE
	$database = new database;
	
	//MODUL POPUP ALERT JAVASCRIPT
	$message = new message;
	
	//ALUR SISTEM
	if($modul == 'LOGIN')
	{ 
		if(isset($_POST["login"]))
		{
			$username = addslashes(mysqli_real_escape_string($con,$_POST["username"]));
			$password = addslashes(mysqli_real_escape_string($con,md5($_POST["password"])));
			$login    = $database->login($con,$username,$password);
		}
		
		include("views/welcome.php");
	}	

	// MENU
	else if($modul == 'MENU')
	{ 
		include("controllers/session.php");

		if(!empty($_GET["tambahdata"]) && $_GET["tambahdata"]=="true" && $_GET['token'] == "$token")
		{
			if($_SESSION['userapp'] ) {

				if(isset($_POST["simpan"]))
				{

					$nama_menu   		= mysqli_real_escape_string($con,$_POST["nama_menu"]);
					$permalink   		= mysqli_real_escape_string($con,$_POST["permalink"]);
					$link   			= mysqli_real_escape_string($con,$_POST["link"]);
					$icon   			= mysqli_real_escape_string($con,$_POST["icon"]);
					$parent_id			= mysqli_real_escape_string($con,$_POST["parent_id"]);
					$urutan				= mysqli_real_escape_string($con,$_POST["urutan"]);
					
					$menu   			= $database->simpan_menu($con,$nama_menu,$permalink,$link,$icon,$parent_id,$urutan,$token);
				}

				include("views/header.php");
				include("views/navigation.php");
				include("views/menu-tambah.php");
				include("views/footer.php");

			} else {

				header("location: login.php");
			}
		} 

		else if(!empty($_GET["edit"]) && $_GET["token"]=="$token")
		{
			if($_SESSION['userapp'] ) {

				$kode = $_GET["edit"];
				
				if(isset($_POST["ganti"]))
				{
					$nama_menu   		= mysqli_real_escape_string($con,$_POST["nama_menu"]);
					$permalink   		= mysqli_real_escape_string($con,$_POST["permalink"]);
					$link   			= mysqli_real_escape_string($con,$_POST["link"]);
					$icon   			= mysqli_real_escape_string($con,$_POST["icon"]);
					$parent_id			= mysqli_real_escape_string($con,$_POST["parent_id"]);
					$urutan				= mysqli_real_escape_string($con,$_POST["urutan"]);
					
					$menu     	= $database->edit_menu($con,$kode,$nama_menu,$permalink,$link,$icon,$parent_id,$urutan,$token);
				}

				include("views/header.php");
				include("views/navigation.php");
				include("views/menu-edit.php");
				include("views/footer.php");

			} else {

				header("location: login.php");
			}
		}

		else {

			if($_SESSION['userapp'] ) {

				include("views/header.php");
				include("views/navigation.php");
				include("views/menu.php");
				include("views/footer.php");

			} else {

				header("location: login.php");
			}
		}
	}

	/*-------------------------------------------------------------------------------------------------*/	
	else if($modul == 'HOME')
	{ 
		include("controllers/session.php");
		include("views/header.php");
		include("views/navigation.php");
		include("views/dashboard.php");
		include("views/footer-dashboard.php");
	}

	else if($modul == 'POSTING-LIST')
	{ 
		include("controllers/session.php");
		include("views/header.php");
		include("views/navigation.php");
		include("views/posting-list.php");
		include("views/footer.php");
	}
	
	else if($modul == 'LOG-ASN')
	{ 
		include("controllers/session.php");
		include("views/header.php");
		include("views/navigation.php");
		include("views/log-asn.php");
		include("views/footer.php");
	}
	
	else if($modul == 'GATEWAY-KIRIMAN')
	{ 
		include("controllers/session.php");
		include("views/header.php");
		include("views/navigation.php");
		include("views/gateway-kiriman.php");
		include("views/footer.php");
	}
	
	else if($modul == 'REPORT-REALISASI-PLANT')
	{ 
		include("controllers/session.php");
		include("views/header.php");
		include("views/navigation.php");
		include("views/report-realisasi-plant.php");
		include("views/footer.php");
	}
	
	else if($modul == 'REPORT-REALISASI-PLANTS')
	{ 
		include("controllers/session.php");
		include("views/header.php");
		include("views/navigation.php");
		include("views/report-realisasi-plants.php");
		include("views/footer.php");
	}
	
	else if($modul == 'CEK-REALISASI-PLANT')
	{ 
		include("controllers/session.php");
		include("views/header.php");
		include("views/navigation.php");
		include("views/cek-realisasi-plant.php");
		include("views/footer.php");
	}
	
	else if($modul == 'KELOLA-OUTSTANDING')
	{ 
		include("controllers/session.php");
		include("views/header.php");
		include("views/navigation.php");
		include("views/kelola-outstanding.php");
		include("views/footer.php");
	}

	// SALES
	else if($modul == 'SALES')
	{ 
		include("controllers/session.php");

		if(!empty($_GET["tambahdata"]) && $_GET["tambahdata"]=="true" && $_GET['token'] == "$token")
		{
			if($_SESSION['userapp'] ) {

				if(isset($_POST["simpan"]))
				{
					$kode_sales   		= mysqli_real_escape_string($con,$_POST["kode_sales"]);
					$nama_sales   		= mysqli_real_escape_string($con,$_POST["nama_sales"]);
					$status   			= mysqli_real_escape_string($con,$_POST["status"]);
					
					$sales     			= $database->simpan_sales($con,$kode_sales,$nama_sales,$status,$token);
				}

				include("views/header.php");
				include("views/navigation.php");
				include("views/sales-tambah.php");
				include("views/footer.php");

			} else {

				header("location: login.php");
			}
		} 

		else if(!empty($_GET["edit"]) && $_GET["token"]=="$token")
		{
			if($_SESSION['userapp'] ) {

				$kode = $_GET["edit"];
				
				if(isset($_POST["ganti"]))
				{
					$kode_sales   	= mysqli_real_escape_string($con,$_POST["kode_sales"]);
					$nama_sales   	= mysqli_real_escape_string($con,$_POST["nama_sales"]);
					$status   		= mysqli_real_escape_string($con,$_POST["status"]);
					
					$sales     		= $database->edit_sales($con,$kode,$kode_sales,$nama_sales,$status,$token);
				}

				include("views/header.php");
				include("views/navigation.php");
				include("views/sales-edit.php");
				include("views/footer.php");

			} else {

				header("location: login.php");
			}
		}

		else {

			if($_SESSION['userapp'] ) {

				include("views/header.php");
				include("views/navigation.php");
				include("views/sales.php");
				include("views/footer.php");

			} else {

				header("location: login.php");
			}
		}
	}
	
	// SALES
	else if($modul == 'REALISASI-PABRIK')
	{ 
		include("controllers/session.php");

		if(!empty($_GET["tambahdata"]) && $_GET["tambahdata"]=="true" && $_GET['token'] == "$token")
		{
			if($_SESSION['userapp'] ) {

				include("views/header.php");
				include("views/navigation.php");
				include("views/realisasi-pabrik-tambah.php");
				include("views/footer.php");

			} else {

				header("location: login.php");
			}
		} 

		else if(!empty($_GET["edit"]) && $_GET["token"]=="$token")
		{
			if($_SESSION['userapp'] ) {

				include("views/header.php");
				include("views/navigation.php");
				include("views/realisasi-pabrik-edit.php");
				include("views/footer.php");

			} else {

				header("location: login.php");
			}
		}

		else {

			if($_SESSION['userapp'] ) {

				include("views/header.php");
				include("views/navigation.php");
				include("views/realisasi-pabrik.php");
				include("views/footer.php");

			} else {

				header("location: login.php");
			}
		}
	}

	// TARGET

	else if($modul == 'TARGET')
	{ 
		include("controllers/session.php");

		if(!empty($_GET["detail"]) && $_GET["token"]=="$token")
		{
			if($_SESSION['userapp'] ) {

				include("views/header.php");
				include("views/navigation.php");
				include("views/target-detail.php");
				include("views/footer.php");

			} else {

				header("location: login.php");
			}
		}

		else if(!empty($_GET["import"]) && $_GET["import"]=="true" && $_GET["token"]=="$token")
		{
			if($_SESSION['userapp'] ) {

				require_once('vendor/php-excel-reader/excel_reader2.php');
		        require_once('vendor/SpreadsheetReader.php');
		        require_once('fungsi.php');

				if (isset($_POST["import"]))
			{
				
				$allowedFileType = ['application/vnd.ms-excel','text/xls','text/xlsx','application/vnd.openxmlformats-officedocument.spreadsheetml.sheet'];
				
				if(in_array($_FILES["file"]["type"],$allowedFileType)){

					$file_name  = $_FILES['file']['name'];
					$file_size  = $_FILES['file']['size'];
		
					//cari extensi file dengan menggunakan fungsi explode
					$explode  = explode('.',$file_name);
					$extensi  = $explode[count($explode)-1];

					$filenamedif = random(6).'.'.$extensi;

					$targetPath = 'uploads/target/'.$filenamedif;
					move_uploaded_file($_FILES['file']['tmp_name'], $targetPath);

					$_SESSION['target']    = $targetPath;
					$userName 			   = $_SESSION['userapp'];
					$userId 			   = $_SESSION["userId"];
					$bln 				   = mysqli_real_escape_string($con,$_POST["bulan"]);
					$thn 				   = mysqli_real_escape_string($con,$_POST["tahun"]);

					$truncate =mysqli_query($con,"DELETE FROM tbl_target WHERE bulan = '".$bln."' AND tahun = '".$thn."' AND user_created = '".$userName."'");
						
					$Reader = new SpreadsheetReader($targetPath);
					
					$sheetCount = count($Reader->sheets());

					$Reader->ChangeSheet(0);

					if($bln == 'Januari') {
						$bulan = '01';
					} else if($bln == 'Februari') {
						$bulan = '02';
					} else if($bln == 'Maret') {
						$bulan = '03';
					} else if($bln == 'April') {
						$bulan = '04';
					} else if($bln == 'Mei') {
						$bulan = '05';
					} else if($bln == 'Juni') {
						$bulan = '06';
					} else if($bln == 'Juli') {
						$bulan = '07';
					} else if($bln == 'Agustus') {
						$bulan = '08';
					} else if($bln == 'September') {
						$bulan = '09';
					} else if($bln == 'Oktober') {
						$bulan = '10';
					} else if($bln == 'November') {
						$bulan = '11';
					} else if ($bln == 'Desember') {
						$bulan = '12';
					}
					
					foreach ($Reader as $Row)
					{

						$nm_cabang = "";
						if(isset($Row[0])) {
							$nm_cabang .= ucwords(mysqli_real_escape_string($con,$Row[0]));
						}

						$tujuan = "";
						if(isset($Row[1])) {
							$tujuan .= ucwords(mysqli_real_escape_string($con,$Row[1]));
						}

						$ukuran = "";
						if(isset($Row[2])) {
							$ukuran .= mysqli_real_escape_string($con,$Row[2]);
						}

						$bulan = "";
						if(isset($Row[3])) {
							$bulan .= mysqli_real_escape_string($con,$Row[3]);
						}

						$tahun = "";
						if(isset($Row[4])) {
							$tahun .= mysqli_real_escape_string($con,$Row[4]);
						}

						$qty = "";
						if(isset($Row[5])) {
							$qty .= mysqli_real_escape_string($con,$Row[5]);
						}

						if (!empty($nm_cabang) && !empty($ukuran)) {
							$query = "INSERT INTO tbl_target (`id_target`, `nm_cabang`, `tujuan`, `nama_ukuran`, `bulan`, `tahun`, `qty`, `user_created`) values (NULL,'".$nm_cabang."','".$tujuan."','".$ukuran."','".$bulan."','".$tahun."','".$qty."','".$userName."')";
							$result = mysqli_query($con,$query);
						}

					}

					if($result) {
		
						echo '<script>alert("Data berhasil di Import");</script>';
					
					} else {


						echo '<script>alert("Data gagal di Import");</script>';
					}

				}

				else
				{ 
					$type = "error";
					$message = "Invalid File Type. Upload Excel File.";
				}
			}

				include("views/header.php");
				include("views/navigation.php");
				include("views/target-import.php");
				include("views/footer.php");

			} else {

				header("location: login.php");
			}
		}

		else {

			if($_SESSION['userapp'] ) {

				include("views/header.php");
				include("views/navigation.php");
				include("views/target.php");
				include("views/footer.php");

			} else {

				header("location: login.php");
			}
		}
	}

	// TARGET BLK

	else if($modul == 'TARGET-BLK')
	{ 
		include("controllers/session.php");

		if(!empty($_GET["detail"]) && $_GET["token"]=="$token")
		{
			if($_SESSION['userapp'] ) {

				include("views/header.php");
				include("views/navigation.php");
				include("views/target-blk-detail.php");
				include("views/footer.php");

			} else {

				header("location: login.php");
			}
		}

		else if(!empty($_GET["import"]) && $_GET["import"]=="true" && $_GET["token"]=="$token")
		{
			if($_SESSION['userapp'] ) {

				require_once('vendor/php-excel-reader/excel_reader2.php');
		        require_once('vendor/SpreadsheetReader.php');
		        require_once('fungsi.php');

				if (isset($_POST["import"]))
			{
				
				$allowedFileType = ['application/vnd.ms-excel','text/xls','text/xlsx','application/vnd.openxmlformats-officedocument.spreadsheetml.sheet'];
				
				if(in_array($_FILES["file"]["type"],$allowedFileType)){

					$file_name  = $_FILES['file']['name'];
					$file_size  = $_FILES['file']['size'];
		
					//cari extensi file dengan menggunakan fungsi explode
					$explode  = explode('.',$file_name);
					$extensi  = $explode[count($explode)-1];

					$filenamedif = random(6).'.'.$extensi;

					$targetPath = 'uploads/target/'.$filenamedif;
					move_uploaded_file($_FILES['file']['tmp_name'], $targetPath);

					$_SESSION['target']    = $targetPath;
					$userName 			   = $_SESSION['userapp'];
					$userId 			   = $_SESSION["userId"];
					$bln 				   = mysqli_real_escape_string($con,$_POST["bulan"]);
					$thn 				   = mysqli_real_escape_string($con,$_POST["tahun"]);

					$truncate =mysqli_query($con,"DELETE FROM tbl_target_blk WHERE bulan = '".$bln."' AND tahun = '".$thn."' AND user_created = '".$userName."'");
						
					$Reader = new SpreadsheetReader($targetPath);
					
					$sheetCount = count($Reader->sheets());

					$Reader->ChangeSheet(0);

					if($bln == 'Januari') {
						$bulan = '01';
					} else if($bln == 'Februari') {
						$bulan = '02';
					} else if($bln == 'Maret') {
						$bulan = '03';
					} else if($bln == 'April') {
						$bulan = '04';
					} else if($bln == 'Mei') {
						$bulan = '05';
					} else if($bln == 'Juni') {
						$bulan = '06';
					} else if($bln == 'Juli') {
						$bulan = '07';
					} else if($bln == 'Agustus') {
						$bulan = '08';
					} else if($bln == 'September') {
						$bulan = '09';
					} else if($bln == 'Oktober') {
						$bulan = '10';
					} else if($bln == 'November') {
						$bulan = '11';
					} else if ($bln == 'Desember') {
						$bulan = '12';
					}
					
					foreach ($Reader as $Row)
					{

						$idCus = "";
						if(isset($Row[0])) {
							$idCus .= ucwords(mysqli_real_escape_string($con,$Row[0]));
						}

						$nm_customer = "";
						if(isset($Row[1])) {
							$nm_customer .= ucwords(mysqli_real_escape_string($con,$Row[1]));
						}

						$tujuan = "";
						if(isset($Row[2])) {
							$tujuan .= ucwords(mysqli_real_escape_string($con,$Row[2]));
						}

						$ukuran = "";
						if(isset($Row[3])) {
							$ukuran .= mysqli_real_escape_string($con,$Row[3]);
						}

						$bulan = "";
						if(isset($Row[4])) {
							$bulan .= mysqli_real_escape_string($con,$Row[4]);
						}

						$tahun = "";
						if(isset($Row[5])) {
							$tahun .= mysqli_real_escape_string($con,$Row[5]);
						}

						$qty = "";
						if(isset($Row[6])) {
							$qty .= mysqli_real_escape_string($con,$Row[6]);
						}

						if (!empty($nm_customer) && !empty($ukuran) && !empty($qty)) {
							$query = "INSERT INTO tbl_target_blk (`id_target_blk`, `id_customer`, `nm_customer`, `tujuan`, `nama_ukuran`, `bulan`, `tahun`, `qty`, `user_created`) values (NULL,'".$idCus."','".$nm_customer."','".$tujuan."','".$ukuran."','".$bulan."','".$tahun."','".$qty."','".$userName."')";
							$result = mysqli_query($con,$query);
						}

					}

					if($result) {
		
						echo '<script>alert("Data berhasil di Import");</script>';
					
					} else {


						echo '<script>alert("Data gagal di Import");</script>';
					}

				}

				else
				{ 
					$type = "error";
					$message = "Invalid File Type. Upload Excel File.";
				}
			}

				include("views/header.php");
				include("views/navigation.php");
				include("views/target-blk-import.php");
				include("views/footer.php");

			} else {

				header("location: login.php");
			}
		}

		else {

			if($_SESSION['userapp'] ) {

				include("views/header.php");
				include("views/navigation.php");
				include("views/target-blk.php");
				include("views/footer.php");

			} else {

				header("location: login.php");
			}
		}
	}

	// REKAP AREA

	else if($modul == 'REKAP-AREA')
	{ 
		include("controllers/session.php");

		if(!empty($_GET["detail"]) && $_GET["token"]=="$token")
		{
			if($_SESSION['userapp'] ) {

				include("views/header.php");
				include("views/navigation.php");
				include("views/report-rekap-area-detail.php");
				include("views/footer.php");

			} else {

				header("location: login.php");
			}
		}

		else {

			if($_SESSION['userapp'] ) {

				include("views/header.php");
				include("views/navigation.php");
				include("views/report-rekap-area.php");
				include("views/footer.php");

			} else {

				header("location: login.php");
			}
		}
	}

	// REKAP TARGET

	else if($modul == 'REKAP-TARGET')
	{ 
		include("controllers/session.php");

		if(!empty($_GET["detail"]) && $_GET["token"]=="$token")
		{
			if($_SESSION['userapp'] ) {

				include("views/header.php");
				include("views/navigation.php");
				include("views/report-rekap-target-detail.php");
				include("views/footer.php");

			} else {

				header("location: login.php");
			}
		}

		else {

			if($_SESSION['userapp'] ) {

				include("views/header.php");
				include("views/navigation.php");
				include("views/report-rekap-target.php");
				include("views/footer.php");

			} else {

				header("location: login.php");
			}
		}
	}
	
	// REKAP LIST BLK

	else if($modul == 'LISTBLK')
	{ 
		include("controllers/session.php");

		if(!empty($_GET["detail"]) && $_GET["token"]=="$token")
		{
			if($_SESSION['userapp'] ) {

				include("views/header.php");
				include("views/navigation.php");
				// include("views/report-listblk-detail.php");
				include("views/report-listblk-detail-v1.php");
				include("views/footer.php");

			} else {

				header("location: login.php");
			}
		}

		else {

			if($_SESSION['userapp'] ) {

				include("views/header.php");
				include("views/navigation.php");
				include("views/report-listblk.php");
				include("views/footer.php");

			} else {

				header("location: login.php");
			}
		}
	}

	// REKAP MASTER BLK

	else if($modul == 'REKAP-MASTER-BLK')
	{ 
		include("controllers/session.php");

		if(!empty($_GET["detail"]) && $_GET["token"]=="$token")
		{
			if($_SESSION['userapp'] ) {

				include("views/header.php");
				include("views/navigation.php");
				include("views/report-master-blk-detail.php");
				include("views/footer.php");

			} else {

				header("location: login.php");
			}
		}

		else {

			if($_SESSION['userapp'] ) {

				include("views/header.php");
				include("views/navigation.php");
				include("views/report-master-blk.php");
				include("views/footer.php");

			} else {

				header("location: login.php");
			}
		}
	}

	// REKAP LIST BLK

	else if($modul == 'REKAP-POINT')
	{ 
		include("controllers/session.php");

		if(!empty($_GET["detail"]) && $_GET["token"]=="$token")
		{
			if($_SESSION['userapp'] ) {

				include("views/header.php");
				include("views/navigation.php");
				include("views/report-point-detail.php");
				include("views/footer.php");

			} else {

				header("location: login.php");
			}
		}

		else {

			if($_SESSION['userapp'] ) {

				include("views/header.php");
				include("views/navigation.php");
				include("views/report-point.php");
				include("views/footer.php");

			} else {

				header("location: login.php");
			}
		}
	}

	
	// USERS

	else if($modul == 'USERS')
	{ 
		include("controllers/session.php");

		if(!empty($_GET["tambahdata"]) && $_GET["tambahdata"]=="true" && $_GET['token'] == "$token")
		{
			if($_SESSION['userapp'] ) {

				if(isset($_POST["simpan"]))
				{
					$nama_user   			= mysqli_real_escape_string($con,$_POST["nama_user"]);
					$email   				= mysqli_real_escape_string($con,$_POST["email"]);
					$username   			= mysqli_real_escape_string($con,$_POST["username"]);
					$password   			= mysqli_real_escape_string($con,md5($_POST["password"]));
					$role   				= mysqli_real_escape_string($con,$_POST["role"]);
					$status   				= mysqli_real_escape_string($con,$_POST["status"]);
					
					$users     				= $database->simpan_users($con,$nama_user,$email,$username,$password,$role,$status,$token);
				}

				include("views/header.php");
				include("views/navigation.php");
				include("views/users-tambah.php");
				include("views/footer.php");

			} else {

				header("location: login.php");
			}
		} 

		else if(!empty($_GET["edit"]) && $_GET["token"]=="$token")
		{
			if($_SESSION['userapp'] ) {

				$kode = $_GET["edit"];
				
				if(isset($_POST["ganti"]))
				{
					$fullname   			= mysqli_real_escape_string($con,$_POST["nama_user"]);
					$email   				= mysqli_real_escape_string($con,$_POST["email"]);
					$username   			= mysqli_real_escape_string($con,$_POST["username"]);
					$password   			= mysqli_real_escape_string($con,md5($_POST["password"]));
					$role   				= mysqli_real_escape_string($con,$_POST["role"]);
					$status   				= mysqli_real_escape_string($con,$_POST["status"]);
					
					if($_POST['password'] == '') {
						$users = $database->edit_users($con,$kode,$fullname,$email,$username,$role,$status,$token);
					} else {
						$users = $database->edit_users_password($con,$kode,$fullname,$email,$username,$password,$role,$status,$token);
					}
				}

				include("views/header.php");
				include("views/navigation.php");
				include("views/users-edit.php");
				include("views/footer.php");

			} else {

				header("location: login.php");
			}
		}

		else if(!empty($_GET["akses"]) && $_GET["token"]=="$token")
		{
			if($_SESSION['userapp'] ) {

				$kode = $_GET["akses"];
				
				if(isset($_POST["simpan"]))
				{
					$menu   				= $_POST["menu"];
					$plant   				= $_POST["plant"];

					$akses     				= $database->akses_users($con,$kode,$menu,$plant,$token);
				}

				include("views/header.php");
				include("views/navigation.php");
				include("views/users-akses.php");
				include("views/footer.php");

			} else {

				header("location: login.php");
			}
		}

		else {

			if($_SESSION['userapp'] ) {

				include("views/header.php");
				include("views/navigation.php");
				include("views/users.php");
				include("views/footer.php");

			} else {

				header("location: login.php");
			}
		}
	}

	// USERS TOKO
	else if($modul == 'USER-TOKO')
	{ 
		include("controllers/session.php");

		if(!empty($_GET["tambahdata"]) && $_GET["tambahdata"]=="true" && $_GET['token'] == "$token")
		{
			if($_SESSION['userapp'] ) {

				if(isset($_POST["simpan"]))
				{
					$daerah 				= mysqli_real_escape_string($con,$_POST["daerah"]);
					$customer   			= mysqli_real_escape_string($con,$_POST["customer"]);
					$username   			= mysqli_real_escape_string($con,$_POST["username"]);
					$password   			= mysqli_real_escape_string($con,md5($_POST["password"]));
					$status   				= mysqli_real_escape_string($con,$_POST["status"]);
					$admin_at   			= $_POST["admin_at"];
					$customer_group 		= $_POST["customer_group"];
					
					$toko     				= $database->simpan_user_toko($con,$daerah,$customer,$username,$password,$status,$admin_at,$customer_group,$token);
				}

				include("views/header.php");
				include("views/navigation.php");
				include("views/user-toko-tambah.php");
				include("views/footer.php");

			} else {

				header("location: login.php");
			}
		} 

		else if(!empty($_GET["edit"]) && $_GET["token"]=="$token")
		{
			if($_SESSION['userapp'] ) {

				$kode = $_GET["edit"];
				
				if(isset($_POST["ganti"]))
				{
					$daerah 				= mysqli_real_escape_string($con,$_POST["daerah"]);
					$customer   			= mysqli_real_escape_string($con,$_POST["customer"]);
					$username   			= mysqli_real_escape_string($con,$_POST["username"]);
					$password   			= mysqli_real_escape_string($con,md5($_POST["password"]));
					$status   				= mysqli_real_escape_string($con,$_POST["status"]);
					$admin_at   			= $_POST["admin_at"];
					$customer_group 		= $_POST["customer_group"];
					
					if($_POST['password'] == '') {
						$toko     				= $database->edit_user_toko($con,$daerah,$kode,$customer,$username,$status,$admin_at,$customer_group,$token);
					} else {
						$toko     				= $database->edit_user_toko_password($con,$daerah,$kode,$customer,$username,$password,$status,$admin_at,$customer_group,$token);
					}
				}

				include("views/header.php");
				include("views/navigation.php");
				include("views/user-toko-edit.php");
				include("views/footer.php");

			} else {

				header("location: login.php");
			}
		}

		else {

			if($_SESSION['userapp'] ) {

				include("views/header.php");
				include("views/navigation.php");
				include("views/user-toko.php");
				include("views/footer.php");

			} else {

				header("location: login.php");
			}
		}
	}

	/*-----MASTER DATA-----------------------------------------------------------------------------*/	

	else if($modul == 'REGION')
	{ 
		include("controllers/session.php");

		if(!empty($_GET["tambahdata"]) && $_GET["tambahdata"]=="true" && $_GET['token'] == "$token")
		{
			if($_SESSION['userapp'] ) {

				if(isset($_POST["simpan"]))
				{
					$kode_region   		= mysqli_real_escape_string($con,$_POST["kode_region"]);
					$nama_region   		= mysqli_real_escape_string($con,$_POST["nama_region"]);
					$status  			= mysqli_real_escape_string($con,$_POST["status"]);
					
					$region     		= $database->simpan_region($con,$kode_region,$nama_region,$status,$token);
				}

				include("views/header.php");
				include("views/navigation.php");
				include("views/region-tambah.php");
				include("views/footer.php");

			} else {

				header("location: login.php");
			}
		} 

		else if(!empty($_GET["edit"]) && $_GET["token"]=="$token")
		{
			if($_SESSION['userapp'] ) {

				$kode = $_GET["edit"];
				
				if(isset($_POST["ganti"]))
				{
					$kode_region   		= mysqli_real_escape_string($con,$_POST["kode_region"]);
					$nama_region   		= mysqli_real_escape_string($con,$_POST["nama_region"]);
					$status  			= mysqli_real_escape_string($con,$_POST["status"]);
					
					$region     		= $database->edit_region($con,$kode,$kode_region,$nama_region,$status,$token);
				}

				include("views/header.php");
				include("views/navigation.php");
				include("views/region-edit.php");
				include("views/footer.php");

			} else {

				header("location: login.php");
			}
		}

		else {

			if($_SESSION['userapp'] ) {

				include("views/header.php");
				include("views/navigation.php");
				include("views/region.php");
				include("views/footer.php");

			} else {

				header("location: login.php");
			}
		}
	}

	// CABANG

	else if($modul == 'CABANG')
	{ 
		include("controllers/session.php");

		if(!empty($_GET["tambahdata"]) && $_GET["tambahdata"]=="true" && $_GET['token'] == "$token")
		{
			if($_SESSION['userapp'] ) {

				if(isset($_POST["simpan"]))
				{
					$kode_cabang   		= mysqli_real_escape_string($con,$_POST["kode_cabang"]);
					$nama_cabang   		= mysqli_real_escape_string($con,$_POST["nama_cabang"]);
					$region   			= mysqli_real_escape_string($con,$_POST["region"]);
					
					$cabang     				= $database->simpan_cabang($con,$kode_cabang,$nama_cabang,$region,$token);
				}

				include("views/header.php");
				include("views/navigation.php");
				include("views/cabang-tambah.php");
				include("views/footer.php");

			} else {

				header("location: login.php");
			}
		} 

		else if(!empty($_GET["edit"]) && $_GET["token"]=="$token")
		{
			if($_SESSION['userapp'] ) {

				$kode = $_GET["edit"];
				
				if(isset($_POST["ganti"]))
				{
					$kode_cabang   		= mysqli_real_escape_string($con,$_POST["kode_cabang"]);
					$nama_cabang   		= mysqli_real_escape_string($con,$_POST["nama_cabang"]);
					$region   			= mysqli_real_escape_string($con,$_POST["region"]);
					
					$cabang     		= $database->edit_cabang($con,$kode,$kode_cabang,$nama_cabang,$region,$token);
				}

				include("views/header.php");
				include("views/navigation.php");
				include("views/cabang-edit.php");
				include("views/footer.php");

			} else {

				header("location: login.php");
			}
		}

		else {

			if($_SESSION['userapp'] ) {

				include("views/header.php");
				include("views/navigation.php");
				include("views/cabang.php");
				include("views/footer.php");

			} else {

				header("location: login.php");
			}
		}
	}	

	// BANNER

	else if($modul == 'BANNER')
	{ 
		include("controllers/session.php");

		if(!empty($_GET["tambahdata"]) && $_GET["tambahdata"]=="true" && $_GET['token'] == "$token")
		{
			if($_SESSION['userapp'] ) {

				if(isset($_POST["simpan"]))
				{

					$nama_gambar   		= mysqli_real_escape_string($con,$_FILES["photo"]['name']);
					$lokasi_gambar  	= $_FILES["photo"]['tmp_name'];
					$tipe_gambar   		= mysqli_real_escape_string($con,$_FILES["photo"]['type']);
					$ukuran_gambar  	= mysqli_real_escape_string($con,$_FILES["photo"]['size']);
					
					$banner     			= $database->simpan_banner($con,$nama_gambar,$lokasi_gambar,$tipe_gambar,$ukuran_gambar,$token);
				}

				include("views/header.php");
				include("views/navigation.php");
				include("views/banner-tambah.php");
				include("views/footer.php");

			} else {

				header("location: login.php");
			}
		} 

		else if(!empty($_GET["edit"]) && $_GET["token"]=="$token")
		{
			if($_SESSION['userapp'] ) {

				$kode = $_GET["edit"];
				
				if(isset($_POST["ganti"]))
				{
					$nama_gambar   		= mysqli_real_escape_string($con,$_FILES["photo"]['name']);
					$lokasi_gambar  	= $_FILES["photo"]['tmp_name'];
					$tipe_gambar   		= mysqli_real_escape_string($con,$_FILES["photo"]['type']);
					$ukuran_gambar  	= mysqli_real_escape_string($con,$_FILES["photo"]['size']);
					
					$banner     			= $database->edit_banner($con,$kode,$nama_gambar,$lokasi_gambar,$tipe_gambar,$ukuran_gambar,$token);
				}

				include("views/header.php");
				include("views/navigation.php");
				include("views/banner-edit.php");
				include("views/footer.php");

			} else {

				header("location: login.php");
			}
		}

		else {

			if($_SESSION['userapp'] ) {

				include("views/header.php");
				include("views/navigation.php");
				include("views/banner.php");
				include("views/footer.php");

			} else {

				header("location: login.php");
			}
		}
	}	

	// PLANT

	else if($modul == 'PLANT')
	{ 
		include("controllers/session.php");

		if(!empty($_GET["tambahdata"]) && $_GET["tambahdata"]=="true" && $_GET['token'] == "$token")
		{
			if($_SESSION['userapp'] ) {

				if(isset($_POST["simpan"]))
				{
					$nama_plant   		= mysqli_real_escape_string($con,$_POST["nama_plant"]);
					
					$plant     			= $database->simpan_plant($con,$nama_plant,$token);
				}

				include("views/header.php");
				include("views/navigation.php");
				include("views/plant-tambah.php");
				include("views/footer.php");

			} else {

				header("location: login.php");
			}
		} 

		else if(!empty($_GET["edit"]) && $_GET["token"]=="$token")
		{
			if($_SESSION['userapp'] ) {

				$kode = $_GET["edit"];
				
				if(isset($_POST["ganti"]))
				{
					$nama_plant   		= mysqli_real_escape_string($con,$_POST["nama_plant"]);
					
					$plant     			= $database->edit_plant($con,$kode,$nama_plant,$token);
				}

				include("views/header.php");
				include("views/navigation.php");
				include("views/plant-edit.php");
				include("views/footer.php");

			} else {

				header("location: login.php");
			}
		}

		else {

			if($_SESSION['userapp'] ) {

				include("views/header.php");
				include("views/navigation.php");
				include("views/plant.php");
				include("views/footer.php");

			} else {

				header("location: login.php");
			}
		}
	}	

	// CUSTOMER

	else if($modul == 'CUSTOMER')
	{ 
		include("controllers/session.php");

		if(!empty($_GET["tambahdata"]) && $_GET["tambahdata"]=="true" && $_GET['token'] == "$token")
		{
			if($_SESSION['userapp'] ) {

				if(isset($_POST["simpan"]))
				{
					$nmr_customer   		= mysqli_real_escape_string($con,$_POST["nmr_customer"]);
					$nama_customer   		= mysqli_real_escape_string($con,strtoupper($_POST["nama_customer"]));
					$cabang   				= mysqli_real_escape_string($con,$_POST["region"]);
					
					$customer     				= $database->simpan_customer($con,$nmr_customer,$nama_customer,$cabang,$token);
				}

				include("views/header.php");
				include("views/navigation.php");
				include("views/customer-tambah.php");
				include("views/footer.php");

			} else {

				header("location: login.php");
			}
		} 

		else if(!empty($_GET["edit"]) && $_GET["token"]=="$token")
		{
			if($_SESSION['userapp'] ) {

				$kode = $_GET["edit"];
				
				if(isset($_POST["ganti"]))
				{
					$nmr_customer   		= mysqli_real_escape_string($con,$_POST["nmr_customer"]);
					$nama_customer   		= mysqli_real_escape_string($con,strtoupper($_POST["nama_customer"]));
					$cabang   				= mysqli_real_escape_string($con,$_POST["cabang"]);
					
					$customer     			= $database->edit_customer($con,$kode,$nmr_customer,$nama_customer,$cabang,$token);
				}

				include("views/header.php");
				include("views/navigation.php");
				include("views/customer-edit.php");
				include("views/footer.php");

			} else {

				header("location: login.php");
			}
		}

		else {

			if($_SESSION['userapp'] ) {

				include("views/header.php");
				include("views/navigation.php");
				include("views/customer.php");
				include("views/footer.php");

			} else {

				header("location: login.php");
			}
		}
	}

	// BARANG

	else if($modul == 'BARANG')
	{ 
		include("controllers/session.php");

		if(!empty($_GET["tambahdata"]) && $_GET["tambahdata"]=="true" && $_GET['token'] == "$token")
		{
			if($_SESSION['userapp'] ) {

				if(isset($_POST["simpan"]))
				{

					$nama_barang   		= mysqli_real_escape_string($con,$_POST["nama_barang"]);				
					$tipe   			= mysqli_real_escape_string($con,$_POST["tipe"]);
					$ukuran   			= mysqli_real_escape_string($con,$_POST["ukuran"]);
					$warna   			= mysqli_real_escape_string($con,$_POST["warna"]);
					
					$barang     		= $database->simpan_barang($con,$nama_barang,$tipe,$ukuran,$warna,$token);
				}

				include("views/header.php");
				include("views/navigation.php");
				include("views/barang-tambah.php");
				include("views/footer.php");

			} else {

				header("location: login.php");
			}
		} 

		else if(!empty($_GET["edit"]) && $_GET["token"]=="$token")
		{
			if($_SESSION['userapp'] ) {

				$kode = $_GET["edit"];
				
				if(isset($_POST["ganti"]))
				{
					$nama_barang   		= mysqli_real_escape_string($con,$_POST["nama_barang"]);				
					$tipe   			= mysqli_real_escape_string($con,$_POST["tipe"]);
					$ukuran   			= mysqli_real_escape_string($con,$_POST["ukuran"]);
					$warna   			= mysqli_real_escape_string($con,$_POST["warna"]);
					
					$barang     	= $database->edit_barang($con,$kode,$nama_barang,$tipe,$ukuran,$warna,$token);
				}

				include("views/header.php");
				include("views/navigation.php");
				include("views/barang-edit.php");
				include("views/footer.php");

			} else {

				header("location: login.php");
			}
		}

		else if(!empty($_GET["detail"]) && $_GET["token"]=="$token")
		{
			if($_SESSION['userapp'] ) {

				include("views/header.php");
				include("views/navigation.php");
				include("views/barang-detail.php");
				include("views/footer.php");

			} else {

				header("location: login.php");
			}
		}

		else if(!empty($_GET["import"]) && $_GET["import"]=="true" && $_GET["token"]=="$token")
		{
			if($_SESSION['userapp'] ) {

				require_once('vendor/php-excel-reader/excel_reader2.php');
		        require_once('vendor/SpreadsheetReader.php');
		        require_once('fungsi.php');

				if (isset($_POST["import"]))
		        {
		            
		            $allowedFileType = ['application/vnd.ms-excel','text/xls','text/xlsx','application/vnd.openxmlformats-officedocument.spreadsheetml.sheet'];
		          
		            if(in_array($_FILES["file"]["type"],$allowedFileType)){

		                $file_name  = $_FILES['file']['name'];
		                $file_size  = $_FILES['file']['size'];
		  
		                //cari extensi file dengan menggunakan fungsi explode
		                $explode  = explode('.',$file_name);
		                $extensi  = $explode[count($explode)-1];

		                $filenamedif = random(6).'.'.$extensi;

		                $targetPath = 'uploads/'.$filenamedif;
		                move_uploaded_file($_FILES['file']['tmp_name'], $targetPath);

		                $_SESSION['target']    = $targetPath;
		                $_SESSION['username']  = $_SESSION['userapp'];
		                 
		                $Reader = new SpreadsheetReader($targetPath);
		                
		                $sheetCount = count($Reader->sheets());

		                $dropp = isset($_POST["filter"] ) ? $_POST["filter"] : 0 ;

		                foreach ($dropp as $drop) {

		                    if($drop == 1) {
		               
		                        $truncate ="TRUNCATE TABLE tbl_gudang_blk";
		                        mysqli_query($con,$truncate);

		                    } else if($drop == 2) {

		                        $truncate2 ="TRUNCATE TABLE tbl_daerah";
		                        mysqli_query($con,$truncate2);
		                    
		                    } 

		                    for($i=0;$i<$sheetCount;$i++)
		                        
		                    {    
		                      
		                        if($drop == 1) { 

		                            if($i == 0) {

		                                $Reader->ChangeSheet(0);
		                                
		                                foreach ($Reader as $Row)
		                                {
		                              
		                                    $kolom1 = "";
		                                    if(isset($Row[0])) {
		                                        $kolom1 = mysqli_real_escape_string($con,$Row[0]);
		                                    }
		                                    
		                                    $kolom2 = "";
		                                    if(isset($Row[1])) {
		                                        $kolom2 = mysqli_real_escape_string($con,$Row[1]);
		                                    }

		                                    $kolom3 = "";
		                                    if(isset($Row[2])) {
		                                        $kolom3 = mysqli_real_escape_string($con,$Row[2]);
		                                    }

		                                    $kolom4 = "";
		                                    if(isset($Row[3])) {
		                                        $kolom4 = mysqli_real_escape_string($con,$Row[3]);
		                                    }

		                                    if (!empty($kolom1) || !empty($kolom2)) {
		                                        $query = "insert into tbl_gudang_blk values('".$kolom1."','".$kolom2."','".$kolom3."','".$kolom4."')";
		                                        $result = mysqli_query($con,$query);
		                                    }

		                                }

		                            } 
		                        }

		                        else if($drop == 2) {

		                            if ($i == 1) {

		                                $Reader->ChangeSheet(1);
		                                
		                                foreach ($Reader as $Row)
		                                {
		                              
		                                    $kolom1 = "";
		                                    if(isset($Row[0])) {
		                                        $kolom1 = mysqli_real_escape_string($con,$Row[0]);
		                                    }
		                                    
		                                    $kolom2 = "";
		                                    if(isset($Row[1])) {
		                                        $kolom2 = mysqli_real_escape_string($con,$Row[1]);
		                                    }

		                                    if (!empty($kolom1) || !empty($kolom2)) {
		                                        $query = "insert into tbl_daerah values('','".$kolom1."','".$kolom2."')";
		                                        $result = mysqli_query($con,$query);
		                                    }

		                                }

		                            } 
		                        }
		                    }
		                }

		                if($result) {
		 
		                    echo '<script>alert("Data berhasil di Import");</script>';
		                
		                } else {


		                    echo '<script>alert("Data gagal di Import");</script>';
		                }

		            }

		            else
		            { 
		                $type = "error";
		                $message = "Invalid File Type. Upload Excel File.";
		            }
		        }

				include("views/header.php");
				include("views/navigation.php");
				include("views/barang-import.php");
				include("views/footer.php");

			} else {

				header("location: login.php");
			}
		}

		else {

			if($_SESSION['userapp'] ) {

				include("views/header.php");
				include("views/navigation.php");
				include("views/barang.php");
				include("views/footer.php");

			} else {

				header("location: login.php");
			}
		}
	}	

	// UKURAN

	else if($modul == 'UKURAN')
	{ 
		include("controllers/session.php");

		if(!empty($_GET["tambahdata"]) && $_GET["tambahdata"]=="true" && $_GET['token'] == "$token")
		{
			if($_SESSION['userapp'] ) {

				if(isset($_POST["simpan"]))
				{
					$kategori   	= mysqli_real_escape_string($con,$_POST["kategori"]);
					$nama_ukuran   	= mysqli_real_escape_string($con,$_POST["nama_ukuran"]);
					$kode_ukuran   	= mysqli_real_escape_string($con,$_POST["kode_ukuran"]);
					$meter   		= mysqli_real_escape_string($con,$_POST["meter"]);
					$volume   		= mysqli_real_escape_string($con,$_POST["volume"]);
					
					$ukuran     		= $database->simpan_ukuran($con,$kategori,$nama_ukuran,$kode_ukuran,$meter,$volume,$token);
				}

				include("views/header.php");
				include("views/navigation.php");
				include("views/ukuran-tambah.php");
				include("views/footer.php");

			} else {

				header("location: login.php");
			}
		} 

		else if(!empty($_GET["edit"]) && $_GET["token"]=="$token")
		{
			if($_SESSION['userapp'] ) {

				$kode = $_GET["edit"];
				
				if(isset($_POST["ganti"]))
				{
					$kategori   		= mysqli_real_escape_string($con,$_POST["kategori"]);
					$nama_ukuran   		= mysqli_real_escape_string($con,$_POST["nama_ukuran"]);
					$kode_ukuran   		= mysqli_real_escape_string($con,$_POST["kode_ukuran"]);
					$meter   		= mysqli_real_escape_string($con,$_POST["meter"]);
					$volume   		= mysqli_real_escape_string($con,$_POST["volume"]);
					
					$ukuran     		= $database->edit_ukuran($con,$kode,$kategori,$nama_ukuran,$kode_ukuran,$meter,$volume,$token);
				}

				include("views/header.php");
				include("views/navigation.php");
				include("views/ukuran-edit.php");
				include("views/footer.php");

			} else {

				header("location: login.php");
			}
		}

		else {

			if($_SESSION['userapp'] ) {

				include("views/header.php");
				include("views/navigation.php");
				include("views/ukuran.php");
				include("views/footer.php");

			} else {

				header("location: login.php");
			}
		}
	}	

	// TIPE

	else if($modul == 'TIPE')
	{ 
		include("controllers/session.php");

		if(!empty($_GET["tambahdata"]) && $_GET["tambahdata"]=="true" && $_GET['token'] == "$token")
		{
			if($_SESSION['userapp'] ) {

				if(isset($_POST["simpan"]))
				{
					$nama_tipe   			= mysqli_real_escape_string($con,$_POST["nama_tipe"]);
					
					$tipe     				= $database->simpan_tipe($con,$nama_tipe,$token);
				}

				include("views/header.php");
				include("views/navigation.php");
				include("views/tipe-tambah.php");
				include("views/footer.php");
			} else {

				header("location: login.php");
			}
		} 

		else if(!empty($_GET["edit"]) && $_GET["token"]=="$token")
		{
			if($_SESSION['userapp'] ) {

				$kode = $_GET["edit"];
				
				if(isset($_POST["ganti"]))
				{
					$nama_tipe   	= mysqli_real_escape_string($con,$_POST["nama_tipe"]);
					
					$tipe     		= $database->edit_tipe($con,$kode,$nama_tipe,$token);
				}

				include("views/header.php");
				include("views/navigation.php");
				include("views/tipe-edit.php");
				include("views/footer.php");

			} else {

				header("location: login.php");
			}
		}

		else {

			if($_SESSION['userapp'] ) {

				include("views/header.php");
				include("views/navigation.php");
				include("views/tipe.php");
				include("views/footer.php");

			} else {

				header("location: login.php");
			}
		}
	}

	// WARNA

	else if($modul == 'WARNA')
	{ 
		include("controllers/session.php");

		if(!empty($_GET["tambahdata"]) && $_GET["tambahdata"]=="true" && $_GET['token'] == "$token")
		{
			if($_SESSION['userapp'] ) {

				if(isset($_POST["simpan"]))
				{
					$nama_warna   			= mysqli_real_escape_string($con,$_POST["nama_warna"]);
					
					$warna     				= $database->simpan_warna($con,$nama_warna,$token);
				}

				include("views/header.php");
				include("views/navigation.php");
				include("views/warna-tambah.php");
				include("views/footer.php");

			} else {

				header("location: login.php");
			}
		} 

		else if(!empty($_GET["edit"]) && $_GET["token"]=="$token")
		{
			if($_SESSION['userapp'] ) {

				$kode = $_GET["edit"];
				
				if(isset($_POST["ganti"]))
				{
					$nama_warna   	= mysqli_real_escape_string($con,$_POST["nama_warna"]);
					
					$warna     		= $database->edit_warna($con,$kode,$nama_warna,$token);
				}

				include("views/header.php");
				include("views/navigation.php");
				include("views/warna-edit.php");
				include("views/footer.php");

			} else {

				header("location: login.php");
			}
		}

		else {

			if($_SESSION['userapp'] ) {

				include("views/header.php");
				include("views/navigation.php");
				include("views/warna.php");
				include("views/footer.php");

			} else {

				header("location: login.php");
			}
		}
	}	

	// FORECAST

	else if($modul == 'FORECAST')
	{ 
		include("controllers/session.php");

		if(!empty($_GET["tambahdata"]) && $_GET["tambahdata"]=="true" && $_GET['token'] == "$token")
		{
			if($_SESSION['userapp'] ) {

				if(isset($_POST["simpan"]))
				{
					$plant   			= mysqli_real_escape_string($con,$_POST["plant"]);
					$bulan   			= mysqli_real_escape_string($con,$_POST["bulan"]);
					$tahun   			= mysqli_real_escape_string($con,$_POST["tahun"]);
					$motif   			= $_POST["motif"];
					
					$forecast     		= $database->simpan_forecast($con,$plant,$bulan,$tahun,$motif,$token);
				}

				include("views/header.php");
				include("views/navigation.php");
				include("views/forecast-tambah.php");
				include("views/footer.php");

			} else {

				header("location: login.php");
			}
		} 

		else if(!empty($_GET["edit"]) && $_GET["token"]=="$token")
		{
			if($_SESSION['userapp'] ) {

				$kode = $_GET["edit"];
				
				if(isset($_POST["ganti"]))
				{
					$plant   			= mysqli_real_escape_string($con,$_POST["plant"]);
					$bulan   			= mysqli_real_escape_string($con,$_POST["bulan"]);
					$tahun   			= mysqli_real_escape_string($con,$_POST["tahun"]);
					$motif   			= $_POST["motif"];
					
					$forecast     		= $database->edit_forecast($con,$kode,$plant,$bulan,$tahun,$motif,$token);
				}

				include("views/header.php");
				include("views/navigation.php");
				include("views/forecast-edit.php");
				include("views/footer.php");

			} else {

				header("location: login.php");
			}
		}

		else if(!empty($_GET["detail"]) && $_GET["token"]=="$token")
		{
			if($_SESSION['userapp'] ) {

				include("views/header.php");
				include("views/navigation.php");
				include("views/forecast-detail.php");
				include("views/footer.php");

			} else {

				header("location: login.php");
			}
		}

		else if(!empty($_GET["detail-plant"]) && $_GET["token"]=="$token")
		{
			if($_SESSION['userapp'] ) {

				include("views/header.php");
				include("views/navigation.php");
				include("views/forecast-detail-plant.php");
				include("views/footer.php");

			} else {

				header("location: login.php");
			}
		}

		else {

			if($_SESSION['userapp'] ) {

				include("views/header.php");
				include("views/navigation.php");
				include("views/forecast.php");
				include("views/footer.php");

			} else {

				header("location: login.php");
			}
		}
	}

	// PO

	else if($modul == 'PO')
	{
		include("controllers/session.php");

		if(!empty($_GET["edit"]) && $_GET["token"]=="$token")
		{
			if($_SESSION['userapp'] ) {

				if(isset($_POST["simpan"]))
				{
					$thn 			= mysqli_real_escape_string($con,$_POST["tahun"]);
					$bln 			= mysqli_real_escape_string($con,$_POST["bulan"]);
					$bln_angka 		= bulanKeAngka($bln);
					$daerah 		= mysqli_real_escape_string($con,$_POST["daerah"]);
					$customer 		= mysqli_real_escape_string($con,$_POST["customer"]);
					$tujuan 		= mysqli_real_escape_string($con,$_POST["tujuan"]);
					$status 		= mysqli_real_escape_string($con,$_POST["status"]);
					$forecast 		= mysqli_real_escape_string($con,$_POST["id_forecast"]);
					
					$po				= $database->edit_po($con,$thn,$bln,$bln_angka,$daerah,$customer,$tujuan,$status,$forecast,$token);
					
				}

				include("views/header.php");
				include("views/navigation.php");
				include("views/po-edit.php");
				include("views/footer.php");

			} else {

				header("location: login.php");
			}
		}	
		
		else if(!empty($_GET["detail"]) && $_GET["token"]=="$token")
		{
			if($_SESSION['userapp'] ) {

				include("views/header.php");
				include("views/navigation.php");
				include("views/po-detail.php");
				include("views/footer.php");

			} else {

				header("location: login.php");
			}
		}

		else if(!empty($_GET["pilihsj"]) && $_GET["token"]=="$token")
		{
			if($_SESSION['userapp'] ) {

				include("views/header.php");
				include("views/navigation.php");
				if($_SESSION['userapp'] == 'mahmulia' || $_SESSION['userapp'] == 'fernanda') {		
				    include("views/po-list-bck.php");
				} else {
				    include("views/po-list.php");
				}
				include("views/footer.php");

			} else {

				header("location: login.php");
			}
		}

		else if(!empty($_GET["tambahpo"]) && $_GET["token"]=="$token")
		{
			if($_SESSION['userapp'] ) {

				if(isset($_POST["simpan"]))
				{
					$id_po 				= mysqli_real_escape_string($con,$_POST["id_po"]);
					$id_po_detail 		= mysqli_real_escape_string($con,$_POST["id_po_detail"]);
					$kode 				= $_POST["kode"];
					$id_barang 			= $_POST["id_barang"];
					$motif 				= $_POST["motif"];
					$warna 				= $_POST["warna"];
					$ukuran 			= $_POST["ukuran"];
					$tipe 				= $_POST["tipe"];
					$tgl_po 			= $_POST["tgl_po"];
					$no_po 				= $_POST["no_po"];
					$jml_forecast 		= $_POST["jml_forecast"];
					$jml_po 			= $_POST["jml_po"];
					
					$transaksi				= $database->simpan_transaksi($con,$kode,$id_po,$id_po_detail,$id_barang,$motif,$warna,$ukuran,$tipe,$tgl_po,$no_po,$jml_forecast,$jml_po,$token);
					
				}

				include("views/header.php");
				include("views/navigation.php");
				include("views/po-transaksi.php");
				include("views/footer.php");

			} else {

				header("location: login.php");
			}
		}

		else if(!empty($_GET["realisasi"]) && $_GET["token"]=="$token")
		{
			if($_SESSION['userapp'] ) {

				if(isset($_POST["simpan"]))
				{
					$id_po 				= mysqli_real_escape_string($con,$_POST["id_po"]);
					$id_po_detail 		= mysqli_real_escape_string($con,$_POST["id_po_detail"]);
					$kode 				= $_POST["kode"];
					$id_barang 			= $_POST["id_barang"];
					$motif 				= $_POST["motif"];
					$warna 				= $_POST["warna"];
					$ukuran 			= $_POST["ukuran"];
					$tipe 				= $_POST["tipe"];
					$tgl_po 			= $_POST["tgl_po"];
					$no_po 				= $_POST["no_po"];
					$jml_forecast 		= $_POST["jml_forecast"];
					$jml_po 			= $_POST["jml_po"];
					
					$transaksi				= $database->simpan_transaksi($con,$kode,$id_po,$id_po_detail,$id_barang,$motif,$warna,$ukuran,$tipe,$tgl_po,$no_po,$jml_forecast,$jml_po,$token);
					
				}

				include("views/header.php");
				include("views/navigation.php");
				include("views/po-realisasi.php");
				include("views/footer.php");

			} else {

				header("location: login.php");
			}
		}

		else if(!empty($_GET["polist"]) && $_GET["polist"]=="true" && $_GET["token"]=="$token")
		{
			if($_SESSION['userapp']) {
				$id_po          = mysqli_real_escape_string($con,$_POST["id_po"]);
				$id_po_detail   = mysqli_real_escape_string($con,$_POST["id_po_detail"]);
				$bln_po         = mysqli_real_escape_string($con,$_POST["bln_po"]);
				$thn_po         = mysqli_real_escape_string($con,$_POST["thn_po"]);
				
				// Ambil nilai dari modal (dengan default sesuai pilihan yang sudah ditentukan)
				$ambil_po_sebelumnya = isset($_POST["ambil_po_sebelumnya"]) ? mysqli_real_escape_string($con, $_POST["ambil_po_sebelumnya"]) : 'ya';
				$filter_po           = isset($_POST["filter_po"]) ? mysqli_real_escape_string($con, $_POST["filter_po"]) : '>0';
				
				$polist = $database->generate_polist($con, $id_po, $id_po_detail, $bln_po, $thn_po, $token, $ambil_po_sebelumnya, $filter_po);
			} else {
				header("location: login.php");
			}
		}

		else {

			if($_SESSION['userapp'] ) {

				include("views/header.php");
				include("views/navigation.php");
				include("views/po.php");
				include("views/footer.php");
				
			} else {

				header("location: login.php");
			}
		}
		
	}

	// MASTER REALISASI ADMIN

	else if($modul == 'MASTER-REALISASI-ADMIN')
	{
		include("controllers/session.php");

		if(!empty($_GET["po"]) && $_GET["token"]=="$token")
		{
			if($_SESSION['userapp'] ) {

				include("views/header.php");
				include("views/navigation.php");
				include("views/master-realisasi-admin-po.php");
				include("views/footer.php");

			} else {

				header("location: login.php");
			}
		}	

		else if(!empty($_GET["edit"]) && $_GET["token"]=="$token")
		{
			if($_SESSION['userapp'] ) {
				
				if(isset($_POST["simpan"]))
				{
					$thn 			= mysqli_real_escape_string($con,$_POST["tahun"]);
					$bln 			= mysqli_real_escape_string($con,$_POST["bulan"]);
					$bln_angka 		= bulanKeAngka($bln);
					$daerah 		= mysqli_real_escape_string($con,$_POST["daerah"]);
					$customer 		= mysqli_real_escape_string($con,$_POST["customer"]);
					$tujuan 		= mysqli_real_escape_string($con,$_POST["tujuan"]);
					$status 		= mysqli_real_escape_string($con,$_POST["status"]);
					$forecast 		= mysqli_real_escape_string($con,$_POST["id_forecast"]);
					
					$po				= $database->edit_po($con,$thn,$bln,$bln_angka,$daerah,$customer,$tujuan,$status,$forecast,$token);
					
				}
				
				include("views/header.php");
				include("views/navigation.php");
				include("views/master-realisasi-admin-edit.php");
				include("views/footer.php");

			} else {

				header("location: login.php");
			}
		}	
		
		else if(!empty($_GET["detail"]) && $_GET["token"]=="$token")
		{
			if($_SESSION['userapp'] ) {
                
                if(isset($_POST["simpan"]))
				{
					$thn 			= mysqli_real_escape_string($con,$_POST["tahun"]);
					$bln 			= mysqli_real_escape_string($con,$_POST["bulan"]);
					$bln_angka 		= bulanKeAngka($bln);
					$daerah 		= mysqli_real_escape_string($con,$_POST["daerah"]);
					$customer 		= mysqli_real_escape_string($con,$_POST["customer"]);
					$tujuan 		= mysqli_real_escape_string($con,$_POST["tujuan"]);
					$status 		= mysqli_real_escape_string($con,$_POST["status"]);
					$forecast 		= mysqli_real_escape_string($con,$_POST["id_forecast"]);
					
					$po				= $database->edit_po($con,$thn,$bln,$bln_angka,$daerah,$customer,$tujuan,$status,$forecast,$token);
					
				}
				
				include("views/header.php");
				include("views/navigation.php");
				include("views/master-realisasi-admin-detail.php");
				include("views/footer.php");

			} else {

				header("location: login.php");
			}
		}

		else if(!empty($_GET["pilihsj"]) && $_GET["token"]=="$token")
		{
			if($_SESSION['userapp'] ) {

				include("views/header.php");
				include("views/navigation.php");
				include("views/po-list.php");
				include("views/footer.php");

			} else {

				header("location: login.php");
			}
		}

		else if(!empty($_GET["realisasi"]) && $_GET["token"]=="$token")
		{
			if($_SESSION['userapp'] ) {

				if(isset($_POST["simpan"]))
				{
					$id_po 				= mysqli_real_escape_string($con,$_POST["id_po"]);
					$id_po_detail 		= mysqli_real_escape_string($con,$_POST["id_po_detail"]);
					$kode 				= $_POST["kode"];
					$id_barang 			= $_POST["id_barang"];
					$motif 				= $_POST["motif"];
					$warna 				= $_POST["warna"];
					$ukuran 			= $_POST["ukuran"];
					$tipe 				= $_POST["tipe"];
					$tgl_po 			= $_POST["tgl_po"];
					$no_po 				= $_POST["no_po"];
					$jml_forecast 		= $_POST["jml_forecast"];
					$jml_po 			= $_POST["jml_po"];
					
					$transaksi				= $database->simpan_transaksi($con,$kode,$id_po,$id_po_detail,$id_barang,$motif,$warna,$ukuran,$tipe,$tgl_po,$no_po,$jml_forecast,$jml_po,$token);
					
				}

				include("views/header.php");
				include("views/navigation.php");
				include("views/po-realisasi.php");
				include("views/footer.php");

			} else {

				header("location: login.php");
			}
		}

		else if(!empty($_GET["polist"]) && $_GET["polist"]=="true" && $_GET["token"]=="$token")
		{
			if($_SESSION['userapp'] ) {
				$id_po 			= mysqli_real_escape_string($con,$_POST["id_po"]);
				$id_po_detail 	= mysqli_real_escape_string($con,$_POST["id_po_detail"]);
				$bln_po 		= mysqli_real_escape_string($con,$_POST["bln_po"]);
				$thn_po 		= mysqli_real_escape_string($con,$_POST["thn_po"]);
				
				$polist		= $database->generate_polist($con,$id_po,$id_po_detail,$bln_po,$thn_po,$token);

			} else {

				header("location: login.php");
			}
		}

		else {

			if($_SESSION['userapp'] ) {

				include("views/header.php");
				include("views/navigation.php");
				include("views/master-realisasi-admin.php");
				include("views/footer.php");
				
			} else {

				header("location: login.php");
			}
		}
		
	}

	// OUTPLANT

	else if($modul == 'OUTPLANT')
	{
		include("controllers/session.php");

		if(!empty($_GET["edit"]) && $_GET["token"]=="$token")
		{
			if($_SESSION['userapp'] ) {

				include("views/header.php");
				include("views/navigation.php");
				include("views/report-outstanding-per-plant-edit.php");
				include("views/footer.php");

			} else {

				header("location: login.php");
			}
		}	

		else if(!empty($_GET["tambahpo"]) && $_GET["token"]=="$token")
		{
			if($_SESSION['userapp'] ) {

				include("views/header.php");
				include("views/navigation.php");
				include("views/report-outstanding-per-plant-detail.php");
				include("views/footer.php");

			} else {

				header("location: login.php");
			}
		}

		else {

			if($_SESSION['userapp'] ) {

				include("views/header.php");
				include("views/navigation.php");
				include("views/report-outstanding-per-plant.php");
				include("views/footer.php");
				
			} else {

				header("location: login.php");
			}
		}
		
	}
	
	//REALISASI PLANT
	else if($modul == 'REALISASI-PLANT')
	{ 
		include("controllers/session.php");

		if($_SESSION['userapp'] ) {

			include("views/header.php");
			include("views/navigation.php");
			include("views/realisasi-plant.php");
			include("views/footer.php");

		} else {
			header("location: login.php");
		}
	}
	
	else if($modul == 'OUTSTANDING-PLANT')
	{ 
		include("controllers/session.php");

		if($_SESSION['userapp'] ) {

			include("views/header.php");
			include("views/navigation.php");
			include("views/outstanding-plant.php");
			include("views/footer.php");

		} else {
			header("location: login.php");
		}
	}
	
	// OUTSTANDING-ALL-CUSTOMER
	else if($modul == 'OUTSTANDING-ALL-CUSTOMER')
	{ 
		include("controllers/session.php");

		if($_SESSION['userapp'] ) {

			include("views/header.php");
			include("views/navigation.php");
			include("views/outstanding-all-customer.php");
			include("views/footer.php");

		} else {
			header("location: login.php");
		}
	}
	
	// REKAP TARGET REGION
	else if($modul == 'REKAP-TARGET-REGION')
	{ 
		include("controllers/session.php");

		if($_SESSION['userapp'] ) {

			include("views/header.php");
			include("views/navigation.php");
			include("views/report-rekap-target-region.php");
			include("views/footer.php");

		} else {

			header("location: login.php");
		}
	}
	
	// SWITCH PO ADMIN
	else if($modul == 'SWITCH-PO-REAL-ADMIN')
	{ 
		include("controllers/session.php");

		if($_SESSION['userapp'] ) {

			include("views/header.php");
			include("views/navigation.php");
			include("views/switch-po-real-admin.php");
			include("views/footer.php");

		} else {
			header("location: login.php");
		}
	}
	
	// PO PER CUSTOMER
	else if($modul == 'PO-PER-CUSTOMER')
	{ 
		include("controllers/session.php");

		if($_SESSION['userapp'] ) {

			include("views/header.php");
			include("views/navigation.php");
			include("views/po-per-customer.php");
			include("views/footer.php");

		} else {

			header("location: login.php");
		}
	}
	
	// REKAP MASTER BLK PER DAERAH
	else if($modul == 'REKAP-MASTER-BLK-PER-DAERAH')
	{ 
		include("controllers/session.php");

		if($_SESSION['userapp'] ) {

			include("views/header.php");
			include("views/navigation.php");
			include("views/report-master-blk-per-daerah-detail.php");
			include("views/footer.php");

		} else {

			header("location: login.php");
		}
	}

	/*-------------------------------------------------------------------------------------------------*/	
	//LAPORAN
	else if($modul == 'LAPORAN-PO')
	{ 
		include("controllers/session.php");

		if($_SESSION['userapp'] ) {

			if(!empty($_GET["a"]) && !empty($_GET["b"]) && (!empty($_GET["print"]) || !empty($_GET["download"])))
			{
				include("models/laporan-po.php");
			}
			else
			{
				include("views/header.php");
				include("views/navigation.php");
				include("views/laporan-po.php");
				include("views/footer.php");
			}

		} else {
			header("location: login.php");
		}
	}

	else if($modul == 'LAPORAN-BPB')
	{ 
		include("controllers/session.php");

		if($_SESSION['userapp'] ) {

			if(!empty($_GET["a"]) && !empty($_GET["b"]) && (!empty($_GET["print"]) || !empty($_GET["download"])))
			{
				include("models/laporan-po.php");
			}
			else
			{
				include("views/header.php");
				include("views/navigation.php");
				include("views/laporan-bpb.php");
				include("views/footer.php");
			}
			
		} else {
			header("location: login.php");
		}
	}

	else if($modul == 'LAPORAN-RB')
	{ 
		include("controllers/session.php");

		if($_SESSION['userapp'] ) {

			if(!empty($_GET["a"]) && !empty($_GET["b"]) && (!empty($_GET["print"]) || !empty($_GET["download"])))
			{
				include("models/laporan-po.php");
			}
			else
			{
				include("views/header.php");
				include("views/navigation.php");
				include("views/laporan-rb.php");
				include("views/footer.php");
			}
			
		} else {
			header("location: login.php");
		}
	}

	else if($modul == 'LAPORAN-SO')
	{ 
		include("controllers/session.php");

		if($_SESSION['userapp'] ) {

			if(!empty($_GET["a"]) && !empty($_GET["b"]) && (!empty($_GET["print"]) || !empty($_GET["download"])))
			{
				include("models/laporan-po.php");
			}
			else
			{
				include("views/header.php");
				include("views/navigation.php");
				include("views/laporan-so.php");
				include("views/footer.php");
			}
			
		} else {
			header("location: login.php");
		}
	}

	else if($modul == 'LAPORAN-SJ')
	{ 
		include("controllers/session.php");

		if($_SESSION['userapp'] ) {

			if(!empty($_GET["a"]) && !empty($_GET["b"]) && (!empty($_GET["print"]) || !empty($_GET["download"])))
			{
				include("models/laporan-sj.php");
			}
			else
			{
				include("views/header.php");
				include("views/navigation.php");
				include("views/laporan-sj.php");
				include("views/footer.php");
			}
			
		} else {
			header("location: login.php");
		}
	}

	else if($modul == 'LAPORAN-INV')
	{ 
		include("controllers/session.php");

		if($_SESSION['userapp'] ) {

			if(!empty($_GET["a"]) && !empty($_GET["b"]) && (!empty($_GET["print"]) || !empty($_GET["download"])))
			{
				include("models/laporan-sj.php");
			}
			else
			{
				include("views/header.php");
				include("views/navigation.php");
				include("views/laporan-inv.php");
				include("views/footer.php");
			}
			
		} else {
			header("location: login.php");
		}
	}

	else if($modul == 'LAPORAN-FP')
	{ 
		include("controllers/session.php");

		if($_SESSION['userapp'] ) {

			if(!empty($_GET["a"]) && !empty($_GET["b"]) && (!empty($_GET["print"]) || !empty($_GET["download"])))
			{
				include("models/laporan-sj.php");
			}
			else
			{
				include("views/header.php");
				include("views/navigation.php");
				include("views/laporan-fp.php");
				include("views/footer.php");
			}
			
		} else {
			header("location: login.php");
		}
	}

	else if($modul == 'LAPORAN-NR')
	{ 
		include("controllers/session.php");

		if($_SESSION['userapp'] ) {

			if(!empty($_GET["a"]) && !empty($_GET["b"]) && (!empty($_GET["print"]) || !empty($_GET["download"])))
			{
				include("models/laporan-sj.php");
			}
			else
			{
				include("views/header.php");
				include("views/navigation.php");
				include("views/laporan-nr.php");
				include("views/footer.php");
			}
			
		} else {
			header("location: login.php");
		}
	}

	/*-------------------------------------------------------------------------------------------------*/	
	else if($modul == 'PASSWORD-ADMIN')
	{ 
		include("controllers/session.php");
		if(isset($_POST["gantipassword"]))
		{
			$username = $_SESSION['userapp'];
			$passLama = md5(mysqli_real_escape_string($con,$_POST["passLama"]));
			$passBaru = md5(mysqli_real_escape_string($con,$_POST["passBaru"])); 
			$database -> gantiPass($con,$username,$passLama,$passBaru); 
		}
		include("views/header.php");
		include("views/navigation.php");
		include("views/password-admin.php");
		include("views/footer.php");
	}

	// LIST MOTIF

	else if($modul == 'LIST-POINT')
	{ 
		include("controllers/session.php");

		if(!empty($_GET["tambahdata"]) && $_GET["tambahdata"]=="true" && $_GET['token'] == "$token")
		{
			if($_SESSION['userapp'] ) {

				if(isset($_POST["simpan"]))
				{
					$bln     = $_POST["bln"];
					$thn     = $_POST["thn"];
					$motif   = $_POST["motif"];
					$point   = $_POST["point"];
					
					$point     				= $database->simpan_point($con,$bln,$thn,$motif,$point,$token);
				}

				include("views/header.php");
				include("views/navigation.php");
				include("views/list-motif-point-tambah.php");
				include("views/footer.php");
			} else {

				header("location: login.php");
			}
		} 

		else if(!empty($_GET["edit"]) && $_GET["token"]=="$token")
		{
			if($_SESSION['userapp'] ) {

				$kode = $_GET["edit"];
				
				if(isset($_POST["ganti"]))
				{
					$motif   = $_POST["motif"];
					$point   = $_POST["point"];
					$status  = $_POST["status"];
					
					$point     				= $database->edit_point($con,$kode,$motif,$point,$status,$token);
				}

				include("views/header.php");
				include("views/navigation.php");
				include("views/list-motif-point-edit.php");
				include("views/footer.php");

			} else {

				header("location: login.php");
			}
		}

		else if(!empty($_GET["import"]) && $_GET["token"]=="$token")
		{
			if($_SESSION['userapp'] ) {

				$kode = $_GET["edit"];
				
				if($_SESSION['userapp'] ) {

					require_once('vendor/php-excel-reader/excel_reader2.php');
					require_once('vendor/SpreadsheetReader.php');
					require_once('fungsi.php');

					if (isset($_POST["import"]))
					{
						
						$allowedFileType = ['application/vnd.ms-excel','text/xls','text/xlsx','application/vnd.openxmlformats-officedocument.spreadsheetml.sheet'];
						
						if(in_array($_FILES["file"]["type"],$allowedFileType)){

							$file_name  = $_FILES['file']['name'];
							$file_size  = $_FILES['file']['size'];
				
							//cari extensi file dengan menggunakan fungsi explode
							$explode  = explode('.',$file_name);
							$extensi  = $explode[count($explode)-1];

							$filenamedif = random(6).'.'.$extensi;

							$targetPath = 'uploads/point/'.$filenamedif;
							move_uploaded_file($_FILES['file']['tmp_name'], $targetPath);

							$_SESSION['target']    = $targetPath;
							$userName 			   = $_SESSION['userapp'];
							$userId 			   = $_SESSION["userId"];
							$bln 				   = mysqli_real_escape_string($con,$_POST["bulan"]);
							$thn 				   = mysqli_real_escape_string($con,$_POST["tahun"]);

							$truncate =mysqli_query($con,"DELETE FROM tbl_motif_point WHERE bln = '".$bln."' AND thn = '".$thn."'");
								
							$Reader = new SpreadsheetReader($targetPath);
							
							$sheetCount = count($Reader->sheets());

							$Reader->ChangeSheet(0);

							if($bln == 'Januari') {
								$bulan = '01';
							} else if($bln == 'Februari') {
								$bulan = '02';
							} else if($bln == 'Maret') {
								$bulan = '03';
							} else if($bln == 'April') {
								$bulan = '04';
							} else if($bln == 'Mei') {
								$bulan = '05';
							} else if($bln == 'Juni') {
								$bulan = '06';
							} else if($bln == 'Juli') {
								$bulan = '07';
							} else if($bln == 'Agustus') {
								$bulan = '08';
							} else if($bln == 'September') {
								$bulan = '09';
							} else if($bln == 'Oktober') {
								$bulan = '10';
							} else if($bln == 'November') {
								$bulan = '11';
							} else if ($bln == 'Desember') {
								$bulan = '12';
							}
							
							foreach ($Reader as $Row)
							{

								$motif = "";
								if(isset($Row[1])) {
									$motif .= ucwords(mysqli_real_escape_string($con,$Row[1]));
								}

								$ukuran = "";
								if(isset($Row[2])) {
									$ukuran .= ucwords(mysqli_real_escape_string($con,$Row[2]));
								}

								$tipe = "";
								if(isset($Row[3])) {
									$tipe .= mysqli_real_escape_string($con,$Row[3]);
								}

								$warna = "";
								if(isset($Row[4])) {
									$warna .= ucwords(strtolower(mysqli_real_escape_string($con,$Row[4])));
								}

								$point = "";
								if(isset($Row[5])) {
									$point .= mysqli_real_escape_string($con,$Row[5]);
								}

								$bulan = "";
								if(isset($Row[6])) {
									$bulan .= mysqli_real_escape_string($con,$Row[6]);
								}

								$tahun = "";
								if(isset($Row[7])) {
									$tahun .= mysqli_real_escape_string($con,$Row[7]);
								}

								$cek_motif = mysqli_query($con,"SELECT a.id_barang, a.nmr_seri, b.nama_warna, c.nama_ukuran, d.nama_tipe FROM `tbl_barang` a, tbl_warna b, tbl_ukuran c, tbl_tipe d WHERE a.id_warna = b.id_warna AND a.id_ukuran = c.id_ukuran 
								AND a.id_tipe = d.id_tipe AND a.nmr_seri = '$motif' AND b.nama_warna = '$warna'");
								$data_motif = mysqli_fetch_array($cek_motif);

								if (!empty($motif) && !empty($ukuran) && !empty($point)) {
									if($point > 0 ) {
										$query = "INSERT INTO `tbl_motif_point` (`id_motif_point`, `id_barang`, `motif`, `ukuran`, `tipe`, `warna`, `point`, `bln`, `thn`, `status`, `created`, `user_created`) 
										VALUES (NULL,'".$data_motif['id_barang']."','".$motif."','".$data_motif['nama_ukuran']."','".$tipe."','".$warna."','".$point."','".$bulan."','".$tahun."','Aktif',NOW(),'".$userName."')";
										$result = mysqli_query($con,$query);
									}
								}
							}

							if($result) {
								echo '<script>alert("Data berhasil di Import");</script>';
							} else {
								echo '<script>alert("Data gagal di Import");</script>';
							}

						}

						else
						{ 
							$type = "error";
							$message = "Invalid File Type. Upload Excel File.";
						}
					}
				

					include("views/header.php");
					include("views/navigation.php");
					include("views/list-motif-point-import.php");
					include("views/footer.php");
				}

			} else {

				header("location: login.php");
			}
		}

		else {

			if($_SESSION['userapp'] ) {

				include("views/header.php");
				include("views/navigation.php");
				include("views/list-motif-point.php");
				include("views/footer.php");

			} else {

				header("location: login.php");
			}
		}
	}

	// MASTER PAKET

	else if($modul == 'MASTER-PAKET')
	{ 
		include("controllers/session.php");

		if($_SESSION['userapp'] ) {
			
			if($_SESSION['userapp'] ) {

				require_once('vendor/php-excel-reader/excel_reader2.php');
				require_once('vendor/SpreadsheetReader.php');
				require_once('fungsi.php');

				if (isset($_POST["import"]))
				{
					
					$allowedFileType = ['application/vnd.ms-excel','text/xls','text/xlsx','application/vnd.openxmlformats-officedocument.spreadsheetml.sheet'];
					
					if(in_array($_FILES["file"]["type"],$allowedFileType)){

						$file_name  = $_FILES['file']['name'];
						$file_size  = $_FILES['file']['size'];
			
						//cari extensi file dengan menggunakan fungsi explode
						$explode  = explode('.',$file_name);
						$extensi  = $explode[count($explode)-1];

						$filenamedif = random(6).'.'.$extensi;

						$targetPath = 'uploads/paket/'.$filenamedif;
						move_uploaded_file($_FILES['file']['tmp_name'], $targetPath);

						$_SESSION['target']    = $targetPath;
						$userName 			   = $_SESSION['userapp'];
						$userId 			   = $_SESSION["userId"];
						$thn 				   = mysqli_real_escape_string($con,$_POST["tahun"]);

						$truncate =mysqli_query($con,"DELETE FROM tbl_paket_master WHERE tahun = '".$thn."' AND user_created = '".$userName."'");
							
						$Reader = new SpreadsheetReader($targetPath);
						
						$sheetCount = count($Reader->sheets());

						$Reader->ChangeSheet(0);
						
						foreach ($Reader as $Row)
						{

							$customer = "";
							if(isset($Row[1])) {
								$customer .= ucwords(mysqli_real_escape_string($con,$Row[1]));
							}

							$cabang = "";
							if(isset($Row[2])) {
								$cabang .= mysqli_real_escape_string($con,$Row[2]);
							}

							$paket = "";
							if(isset($Row[3])) {
								$paket .= ucwords(mysqli_real_escape_string($con,$Row[3]));
							}

							$periode = "";
							if(isset($Row[4])) {
								$periode .= mysqli_real_escape_string($con,$Row[4]);
							}

							$total_paket = "";
							if(isset($Row[5])) {
								$total_paket .= mysqli_real_escape_string($con,$Row[5]);
							}

							$total_bulanan = "";
							if(isset($Row[6])) {
								$total_bulanan .= mysqli_real_escape_string($con,$Row[6]);
							}

							$bulan = "";
							if(isset($Row[7])) {
								$bulan .= mysqli_real_escape_string($con,$Row[7]);
							}

							$tahun = "";
							if(isset($Row[8])) {
								$tahun .= mysqli_real_escape_string($con,$Row[8]);
							}

							$cek_cabang = mysqli_query($con,"SELECT * FROM `tbl_cabang` WHERE nama_cabang LIKE '%$cabang%'");
							$data_cabang = mysqli_fetch_array($cek_cabang);

							$cek_customer = mysqli_query($con,"SELECT * FROM `tbl_customer` WHERE nama_customer = '$customer' AND kode_cabang = '".$data_cabang['kode_cabang']."'");
							$data_customer = mysqli_fetch_array($cek_customer);

							if (!empty($customer) && !empty($paket) && !empty($total_paket) && !empty($total_bulanan)) {
								if($total_paket > 0 ) {
									$query = "INSERT INTO `tbl_paket_master`(`id_paket_master`, `id_customer`, `nama_paket`, `periode`, `total_paket`, `total_bulanan`, `bulan`, `tahun`, `created`, `user_created`) VALUES (NULL,'".$data_customer['id_customer']."','".$paket."','".$periode."','".$total_paket."','".$total_bulanan."','".$bulan."','".$tahun."',NOW(),'".$userName."')";
									$result = mysqli_query($con,$query);
								}
							}
						}

						if($result) {
							echo '<script>alert("Data berhasil di Import");</script>';
						} else {
							echo '<script>alert("Data gagal di Import");</script>';
						}

					}

					else
					{ 
						$type = "error";
						$message = "Invalid File Type. Upload Excel File.";
					}
				}
			

				include("views/header.php");
				include("views/navigation.php");
				include("views/master-paket.php");
				include("views/footer.php");
			}

		} else {

			header("location: login.php");
		}
	}
	
	/*-------------------------------------------------------------------------------------------------*/	
	//////////////////////////////////////////////////////////////////////////////////////////////////////
	else if($modul == 'LOGOUT')
	{ 
		session_start();
		session_destroy();
		header("location: index.php");
	}
    
    // STOK PRODUKSI
	// STATUS PRODUKSI
	else if($modul == 'STATUS-PRODUKSI')
	{ 
		include("controllers/session.php");
		include("views/header.php");
		include("views/navigation.php");
		include("views/status-produksi.php");
		include("views/footer.php");
	}

	else if($modul == 'UPLOAD-STOK')
	{ 
		include("controllers/session.php");

		if($_SESSION['userapp']) {

			require_once('vendor/php-excel-reader/excel_reader2.php');
			require_once('vendor/SpreadsheetReader.php');
			require_once('fungsi.php');
			
// 			if (isset($_POST["import"]))
// 			{
// 				$allowedFileType = ['application/vnd.ms-excel','text/xls','text/xlsx','application/vnd.openxmlformats-officedocument.spreadsheetml.sheet'];
				
// 				if(in_array($_FILES["file"]["type"], $allowedFileType)){

// 					$file_name  = $_FILES['file']['name'];
// 					$file_size  = $_FILES['file']['size'];
// 					$explode    = explode('.', $file_name);
// 					$extensi    = $explode[count($explode)-1];
// 					$filenamedif= random(6).'.'.$extensi;
// 					$targetPath = 'uploads/'.$filenamedif;
// 					move_uploaded_file($_FILES['file']['tmp_name'], $targetPath);

// 					// Ambil bulan dan tahun dari form
// 					$bln   = mysqli_real_escape_string($con, $_POST["bulan"]);
// 					$thn   = mysqli_real_escape_string($con, $_POST["tahun"]);

// 					// Konversi bulan teks ke angka (misal Januari = 1)
// 					$bln_angka = bulanKeAngka($bln);

// 					// Hapus data lama untuk bulan & tahun yang dipilih
// 					$delete = "DELETE FROM tbl_stok_produksi WHERE MONTH(tgl_awal) = '$bln_angka' AND YEAR(tgl_awal) = '$thn' AND user_created = '".$_SESSION['userapp']."'";
// 					mysqli_query($con, $delete);
					
// 					$Reader = new SpreadsheetReader($targetPath);
// 					$Reader->ChangeSheet(0);
					
// 					// Array untuk menyimpan data yang diimport
// 					$imported_data = array();
					
// 					foreach ($Reader as $Row)
// 					{
// 						// Kolom sesuai urutan di Excel
// 						$plant      = isset($Row[0]) ? mysqli_real_escape_string($con, $Row[0]) : '';
// 						$ukuran     = isset($Row[1]) ? mysqli_real_escape_string($con, $Row[1]) : '';
// 						$motif      = isset($Row[2]) ? mysqli_real_escape_string($con, $Row[2]) : '';
// 						$warna      = isset($Row[3]) ? mysqli_real_escape_string($con, $Row[3]) : '';
// 						$kwalitas   = isset($Row[4]) ? mysqli_real_escape_string($con, $Row[4]) : '';
// 						$ket        = isset($Row[5]) ? mysqli_real_escape_string($con, $Row[5]) : '';
// 						$qty        = isset($Row[6]) ? floatval($Row[6]) : 0;
						
// 						// Tanggal awal (kolom index 7) dan akhir (kolom index 8)
// 						$tglAwalValue  = isset($Row[7]) ? $Row[7] : '';
// 						$tglAkhirValue = isset($Row[8]) ? $Row[8] : '';
						
// 						$tgl_awal  = null;
// 						$tgl_akhir = null;
						
// 						if(!empty($tglAwalValue)) {
// 							$timestamp = strtotime($tglAwalValue);
// 							if($timestamp !== false) {
// 								$tgl_awal = date('Y-m-d', $timestamp);
// 							}
// 						}
// 						if(!empty($tglAkhirValue)) {
// 							$timestamp = strtotime($tglAkhirValue);
// 							if($timestamp !== false) {
// 								$tgl_akhir = date('Y-m-d', $timestamp);
// 							}
// 						}
						
// 						if(!empty($plant) && !empty($motif) && $tgl_awal && $tgl_akhir) {
// 							$query = "INSERT INTO tbl_stok_produksi 
// 									(id_stok_produksi, plant, ukuran, motif, warna, kwalitas, ket, qty, tgl_awal, tgl_akhir, user_created) 
// 									VALUES 
// 									(NULL, '$plant', '$ukuran', '$motif', '$warna', '$kwalitas', '$ket', $qty, '$tgl_awal', '$tgl_akhir', '".$_SESSION['userapp']."')";
// 							mysqli_query($con, $query);
							
// 							// Simpan data untuk update status
// 							$imported_data[] = array(
// 								'plant' => $plant,
// 								'motif' => $motif,
// 								'warna' => $warna,
// 								'kwalitas' => $kwalitas
// 							);
// 						}
// 					}
					
// 					// ================================================================
// 					// ========== UPDATE STATUS BARANG DI TBL_PO_TRANSAKSI ==========
// 					// ================================================================
					
// 					// 1. Ambil SEMUA data stok (bukan hanya yang baru diimport)
// 					$stok_query = mysqli_query($con, "
// 						SELECT DISTINCT plant, motif, warna, kwalitas 
// 						FROM tbl_stok_produksi 
// 						WHERE MONTH(tgl_awal) = '$bln_angka' 
// 						AND YEAR(tgl_awal) = '$thn'
// 					");
					
// 					// Buat array stok_data untuk pengecekan cepat
// 					$stok_data = array();
// 					while($stok_row = mysqli_fetch_assoc($stok_query)) {
// 						$key = $stok_row['plant'] . '|' . $stok_row['motif'] . '|' . $stok_row['warna'] . '|' . $stok_row['kwalitas'];
// 						$stok_data[$key] = true;
// 					}
					
// 					// Debug: Cek data stok
// 					error_log("Data Stok: " . print_r($stok_data, true));
					
// 					// 1. Ambil SEMUA data stok untuk bulan/tahun yang dipilih
// 					$stok_query = mysqli_query($con, "
// 						SELECT DISTINCT 
// 							TRIM(plant) AS plant, 
// 							TRIM(motif) AS motif, 
// 							TRIM(warna) AS warna, 
// 							TRIM(kwalitas) AS kwalitas 
// 						FROM tbl_stok_produksi 
// 						WHERE MONTH(tgl_awal) = '$bln_angka' 
// 						AND YEAR(tgl_awal) = '$thn'
// 					");

// 					// Buat array stok_data untuk pengecekan cepat (case insensitive)
// 					$stok_data = array();
// 					while($stok_row = mysqli_fetch_assoc($stok_query)) {
// 						// Normalisasi: uppercase semua untuk case insensitive
// 						$plant = strtoupper(trim($stok_row['plant']));
// 						$motif = strtoupper(trim($stok_row['motif']));
// 						$warna = strtoupper(trim($stok_row['warna']));
// 						$kwalitas = strtoupper(trim($stok_row['kwalitas']));
						
// 						$key = $plant . '|' . $motif . '|' . $warna . '|' . $kwalitas;
// 						$stok_data[$key] = true;
						
// 						// Tambahkan juga versi tanpa normalisasi
// 						$key2 = trim($stok_row['plant']) . '|' . trim($stok_row['motif']) . '|' . trim($stok_row['warna']) . '|' . trim($stok_row['kwalitas']);
// 						$stok_data[$key2] = true;
// 					}

// 					// Debug: Cek data stok (bisa dihapus setelah testing)
// 					error_log("=== DATA STOK ===");
// 					error_log(print_r($stok_data, true));

// 					// 2. Ambil semua data PO untuk periode yang sama
// 					$po_query = mysqli_query($con, "
// 						SELECT a.id_po_transaksi, a.plant, a.motif, a.warna, a.kwalitas, a.status_barang
// 						FROM tbl_po_transaksi a
// 						JOIN tbl_po_detail b ON a.id_po_detail = b.id_po_detail
// 						WHERE b.bln_poid = '$bln_angka' AND b.thn_po = '$thn'
// 					");

// 					$updated_count = 0;
// 					$debug_messages = array();

// 					while($po_row = mysqli_fetch_assoc($po_query)) {
// 						// Normalisasi: uppercase semua untuk case insensitive
// 						$plant = strtoupper(trim($po_row['plant']));
// 						$motif = strtoupper(trim($po_row['motif']));
// 						$warna = strtoupper(trim($po_row['warna']));
// 						$kwalitas = strtoupper(trim($po_row['kwalitas']));
						
// 						$key = $plant . '|' . $motif . '|' . $warna . '|' . $kwalitas;
						
// 						$debug_messages[] = "PO: " . $key . " | Status DB: " . $po_row['status_barang'];
						
// 						// Cek apakah kombinasi ini ada di stok
// 						if(isset($stok_data[$key])) {
// 							// ADA di stok -> Status 'Ready'
// 							if($po_row['status_barang'] != 'Tidak ada Stok' && $po_row['status_barang'] != 'Rencana Produksi') {
// 								$new_status = 'Ready';
// 							} else {
// 								$new_status = $po_row['status_barang'];
// 							}
// 							$debug_messages[] = "  -> ADA di stok! Status baru: " . $new_status;
// 						} else {
// 							// TIDAK ADA di stok -> Status 'Tidak Produksi'
// 							if($po_row['status_barang'] != 'Tidak ada Stok' && $po_row['status_barang'] != 'Rencana Produksi') {
// 								$new_status = 'Tidak Produksi';
// 							} else {
// 								$new_status = $po_row['status_barang'];
// 							}
// 							$debug_messages[] = "  -> TIDAK ADA di stok, status baru: " . $new_status;
// 						}
						
// 						// Update jika status berubah
// 						if($po_row['status_barang'] != $new_status) {
// 							$update = mysqli_query($con, "
// 								UPDATE tbl_po_transaksi 
// 								SET status_barang = '$new_status', 
// 									updated_at = now() 
// 								WHERE id_po_transaksi = '".$po_row['id_po_transaksi']."'
// 							");
// 							if($update) {
// 								$updated_count++;
// 								$debug_messages[] = "  -> STATUS DIUPDATE!";
// 							} else {
// 								$debug_messages[] = "  -> GAGAL UPDATE: " . mysqli_error($con);
// 							}
// 						} else {
// 							$debug_messages[] = "  -> Status sama, tidak diupdate";
// 						}
// 					}
					
// 					// Debug: Simpan log
// 					error_log("Update Status - Updated: $updated_count records");
// 					error_log("Debug Messages: " . print_r($debug_messages, true));
					
// 					// 3. Cek PO yang belum ada di tbl_po_transaksi tapi ada di stok
// 					// Query untuk mencari motif di stok yang belum ada di PO
// 					$missing_po_query = mysqli_query($con, "
// 						SELECT DISTINCT s.plant, s.motif, s.warna, s.kwalitas 
// 						FROM tbl_stok_produksi s
// 						LEFT JOIN tbl_po_transaksi p 
// 							ON s.plant = p.plant 
// 							AND s.motif = p.motif 
// 							AND s.warna = p.warna 
// 							AND s.kwalitas = p.kwalitas
// 						WHERE MONTH(s.tgl_awal) = '$bln_angka' 
// 						AND YEAR(s.tgl_awal) = '$thn'
// 						AND p.id_po_transaksi IS NULL
// 					");
					
// 					$missing_count = 0;
// 					while($missing = mysqli_fetch_assoc($missing_po_query)) {
// 						$missing_count++;
// 						error_log("Motif di stok tapi belum di PO: " . $missing['plant'] . '|' . $missing['motif'] . '|' . $missing['warna'] . '|' . $missing['kwalitas']);
// 					}
					
// 					echo '<script>
// 						alert("Data berhasil diimport. ' . $updated_count . ' data PO diupdate statusnya. ' . $missing_count . ' motif di stok belum ada di PO.");
// 						window.location="index.php?modul=UPLOAD-STOK";
// 					</script>';
// 				}
// 				else
// 				{
// 					echo '<script>alert("Tipe file tidak valid. Gunakan Excel .xls atau .xlsx");</script>';
// 				}
// 			}

            if (isset($_POST["import"]))
            {
                $allowedFileType = ['application/vnd.ms-excel','text/xls','text/xlsx','application/vnd.openxmlformats-officedocument.spreadsheetml.sheet'];
                
                if(in_array($_FILES["file"]["type"], $allowedFileType)){
            
                    $file_name  = $_FILES['file']['name'];
                    $file_size  = $_FILES['file']['size'];
                    $explode    = explode('.', $file_name);
                    $extensi    = $explode[count($explode)-1];
                    $filenamedif= random(6).'.'.$extensi;
                    $targetPath = 'uploads/'.$filenamedif;
                    move_uploaded_file($_FILES['file']['tmp_name'], $targetPath);
            
                    // Ambil bulan dan tahun dari form
                    $bln   = mysqli_real_escape_string($con, $_POST["bulan"]);
                    $thn   = mysqli_real_escape_string($con, $_POST["tahun"]);
            
                    // Konversi bulan teks ke angka (misal Januari = 1)
                    $bln_angka = bulanKeAngka($bln);
            
                    // Hapus data lama untuk bulan & tahun yang dipilih
                    $delete = "DELETE FROM tbl_stok_produksi WHERE MONTH(tgl_awal) = '$bln_angka' AND YEAR(tgl_awal) = '$thn' AND user_created = '".$_SESSION['userapp']."'";
                    mysqli_query($con, $delete);
                    
                    $Reader = new SpreadsheetReader($targetPath);
                    $Reader->ChangeSheet(0);
                    
                    // Array untuk menyimpan data yang diimport
                    $imported_data = array();
                    
                    foreach ($Reader as $Row)
                    {
                        // Kolom sesuai urutan di Excel
                        $plant      = isset($Row[0]) ? mysqli_real_escape_string($con, $Row[0]) : '';
                        $ukuran     = isset($Row[1]) ? mysqli_real_escape_string($con, $Row[1]) : '';
                        $motif      = isset($Row[2]) ? mysqli_real_escape_string($con, $Row[2]) : '';
                        $warna      = isset($Row[3]) ? mysqli_real_escape_string($con, $Row[3]) : '';
                        $kwalitas   = isset($Row[4]) ? mysqli_real_escape_string($con, $Row[4]) : '';
                        $ket        = isset($Row[5]) ? mysqli_real_escape_string($con, $Row[5]) : '';
                        $qty        = isset($Row[6]) ? floatval($Row[6]) : 0;
                        
                        // Tanggal awal (kolom index 7) dan akhir (kolom index 8)
                        $tglAwalValue  = isset($Row[7]) ? $Row[7] : '';
                        $tglAkhirValue = isset($Row[8]) ? $Row[8] : '';
                        
                        $tgl_awal  = null;
                        $tgl_akhir = null;
                        
                        if(!empty($tglAwalValue)) {
                            $timestamp = strtotime($tglAwalValue);
                            if($timestamp !== false) {
                                $tgl_awal = date('Y-m-d', $timestamp);
                            }
                        }
                        if(!empty($tglAkhirValue)) {
                            $timestamp = strtotime($tglAkhirValue);
                            if($timestamp !== false) {
                                $tgl_akhir = date('Y-m-d', $timestamp);
                            }
                        }
                        
                        if(!empty($plant) && !empty($motif) && $tgl_awal && $tgl_akhir) {
                            $query = "INSERT INTO tbl_stok_produksi 
                                    (id_stok_produksi, plant, ukuran, motif, warna, kwalitas, ket, qty, tgl_awal, tgl_akhir, user_created) 
                                    VALUES 
                                    (NULL, '$plant', '$ukuran', '$motif', '$warna', '$kwalitas', '$ket', $qty, '$tgl_awal', '$tgl_akhir', '".$_SESSION['userapp']."')";
                            mysqli_query($con, $query);
                            
                            // Simpan data untuk update status
                            $imported_data[] = array(
                                'plant' => $plant,
                                'motif' => $motif,
                                'warna' => $warna,
                                'kwalitas' => $kwalitas
                            );
                        }
                    }
                    
                    // ================================================================
                    // ========== UPDATE STATUS BARANG DI TBL_PO_TRANSAKSI ==========
                    // ================================================================
                    
                    // Bangun array stok_data HANYA dari data yang baru diimport
                    // Normalisasi: uppercase semua untuk case insensitive
                    $stok_data = array();
                    foreach($imported_data as $imp) {
                        $plant_norm    = strtoupper(trim($imp['plant']));
                        $motif_norm    = strtoupper(trim($imp['motif']));
                        $warna_norm    = strtoupper(trim($imp['warna']));
                        $kwalitas_norm = strtoupper(trim($imp['kwalitas']));
                        
                        $key = $plant_norm . '|' . $motif_norm . '|' . $warna_norm . '|' . $kwalitas_norm;
                        $stok_data[$key] = true;
                    }
            
                    // Debug: Cek data stok (bisa dihapus setelah testing)
                    error_log("=== DATA STOK (HASIL IMPORT) ===");
                    error_log(print_r($stok_data, true));
            
                    // 2. Ambil semua data PO untuk periode yang sama
                    $po_query = mysqli_query($con, "
                        SELECT a.id_po_transaksi, a.plant, a.motif, a.warna, a.kwalitas, a.status_barang
                        FROM tbl_po_transaksi a
                        JOIN tbl_po_detail b ON a.id_po_detail = b.id_po_detail
                        WHERE b.bln_poid = '$bln_angka' AND b.thn_po = '$thn'
                    ");
            
                    $updated_count = 0;
                    $debug_messages = array();
            
                    while($po_row = mysqli_fetch_assoc($po_query)) {
                        // Normalisasi: uppercase semua untuk case insensitive
                        $plant    = strtoupper(trim($po_row['plant']));
                        $motif    = strtoupper(trim($po_row['motif']));
                        $warna    = strtoupper(trim($po_row['warna']));
                        $kwalitas = strtoupper(trim($po_row['kwalitas']));
                        
                        $key = $plant . '|' . $motif . '|' . $warna . '|' . $kwalitas;
                        
                        // ============================================================
                        // CEK DULU: apakah motif ini ada di file Excel yang diupload?
                        // Kalau TIDAK ADA, skip total - jangan diubah statusnya
                        // ============================================================
                        if(!isset($stok_data[$key])) {
                            $debug_messages[] = "PO: " . $key . " | SKIP (tidak ada di file import)";
                            continue; // <-- LANGSUNG LEWATI, tidak diubah statusnya
                        }
                        
                        $debug_messages[] = "PO: " . $key . " | Status DB: " . $po_row['status_barang'];
                        $debug_messages[] = "  -> ADA di file import!";
                        
                        // ADA di file import -> tentukan status baru
                        if($po_row['status_barang'] != 'Tidak ada Stok' && $po_row['status_barang'] != 'Rencana Produksi') {
                            $new_status = 'Ready';
                        } else {
                            $new_status = $po_row['status_barang'];
                        }
                        $debug_messages[] = "  -> Status baru: " . $new_status;
                        
                        // Update jika status berubah
                        if($po_row['status_barang'] != $new_status) {
                            $update = mysqli_query($con, "
                                UPDATE tbl_po_transaksi 
                                SET status_barang = '$new_status', 
                                    updated_at = now() 
                                WHERE id_po_transaksi = '".$po_row['id_po_transaksi']."'
                            ");
                            if($update) {
                                $updated_count++;
                                $debug_messages[] = "  -> STATUS DIUPDATE!";
                            } else {
                                $debug_messages[] = "  -> GAGAL UPDATE: " . mysqli_error($con);
                            }
                        } else {
                            $debug_messages[] = "  -> Status sama, tidak diupdate";
                        }
                    }
                    
                    // Debug: Simpan log
                    error_log("Update Status - Updated: $updated_count records");
                    error_log("Debug Messages: " . print_r($debug_messages, true));
                    
                    // 3. Cek PO yang belum ada di tbl_po_transaksi tapi ada di stok
                    // Query untuk mencari motif di stok yang belum ada di PO
                    $missing_po_query = mysqli_query($con, "
                        SELECT DISTINCT s.plant, s.motif, s.warna, s.kwalitas 
                        FROM tbl_stok_produksi s
                        LEFT JOIN tbl_po_transaksi p 
                            ON s.plant = p.plant 
                            AND s.motif = p.motif 
                            AND s.warna = p.warna 
                            AND s.kwalitas = p.kwalitas
                        WHERE MONTH(s.tgl_awal) = '$bln_angka' 
                        AND YEAR(s.tgl_awal) = '$thn'
                        AND p.id_po_transaksi IS NULL
                    ");
                    
                    $missing_count = 0;
                    while($missing = mysqli_fetch_assoc($missing_po_query)) {
                        $missing_count++;
                        error_log("Motif di stok tapi belum di PO: " . $missing['plant'] . '|' . $missing['motif'] . '|' . $missing['warna'] . '|' . $missing['kwalitas']);
                    }
                    
                    echo '<script>
                        alert("Data berhasil diimport. ' . $updated_count . ' data PO diupdate statusnya. ' . $missing_count . ' motif di stok belum ada di PO.");
                        window.location="index.php?modul=UPLOAD-STOK";
                    </script>';
                }
                else
                {
                    echo '<script>alert("Tipe file tidak valid. Gunakan Excel .xls atau .xlsx");</script>';
                }
            }

			include("views/header.php");
			include("views/navigation.php");
			include("views/upload-stok.php");
			include("views/footer.php");

		} else {
			header("location: login.php");
		}
	}

	// REALISASI

	else if($modul == 'REALISASI-ALL')
	{ 
		include("controllers/session.php");

		if($_SESSION['userapp'] ) {

			require_once('vendor/php-excel-reader/excel_reader2.php');
			require_once('vendor/SpreadsheetReader.php');
			require_once('fungsi.php');

			if (isset($_POST["import"]))
			{
				
				$allowedFileType = ['application/vnd.ms-excel','text/xls','text/xlsx','application/vnd.openxmlformats-officedocument.spreadsheetml.sheet'];
				
				if(in_array($_FILES["file"]["type"],$allowedFileType)){

					$file_name  = $_FILES['file']['name'];
					$file_size  = $_FILES['file']['size'];
		
					//cari extensi file dengan menggunakan fungsi explode
					$explode  = explode('.',$file_name);
					$extensi  = $explode[count($explode)-1];

					$filenamedif = random(6).'.'.$extensi;

					$targetPath = 'uploads/'.$filenamedif;
					move_uploaded_file($_FILES['file']['tmp_name'], $targetPath);

					$_SESSION['target']    = $targetPath;
					$userName 			   = $_SESSION['userapp'];
					$userId 			   = $_SESSION["userId"];
					$bln 				   = mysqli_real_escape_string($con,$_POST["bulan"]);
					$thn 				   = mysqli_real_escape_string($con,$_POST["tahun"]);

					$truncate =mysqli_query($con,"DELETE FROM tbl_po_realisasi_all WHERE bln = '".$bln."' AND userId = '".$userId."'");
						
					$Reader = new SpreadsheetReader($targetPath);
					
					$sheetCount = count($Reader->sheets());

					$Reader->ChangeSheet(0);

					if($bln == 'Januari') {
						$bulan = '01';
					} else if($bln == 'Februari') {
						$bulan = '02';
					} else if($bln == 'Maret') {
						$bulan = '03';
					} else if($bln == 'April') {
						$bulan = '04';
					} else if($bln == 'Mei') {
						$bulan = '05';
					} else if($bln == 'Juni') {
						$bulan = '06';
					} else if($bln == 'Juli') {
						$bulan = '07';
					} else if($bln == 'Agustus') {
						$bulan = '08';
					} else if($bln == 'September') {
						$bulan = '09';
					} else if($bln == 'Oktober') {
						$bulan = '10';
					} else if($bln == 'November') {
						$bulan = '11';
					} else if ($bln == 'Desember') {
						$bulan = '12';
					}
					
					foreach ($Reader as $Row)
					{
						
						// $query_cek = mysqli_query($con,"SELECT * FROM tbl_po_realisasi_all WHERE nmr_sj = '$Row[4]' AND motif = '$Row[5]' AND warna = '$Row[6]' AND bln = '".$bln."' AND userId = '".$userId."'");

						// if(mysqli_num_rows($query_cek) > 0) {
						
						// 	$truncate =mysqli_query($con,"DELETE FROM tbl_po_realisasi_all WHERE nmr_sj = '$Row[4]' AND motif = '$Row[5]' AND warna = '$Row[6]' AND bln = '".$bln."' AND userId = '".$userId."'");
						// }

						$tgl = "";
						if(isset($Row[0])) {
							$tgl_real = $thn.'-'.$bulan.'-'.$Row[0];
							$tgl .= mysqli_real_escape_string($con,$tgl_real);
						}

						$plant = "";
						if(isset($Row[24])) {
							$plant .= mysqli_real_escape_string($con,$Row[24]);
						}

						$daerah = "";
						if(isset($Row[1])) {
							$daerah .= mysqli_real_escape_string($con,$Row[1]);
						}

						$customer = "";
						if(isset($Row[2])) {
							$customer .= mysqli_real_escape_string($con,$Row[2]);
						}

						$up = "";
						if(isset($Row[3])) {
							$up .= mysqli_real_escape_string($con,$Row[3]);
						}

						$nmr_sj = "";
						if(isset($Row[4])) {
							$nmr_sj .= mysqli_real_escape_string($con,$Row[4]);
						}

						$motif = "";
						if(isset($Row[5])) {
							$motif .= mysqli_real_escape_string($con,$Row[5]);
						}

						$warna = "";
						if(isset($Row[6])) {
							$warna .= mysqli_real_escape_string($con,$Row[6]);
						}

						$exp = "";
						if(isset($Row[7])) {
							$exp .= mysqli_real_escape_string($con,$Row[7]);
						}

						$eco = "";
						if(isset($Row[8])) {
							$eco = mysqli_real_escape_string($con,$Row[8]);
						}

						$total = "";
						if(isset($Row[9])) {
							$total = mysqli_real_escape_string($con,$Row[9]);
						}

						$no_do = "";
						if(isset($Row[10])) {
							$no_do .= mysqli_real_escape_string($con,$Row[10]);
						}

						$no_po = "";
						if(isset($Row[11])) {
							$no_po .= mysqli_real_escape_string($con,$Row[11]);
						}

						$no_cont = "";
						if(isset($Row[12])) {
							$no_cont .= mysqli_real_escape_string($con,$Row[12]);
						}

						$ekspedisi = "";
						if(isset($Row[13])) {
							$ekspedisi .= mysqli_real_escape_string($con,$Row[13]);
						}

						$ket_1 = "";
						if(isset($Row[14])) {
							$ket_1 .= mysqli_real_escape_string($con,$Row[14]);
						}

						$ket_2 = "";
						if(isset($Row[15])) {
							$ket_2 .= mysqli_real_escape_string($con,$Row[15]);
						}

						$shading = "";
						if(isset($Row[16])) {
							$shading .= mysqli_real_escape_string($con,$Row[16]);
						}

						$subplant = "";
						if(isset($Row[17])) {
							$sub = '';
							if($Row[17] > 0) {
								$sub .= 'A';
							} else if($Row[18] > 0) {
								$sub .= 'B';
							} else if($Row[19] > 0) {
								$sub .= 'C';
							}
							$subplant .= mysqli_real_escape_string($con,$sub);
						}
						
						$timbangan = "";
						if(isset($Row[20])) {
							$timbangan .= mysqli_real_escape_string($con,$Row[20]);
						}

						$kondisi = "";
						if(isset($Row[21])) {
							$kondisi .= mysqli_real_escape_string($con,$Row[21]);
						}

						if (!empty($tgl) && !empty($plant) && !empty($motif)) {
							$query = "insert into tbl_po_realisasi_all (`id_po_realisasi_all`, `tgl_realisasi`, `bln`, `plant`, `daerah`, `customer`, `up`, `nmr_sj`, `motif`, `warna`, `exp`, `eco`, `total`, `no_do`, `no_po`, `no_cont`, `ekspedisi`, `ket_1`, `ket_2`, `shading`, `subplant`, `timbangan`, `kondisi`, `created_at`, `user_created`, `userId`) values (NULL,'".$tgl."','".$bln."','".$plant."','".$daerah."','".$customer."','".$up."','".$nmr_sj."','".$motif."','".$warna."','".$exp."','".$eco."','".$total."','".$no_do."','".$no_po."','".$no_cont."','".$ekspedisi."','".$ket_1."','".$ket_2."','".$shading."','".$subplant."','".$timbangan."','".$kondisi."',now(),'".$userName."','".$userId."')";
							$result = mysqli_query($con,$query);
						}

					}

					if($result) {
		
						echo '<script>alert("Data berhasil di Import");</script>';
					
					} else {


						echo '<script>alert("Data gagal di Import");</script>';
					}

				}

				else
				{ 
					$type = "error";
					$message = "Invalid File Type. Upload Excel File.";
				}
			}

			include("views/header.php");
			include("views/navigation.php");
			include("views/upload-realisasi.php");
			include("views/footer.php");

		} else {

			header("location: login.php");
		}
	}	

	else if($modul == 'GENERATE-POINT')
	{ 
		include("controllers/session.php");

		if($_SESSION['userapp'] ) {

			include("views/header.php");
			include("views/navigation.php");
			include("views/generate-point.php");
			include("views/footer.php");

		} else {

			header("location: login.php");
		}
	}

	else
	{
		include("views/index.php");
	}
}
else
{
	header("location: login.php");
}
?>