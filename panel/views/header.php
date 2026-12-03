<!DOCTYPE html>
<html lang="en">
	<head>
		<meta charset="utf-8" />
		<meta name="viewport" content="width=device-width, initial-scale=1" />
		<meta name="description" content="ARNA Dashboard Customer" />
		<meta http-equiv="X-UA-Compatible" content="IE=edge" />
		<!-- The above 4 meta tags *must* come first in the head; any other head content must come *after* these tags -->

		<meta name="theme-color" content="#0134d4" />
		<meta name="apple-mobile-web-app-capable" content="yes" />
		<meta name="apple-mobile-web-app-status-bar-style" content="black" />

		<!-- Title -->
		<title>ARNA Dashboard Customer</title>

		<!-- Favicon -->
		<link rel="icon" href="img/core-img/favicon.ico" />
		<link rel="apple-touch-icon" href="img/icons/icon-96x96.png" />
		<link
			rel="apple-touch-icon"
			sizes="152x152"
			href="img/icons/icon-152x152.png"
		/>
		<link
			rel="apple-touch-icon"
			sizes="167x167"
			href="img/icons/icon-167x167.png"
		/>
		<link
			rel="apple-touch-icon"
			sizes="180x180"
			href="img/icons/icon-180x180.png"
		/>

		<!-- Style CSS -->
		<link rel="stylesheet" href="<?php echo $BaseUrl; ?>/panel/assets/css/style.css" />

		<!-- Web App Manifest -->
		<link rel="manifest" href="<?php echo $BaseUrl; ?>/panel/manifest.json" />

		<script src="
		https://cdn.jsdelivr.net/npm/sweetalert2@11.14.5/dist/sweetalert2.all.min.js
		"></script>
		<link href="
		https://cdn.jsdelivr.net/npm/sweetalert2@11.14.5/dist/sweetalert2.min.css
		" rel="stylesheet">

		<link
			rel="stylesheet"
			href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
			integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY="
			crossorigin=""
		/>

		<link
			rel="stylesheet"
			href="https://cdn.jsdelivr.net/npm/@fancyapps/ui@5.0/dist/fancybox/fancybox.css"
		/>
		<style>
			#map {
				width: 100%;
				height: 20vh; /* Ubah tinggi peta untuk memberikan ruang bagi form */
				z-index: 0;
			}

			/* Styling untuk tanggal */
			.date {
				font-size: 24px;
				margin-bottom: 10px;
			}

			/* Styling untuk jam */
			.clock {
				font-size: 36px;
				font-weight: bold;
				letter-spacing: 2px;
			}

			/* Menambahkan animasi untuk clock */
			#clock {
				font-size: 18px;
				font-weight: bold;
				animation: pulse 1s infinite alternate;
			}

			/* Animasi pulsing pada jam */
			@keyframes pulse {
				0% {
					transform: scale(1);
				}
				100% {
					transform: scale(1.1);
				}
			}

			/* Styling untuk elemen row */
			.row {
				display: flex;
				justify-content: space-between;
				align-items: center;
			}

			.col-6 {
				width: 48%;
			}

			/* Styling untuk kolom jam yang berada di kanan */
			.float-end {
				text-align: right;
			}
		</style>
	</head>

	<body>
		<!-- Preloader -->
		<!-- <div id="preloader">
			<div class="spinner-grow text-primary" role="status">
				<span class="visually-hidden">Loading...</span>
			</div>
		</div> -->

		<!-- Internet Connection Status -->
		<div class="internet-connection-status" id="internetStatus"></div>