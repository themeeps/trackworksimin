<!-- Header Area -->
<div class="header-area" id="headerArea">
	<div class="container">
		<!-- Header Content -->
		<div
			class="header-content header-style-five position-relative d-flex align-items-center justify-content-between"
		>
			<!-- Logo Wrapper -->
			<div class="logo-wrapper">
				<a href="" class="text-dark">
					<img
						src="<?php echo $BaseUrl; ?>/panel/assets/logo-pgk.png"
						alt=""
					/>
				</a>
			</div>

			<!-- Navbar Toggler -->
			<div
				class="navbar--toggler"
				id="affanNavbarToggler"
				data-bs-toggle="offcanvas"
				data-bs-target="#affanOffcanvas"
				aria-controls="affanOffcanvas"
			>
				<span class="d-block"></span>
				<span class="d-block"></span>
				<span class="d-block"></span>
			</div>
		</div>
	</div>
</div>
		
<div class="page-content-wrapper">
	<!-- Tiny Slider One Wrapper -->
	<div class="tiny-slider-one-wrapper">
		<div class="tiny-slider-one">

			<!-- Single Hero Slide -->
			<?php 
				$tampilBanner = $database->tampilBanner($con);
				foreach ($tampilBanner as $banner) {
			?>
			<div>
				<div
					class="single-hero-slide bg-overlay"
					style="background-image: url('../uploads/banner/<?php echo $banner['photo']; ?>')"
				>
					<div
						class="h-100 d-flex align-items-center text-center"
					>
						<!-- <div class="container">
							<h3 class="text-white mb-1">
								PT SPN
							</h3>
							<p class="text-white mb-4">
								Serambi Pangan Nusantara
							</p>
						</div> -->
					</div>
				</div>
			</div>
			<?php } ?>
		</div>
	</div>

	<div class="pt-3"></div>

	<div class="container direction-rtl">
		<div class="row mb-3">
			<div class="col-12">
				<h6>Selamat Datang,</h6>
				<span class="mb-0 fw-bold">
					<?php 
						if($_SESSION['cusId'] == '0'){
							echo 'GUDANG - '.$_SESSION['cabangId'];
						} else {
							echo $_SESSION['nama']; 
						}
					?> 
				</span>
				
			</div>
		</div>

		<div class="row mb-3" style="background: #b99f6c;margin: 2px;border-radius: 1px;color: #f3ecec;">
			<div class="col-8">
				<span class="mb-0 fw-bold">Hari ini : <?php echo date('d.m.Y'); ?></span>
			</div>
			<div class="col-4">
				<span id="clock" class="mb-0 fw-bold float-end"><?php echo date('H:i:s'); ?></span>
			</div>
		</div>

		<div class="row">
			<div class="col-12">
				<h6>Point</h6>
			</div>
		</div>
		<div class="card mb-3">
			<div class="card-body">
				<div class="row g-3">
					<div class="col-6">
						<a href="#">
							<div class="feature-card mx-auto text-center">
								<div class="card mx-auto" style="width: 100% !important; height: auto !important; padding: 5px; border-radius: 5px;background: chartreuse;font-weight: bold;">
									<span id="totalMonth">0</span> <!-- Tempatkan hasil total tahun ini di sini -->
								</div>
								<p class="mb-0">Bulan Ini</p>
							</div>
						</a>
					</div>

					<div class="col-6">
						<a href="#">
							<div class="feature-card mx-auto text-center">
								<div class="card mx-auto" style="width: 100% !important; height: auto !important; padding: 5px; border-radius: 5px;background: aquamarine;font-weight: bold;">
									<span id="totalYear">0</span> <!-- Tempatkan hasil total tahun ini di sini -->
								</div>
								<p class="mb-0">Total Point</p>
							</div>
						</a>
					</div>

					<div class="col-12">
						<a href="po.php">
							<button class="btn btn-primary w-100" style="border-radius: 5px">Detail Point <i class="bi bi-arrow-right"></i></button>
						</a>
					</div>
				</div>
			</div>
		</div>
	</div>
	<div class="pb-3"></div>
</div>