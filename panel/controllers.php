<?php
if (!defined('website')) {include("index.php");die();}

date_default_timezone_set("Asia/Jakarta");

//CONTROLLERS
if(isset($_GET["modul"]))
{
	$modul = addslashes(mysqli_real_escape_string($con,strtoupper($_GET["modul"])));
	
	//MODUL DATABASE
	$database = new database;
	
	//MODUL POPUP ALERT JAVASCRIPT
	$message = new message;
	
	//TOKEN 
	$token = md5(md5("saepulanwar007itpgk"));
	
	//SUBMENU
	$menu = explode("/",$modul);
	$modul = $menu[0];
	if(!empty($menu[1]))
	{
		$submenu = $menu[1];
	}
	else
	{
		$submenu = "";
	}
	
	//ALUR SISTEM
	
    if($modul == 'LOGIN') 
    { 		
		if(isset($_POST["login"]))
		{
			$username 	= mysqli_real_escape_string($con,$_POST["username"]);
			$password   = mysqli_real_escape_string($con,md5($_POST["password"]));
			$login      = $database->login($con,$username,$password);

		}	

		include("views/login.php");

	}

	else if($modul == 'HOME')
	{ 
		if($_SESSION['userapp']) {

			include("views/header.php");
			include("views/sidebar.php");
			include("views/home.php");
			include("views/footer.php");
		} else {
			header("location: login.php");
		}
	}

	else if($modul == 'PENGATURAN')
	{ 
		if($_SESSION['userapp']) {

			include("views/header.php");
			include("views/sidebar.php");
			include("views/profil.php");
			include("views/footer.php");
		} else {
			header("location: login.php");
		}
	}

	// PAKET
	else if($modul == 'PAKET')
	{ 
		
		if($_SESSION['userapp'] ) {

			include("views/header.php");
			include("views/sidebar.php");
			include("views/paket.php");
			include("views/footer.php");

		} else {

			header("location: login.php");
		}
	}

	// PO
	else if($modul == 'PO')
	{ 
		if(!empty($_GET["transaksi"]) && $_GET["token"]=="$token")
		{
			if($_SESSION['userapp'] ) {

				include("views/header.php");
				include ("views/sidebar.php");
				include("views/po-transaksi.php");
				include("views/footer.php");

			} else {

				header("location: login.php");
			}
		}

		else if(!empty($_GET["detail"]) && $_GET["token"]=="$token")
		{
			if($_SESSION['userapp'] ) {

				$kode = $_GET["edit"];

				include("views/header.php");
				include ("views/sidebar.php");
				include("views/po-detail.php");
				include("views/footer.php");

			} else {

				header("location: login.php");
			}
		}

		else if(!empty($_GET["filter"]) && $_GET["token"]=="$token")
		{
			if($_SESSION['userapp'] ) {

				$kode = $_GET["edit"];

				include("views/header.php");
				include ("views/sidebar.php");
				include("views/po-filter.php");
				include("views/footer.php");

			} else {

				header("location: login.php");
			}
		}

		else {

			if($_SESSION['userapp'] ) {

				include("views/header.php");
				include("views/sidebar.php");
				include("views/po.php");
				include("views/footer.php");

			} else {

				header("location: login.php");
			}
		}
	}

	else if($modul == 'AKUN')
	{ 

		if($_SESSION['userapp']) {

			include("views/header.php");
			include ("views/sidebar.php");
			include("views/akun.php");
			include("views/footer.php");
		} else {
			header("location: login.php");
		}

	}

	else if($modul == 'SYARAT')
	{ 

		if($_SESSION['userapp']) {

			include("views/header.php");
			include ("views/sidebar.php");
			include("views/syarat.php");
			include("views/footer.php");
		} else {
			header("location: login.php");
		}

	}

	else if($modul == 'PASSWORD')
	{ 

		if($_SESSION['userapp']) {

			include("views/header.php");
			include ("views/sidebar.php");
			include("views/password.php");
			include("views/footer.php");
		} else {
			header("location: login.php");
		}

	}

	else if($modul == 'LOGOUT')
	{ 
		session_start();
		session_destroy();
		session_unset();

		unset($_SESSION['userapp']);

		header("location: login.php");
	}
}

else
{
	header("location: login.php");
}
?>