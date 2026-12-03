<?php
if (!defined('website')) {include("index.php");die();}

//TOKEN 
$token = md5(md5("saepulanwar007itpgk"));

//MODELS
class database

{

	function login($con,$username,$password)
	{
		$query = mysqli_query($con,"SELECT a.*, b.nama_customer, c.nama_cabang FROM tbl_users_toko a LEFT JOIN tbl_customer b ON a.id_customer = b.id_customer LEFT JOIN tbl_cabang c ON b.kode_cabang = c.kode_cabang WHERE a.username = '$username' AND a.password = '$password' AND a.status = 'Aktif'");

		$row = mysqli_fetch_assoc($query);
	
		// Verifikasi password dengan bcrypt
		if(mysqli_num_rows($query) > 0) {
			// Password cocok, set session dan redirect ke halaman utama
			session_start();

			$str = "'" . str_replace(", ", "','", $row['admin_at']) . "'";

			$_SESSION['userapp']	= htmlspecialchars($username); // htmlspecialchars() sanitises XSS
			$_SESSION['userId']		= htmlspecialchars($row['id_users_toko']); // htmlspecialchars() sanitises XSS
			$_SESSION['nama']	    = htmlspecialchars($row['nama_customer']); // htmlspecialchars() sanitises XSS
			$_SESSION['cusId']		= htmlspecialchars($row['id_customer']); // htmlspecialchars() sanitises XSS
			$_SESSION['cabang']		= htmlspecialchars($row['nama_cabang']); // htmlspecialchars() sanitises XSS
			$_SESSION['cabangId']	= htmlspecialchars($row['kd_daerah']); // htmlspecialchars() sanitises XSS
			$_SESSION['userAdmin']  = $str; // htmlspecialchars() sanitises XSS
			$_SESSION['custCode']   = $row['customer_group'];
			
			$ipmu = $_SERVER['REMOTE_ADDR'];
			$waktu = date('Y-m-d H:i:s');
			$log = mysqli_query($con,"INSERT INTO log VALUES(null,'$ipmu','$username','$waktu','LOGIN PIC $row[nama_pic]')");

			$message="true";

		} else {
			$message="false";
		}
		return $message;
	}

	function tampilBanner($con)
	{
		$list = array();
		$query=mysqli_query($con,"SELECT * FROM tbl_banner ORDER BY id_banner ASC");
		while($data=mysqli_fetch_array($query))
		{
			$list[] = $data;
		}
		return $list;
	}

	// PROVINSI
	function tampilProvinsi($con)
	{
		$list = array(); 
		$query=mysqli_query($con,"SELECT * FROM provinces ORDER BY name ASC");
		while($data=mysqli_fetch_array($query))
		{
			$list[] = $data;
		}
		return $list;
	}

	// SUPLIER

	function detailSuplier($con,$kode)
	{
		$query=mysqli_query($con,"SELECT a.*, b.id AS id_provinsi, b.name AS nama_provinsi, c.id AS id_kota, c.name AS nama_kota,
       d.id AS id_kecamatan, d.name AS nama_kecamatan, e.id AS id_desa, e.name AS nama_desa
		FROM tbl_suplier a
		JOIN provinces b ON a.provinsi = b.id
		JOIN regencies c ON a.kota = c.id
		JOIN districts d ON a.kecamatan = d.id
		JOIN villages e ON a.desa = e.id
		WHERE a.id_suplier = '$kode';
		");		
		$data=mysqli_fetch_array($query);
		return $data;
	}

	function edit_suplier($con,$kode,$nama_suplier,$telp_suplier,$nama_pemilik,$kategori,$provinsi,$kota,$kecamatan,$desa,$alamat,$lat,$lng,$photo_profil,$photo_produksi,$photo_pks,$tmp_profil,$tmp_produksi,$tmp_pks) {

		function compressImage2($source, $destination, $quality) { 
			// mendapatkan info image
			$imgInfo = getimagesize($source); 
			$mime = $imgInfo['mime'];  
			
			// Membuat image baru
			switch($mime){ 
				case 'image/jpeg': 
					$image = imagecreatefromjpeg($source); 
					break; 
				case 'image/png': 
					$image = imagecreatefrompng($source); 
					break; 
				case 'image/gif': 
					$image = imagecreatefromgif($source); 
					break; 
				default: 
					$image = imagecreatefromjpeg($source); 
			} 
		
			// Memeriksa orientasi dari EXIF
			if($mime == 'image/jpeg') {
				$exif = exif_read_data($source);
				if(!empty($exif['Orientation'])) {
					switch($exif['Orientation']) {
						case 3:
							$image = imagerotate($image, 180, 0);
							break;
						case 6:
							$image = imagerotate($image, -90, 0);
							break;
						case 8:
							$image = imagerotate($image, 90, 0);
							break;
					}
				}
			}
		
			// Menyimpan image dengan ukuran yang baru
			imagejpeg($image, $destination, $quality); 
		
			// Return image
			return $destination; 
		}

		$folder   		= '../inventory/uploads/suplier/';

		$nama_gambar1  = str_replace(" ","_",$photo_profil);
		$nama_gambar2  = str_replace(" ","_",$photo_produksi);
		$nama_gambar3  = str_replace(" ","_",$photo_pks);

    	//cari extensi file dengan menggunakan fungsi explode
    	$explode1  = explode('.',$nama_gambar1);
    	$extensi1  = $explode1[count($explode1)-1];

		$explode2  = explode('.',$nama_gambar2);
    	$extensi2  = $explode2[count($explode2)-1];

		$explode3  = explode('.',$nama_gambar3);
    	$extensi3  = $explode3[count($explode3)-1];

		$filenamedif = random(6).'_'.$nama_gambar1.'.'.$extensi1;
		$filenamedif2 = random(6).'_'.$nama_gambar2.'.'.$extensi2;
		$filenamedif3 = random(6).'_'.$nama_gambar3.'.'.$extensi3;

		$imageUploadPath = $folder . $filenamedif;
		$imageUploadPath2 = $folder . $filenamedif2;
		$imageUploadPath3 = $folder . $filenamedif3;
		// Ukuran Kompresi 75 (bisa diganti dengan yang lain)
		$compressedImage = compressImage2($tmp_profil, $imageUploadPath, 75);
		$compressedImage2 = compressImage2($tmp_produksi, $imageUploadPath2, 75); 
		$compressedImage3 = compressImage2($tmp_pks, $imageUploadPath3, 75);

		move_uploaded_file($tmp_profil, $folder.$compressedImage);
		move_uploaded_file($tmp_produksi, $folder.$compressedImage2);
		move_uploaded_file($tmp_pks, $folder.$compressedImage3);

		$fltr = '';

		if(!empty($photo_profil)) {
			$fltr .= ",photo_profil = '".$filenamedif."'";		
		}

		if(!empty($photo_produksi)) {
			$fltr .= ",photo_produksi = '".$filenamedif2."'";		
		}

		if(!empty($photo_pks)) {
			$fltr .= ",photo_pks = '".$filenamedif3."'";		
		}

		$cek_provinsi = mysqli_query($con,"SELECT * FROM provinces WHERE id = '$provinsi'");
		$data_provinsi = mysqli_fetch_array($cek_provinsi);

		$cek_kota = mysqli_query($con,"SELECT * FROM regencies WHERE id = '$kota'");
		$data_kota = mysqli_fetch_array($cek_kota);

		$cek_kecamatan = mysqli_query($con,"SELECT * FROM districts WHERE id = '$kecamatan'");
		$data_kecamatan = mysqli_fetch_array($cek_kecamatan);

		$cek_desa = mysqli_query($con,"SELECT * FROM villages WHERE id = '$desa'");
		$data_desa = mysqli_fetch_array($cek_desa);

		// Simpan Data
		$add    = mysqli_query($con,"UPDATE tbl_suplier SET nama_suplier = '$nama_suplier', telp_suplier = '$telp_suplier', pemilik = '$nama_pemilik', jenis_suplier = '$kategori', provinsi = '$provinsi', kota = '$kota', kecamatan = '$kecamatan', desa = '$desa', alamat_suplier = '$alamat', lat = '$lat', lng = '$lng' $fltr WHERE id_suplier = '$kode'");
		
		if($add) {
			$message = "true";
		}
		else {
			$message = "false";
		}

		return $message;
	}

	function legalitas_suplier($con,$kode,$npwp,$nib,$sk_usaha,$tmp_npwp,$tmp_nib,$tmp_sk) {

		function compressImage($source, $destination, $quality) { 
			// mendapatkan info image
			$imgInfo = getimagesize($source); 
			$mime = $imgInfo['mime'];  
			
			// Membuat image baru
			switch($mime){ 
				case 'image/jpeg': 
					$image = imagecreatefromjpeg($source); 
					break; 
				case 'image/png': 
					$image = imagecreatefrompng($source); 
					break; 
				case 'image/gif': 
					$image = imagecreatefromgif($source); 
					break; 
				default: 
					$image = imagecreatefromjpeg($source); 
			} 
		
			// Memeriksa orientasi dari EXIF
			if($mime == 'image/jpeg') {
				$exif = exif_read_data($source);
				if(!empty($exif['Orientation'])) {
					switch($exif['Orientation']) {
						case 3:
							$image = imagerotate($image, 180, 0);
							break;
						case 6:
							$image = imagerotate($image, -90, 0);
							break;
						case 8:
							$image = imagerotate($image, 90, 0);
							break;
					}
				}
			}
		
			// Menyimpan image dengan ukuran yang baru
			imagejpeg($image, $destination, $quality); 
		
			// Return image
			return $destination; 
		}

		$folder   		= '../inventory/uploads/suplier/';

		$nama_gambar1  = str_replace(" ","_",$npwp);
		$nama_gambar2  = str_replace(" ","_",$nib);
		$nama_gambar3  = str_replace(" ","_",$sk_usaha);

    	//cari extensi file dengan menggunakan fungsi explode
    	$explode1  = explode('.',$nama_gambar1);
    	$extensi1  = $explode1[count($explode1)-1];

		$explode2  = explode('.',$nama_gambar2);
    	$extensi2  = $explode2[count($explode2)-1];

		$explode3  = explode('.',$nama_gambar3);
    	$extensi3  = $explode3[count($explode3)-1];

		$filenamedif = random(6).'_'.$nama_gambar1.'.'.$extensi1;
		$filenamedif2 = random(6).'_'.$nama_gambar2.'.'.$extensi2;
		$filenamedif3 = random(6).'_'.$nama_gambar3.'.'.$extensi3;

		$imageUploadPath = $folder . $filenamedif;
		$imageUploadPath2 = $folder . $filenamedif2;
		$imageUploadPath3 = $folder . $filenamedif3;
		// Ukuran Kompresi 75 (bisa diganti dengan yang lain)
		$compressedImage = compressImage($tmp_npwp, $imageUploadPath, 75);
		$compressedImage2 = compressImage($tmp_nib, $imageUploadPath2, 75); 
		$compressedImage3 = compressImage($tmp_sk, $imageUploadPath3, 75);

		move_uploaded_file($tmp_npwp, $folder.$compressedImage);
		move_uploaded_file($tmp_nib, $folder.$compressedImage2);
		move_uploaded_file($tmp_sk, $folder.$compressedImage3);

		$fltr = [];

		// Tambahkan kondisi hanya jika variabel tidak kosong
		if (!empty($npwp)) {
			$fltr[] = "npwp = '" . mysqli_real_escape_string($con, $filenamedif) . "'";
		}

		if (!empty($nib)) {
			$fltr[] = "nib = '" . mysqli_real_escape_string($con, $filenamedif2) . "'";
		}

		if (!empty($sk_usaha)) {
			$fltr[] = "sk = '" . mysqli_real_escape_string($con, $filenamedif3) . "'";
		}

		// Gabungkan semua kondisi dengan koma
		$updateFields = implode(", ", $fltr);

		// Pastikan ada data untuk diperbarui
		if (!empty($updateFields)) {
			$query = "UPDATE tbl_suplier SET $updateFields WHERE id_suplier = '" . mysqli_real_escape_string($con, $kode) . "'";
			$add = mysqli_query($con, $query);

			// Periksa hasil query
			if ($add) {
				$message = "true";
			} else {
				$message = "false";
			}
		} else {
			$message = "false";
		}

		return $message;
	}

	// SUPLIER

	function detailPO($con,$kode)
	{
		$query=mysqli_query($con,"SELECT a.*, b.nama_suplier, b.jenis_suplier, c.nama_pic, d.nama_gudang FROM tbl_po a LEFT JOIN tbl_suplier b ON a.id_suplier = b.id_suplier LEFT JOIN tbl_pic c ON a.id_pic = c.id_pic LEFT JOIN tbl_gudang d ON a.id_gudang = d.id_gudang WHERE a.id_po = '$kode'");		
		$data=mysqli_fetch_array($query);
		return $data;
	}

	function detailPOProduk($con,$kode)
	{
		$query=mysqli_query($con,"SELECT a.*, b.nama_produk FROM tbl_po_detail a, tbl_produk b WHERE a.id_produk = b.id_produk AND a.id_po = '$kode'");		
		while($data=mysqli_fetch_array($query))
		{
			$list[] = $data;
		}
		return $list;
	}

	function verifikasi_po($con,$kode,$lat,$lng,$keterangan,$photo_verifikasi,$tmp) {

		function compressImage3($source, $destination, $quality) { 
			// mendapatkan info image
			$imgInfo = getimagesize($source); 
			$mime = $imgInfo['mime'];  
			
			// Membuat image baru
			switch($mime){ 
				case 'image/jpeg': 
					$image = imagecreatefromjpeg($source); 
					break; 
				case 'image/png': 
					$image = imagecreatefrompng($source); 
					break; 
				case 'image/gif': 
					$image = imagecreatefromgif($source); 
					break; 
				default: 
					$image = imagecreatefromjpeg($source); 
			} 
		
			// Memeriksa orientasi dari EXIF
			if($mime == 'image/jpeg') {
				$exif = exif_read_data($source);
				if(!empty($exif['Orientation'])) {
					switch($exif['Orientation']) {
						case 3:
							$image = imagerotate($image, 180, 0);
							break;
						case 6:
							$image = imagerotate($image, -90, 0);
							break;
						case 8:
							$image = imagerotate($image, 90, 0);
							break;
					}
				}
			}
		
			// Menyimpan image dengan ukuran yang baru
			imagejpeg($image, $destination, $quality); 
		
			// Return image
			return $destination; 
		}

		$folder   		= '../inventory/uploads/verifikasi/';

		$nama_gambar1  = str_replace(" ","_",$photo_verifikasi);

    	//cari extensi file dengan menggunakan fungsi explode
    	$explode1  = explode('.',$nama_gambar1);
    	$extensi1  = $explode1[count($explode1)-1];
		$filenamedif = random(6).'_'.$nama_gambar1.'.'.$extensi1;

		$imageUploadPath = $folder . $filenamedif;
		// Ukuran Kompresi 75 (bisa diganti dengan yang lain)
		$compressedImage = compressImage3($tmp, $imageUploadPath, 75);

		$fltr = '';
		if (!empty($photo_verifikasi)) {
			$fltr .= ",photo_verifikasi = '" . mysqli_real_escape_string($con, $filenamedif) . "'";
		}

		move_uploaded_file($tmp, $folder.$compressedImage);

		// Simpan Data
		$add    = mysqli_query($con,"UPDATE tbl_po SET lat_verifikasi = '$lat', lng_verifikasi = '$lng', ket_verifikasi = '$keterangan', status = 'Proses', tgl_verified = NOW(), user_verified = '$_SESSION[userapp]' $fltr WHERE id_po = '$kode'");
		
		if($add) {
			$message = "true";
		}
		else {
			$message = "false";
		}

		return $message;
	}
}

class message
{
	function alert($pesan,$link)
	{
		echo '
		<script>
			alert("'.$pesan.'");
			window.location.href="'.$link.'";
		</script>
		';
	}
}

?>