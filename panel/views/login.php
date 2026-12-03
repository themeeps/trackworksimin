<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<meta name="description" content="ARNA Dashboard Customer">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<!-- The above 4 meta tags *must* come first in the head; any other head content must come *after* these tags -->

	<meta name="theme-color" content="#0134d4">
	<meta name="apple-mobile-web-app-capable" content="yes">
	<meta name="apple-mobile-web-app-status-bar-style" content="black">

	<!-- Title -->
	<title>ARNA Dashboard Customer</title>

	<!-- Favicon -->
	<link rel="icon" href="img/core-img/favicon.ico">
	<link rel="apple-touch-icon" href="img/icons/icon-96x96.png">
	<link rel="apple-touch-icon" sizes="152x152" href="img/icons/icon-152x152.png">
	<link rel="apple-touch-icon" sizes="167x167" href="img/icons/icon-167x167.png">
	<link rel="apple-touch-icon" sizes="180x180" href="img/icons/icon-180x180.png">

	<!-- Style CSS -->
	<link rel="stylesheet" href="<?php echo $BaseUrl; ?>/panel/assets/css/style.css">

	<link rel="stylesheet" type="text/css" href="<?php echo $BaseUrl; ?>/panel/assets/sweetalert/src/sweetalert.css">
	<script type="text/javascript" src="<?php echo $BaseUrl; ?>/panel/assets/sweetalert/src/sweetalert.min.js"></script>

	<!-- Web App Manifest -->
	<link rel="manifest" href="<?php echo $BaseUrl; ?>/panel/manifest.json">
</head>

<body>
	<!-- Preloader -->
	<div id="preloader">
		<div class="spinner-grow text-primary" role="status">
			<span class="visually-hidden">Loading...</span>
		</div>
	</div>

	<!-- Internet Connection Status -->
	<div class="internet-connection-status" id="internetStatus"></div>
	<!-- Login Wrapper Area -->
	<div class="login-wrapper d-flex align-items-center justify-content-center">
		<div class="custom-container">
			<div class="text-center px-4"><img class="login-intro-img" src="<?php echo $BaseUrl; ?>/panel/assets/logo.png" alt="" width="200px"></div>
			<?php
				if(!empty($login))
				{
					if($login=="true")
					{
						header("location: home.php");
					}

					if($login=="false")
					{
						?>
						<script>
							swal({
								text: "Username dan password salah, atau akses Anda Ditolak",
								icon: "error",
								type: 'error'
							});
						</script>
					<?php
					}
				}
			?>

			<!-- Register Form -->
			<div class="register-form mt-4">
				<h6 class="mb-3 text-center">Log in Dashboard Customer</h6>

				<form action="" method="post">
					<div class="form-group">
						<input class="form-control" type="text" name="username" id="username" placeholder="Username">
					</div>

					<div class="form-group position-relative">
						<input class="form-control" id="psw-input" type="password" name="password" placeholder="Enter Password">
						<div class="position-absolute" id="password-visibility">
						<i class="bi bi-eye"></i>
						<i class="bi bi-eye-slash"></i>
						</div>
					</div>

					<button class="btn btn-primary w-100" type="submit" name="login">Sign In</button>
				</form>
			</div>
		</div>
	</div>

	<!-- All JavaScript Files -->
	<script src="<?php echo $BaseUrl; ?>/panel/assets/js/bootstrap.bundle.min.js"></script>
	<script src="<?php echo $BaseUrl; ?>/panel/assets/js/slideToggle.min.js"></script>
	<script src="<?php echo $BaseUrl; ?>/panel/assets/js/internet-status.js"></script>
	<script src="<?php echo $BaseUrl; ?>/panel/assets/js/tiny-slider.js"></script>
	<script src="<?php echo $BaseUrl; ?>/panel/assets/js/venobox.min.js"></script>
	<script src="<?php echo $BaseUrl; ?>/panel/assets/js/countdown.js"></script>
	<script src="<?php echo $BaseUrl; ?>/panel/assets/js/rangeslider.min.js"></script>
	<script src="<?php echo $BaseUrl; ?>/panel/assets/js/vanilla-dataTables.min.js"></script>
	<script src="<?php echo $BaseUrl; ?>/panel/assets/js/index.js"></script>
	<script src="<?php echo $BaseUrl; ?>/panel/assets/js/imagesloaded.pkgd.min.js"></script>
	<script src="<?php echo $BaseUrl; ?>/panel/assets/js/isotope.pkgd.min.js"></script>
	<script src="<?php echo $BaseUrl; ?>/panel/assets/js/dark-rtl.js"></script>
	<script src="<?php echo $BaseUrl; ?>/panel/assets/js/active.js"></script>
	<script src="<?php echo $BaseUrl; ?>/panel/assets/js/pwa.js"></script>
</body>
</html>
