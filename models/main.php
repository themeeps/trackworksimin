<?php
if (!defined('website')) {include("index.php");die();}

//MODELS
class database
{	
	function login($con,$username,$password)
	{
		$message = new message;		
		$query 		= mysqli_query($con,"SELECT * FROM tbl_users WHERE username = '$username' AND password = '$password' AND status = 'Aktif' AND role != 'CSA'");
		$users    	= mysqli_fetch_array($query);
		if(mysqli_num_rows($query)){
			//Session
			session_start();
			
			$_SESSION["userapp"] 		= $username; 
			$_SESSION["users"]    		= $users['id_user'];
			$_SESSION["userId"]    		= $users['id_user'];
			$_SESSION["role"]    		= $users['role'];
			$_SESSION["fullname"]    	= $users['fullname'];
			$_SESSION["user_pass"]    	= $password; 

			$ipmu = $_SERVER['REMOTE_ADDR'];	
			$message="true";
			$waktuini = date("Y-m-d H:i:s");
			$log = mysqli_query($con,"INSERT INTO log VALUES(null,'$username $ipmu','$waktuini','LOGIN');");

			header("location: home.php");		
		}
		else{

			$message->alert("Username dan Password Salah !!","login.php");
		}
	}
	// LIST ADMIN
	function listAdmin($con)
	{
		$list = array();
		$query=mysqli_query($con,"SELECT a.fullname, a.username, IFNULL(b.jml_gudang,0) AS gudang, IFNULL(c.jml_blk,0) AS blk FROM (SELECT fullname, username FROM tbl_users WHERE role = 'USER' AND STATUS = 'Aktif' ORDER BY username ASC
			) AS a LEFT JOIN (
			SELECT COUNT(id_po_detail) AS jml_gudang, user_created FROM tbl_po_detail WHERE tujuan = 'GUDANG' GROUP BY user_created
			) AS b ON a.username = b.user_created LEFT JOIN (
			SELECT COUNT(id_po_detail) AS jml_blk, user_created FROM tbl_po_detail WHERE tujuan = 'BLK' GROUP BY user_created
			) AS c ON a.username = c.user_created ORDER BY a.username ASC");
		while($data=mysqli_fetch_array($query))
		{
			$list[] = $data;
		}
		return $list;
	}

	// NO SJ

	function tampilNoSJ($con,$daerah,$thn)
	{
		$list = array();
		$query=mysqli_query($con,"SELECT * FROM tbl_po_realisasi_all WHERE user_created = '".$_SESSION['userapp']."' AND plant != '' AND daerah = '".$daerah."' AND YEAR(tgl_realisasi) = '$thn' GROUP BY nmr_sj ASC");
		while($data=mysqli_fetch_array($query))
		{
			$list[] = $data;
		}
		return $list;
	}

	function tampilNoSJCustomer($con,$bln,$thn)
	{
		$list = array();
		$query=mysqli_query($con,"SELECT * FROM (
    -- PLANT 1
    SELECT 
        a.nm_customer,
        a.status_customer,
        a.alamat,
        a.tujuan
    FROM tbl_p1 a
    INNER JOIN tbl_p1_detail b ON a.no_sj = b.no_sj
    WHERE MONTH(a.tgl_sj) = '$bln' AND YEAR(a.tgl_sj) = '$thn' GROUP BY a.nm_customer, a.alamat ASC

    UNION ALL

    -- PLANT 2
    SELECT 
        a.nm_customer,
        a.status_customer,
        a.alamat,
        a.tujuan
    FROM tbl_p2 a
    INNER JOIN tbl_p2_detail b ON a.no_sj = b.no_sj
    WHERE MONTH(a.tgl_sj) = '$bln' AND YEAR(a.tgl_sj) = '$thn' GROUP BY a.nm_customer, a.alamat ASC

    UNION ALL

    -- PLANT 3
    SELECT 
        a.nm_customer,
        a.status_customer,
        a.alamat,
        a.tujuan
    FROM tbl_p3 a
    INNER JOIN tbl_p3_detail b ON a.no_sj = b.no_sj
    WHERE MONTH(a.tgl_sj) = '$bln' AND YEAR(a.tgl_sj) = '$thn' GROUP BY a.nm_customer, a.alamat ASC

    UNION ALL

    -- PLANT 4
    SELECT 
        a.nm_customer,
        a.status_customer,
        a.alamat,
        a.tujuan
    FROM tbl_p4 a
    INNER JOIN tbl_p4_detail b ON a.no_sj = b.no_sj
    WHERE MONTH(a.tgl_sj) = '$bln' AND YEAR(a.tgl_sj) = '$thn' GROUP BY a.nm_customer, a.alamat ASC

    UNION ALL

    -- PLANT 5
    SELECT 
        a.nm_customer,
        a.status_customer,
        a.alamat,
        a.tujuan
    FROM tbl_p5 a
    INNER JOIN tbl_p5_detail b ON a.no_sj = b.no_sj
    WHERE MONTH(a.tgl_sj) = '$bln' AND YEAR(a.tgl_sj) = '$thn' GROUP BY a.nm_customer, a.alamat ASC
) AS v");
		while($data=mysqli_fetch_array($query))
		{
			$list[] = $data;
		}
		return $list;
	}

	// MENU

	function tampilMenu($con)
	{
		$list = array();
		$query=mysqli_query($con,"SELECT * FROM tbl_menu order by parent_id ASC");
		while($data=mysqli_fetch_array($query))
		{
			$list[] = $data;
		}
		return $list;
	}

	function tampilMenuParent($con)
	{
		$list = array();
		$query=mysqli_query($con,"SELECT * FROM tbl_menu WHERE parent_id = '0' order by id_menu DESC");
		while($data=mysqli_fetch_array($query))
		{
			$list[] = $data;
		}
		return $list;
	}

	function detailmenu($con,$kode)
	{
		$query=mysqli_query($con,"SELECT * FROM tbl_menu WHERE id_menu = '$kode';");		
		$data=mysqli_fetch_array($query);
		return $data;
	}

	function tampilPenggunaDetail($con,$kode)
	{
		$query=mysqli_query($con,"SELECT a.*, b.*, c.* FROM tbl_users a, tbl_plant b, tbl_perusahaan c WHERE a.plant = c.plant AND a.plant = b.id_plant AND a.id_user = '$kode';");		
		$data=mysqli_fetch_array($query);
		return $data;
	}

	function simpan_menu($con,$nama_menu,$permalink,$link,$icon,$parent_id,$urutan,$token) {

		$ipmu 			= $_SERVER['REMOTE_ADDR'];
		$waktuini 		= date("Y-m-d H:i:s");
		$username_ip	= "$_SESSION[userapp]";

		// $log    = mysqli_query($con,"INSERT INTO log (username, waktu, keterangan) VALUES('$username_ip','{$waktuini}','TAMBAH barang $nama_barang');");
					
		//inject ke tbl_mahasiswa
		$add    = mysqli_query($con,"INSERT INTO tbl_menu (nama_menu,permalink,link,icon,parent_id,urutan) values('$nama_menu','$permalink','$link','$icon','$parent_id','$urutan');");			
		
		if($add)
		{
			$message = "true";
		}
		else	
		{
			$message = "false";
		}

		return $message;
	}

	function edit_menu($con,$kode,$nama_menu,$permalink,$link,$icon,$parent_id,$urutan,$token) {

		$ipmu 			= $_SERVER['REMOTE_ADDR'];
		$waktuini 		= date("Y-m-d H:i:s");
		$username_ip	= "$_SESSION[userapp]";
					
		//inject ke tbl_mahasiswa
		$add    = mysqli_query($con,"UPDATE tbl_menu SET nama_menu = '$nama_menu', permalink = '$permalink', link = '$link', icon = '$icon', parent_id = '$parent_id', urutan = '$urutan' WHERE id_menu = '$kode'");			
		
		if($add)
		{
			$message = "true";
		}
		else	
		{
			$message = "false";
		}

		return $message;
	} 

	// SALES

	function tampilSales($con)
	{
		$list = array();
		$query=mysqli_query($con,"SELECT * FROM tbl_sales order by id_sales DESC");
		while($data=mysqli_fetch_array($query))
		{
			$list[] = $data;
		}
		return $list;
	}

	function detailSales($con,$kode)
	{
		$query=mysqli_query($con,"SELECT *
		FROM tbl_sales WHERE id_sales = '$kode';");		
		$data=mysqli_fetch_array($query);
		return $data;
	}

	function simpan_sales($con,$kode_sales,$nama_sales,$status,$token) {

		$ipmu 			= $_SERVER['REMOTE_ADDR'];
		$waktuini 		= date("Y-m-d H:i:s");
		$username_ip	= "$_SESSION[userapp]";

		// $log    = mysqli_query($con,"INSERT INTO log (username, waktu, keterangan) VALUES('$username_ip','{$waktuini}','TAMBAH sales $nama_sales');");
					
		//inject ke tbl_mahasiswa
		$add    = mysqli_query($con,"INSERT INTO tbl_sales (kode_sales,nama_sales,status) values('$kode_sales','$nama_sales','$status');");			
		
		if($add)
		{
			$message = "true";
		}
		else	
		{
			$message = "false";
		}

		return $message;
	}

	function edit_sales($con,$kode,$kode_sales,$nama_sales,$status,$token) {

		$ipmu 			= $_SERVER['REMOTE_ADDR'];
		$waktuini 		= date("Y-m-d H:i:s");
		$username_ip	= "$_SESSION[userapp]";
					
		//inject ke tbl_mahasiswa
		$add    = mysqli_query($con,"UPDATE tbl_sales SET kode_sales = '$kode_sales', nama_sales = '$nama_sales', status = '$status' WHERE id_sales = '$kode'");			
		
		if($add)
		{
			$message = "true";
		}
		else	
		{
			$message = "false";
		}

		return $message;
	}

	// USERS

	function tampilUsers($con)
	{
		$list = array();
		$query=mysqli_query($con,"SELECT * FROM tbl_users ORDER BY id_user ASC");
		while($data=mysqli_fetch_array($query))
		{
			$list[] = $data;
		}
		return $list;
	}

	function detailUsers($con,$kode)
	{
		$query=mysqli_query($con,"SELECT *
		FROM tbl_users  WHERE id_user = '$kode';");		
		$data=mysqli_fetch_array($query);
		return $data;
	}

	function simpan_users($con,$nama_user,$email,$username,$password,$role,$status,$token) {

		$ipmu 			= $_SERVER['REMOTE_ADDR'];
		$waktuini 		= date("Y-m-d H:i:s");
		$usersname_ip	= "$_SESSION[userapp]";

		$log    = mysqli_query($con,"INSERT INTO log (usersname, waktu, keterangan) VALUES('$usersname_ip','{$waktuini}','TAMBAH users $usersname_ip');");
					
		//inject ke tbl_mahasiswa
		$add    = mysqli_query($con,"INSERT INTO tbl_users (fullname,email,username,password,role,created,status) VALUES ('$nama_user','$email','$username','$password','$role',now(),'$status');");			
		
		if($add)
		{
			$message = "true";
		}
		else	
		{
			$message = "false";
		}

		return $message;
	}

	function edit_users($con,$kode,$fullname,$email,$username,$role,$status,$token) {

		$ipmu 			= $_SERVER['REMOTE_ADDR'];
		$waktuini 		= date("Y-m-d H:i:s");
		$usersname_ip	= "$_SESSION[userapp]";
					
		//inject ke tbl_mahasiswa
		$add    = mysqli_query($con,"UPDATE tbl_users SET fullname = '$fullname', email = '$email', username = '$username', role = '$role', status = '$status' WHERE id_user = '$kode'");			
		
		if($add)
		{
			$message = "true";
		}
		else	
		{
			$message = "false";
		}

		return $message;
	}

	function akses_users($con,$kode,$menu,$token) {

		$ipmu 			= $_SERVER['REMOTE_ADDR'];
		$waktuini 		= date("Y-m-d H:i:s");
		$usersname_ip	= "$_SESSION[userapp]";
		
		$del    = mysqli_query($con,"DELETE FROM tbl_permission WHERE id_user = '$kode'");
		$del    = mysqli_query($con,"DELETE FROM tbl_plant_akses WHERE id_user = '$kode'");

		$menu = is_array($menu) ? $menu : array(); // guard PHP 8: count(null) = TypeError (fatal)
		$add = false; // default bila tidak ada menu dipilih
		for ($i=0; $i < count($menu); $i++) {
				
			//inject ke tbl_mahasiswa
			$add    = mysqli_query($con,"INSERT INTO tbl_permission (id_menu,id_user) VALUES ('$menu[$i]','$kode')");
			
		} 				
		
		if($add)
		{
			$message = "true";
		}
		else	
		{
			$message = "false";
		}

		return $message;
	}

	function edit_users_password($con,$kode,$fullname,$email,$username,$password,$role,$status,$token) {

		$ipmu 			= $_SERVER['REMOTE_ADDR'];
		$waktuini 		= date("Y-m-d H:i:s");
		$usersname_ip	= "$_SESSION[userapp]";
					
		//inject ke tbl_mahasiswa
		$add    = mysqli_query($con,"UPDATE tbl_users SET fullname = '$fullname', email = '$email', username = '$username', password = '$password', role = '$role', status = '$status' WHERE id_user = '$kode'");			
		
		if($add)
		{
			$message = "true";
		}
		else	
		{
			$message = "false";
		}

		return $message;
	}

	// USERS TOKO

	function tampilUserToko($con)
	{
		$list = array();
		$query=mysqli_query($con,"SELECT a.*, b.nama_customer FROM tbl_users_toko a LEFT JOIN tbl_customer b ON a.id_customer = b.id_customer ORDER BY a.id_users_toko ASC");
		while($data=mysqli_fetch_array($query))
		{
			$list[] = $data;
		}
		return $list;
	}

	function detailUserToko($con,$kode)
	{
		$query=mysqli_query($con,"SELECT a.*, b.nama_customer FROM tbl_users_toko a LEFT JOIN tbl_customer b ON a.id_customer = b.id_customer WHERE a.id_users_toko = '$kode';");		
		$data=mysqli_fetch_array($query);
		return $data;
	}

	function simpan_user_toko($con, $daerah, $customer, $username, $password, $status, $admin_at, $customer_group, $token) {

		$ipmu         = $_SERVER['REMOTE_ADDR'];
		$waktuini     = date("Y-m-d H:i:s");
		$usersname_ip = "$_SESSION[userapp]";
	
		// Log aktivitas
		$log = mysqli_query($con, "INSERT INTO log (usersname, waktu, keterangan) VALUES('$usersname_ip', '{$waktuini}', 'TAMBAH users toko $usersname_ip');");
	
		// Jika ada admin_at yang dipilih, gabungkan menjadi string dengan koma
		if (!empty($admin_at)) {
			$admin_at_string = implode(", ", $admin_at);  // Gabungkan nilai array dengan koma
		} else {
			$admin_at_string = '';  // Jika tidak ada yang dipilih, biarkan kosong
		}

		// Menyimpan data ke tbl_customer
		if(!empty($customer_group)) {
			$customer_group_string = implode(", ", $customer_group);  // Gabungkan nilai array dengan koma
		} else {
			$customer_group_string = '';  // Jika tidak ada yang dipilih, biarkan kosong
		}
	
		// Menyimpan data ke tbl_users_toko
		$add = mysqli_query($con, "INSERT INTO tbl_users_toko (id_customer, kd_daerah, username, password, status, admin_at,customer_group) 
			VALUES ('$customer', '$daerah', '$username', '$password', '$status', '$admin_at_string', '$customer_group_string');");
	
		if ($add) {
			$message = "true";
		} else {
			$message = "false";
		}
	
		return $message;
	}
	

	function edit_user_toko($con,$daerah,$kode,$customer,$username,$status,$admin_at,$customer_group,$token) {

		$ipmu 			= $_SERVER['REMOTE_ADDR'];
		$waktuini 		= date("Y-m-d H:i:s");
		$usersname_ip	= "$_SESSION[userapp]";

		// Jika ada admin_at yang dipilih, gabungkan menjadi string dengan koma
		if (!empty($admin_at)) {
			$admin_at_string = implode(", ", $admin_at);  // Gabungkan nilai array dengan koma
		} else {
			$admin_at_string = '';  // Jika tidak ada yang dipilih, biarkan kosong
		}

		// Menyimpan data ke tbl_customer
		if(!empty($customer_group)) {
			$customer_group_string = implode(", ", $customer_group);  // Gabungkan nilai array dengan koma
		} else {
			$customer_group_string = '';  // Jika tidak ada yang dipilih, biarkan kosong
		}
					
		//inject ke tbl_mahasiswa
		$add    = mysqli_query($con,"UPDATE tbl_users_toko SET id_customer = '$customer', username = '$username', status = '$status', admin_at = '$admin_at_string', kd_daerah = '$daerah', customer_group = '$customer_group_string' WHERE id_users_toko = '$kode'");			
		
		if($add)
		{
			$message = "true";
		}
		else	
		{
			$message = "false";
		}

		return $message;
	}

	function edit_user_toko_password($con,$daerah,$kode,$customer,$username,$password,$status,$admin_at,$customer_group,$token) {

		$ipmu 			= $_SERVER['REMOTE_ADDR'];
		$waktuini 		= date("Y-m-d H:i:s");
		$usersname_ip	= "$_SESSION[userapp]";

		// Jika ada admin_at yang dipilih, gabungkan menjadi string dengan koma
		if (!empty($admin_at)) {
			$admin_at_string = implode(", ", $admin_at);  // Gabungkan nilai array dengan koma
		} else {
			$admin_at_string = '';  // Jika tidak ada yang dipilih, biarkan kosong
		}

		// Menyimpan data ke tbl_customer
		if(!empty($customer_group)) {
			$customer_group_string = implode(", ", $customer_group);  // Gabungkan nilai array dengan koma
		} else {
			$customer_group_string = '';  // Jika tidak ada yang dipilih, biarkan kosong
		}
					
		//inject ke tbl_mahasiswa
		$add    = mysqli_query($con,"UPDATE tbl_users_toko SET id_customer = '$customer', username = '$username', password = '$password', status = '$status', admin_at = '$admin_at_string', kd_daerah = '$daerah', customer_group = '$customer_group_string' WHERE id_users_toko = '$kode'");			
		
		if($add)
		{
			$message = "true";
		}
		else	
		{
			$message = "false";
		}

		return $message;
	}
	
	// REGION 

	function tampilRegion($con)
	{
		$list = array();
		$query=mysqli_query($con,"SELECT * FROM tbl_region order by id_region DESC");
		while($data=mysqli_fetch_array($query))
		{
			$list[] = $data;
		}
		return $list;
	}

	function detailRegion($con,$kode)
	{
		$query=mysqli_query($con,"SELECT *
		FROM tbl_region WHERE id_region = '$kode';");		
		$data=mysqli_fetch_array($query);
		return $data;
	}

	function simpan_region($con,$kode_region,$nama_region,$status,$token) {

		$ipmu 			= $_SERVER['REMOTE_ADDR'];
		$waktuini 		= date("Y-m-d H:i:s");
		$username_ip	= "$_SESSION[userapp]";

		// $log    = mysqli_query($con,"INSERT INTO log (username, waktu, keterangan) VALUES('$username_ip','{$waktuini}','TAMBAH MEREK $nama_merek');");
					
		//inject ke tbl_mahasiswa
		$add    = mysqli_query($con,"INSERT INTO tbl_region (kode_region,nama_region,status_region,created_at) values('$kode_region','$nama_region','$status',now());");			
		
		if($add)
		{
			$message = "true";
		}
		else	
		{
			$message = "false";
		}

		return $message;
	}

	function edit_region($con,$kode,$kode_region,$nama_region,$status,$token) {

		$ipmu 			= $_SERVER['REMOTE_ADDR'];
		$waktuini 		= date("Y-m-d H:i:s");
		$username_ip	= "$_SESSION[userapp]";
					
		//inject ke tbl_mahasiswa
		$add    = mysqli_query($con,"UPDATE tbl_region SET kode_region = '$kode_region', nama_region = '$nama_region', status_region = '$status' WHERE id_region = '$kode'");			
		
		if($add)
		{
			$message = "true";
		}
		else	
		{
			$message = "false";
		}

		return $message;
	}

	// CABANG

	function tampilCabang($con)
	{
		$list = array();
		$query=mysqli_query($con,"SELECT * FROM tbl_cabang order by id_cabang DESC");
		while($data=mysqli_fetch_array($query))
		{
			$list[] = $data;
		}
		return $list;
	}

	function detailCabang($con,$kode)
	{
		$query=mysqli_query($con,"SELECT a.*, b.*
		FROM tbl_cabang a, tbl_region b WHERE a.kode_region = b.kode_region AND  a.id_cabang = '$kode';");		
		$data=mysqli_fetch_array($query);
		return $data;
	}

	function simpan_cabang($con,$kode_cabang,$nama_cabang,$region,$token) {

		$ipmu 			= $_SERVER['REMOTE_ADDR'];
		$waktuini 		= date("Y-m-d H:i:s");
		$username_ip	= "$_SESSION[userapp]";

		// $log    = mysqli_query($con,"INSERT INTO log (username, waktu, keterangan) VALUES('$username_ip','{$waktuini}','TAMBAH ukuran $nama_ukuran');");
					
		//inject ke tbl_mahasiswa
		$add    = mysqli_query($con,"INSERT INTO tbl_cabang (kode_cabang,nama_cabang,kode_region) values('$kode_cabang','$nama_cabang','$region');");			
		
		if($add)
		{
			$message = "true";
		}
		else	
		{
			$message = "false";
		}

		return $message;
	}

	function edit_cabang($con,$kode,$kode_cabang,$nama_cabang,$region,$token) {

		$ipmu 			= $_SERVER['REMOTE_ADDR'];
		$waktuini 		= date("Y-m-d H:i:s");
		$username_ip	= "$_SESSION[userapp]";
					
		//inject ke tbl_mahasiswa
		$add    = mysqli_query($con,"UPDATE tbl_cabang SET kode_cabang = '$kode_cabang', nama_cabang = '$nama_cabang', kode_region = '$region' WHERE id_cabang = '$kode'");			
		
		if($add)
		{
			$message = "true";
		}
		else	
		{
			$message = "false";
		}

		return $message;
	}

	// BANNER

	function tampilBanner($con)
	{
		$list = array();
		$query=mysqli_query($con,"SELECT * FROM tbl_banner order by id_banner DESC");
		while($data=mysqli_fetch_array($query))
		{
			$list[] = $data;
		}
		return $list;
	}

	function detailBanner($con,$kode)
	{
		$query=mysqli_query($con,"SELECT * FROM tbl_banner WHERE id_banner = '$kode';");		
		$data=mysqli_fetch_array($query);
		return $data;
	}

	function simpan_banner($con,$gambar_file,$gambar_lokasi,$gambar_tipe,$gambar_ukuran,$token) {

		$ipmu 			= $_SERVER['REMOTE_ADDR'];
		$waktuini 		= date("Y-m-d H:i:s");
		$username_ip	= "$_SESSION[userapp]";

		$folder   		= 'uploads/banner/';

      	//type file yang bisa diupload
      	$file_type  = array('jpg','jpeg','png','JPG','JPEG','PNG','PDF','pdf');

     	 //ukuran maximum file yang dapat diupload
      	$max_size = 50000000; // 1MB
  
    	$nama_gambar1  = str_replace(" ","_",$gambar_file);

    	//cari extensi file dengan menggunakan fungsi explode
    	$explode1  = explode('.',$nama_gambar1);
    	$extensi1  = $explode1[count($explode1)-1];


		$filenamedif = random(6).'_'.$nama_gambar1.'.'.$extensi1;
		move_uploaded_file($gambar_lokasi, $folder.$filenamedif);

		// Simpan Data
		$add    = mysqli_query($con,"INSERT INTO tbl_banner (photo,created) values('$filenamedif',now());");	
		
		
		if($add) {
			$log    = mysqli_query($con,"INSERT INTO log VALUES(null,'$ipmu','$username_ip','$waktuini','TAMBAH BANNER')");
			$message = "true";
		}
		else {
			$message = "false";
		}

		return $message;
	}

	function edit_banner($con,$kode,$gambar_file,$gambar_lokasi,$gambar_tipe,$gambar_ukuran,$token) {

		$ipmu 			= $_SERVER['REMOTE_ADDR'];
		$waktuini 		= date("Y-m-d H:i:s");
		$username_ip	= "$_SESSION[userapp]";
					
		$folder   		= 'uploads/banner/';

      	//type file yang bisa diupload
      	$file_type  = array('jpg','jpeg','png','JPG','JPEG','PNG','PDF','pdf');

     	 //ukuran maximum file yang dapat diupload
      	$max_size = 50000000; // 1MB
  
    	$nama_gambar1  = str_replace(" ","_",$gambar_file);

    	//cari extensi file dengan menggunakan fungsi explode
    	$explode1  = explode('.',$nama_gambar1);
    	$extensi1  = $explode1[count($explode1)-1];

		$filenamedif = random(6).'_'.$nama_gambar1.'.'.$extensi1;
		move_uploaded_file($gambar_lokasi, $folder.$filenamedif);

		// Simpan Data
		$add    = mysqli_query($con,"UPDATE tbl_banner SET photo='$filenamedif', updated=now() WHERE id_banner = '$kode'");
		
		
		if($add) {
			$log    = mysqli_query($con,"INSERT INTO log VALUES(null,'$ipmu','$username_ip','$waktuini','UBAH BANNER')");
			$message = "true";
		}
		else {
			$message = "false";
		}

		return $message;
	}
	
	// PLANT

	function tampilPlant($con)
	{
		$list = array();
		$query=mysqli_query($con,"SELECT * FROM tbl_plant order by nama_plant ASC");
		while($data=mysqli_fetch_array($query))
		{
			$list[] = $data;
		}
		return $list;
	}

	function detailPlant($con,$kode)
	{
		$query=mysqli_query($con,"SELECT *
		FROM tbl_plant WHERE id_plant = '$kode';");		
		$data=mysqli_fetch_array($query);
		return $data;
	}

	function simpan_plant($con,$nama_plant,$token) {

		$ipmu 			= $_SERVER['REMOTE_ADDR'];
		$waktuini 		= date("Y-m-d H:i:s");
		$username_ip	= "$_SESSION[userapp]";

		// $log    = mysqli_query($con,"INSERT INTO log (username, waktu, keterangan) VALUES('$username_ip','{$waktuini}','TAMBAH ukuran $nama_ukuran');");
					
		//inject ke tbl_mahasiswa
		$add    = mysqli_query($con,"INSERT INTO tbl_plant(nama_plant) values('$nama_plant');");			
		
		if($add)
		{
			$message = "true";
		}
		else	
		{
			$message = "false";
		}

		return $message;
	}

	function edit_plant($con,$kode,$nama_plant,$token) {

		$ipmu 			= $_SERVER['REMOTE_ADDR'];
		$waktuini 		= date("Y-m-d H:i:s");
		$username_ip	= "$_SESSION[userapp]";
					
		//inject ke tbl_mahasiswa
		$add    = mysqli_query($con,"UPDATE tbl_plant SET nama_plant = '$nama_plant' WHERE id_plant = '$kode'");			
		
		if($add)
		{
			$message = "true";
		}
		else	
		{
			$message = "false";
		}

		return $message;
	}

	// CUSTOMER

	function tampilCustomer($con)
	{
		$list = array();
		$query=mysqli_query($con,"SELECT * FROM tbl_customer order by id_customer DESC");
		while($data=mysqli_fetch_array($query))
		{
			$list[] = $data;
		}
		return $list;
	}

	function detailCustomer($con,$kode)
	{
		$query=mysqli_query($con,"SELECT a.*, b.* FROM tbl_customer a, tbl_cabang b WHERE a.kode_cabang = b.kode_cabang AND a.id_customer = '$kode';");		
		$data=mysqli_fetch_array($query);
		return $data;
	}

	function simpan_customer($con,$nmr_customer,$nama_customer,$cabang,$token) {

		$ipmu 			= $_SERVER['REMOTE_ADDR'];
		$waktuini 		= date("Y-m-d H:i:s");
		$username_ip	= "$_SESSION[userapp]";

		// $log    = mysqli_query($con,"INSERT INTO log (username, waktu, keterangan) VALUES('$username_ip','{$waktuini}','TAMBAH tipe $nama_tipe');");
					
		//inject ke tbl_mahasiswa
		$add    = mysqli_query($con,"INSERT INTO tbl_customer (nmr_customer,nama_customer,kode_cabang,created_at) values('$nmr_customer','$nama_customer','$cabang',now());");			
		
		if($add)
		{
			$message = "true";
		}
		else	
		{
			$message = "false";
		}

		return $message;
	}

	function edit_customer($con,$kode,$nmr_customer,$nama_customer,$cabang,$token) {

		$ipmu 			= $_SERVER['REMOTE_ADDR'];
		$waktuini 		= date("Y-m-d H:i:s");
		$username_ip	= "$_SESSION[userapp]";
					
		//inject ke tbl_mahasiswa
		$add    = mysqli_query($con,"UPDATE tbl_customer SET nmr_customer = '$nmr_customer', nama_customer = '$nama_customer', kode_cabang = '$cabang' WHERE id_customer = '$kode'");			
		
		if($add)
		{
			$message = "true";
		}
		else	
		{
			$message = "false";
		}

		return $message;
	} 

	// BARANG

	function tampilBarang($con)
	{
		$list = array();
		$query=mysqli_query($con,"SELECT a.*,b.* FROM tbl_barang a, tbl_warna b WHERE a.id_warna = b.id_warna order by a.id_barang DESC");
		while($data=mysqli_fetch_array($query))
		{
			$list[] = $data;
		}
		return $list;
	}

	function detailBarang($con,$kode)
	{
		$query=mysqli_query($con,"SELECT a.*,b.*,c.*,d.*
		FROM tbl_barang a, tbl_warna b, tbl_ukuran c, tbl_tipe d WHERE a.id_warna = b.id_warna AND a.id_ukuran = c.id_ukuran AND a.id_tipe = d.id_tipe AND a.id_barang = '$kode';");		
		$data=mysqli_fetch_array($query);
		return $data;
	}

	function simpan_barang($con,$nama_barang,$tipe,$ukuran,$warna,$token) {

		$ipmu 			= $_SERVER['REMOTE_ADDR'];
		$waktuini 		= date("Y-m-d H:i:s");
		$username_ip	= "$_SESSION[userapp]";

		// $log    = mysqli_query($con,"INSERT INTO log (username, waktu, keterangan) VALUES('$username_ip','{$waktuini}','TAMBAH barang $nama_barang');");
					
		//inject ke tbl_mahasiswa
		$add    = mysqli_query($con,"INSERT INTO tbl_barang (nmr_seri,id_warna,id_tipe,id_ukuran,created_at,updated_at) values('$nama_barang','$warna','$tipe','$ukuran',now(),now());");			
		
		if($add)
		{
			$message = "true";
		}
		else	
		{
			$message = "false";
		}

		return $message;
	}

	function edit_barang($con,$kode,$nama_barang,$tipe,$ukuran,$warna,$token) {

		$ipmu 			= $_SERVER['REMOTE_ADDR'];
		$waktuini 		= date("Y-m-d H:i:s");
		$username_ip	= "$_SESSION[userapp]";
					
		//inject ke tbl_mahasiswa
		$add    = mysqli_query($con,"UPDATE tbl_barang SET nmr_seri = '$nama_barang', id_warna = '$warna', id_ukuran = '$ukuran', id_tipe = '$tipe' WHERE id_barang = '$kode'");			
		
		if($add)
		{
			$message = "true";
		}
		else	
		{
			$message = "false";
		}

		return $message;
	} 

	// UKURAN

	function tampilUkuran($con)
	{
		$list = array();
		$query=mysqli_query($con,"SELECT * FROM tbl_ukuran order by id_ukuran DESC");
		while($data=mysqli_fetch_array($query))
		{
			$list[] = $data;
		}
		return $list;
	}

	function detailUkuran($con,$kode)
	{
		$query=mysqli_query($con,"SELECT *
		FROM tbl_ukuran WHERE id_ukuran = '$kode';");		
		$data=mysqli_fetch_array($query);
		return $data;
	}

	function simpan_ukuran($con,$kategori,$nama_ukuran,$kode_ukuran,$meter,$volume,$token) {

		$ipmu 			= $_SERVER['REMOTE_ADDR'];
		$waktuini 		= date("Y-m-d H:i:s");
		$username_ip	= "$_SESSION[userapp]";

		// $log    = mysqli_query($con,"INSERT INTO log (username, waktu, keterangan) VALUES('$username_ip','{$waktuini}','TAMBAH ukuran $nama_ukuran');");
					
		//inject ke tbl_mahasiswa
		$add    = mysqli_query($con,"INSERT INTO tbl_ukuran (kode_ukuran,nama_ukuran,kategori,meter,volume) values('$kode_ukuran','$nama_ukuran','$kategori','$meter','$volume');");			
		
		if($add)
		{
			$message = "true";
		}
		else	
		{
			$message = "false";
		}

		return $message;
	}

	function edit_ukuran($con,$kode,$kategori,$nama_ukuran,$kode_ukuran,$meter,$volume,$token) {

		$ipmu 			= $_SERVER['REMOTE_ADDR'];
		$waktuini 		= date("Y-m-d H:i:s");
		$username_ip	= "$_SESSION[userapp]";
					
		//inject ke tbl_mahasiswa
		$add    = mysqli_query($con,"UPDATE tbl_ukuran SET nama_ukuran = '$nama_ukuran', kode_ukuran = '$kode_ukuran', kategori = '$kategori', meter = '$meter', volume = '$volume' WHERE id_ukuran = '$kode'");			
		
		if($add)
		{
			$message = "true";
		}
		else	
		{
			$message = "false";
		}

		return $message;
	} 

	// TIPE

	function tampilTipe($con)
	{
		$list = array();
		$query=mysqli_query($con,"SELECT * FROM tbl_tipe order by id_tipe DESC");
		while($data=mysqli_fetch_array($query))
		{
			$list[] = $data;
		}
		return $list;
	}

	function detailTipe($con,$kode)
	{
		$query=mysqli_query($con,"SELECT *
		FROM tbl_tipe WHERE id_tipe = '$kode';");		
		$data=mysqli_fetch_array($query);
		return $data;
	}

	function simpan_tipe($con,$nama_tipe,$token) {

		$ipmu 			= $_SERVER['REMOTE_ADDR'];
		$waktuini 		= date("Y-m-d H:i:s");
		$username_ip	= "$_SESSION[userapp]";

		// $log    = mysqli_query($con,"INSERT INTO log (username, waktu, keterangan) VALUES('$username_ip','{$waktuini}','TAMBAH tipe $nama_tipe');");
					
		//inject ke tbl_mahasiswa
		$add    = mysqli_query($con,"INSERT INTO tbl_tipe (nama_tipe) values('$nama_tipe');");			
		
		if($add)
		{
			$message = "true";
		}
		else	
		{
			$message = "false";
		}

		return $message;
	}

	function edit_tipe($con,$kode,$nama_tipe,$token) {

		$ipmu 			= $_SERVER['REMOTE_ADDR'];
		$waktuini 		= date("Y-m-d H:i:s");
		$username_ip	= "$_SESSION[userapp]";
					
		//inject ke tbl_mahasiswa
		$add    = mysqli_query($con,"UPDATE tbl_tipe SET nama_tipe = '$nama_tipe' WHERE id_tipe = '$kode'");			
		
		if($add)
		{
			$message = "true";
		}
		else	
		{
			$message = "false";
		}

		return $message;
	}
	
	// WARNA

	function tampilWarna($con)
	{
		$list = array();
		$query=mysqli_query($con,"SELECT * FROM tbl_warna order by id_warna DESC");
		while($data=mysqli_fetch_array($query))
		{
			$list[] = $data;
		}
		return $list;
	}

	function detailWarna($con,$kode)
	{
		$query=mysqli_query($con,"SELECT *
		FROM tbl_warna WHERE id_warna = '$kode';");		
		$data=mysqli_fetch_array($query);
		return $data;
	}

	function simpan_warna($con,$nama_warna,$token) {

		$ipmu 			= $_SERVER['REMOTE_ADDR'];
		$waktuini 		= date("Y-m-d H:i:s");
		$username_ip	= "$_SESSION[userapp]";

		// $log    = mysqli_query($con,"INSERT INTO log (username, waktu, keterangan) VALUES('$username_ip','{$waktuini}','TAMBAH warna $nama_warna');");
					
		//inject ke tbl_mahasiswa
		$add    = mysqli_query($con,"INSERT INTO tbl_warna (nama_warna) values('$nama_warna');");			
		
		if($add)
		{
			$message = "true";
		}
		else	
		{
			$message = "false";
		}

		return $message;
	}

	function edit_warna($con,$kode,$nama_warna,$token) {

		$ipmu 			= $_SERVER['REMOTE_ADDR'];
		$waktuini 		= date("Y-m-d H:i:s");
		$username_ip	= "$_SESSION[userapp]";
					
		//inject ke tbl_mahasiswa
		$add    = mysqli_query($con,"UPDATE tbl_warna SET nama_warna = '$nama_warna' WHERE id_warna = '$kode'");			
		
		if($add)
		{
			$message = "true";
		}
		else	
		{
			$message = "false";
		}

		return $message;
	} 

	
	/*----------------------------------------------------------------------------------------*/
	function profilAdmin($con,$username)
	{
		$query=mysqli_query($con,"SELECT * FROM tbl_users WHERE username = '$username';");
		$data=mysqli_fetch_array($query);
		return $data;
	}
	function profilPetugas($con,$username)
	{
		$query=mysqli_query($con,"SELECT * FROM tbl_users WHERE username = '$username'");
		$data=mysqli_fetch_array($query);
		return $data;
	}
	function daftarPengguna($con)
	{
		$list = array();
		$query=mysqli_query($con,"SELECT * FROM tbl_users ORDER BY id_user DESC;");
		while($data=mysqli_fetch_array($query))
		{
			$list[] = $data;
		}
		return $list;
	}
	function detailPengguna($con,$kode)
	{
		$query=mysqli_query($con,"SELECT * FROM tbl_users WHERE md5(id_user) = '$kode';");
		$data=mysqli_fetch_array($query);
		return $data;
	}
	function adminTambah($con,$username,$nama,$password,$status)
	{
		$message = new message;
		$query = mysqli_query($con,"INSERT INTO tbl_users VALUES(null,'$username','$password','$nama','$status');");
		if($query){
			$message->alert("Tambah Data Sukses !!","pengguna.php");
		}
		else{
			$message->alert("Tambah Data Gagal !!","");
		}
	}
	function adminEdit($con,$username,$nama,$password,$status,$kode)
	{
		$message = new message;
		if($password == "false")

		{
			$query = mysqli_query($con,"UPDATE tbl_users 
			SET username='$username',nama_user='$nama',status='$status' WHERE md5(id_user) = '$kode';");
		}
		else
		{
			$query = mysqli_query($con,"UPDATE tbl_users 
			SET username='$username',nama_user='$nama',password='$password',status='$status' WHERE md5(id_user) = '$kode';");
		}
		if($query){
			$message->alert("Edit Data Sukses !!","pengguna.php");
		}
		else{
			$message->alert("Edit Data Gagal !!","");
		}
	}
	function adminHapus($con,$kode)
	{
		$message = new message;
		$query = mysqli_query($con,"DELETE FROM tbl_users WHERE md5(id_user) = '$kode';");
		if($query){
			$message->alert("Hapus Data Sukses !!","pengguna.php");
		}
		else{
			$message->alert("Hapus Data Gagal !!","");
		}
	}
	/*----------------------------------------------------------------------------------------*/
	function guru($con2)
	{
		$list = array();
		$query=mysqli_query($con2,"SELECT * FROM tbl_guru order by id_guru DESC;");
		while($data=mysqli_fetch_array($query))
		{
			$list[] = $data;
		}
		return $list;
	}
	function cekguru($con2,$nama)
	{
		$query=mysqli_query($con2,"SELECT * FROM tbl_guru WHERE nama_guru LIKE '$nama';");
		$data=mysqli_fetch_array($query);
		return $data;
	}
	/*----------------------------------------------------------------------------------------*/
	function gantiPass($con,$username,$passLama,$passBaru)
	{
		$message = new message;
		$qcek = mysqli_query($con,"SELECT * FROM tbl_users WHERE username = '$username' AND status = 1;");
		$cek  = mysqli_fetch_array($qcek);
		if(!empty($cek[0]))
		{
			if($cek["password"] == $passLama)
			{
				$ganti = mysqli_query($con,"UPDATE tbl_users
				SET password = '$passBaru' WHERE username = '$username';");
				if($ganti)
				{
					$message->alert("Password Berhasil Diganti !!","");
				}
			}
			else
			{
				$message->alert("Password Lama Salah !!","");
			}
		}
	}
	function gantiPassPetugas($con,$username,$passLama,$passBaru)
	{
		$message = new message;
		$qcek = mysqli_query($con,"SELECT * FROM tbl_users WHERE username = '$username' AND status = 0;");
		$cek  = mysqli_fetch_array($qcek);
		if(!empty($cek[0]))
		{
			if($cek["password"] == $passLama)
			{
				$ganti = mysqli_query($con,"UPDATE tbl_users
				SET password = '$passBaru' WHERE username = '$username';");
				if($ganti)
				{
					$message->alert("Password Berhasil Diganti !!","");
				}
			}
			else
			{
				$message->alert("Password Lama Salah !!","");
			}
		}
	}

	// FORECAST
	
	function detailForecast($con,$kode)
	{
		$filter ='';
		if($_SESSION['role'] == 'USER') {$filter.="AND user_created='$_SESSION[userapp]'";}
		$query=mysqli_query($con,"SELECT *
		FROM tbl_forecast WHERE id_forecast = '$kode' $filter");		
		$data=mysqli_fetch_array($query);
		return $data;
	}

	function tampilForcastBarang($con,$kode)
	{
		$filter ='';
		if($_SESSION['role'] == 'USER') {$filter.="AND e.user_created='$_SESSION[userapp]'";}
		$query=mysqli_query($con,"SELECT a.*, b.nmr_seri, c.nama_ukuran, d.nama_warna
		FROM tbl_forecast_detail a, tbl_barang b, tbl_ukuran c, tbl_warna d, tbl_forecast e WHERE a.id_barang = b.id_barang AND b.id_ukuran = c.id_ukuran AND b.id_warna = d.id_warna AND a.id_forecast = e.id_forecast $filter AND a.id_forecast = '$kode' ORDER BY b.nmr_seri ASC");		
		while($data=mysqli_fetch_array($query))
		{
			$list[] = $data;
		}
		return $list;
	}

	function tampilForcastPlant($con,$user,$bln,$thn)
	{
		$filter ='';
		if($_SESSION['role'] == 'USER') {$filter.="AND user_created='$_SESSION[userapp]'";}
		$query=mysqli_query($con,"SELECT *
		FROM tbl_forecast WHERE bln_forecast = '$bln' AND thn_forecast = '$thn' AND user_created='$user'");		
		while($data=mysqli_fetch_array($query))
		{
			$list[] = $data;
		}
		return $list;
	}

	function simpan_forecast($con,$plant,$bulan,$tahun,$motif,$token) {

		$ipmu 			= $_SERVER['REMOTE_ADDR'];
		$waktuini 		= date("Y-m-d H:i:s");
		$username_ip	= "$_SESSION[userapp]";
		$userId			= "$_SESSION[userId]";

		$add    = mysqli_query($con,"INSERT INTO tbl_forecast (`id_forecast`,`plant`, `bln_forecast`, `thn_forecast`, `created_at`, `user_created`, `userId`) values(null,'$plant','$bulan','$tahun',now(),'$username_ip','$userId');");	
		
		$lastId = mysqli_insert_id($con); 

		$motif = is_array($motif) ? $motif : array(); // guard PHP 8: array_unique/count(null) = TypeError (fatal)
		$dataArrayMotif = array_unique($motif);

		for($i=0;$i<count($dataArrayMotif);$i++) {

			$QueryMotif = mysqli_query($con, "SELECT a.*, b.nama_warna, c.nama_ukuran, d.nama_tipe FROM tbl_barang a, tbl_warna b, tbl_ukuran c, tbl_tipe d WHERE a.id_warna = b.id_warna AND a.id_ukuran = c.id_ukuran AND a.id_tipe = d.id_tipe AND a.id_barang = '$dataArrayMotif[$i]'");
			$data_motif = mysqli_fetch_array($QueryMotif);

			$add_motif = mysqli_query($con, "INSERT INTO tbl_forecast_detail (id_forecast,id_barang,nama_barang,warna,ukuran,tipe) VALUES ('$lastId','$dataArrayMotif[$i]','$data_motif[nmr_seri]','$data_motif[nama_warna]','$data_motif[nama_ukuran]','$data_motif[nama_tipe]')");
		}
		
		if($add) {
			$log    = mysqli_query($con,"INSERT INTO log (username, waktu, keterangan) VALUES ('$username_ip','{$waktuini}','TAMBAH RENCANA PRODUKSI ".$plant." ".$bulan." ".$tahun." ');");
			$message = "true";
		}
		else {
			$message = "false";
		}

		return $message;
	}

	function edit_forecast($con,$kode,$plant,$bulan,$tahun,$motif,$token) {

		$ipmu 			= $_SERVER['REMOTE_ADDR'];
		$waktuini 		= date("Y-m-d H:i:s");
		$username_ip	= "$_SESSION[userapp]";
		$userId			= "$_SESSION[userId]";

		$add    = mysqli_query($con,"UPDATE tbl_forecast SET plant = '$plant', bln_forecast = '$bulan', thn_forecast = '$tahun', updated_at = now(), user_updated = '$username_ip', userId = '$userId' WHERE id_forecast = '$kode'");	
		
		$lastId = mysqli_query($con, "DELETE FROM tbl_forecast_detail WHERE id_forecast = '$kode'"); 

		$motif = is_array($motif) ? $motif : array(); // guard PHP 8: array_unique/count(null) = TypeError (fatal)
		$dataArrayMotif = array_unique($motif);

		for($i=0;$i<count($dataArrayMotif);$i++) {

			$QueryMotif = mysqli_query($con, "SELECT a.*, b.nama_warna, c.nama_ukuran, d.nama_tipe FROM tbl_barang a, tbl_warna b, tbl_ukuran c, tbl_tipe d WHERE a.id_warna = b.id_warna AND a.id_ukuran = c.id_ukuran AND a.id_tipe = d.id_tipe AND a.id_barang = '$dataArrayMotif[$i]'");
			$data_motif = mysqli_fetch_array($QueryMotif);

			$add_motif = mysqli_query($con, "INSERT INTO tbl_forecast_detail (id_forecast,id_barang,nama_barang,warna,ukuran,tipe) VALUES ('$kode','$dataArrayMotif[$i]','$data_motif[nmr_seri]','$data_motif[nama_warna]','$data_motif[nama_ukuran]','$data_motif[nama_tipe]')");
		}
		
		if($add) {
			$log    = mysqli_query($con,"INSERT INTO log (username, waktu, keterangan) VALUES ('$username_ip','{$waktuini}','EDIT RENCANA PRODUKSI ".$plant." ".$bulan." ".$tahun." ');");
			$message = "true";
		}
		else {
			$message = "false";
		}

		return $message;
	}

	// PO	

	function tampilPo($con)
	{
		$list = array();
		$query=mysqli_query($con,"SELECT a.*,b.*,c.* FROM tb_transaksi a, tb_sales b, tb_lokasi c WHERE a.id_sales = b.id_sales AND a.id_lokasi = c.id_lokasi order by a.id_transaksi DESC");
		while($data=mysqli_fetch_array($query))
		{
			$list[] = $data;
		}
		return $list;
	}

	function detailPo($con,$kode)
	{
		$query=mysqli_query($con,"SELECT *
		FROM tbl_po WHERE id_po = '$kode';");		
		$data=mysqli_fetch_array($query);
		return $data;
	}

	function detailPoTransaksi($con,$kode)
	{
		$filter ='';
		if($_SESSION['role'] == 'USER') {$filter.="AND a.user_created='$_SESSION[userapp]'";}
		$query=mysqli_query($con,"SELECT a.*,b.nama_cabang
		FROM tbl_po_detail a, tbl_cabang b WHERE a.daerah = b.kode_cabang $filter AND a.id_po_detail = '$kode';");		
		$data=mysqli_fetch_array($query);
		return $data;
	}

	function detailPoRealisasi($con,$kode,$transId)
	{
		$filter ='';
		if($_SESSION['role'] == 'USER') {$filter.="AND a.user_created='$_SESSION[userapp]'";}
		$query=mysqli_query($con,"SELECT a.*,b.nama_cabang, c.motif, c.warna, c.ukuran, c.tipe, c.jml_forecast, c.jml_po
		FROM tbl_po_detail a, tbl_cabang b, tbl_po_transaksi c WHERE a.daerah = b.kode_cabang $filter AND a.id_po_detail = c.id_po_detail AND c.id_po_transaksi = '$transId'");		
		$data=mysqli_fetch_array($query);
		return $data;
	}

	function tampilPoCustomer($con,$user,$bln,$thn)
	{
		$filter ='';
		if($_SESSION['role'] == 'USER') {$filter.="AND a.user_created='$_SESSION[userapp]'";}
		$query=mysqli_query($con,"SELECT *
		FROM tbl_po_detail WHERE bln_po = '$bln' $filter AND thn_po = '$thn' AND user_created = '$user';");		
		while($data=mysqli_fetch_array($query))
		{
			$list[] = $data;
		}
		return $list;
	}

	function tampilPoCustomerEdit($con,$kode,$bln,$thn,$user)
	{
		$query=mysqli_query($con,"SELECT a.id_po_detail,a.id_po,a.id_forecast,a.id_customer,a.bln_po,a.thn_po,a.nama_customer,a.tujuan,a.user_created, a.nama_cabang,IFNULL(b.jmlForecast,'0') AS jmlForecast,IFNULL(b.jmlPo,'0') AS jmlPo,
IFNULL(b.tot+b.tots,'0') AS jml_real,
IFNULL(b.jmlPo-(b.tot+b.tots),'0') AS jml_out FROM (
SELECT a.id_po_detail,a.id_po,a.id_forecast,a.id_customer,a.bln_po,a.thn_po,a.nama_customer,a.tujuan,a.user_created, b.nama_cabang
FROM tbl_po_detail a, tbl_cabang b WHERE a.daerah = b.kode_cabang AND a.user_created='$user' AND a.bln_po = '$bln' AND a.thn_po = '$thn' 
AND a.id_forecast = '$kode'
) AS a LEFT JOIN (
SELECT a.id_po_detail,a.jmlForecast, b.jmlPo, c.tot, p.tots FROM (
SELECT SUM(jml_forecast) AS jmlForecast, id_po_detail FROM tbl_po_transaksi GROUP BY id_po_detail
) AS a LEFT JOIN (
SELECT SUM(jml_po) AS jmlPo, id_po_detail FROM tbl_po_transaksi_detail GROUP BY id_po_detail
) AS b ON a.id_po_detail = b.id_po_detail LEFT JOIN (
SELECT IFNULL(SUM(b.exp),'0') AS tots,a.id_po_detail, b.motif FROM tbl_po_transaksi a LEFT JOIN tbl_po_realisasi b ON a.motif = b.motif AND a.warna = b.warna 
AND a.kwalitas = 'Exp' AND a.plant = b.plant AND a.id_po_detail = b.id_po_detail GROUP BY a.id_po_detail
) AS p ON a.id_po_detail = p.id_po_detail LEFT JOIN (
SELECT IFNULL(SUM(b.eco),'0') AS tot,a.id_po_detail, b.motif FROM tbl_po_transaksi a LEFT JOIN tbl_po_realisasi b ON a.motif = b.motif AND a.warna = b.warna 
AND a.kwalitas = 'Eco' AND a.plant = b.plant AND a.id_po_detail = b.id_po_detail GROUP BY a.id_po_detail
) AS c ON a.id_po_detail = c.id_po_detail) AS b ON a.id_po_detail = b.id_po_detail GROUP BY a.id_po_detail");		
		while($data=mysqli_fetch_array($query))
		{
			$list[] = $data;
		}
		return $list;
	}

	function edit_po($con,$thn,$bln,$bln_angka,$daerah,$customer,$tujuan,$status,$forecast,$token) {

		$ipmu 			= $_SERVER['REMOTE_ADDR'];
		$waktuini 		= date("Y-m-d H:i:s");
		$username_ip	= "$_SESSION[userapp]";
		$userId			= "$_SESSION[userId]";
						
		$add    = mysqli_query($con,"INSERT INTO tbl_po (id_po,id_forecast,bln_po,thn_po,created_at,user_created,userId) values (NULL,'$forecast','$bln','$thn',now(),'$username_ip','$userId')");

		$sql 				= "SELECT max(id_po) AS lastu_id FROM tbl_po LIMIT 1";
		$hasil 				= mysqli_query($con,$sql);
		$row 				= mysqli_fetch_array($hasil);
		$_SESSION['lastId'] = $row['lastu_id'];		

		$QueryCus = mysqli_query($con, "SELECT * FROM tbl_customer WHERE id_customer = '$customer'");
		$data_cus = mysqli_fetch_array($QueryCus);
		
		$query_cek = mysqli_query($con,"SELECT * FROM tbl_po_detail WHERE id_forecast = '$forecast' AND bln_po = '$bln' AND thn_po = '$thn' AND daerah = '$daerah' AND id_customer = '$customer'");
		if(mysqli_num_rows($query_cek)<1){
    		if($tujuan == 'GUDANG') {
    			$addCus = mysqli_query($con, "INSERT INTO tbl_po_detail (id_po_detail,id_po,id_forecast,id_customer,bln_poid,bln_po,thn_po,nama_customer,daerah,tujuan,status,created_at,user_created,userId) VALUES (NULL,'$row[lastu_id]','$forecast','$customer','$bln_angka','$bln','$thn','GUDANG','$daerah','$tujuan','$status',now(),'$username_ip','$userId')");	
    		} else {
    			$addCus = mysqli_query($con, "INSERT INTO tbl_po_detail (id_po_detail,id_po,id_forecast,id_customer,bln_poid,bln_po,thn_po,nama_customer,daerah,tujuan,status,created_at,user_created,userId) VALUES (NULL,'$row[lastu_id]','$forecast','$customer','$bln_angka','$bln','$thn','$data_cus[nama_customer]','$data_cus[kode_cabang]','$tujuan','$status',now(),'$username_ip','$userId')");
    		}
		}
		
		if($addCus)
		{
			$message = "true";
		}
		else	
		{
			$message = "false";
		}

		return $message;
	}

	// function generate_polist($con,$id_po,$id_po_detail,$bln_po,$thn_po,$token) {

	// 	$ipmu 			= $_SERVER['REMOTE_ADDR'];
	// 	$waktuini 		= date("Y-m-d H:i:s");
	// 	$username_ip	= "$_SESSION[userapp]";
	// 	$userId			= "$_SESSION[userId]";
						
	// 	$cek_list = mysqli_query($con,"SELECT * FROM tbl_forecast WHERE bln_forecast = '$bln_po' AND thn_forecast = '$thn_po' AND user_created = '$username_ip' GROUP BY id_forecast ASC");
	// 	while($data_list = mysqli_fetch_array($cek_list)) {
		
	// 		$query_forecast = mysqli_query($con,"SELECT * FROM tbl_forecast_detail WHERE id_forecast = '$data_list[id_forecast]'");
	// 		while($data_forecast = mysqli_fetch_array($query_forecast)) {

	// 			$add = mysqli_query($con,"INSERT INTO tbl_po_transaksi (`id_po_transaksi`, `id_po`, `id_po_detail`, `id_barang`,`plant`, `motif`, `warna`, `ukuran`, `tipe`, `tgl_po`, `no_po`, `jml_forecast`, `jml_po`, `created_at`, user_created, userId) VALUES (NULL,'$id_po','$id_po_detail','$data_forecast[id_barang]','$data_list[plant]','$data_forecast[nama_barang]','$data_forecast[warna]','$data_forecast[ukuran]','$data_forecast[tipe]',NULL,'','','',now(),'$username_ip','$userId')");
	// 		}
	// 	}

	// 	echo "<script>window.location.href='po&tambahpo=".$id_po."&cust=".$id_po_detail."&token=".$token.".php'</script>";
	// }

	function generate_polist($con, $id_po, $id_po_detail, $bln_po, $thn_po, $token, $ambil_po_sebelumnya, $filter_po) {

		$username_ip = $_SESSION['userapp'];
		$userId = $_SESSION['userId'];

		// Escape semua input
		$id_po_esc = mysqli_real_escape_string($con, $id_po);
		$id_po_detail_esc = mysqli_real_escape_string($con, $id_po_detail);
		$bln_po_esc = mysqli_real_escape_string($con, $bln_po);
		$thn_po_esc = mysqli_real_escape_string($con, $thn_po);
		$username_ip_esc = mysqli_real_escape_string($con, $username_ip);
		$userId_esc = mysqli_real_escape_string($con, $userId);

		// Ambil id_customer
		$q_cust = mysqli_query($con, "SELECT id_customer FROM tbl_po_detail WHERE id_po_detail = '$id_po_detail_esc'");
		if (!$q_cust || mysqli_num_rows($q_cust) == 0) {
			echo "<script>alert('Data PO Detail tidak ditemukan');</script>";
			return;
		}
		$data_cust = mysqli_fetch_assoc($q_cust);
		$id_customer = $data_cust['id_customer'];
		$id_customer_esc = mysqli_real_escape_string($con, $id_customer);

		$outstanding_inserted = [];
		
		if ($id_customer !== '0' && $bulan_index !== false) {

    		// ========== 1. PROSES OUTSTANDING BULAN SEBELUMNYA ==========
    		if ($ambil_po_sebelumnya == 'ya') {
    			// Daftar bulan Indonesia
    			$bulan_indonesia = ['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];
    			
    			// Cari index bulan target
    			$bulan_index = array_search($bln_po, $bulan_indonesia);
    			if ($bulan_index === false) {
    				echo "<script>alert('Format bulan tidak valid: $bln_po');</script>";
    				return;
    			}
    			
    			// Hitung bulan sebelumnya (dengan handling tahun)
    			$prev_index = $bulan_index - 1;
    			$prev_thn = $thn_po;
    			if ($prev_index < 0) {
    				$prev_index = 11; // Desember
    				$prev_thn = $thn_po - 1;
    			}
    			$prev_bln = $bulan_indonesia[$prev_index];
    			
    			$prev_bln_esc = mysqli_real_escape_string($con, $prev_bln);
    			$prev_thn_esc = mysqli_real_escape_string($con, $prev_thn);
    
    			// Tentukan klausa HAVING berdasarkan filter_po
    			$having = "";
    			if ($filter_po == '>=40') {
    				$having = "HAVING outstanding >= 40";
    			} else {
    				// default >0 (karena filter_po bisa bernilai '>0' atau lainnya)
    				$having = "HAVING outstanding > 0";
    			}
    
    			$query_outstanding = "SELECT 
    				a.bln_po,
    				a.thn_po,
    				b.id_barang,
    				b.plant,
    				b.motif,
    				b.warna,
    				b.ukuran,
    				b.tipe,
    				b.kwalitas,
    				a.id_po_detail,
    				c.periode_po,
    				c.keterangan,
    				c.harga,
    				c.tgl_po,
    				c.no_po,
    				SUM(c.jml_po) AS jml_po,
    
    				COALESCE(d.realisasi_exp, 0) AS realisasi_exp,
    				COALESCE(d.realisasi_eco, 0) AS realisasi_eco,
    
    				SUM(c.jml_po) -
    				(
    					COALESCE(d.realisasi_exp, 0) +
    					COALESCE(d.realisasi_eco, 0)
    				) AS outstanding
    				
    			FROM tbl_po_detail a
    
    			JOIN tbl_po_transaksi b
    				ON a.id_po_detail = b.id_po_detail
    
    			JOIN tbl_po_transaksi_detail c
    				ON b.id_po_transaksi = c.id_po_transaksi
    
    			LEFT JOIN (
    				SELECT
    					id_po_detail,
    					id_barang,
    					motif,
    					warna,
    					ukuran,
    					tipe,
    					SUM(COALESCE(EXP,0)) AS realisasi_exp,
    					SUM(COALESCE(ECO,0)) AS realisasi_eco
    				FROM tbl_po_realisasi
    				GROUP BY
    					id_po_detail,
    					id_barang,
    					motif,
    					warna,
    					ukuran,
    					tipe
    			) d
    				ON a.id_po_detail = d.id_po_detail
    				AND b.id_barang = d.id_barang
    				AND b.motif = d.motif
    				AND b.warna = d.warna
    				AND b.ukuran = d.ukuran
    				AND b.tipe = d.tipe
    
    			WHERE a.bln_po = '$prev_bln_esc'
    			AND a.thn_po = '$prev_thn_esc'
    			AND a.id_customer = '$id_customer_esc'
    			AND a.user_created = '$username_ip_esc'
    
    			GROUP BY
    				b.id_barang,
    				b.motif,
    				b.warna,
    				b.ukuran,
    				b.tipe,
    				b.kwalitas,
    				a.id_po_detail,
    				d.realisasi_exp,
    				d.realisasi_eco
    			
    			$having
    			
    			ORDER BY
    				b.motif,
    				b.warna,
    				b.ukuran,
    				b.tipe,
    				b.kwalitas";
    
    			$res_out = mysqli_query($con, $query_outstanding);
    			if (!$res_out) {
    				echo "Error query outstanding: " . mysqli_error($con);
    				exit;
    			}
    
    			// Array untuk menampung laporan
    			$laporan = [];
    
    			$no = 1;
    			while ($row_out = mysqli_fetch_array($res_out)) {
    				$motif = $row_out['motif'];
    				$warna = $row_out['warna'];
    				$ukuran = $row_out['ukuran'];
    				$tipe = $row_out['tipe'];
    				$id_barang = $row_out['id_barang'];
    				$keterangan = "Otomatis dari Outstanding";
    				$no_po_esc = mysqli_real_escape_string($con, $row_out['no_po']);
    				$periode_po_esc = mysqli_real_escape_string($con, $row_out['periode_po']);
    
    				// Hitung outstanding m2
    				$query_cek_barang = mysqli_query($con, "SELECT a.id_barang, b.nama_ukuran, b.volume, c.nama_tipe, d.nama_warna 
    					FROM tbl_barang a, tbl_ukuran b, tbl_tipe c, tbl_warna d 
    					WHERE a.id_ukuran = b.id_ukuran AND a.id_tipe = c.id_tipe AND a.id_warna = d.id_warna 
    					AND a.id_barang = '$id_barang' GROUP BY a.nmr_seri ASC");
    				
    				if (!$query_cek_barang) {
    					$laporan[] = [
    						'motif' => $motif,
    						'warna' => $warna,
    						'ukuran' => $ukuran,
    						'tipe' => $tipe,
    						'status' => 'GAGAL',
    						'pesan' => 'Error query volume: ' . mysqli_error($con)
    					];
    					continue;
    				}
    				
    				$data_cek_barang = mysqli_fetch_array($query_cek_barang);
    				if (!$data_cek_barang) {
    					$laporan[] = [
    						'motif' => $motif,
    						'warna' => $warna,
    						'ukuran' => $ukuran,
    						'tipe' => $tipe,
    						'status' => 'GAGAL',
    						'pesan' => 'Data barang tidak ditemukan (volume tidak ada)'
    					];
    					continue;
    				}
    				
    				$outstanding_dus = $row_out['outstanding'];
    				$outstanding_m2 = $outstanding_dus * $data_cek_barang['volume'];
    				
    				// Insert ke tbl_po_transaksi
    				$insert_trans = mysqli_query($con, "INSERT INTO tbl_po_transaksi 
    					(`id_po_transaksi`, `id_po`, `id_po_detail`, `id_barang`, `plant`, `motif`, `warna`, `ukuran`, `tipe`, `tgl_po`, `no_po`, `jml_forecast`, `jml_po`, `created_at`, user_created, userId) 
    					VALUES (NULL, '$id_po_esc', '$id_po_detail_esc', '$id_barang', 
    					'{$row_out['plant']}', '{$row_out['motif']}', '{$row_out['warna']}', 
    					'{$row_out['ukuran']}', '{$row_out['tipe']}', NULL, '', '0', '', now(), 
    					'$username_ip_esc', '$userId_esc')");
    				
    				if (!$insert_trans) {
    					$laporan[] = [
    						'motif' => $motif,
    						'warna' => $warna,
    						'ukuran' => $ukuran,
    						'tipe' => $tipe,
    						'status' => 'GAGAL',
    						'pesan' => 'Insert ke tbl_po_transaksi gagal: ' . mysqli_error($con)
    					];
    					continue;
    				}
    				
    				// Ambil id_po_transaksi terakhir
    				$cek_transaksi = mysqli_query($con, "SELECT MAX(id_po_transaksi) AS id_po_transaksi 
    					FROM tbl_po_transaksi 
    					WHERE id_po_detail = '$id_po_detail_esc' AND id_barang = '$id_barang' 
    					AND plant = '{$row_out['plant']}' ORDER BY created_at DESC LIMIT 1");
    				
    				if (!$cek_transaksi) {
    					$laporan[] = [
    						'motif' => $motif,
    						'warna' => $warna,
    						'ukuran' => $ukuran,
    						'tipe' => $tipe,
    						'status' => 'GAGAL',
    						'pesan' => 'Gagal mengambil id_po_transaksi: ' . mysqli_error($con)
    					];
    					continue;
    				}
    				
    				$data_cek_transaksi = mysqli_fetch_array($cek_transaksi);
    				if (!$data_cek_transaksi || !$data_cek_transaksi['id_po_transaksi']) {
    					$laporan[] = [
    						'motif' => $motif,
    						'warna' => $warna,
    						'ukuran' => $ukuran,
    						'tipe' => $tipe,
    						'status' => 'GAGAL',
    						'pesan' => 'id_po_transaksi tidak ditemukan setelah insert'
    					];
    					continue;
    				}
    				$id_po_transaksi_esc = $data_cek_transaksi['id_po_transaksi'];
    				
    				// Insert ke tbl_po_transaksi_detail
    				$insert_detail = mysqli_query($con, "INSERT INTO tbl_po_transaksi_detail 
    					(`id_po_transaksi_detail`, `id_po`, `tgl_po`, `no_po`, `id_po_transaksi`, `id_po_detail`, `id_barang`, 
    					`plant`, `motif`, `warna`, `ukuran`, `tipe`, `periode_po`, `jml_po`, `jml_po_meter`, `harga`, `keterangan`, 
    					`created_at`, `user_created`, `userId`) VALUES (NULL, '$id_po_esc', '{$row_out['tgl_po']}', '$no_po_esc', '$id_po_transaksi_esc', '$id_po_detail_esc', '$id_barang', 
    					'{$row_out['plant']}', '{$row_out['motif']}', '{$row_out['warna']}', '{$row_out['ukuran']}', '{$row_out['tipe']}', 
    					'$periode_po_esc', '$outstanding_dus', '$outstanding_m2', '{$row_out['harga']}', '$keterangan', now(), '$username_ip_esc', '$userId_esc')");
    				
    				if (!$insert_detail) {
    					$laporan[] = [
    						'motif' => $motif,
    						'warna' => $warna,
    						'ukuran' => $ukuran,
    						'tipe' => $tipe,
    						'status' => 'GAGAL',
    						'pesan' => 'Insert ke tbl_po_transaksi_detail gagal: ' . mysqli_error($con)
    					];
    				} else {
    					$laporan[] = [
    						'motif' => $motif,
    						'warna' => $warna,
    						'ukuran' => $ukuran,
    						'tipe' => $tipe,
    						'status' => 'BERHASIL',
    						'pesan' => 'Outstanding ' . $outstanding_dus . ' dus (' . $outstanding_m2 . ' m²) tersimpan'
    					];
    				}
    			}
    		}
		}

		// ========== 2. PROSES FORECAST (tidak berubah) ==========
		$cek_list = mysqli_query($con, "SELECT * FROM tbl_forecast WHERE bln_forecast = '$bln_po_esc' AND thn_forecast = '$thn_po_esc' AND user_created = '$username_ip_esc' GROUP BY id_forecast ASC");
		if ($cek_list) {
			while ($data_list = mysqli_fetch_array($cek_list)) {
				$id_forecast = $data_list['id_forecast'];
				$query_forecast = mysqli_query($con, "SELECT * FROM tbl_forecast_detail WHERE id_forecast = '$id_forecast'");
				if ($query_forecast) {
					while ($data_forecast = mysqli_fetch_array($query_forecast)) {
						$id_barang = $data_forecast['id_barang'];
						$id_barang_esc = mysqli_real_escape_string($con, $id_barang);

						if (in_array($id_barang, $outstanding_inserted)) continue;

						$cek_ada = mysqli_query($con, "
							SELECT ptd.id_po_transaksi_detail 
							FROM tbl_po_transaksi_detail ptd
							JOIN tbl_po_transaksi pt ON ptd.id_po_transaksi = pt.id_po_transaksi
							WHERE pt.id_po_detail = '$id_po_detail_esc' 
							AND pt.id_barang = '$id_barang_esc'
						");
						if ($cek_ada && mysqli_num_rows($cek_ada) == 0) {
							$add = mysqli_query($con, "INSERT INTO tbl_po_transaksi 
								(`id_po_transaksi`, `id_po`, `id_po_detail`, `id_barang`, `plant`, `motif`, `warna`, `ukuran`, `tipe`, `tgl_po`, `no_po`, `jml_forecast`, `jml_po`, `created_at`, `user_created`, `userId`) 
								VALUES 
								(NULL, '$id_po_esc', '$id_po_detail_esc', '$id_barang_esc', 
								'" . mysqli_real_escape_string($con, $data_list['plant']) . "', 
								'" . mysqli_real_escape_string($con, $data_forecast['nama_barang']) . "', 
								'" . mysqli_real_escape_string($con, $data_forecast['warna']) . "', 
								'" . mysqli_real_escape_string($con, $data_forecast['ukuran']) . "', 
								'" . mysqli_real_escape_string($con, $data_forecast['tipe']) . "', 
								'', '', '0', '', now(), '$username_ip_esc', '$userId_esc')");
						}
					}
				}
			}
		}

		// Redirect
		echo "<script>window.location.href='po&tambahpo=".$id_po."&cust=".$id_po_detail."&token=".$token.".php'</script>";
	}

	function simpan_transaksi($con,$kode,$id_po,$id_po_detail,$id_barang,$motif,$warna,$ukuran,$tipe,$tgl_po,$no_po,$jml_forecast,$jml_po,$token) {

		$ipmu 			= $_SERVER['REMOTE_ADDR'];
		$waktuini 		= date("Y-m-d H:i:s");
		$username_ip 	= "$_SESSION[userapp]";

		$log = mysqli_query($con,"INSERT INTO log VALUES(null,'$username_ip','$waktuini','SIMPAN PO $username_ip');");

		$id_barang = is_array($id_barang) ? $id_barang : array(); // guard PHP 8: count(null) = TypeError (fatal)
		$add = false; // default bila tidak ada item
		for($i=0;$i<count($id_barang);$i++) {

			if($jml_forecast[$i] !== '0' || $jml_po[$i] !== '0') {

				$tanggal 	= explode("/", $tgl_po[$i]);
				$tgl_new  	= $tanggal[2]."-".$tanggal[1]."-".$tanggal[0];
				
				$qty_forecast = str_replace(".", "", $jml_forecast[$i]);
				$qty_po 	  = str_replace(".", "", $jml_po[$i]);

				$add  = mysqli_query($con,"UPDATE `tbl_po_transaksi` SET tgl_po = '$tgl_new', no_po = '$no_po[$i]',jml_forecast = '$qty_forecast',jml_po = '$qty_po', updated_at = now(), user_updated = '$username_ip' WHERE id_po_transaksi = '$kode[$i]' ");
			}
		}
		

		if($add) {
				
			$message = "true";
		}

		else {
				
			$message = "false";
		}

		return $message;
	}

	// List POINT

	function tampilListPoint($con)
	{
		$list = array();
		$query=mysqli_query($con,"SELECT * FROM tbl_motif_point order by id_motif_point DESC");
		while($data=mysqli_fetch_array($query))
		{
			$list[] = $data;
		}
		return $list;
	}

	function detailListPoint($con,$kode)
	{
		$query=mysqli_query($con,"SELECT *
		FROM tbl_motif_point WHERE id_motif_point = '$kode';");		
		$data=mysqli_fetch_array($query);
		return $data;
	}

	function simpan_point($con,$bln,$thn,$motif,$point,$token) {

		$ipmu 			= $_SERVER['REMOTE_ADDR'];
		$waktuini 		= date("Y-m-d H:i:s");
		$username_ip	= "$_SESSION[userapp]";

		$motif = is_array($motif) ? $motif : array(); // guard PHP 8: count(null) = TypeError (fatal)
		$add = false; // default bila tidak ada motif dikirim
		for($i=0;$i<count($motif);$i++) {

			$barang = mysqli_query($con,"SELECT a.nmr_seri,b.nama_warna,c.nama_ukuran,d.nama_tipe FROM tbl_barang a INNER JOIN tbl_warna b ON a.id_warna = b.id_warna INNER JOIN tbl_ukuran c ON a.id_ukuran = c.id_ukuran INNER JOIN tbl_tipe d ON a.id_tipe = d.id_tipe WHERE id_barang = '$motif[$i]'");
			$data_barang = mysqli_fetch_array($barang);

			$add    = mysqli_query($con,"INSERT INTO tbl_motif_point (id_barang,motif,warna,ukuran,tipe,point,status,created,user_created,bln,thn) values('$motif[$i]','$data_barang[nmr_seri]','$data_barang[nama_warna]','$data_barang[nama_ukuran]','$data_barang[nama_tipe]','$point[$i]','Aktif',now(),'$username_ip','$bln','$thn')");
		}			
		
		if($add)
		{
			$message = "true";
		}
		else	
		{
			$message = "false";
		}

		return $message;
	}

	function edit_point($con,$kode,$motif,$point,$status,$token) {

		$ipmu 			= $_SERVER['REMOTE_ADDR'];
		$waktuini 		= date("Y-m-d H:i:s");
		$username_ip	= "$_SESSION[userapp]";
					
		//inject ke tbl_mahasiswa
		$add    = mysqli_query($con,"UPDATE tbl_motif_point SET point = '$point', status = '$status' WHERE id_motif_point = '$kode'");			
		
		if($add)
		{
			$message = "true";
		}
		else	
		{
			$message = "false";
		}

		return $message;
	}

	// Gudang / BLK
	function tampilBlkGudang($con, $user, $bln, $thn, $kode)
	{
		$list = array();
		$query=mysqli_query($con,"SELECT a.id_po_detail,a.id_po,a.id_forecast,a.id_customer,a.bln_po,a.thn_po,a.nama_customer,a.tujuan,a.user_created, a.nama_cabang, a.daerah,IFNULL(b.jmlForecast,'0') AS jmlForecast,IFNULL(b.jmlPo,'0') AS jmlPo,
IFNULL(b.tot+b.tots,'0') AS jml_real,
IFNULL(b.jmlPo-(b.tot+b.tots),'0') AS jml_out FROM (
SELECT a.id_po_detail,a.id_po,a.id_forecast,a.id_customer,a.bln_po,a.thn_po,a.nama_customer,a.tujuan,a.user_created, a.daerah, b.nama_cabang
FROM tbl_po_detail a, tbl_cabang b WHERE a.daerah = b.kode_cabang AND a.user_created='$user' AND a.bln_po = '$bln' AND a.thn_po = '$thn' 
AND a.id_forecast = '$kode'
) AS a LEFT JOIN (
SELECT a.id_po_detail,a.jmlForecast, b.jmlPo, c.tot, p.tots FROM (
SELECT SUM(jml_forecast) AS jmlForecast, id_po_detail FROM tbl_po_transaksi GROUP BY id_po_detail
) AS a LEFT JOIN (
SELECT SUM(jml_po) AS jmlPo, id_po_detail FROM tbl_po_transaksi_detail GROUP BY id_po_detail
) AS b ON a.id_po_detail = b.id_po_detail LEFT JOIN (
SELECT IFNULL(SUM(b.exp),'0') AS tots,a.id_po_detail, b.motif FROM tbl_po_transaksi a LEFT JOIN tbl_po_realisasi b ON a.motif = b.motif AND a.warna = b.warna 
AND a.kwalitas = 'Exp' AND a.plant = b.plant AND a.id_po_detail = b.id_po_detail GROUP BY a.id_po_detail
) AS p ON a.id_po_detail = p.id_po_detail LEFT JOIN (
SELECT IFNULL(SUM(b.eco),'0') AS tot,a.id_po_detail, b.motif FROM tbl_po_transaksi a LEFT JOIN tbl_po_realisasi b ON a.motif = b.motif AND a.warna = b.warna 
AND a.kwalitas = 'Eco' AND a.plant = b.plant AND a.id_po_detail = b.id_po_detail GROUP BY a.id_po_detail
) AS c ON a.id_po_detail = c.id_po_detail) AS b ON a.id_po_detail = b.id_po_detail GROUP BY a.id_po_detail ORDER BY a.id_po_detail DESC");
		while($data=mysqli_fetch_array($query))
		{
			$list[] = $data;
		}
		return $list;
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