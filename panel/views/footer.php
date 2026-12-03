<div class="footer-nav-area" id="footerNav">
  <div class="container px-0">
    <!-- Footer Content -->
    <div class="footer-nav position-relative">
      <ul class="h-100 d-flex align-items-center justify-content-between ps-0">
        <li>
          <a href="home.php">
            <i class="bi bi-house"></i>
            <span>Home</span>
          </a>
        </li>

        <li>
          <a href="paket.php">
            <i class="bi bi-folder2-open"></i>
            <span>Paket</span>
          </a>
        </li>

        <li class="middle-menu">
          <a href="po.php">
            <div class="circle">
              <i class="bi bi-list"></i>
            </div>
            <span>Point</span>
          </a>
        </li>

        <li>
          <a href="pesan.php">
            <i class="bi bi-bell"></i>
            <span>Notifikasi</span>
          </a>
        </li>

        <li>
          <a href="pengaturan.php">
            <i class="bi bi-person"></i>
            <span>Profil</span>
          </a>
        </li>
      </ul>
    </div>
  </div>
</div>

	<!-- jquery -->
	<script src="<?php echo $BaseUrl; ?>/panel/assets/js/jquery-3.6.1.min.js"></script>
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
	<script src="https://unpkg.com/feather-icons"></script>
	<script src="https://cdn.jsdelivr.net/npm/@fancyapps/ui@5.0/dist/fancybox/fancybox.umd.js"></script>
	<script>
		feather.replace();
	</script>

	<script>
		$(document).ready(function () {
			if (typeof Fancybox !== "undefined") {
				console.log("Fancybox is loaded");
				Fancybox.bind('[data-fancybox="gallery"]', {
					// Your custom options for a specific gallery
				});
			} else {
				console.error("Fancybox is not defined");
			}
		});
	</script>
  
  
	<?php 
		for($i = 1; $i <= 12; $i++) {
			echo '
				<script>
				function previewImage'.$i.'() {
					document.getElementById("image-preview'.$i.'").style.display = "block";
					var oFReader = new FileReader();
					oFReader.readAsDataURL(document.getElementById("image-source'.$i.'").files[0]);

					oFReader.onload = function(oFREvent) {
					document.getElementById("image-preview'.$i.'").src = oFREvent.target.result;
					};
				};
			</script>
			';
		}
	?>

	<script>
		$(document).ready(function() {
			// Fungsi untuk mengambil data poin dari server
			function getTotalPoints() {
				$.ajax({
					url: 'aksi-ajax/getTotalPoints.php',  // File PHP yang menangani pengambilan data
					type: 'GET',
					dataType: 'json',  // Menyatakan bahwa response yang diharapkan adalah JSON
					success: function(response) {
						// Jika berhasil, update elemen dengan total poin bulan ini dan tahun ini
						$('#totalMonth').text(response.totalMonth.toLocaleString());  // Menampilkan total poin bulan ini
						$('#totalYear').text(response.totalYear.toLocaleString());    // Menampilkan total poin tahun ini
					},
					error: function() {
						alert('Gagal mengambil data!');
					}
				});
			}

			// Memanggil fungsi untuk mengambil data saat halaman dimuat
			getTotalPoints();
		});
	</script>

	<!-- Menambahkan JavaScript untuk mengupdate waktu secara real-time -->
	<script>
		// Fungsi untuk menampilkan waktu saat ini dan memperbarui setiap detik
		function updateClock() {
			// Mendapatkan waktu saat ini
			var now = new Date();
			
			// Format jam, menit, dan detik dengan 2 digit
			var hours = now.getHours().toString().padStart(2, '0');
			var minutes = now.getMinutes().toString().padStart(2, '0');
			var seconds = now.getSeconds().toString().padStart(2, '0');
			
			// Mengupdate elemen dengan id "clock"
			document.getElementById('clock').textContent = hours + ':' + minutes + ':' + seconds;
		}

		// Memanggil fungsi updateClock setiap 1000 ms (1 detik)
		setInterval(updateClock, 1000);

		// Panggil pertama kali untuk menampilkan waktu tanpa menunggu 1 detik pertama
		updateClock();
	</script>
</body>
</html>