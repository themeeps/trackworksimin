<?php
if (!defined('website')) {include("index.php");die();}
// $profil = $database->tampilPenggunaDetail($con,$_SESSION['users']);
?>
<header class="main-header">
<!-- Logo -->
<a href="" class="logo">
  <span class="logo-mini"><b>PGK</b></span>
  <span class="logo-lg"><b>SIMIN PGK</b></span>
</a>

<nav class="navbar navbar-static-top">
  <!-- Sidebar toggle button-->
  <a href="#" class="sidebar-toggle" data-toggle="push-menu" role="button">
	<span class="sr-only">Toggle navigation</span>
  </a>

  <div class="navbar-custom-menu">
	<ul class="nav navbar-nav">	  
	  <!-- User Account: style can be found in dropdown.less -->
      <li class="dropdown user user-menu"> 
        <a href="" style="background:#d80202;">
            <span class="fa fa-building"></span>
            PGK Jakarta
        </a>
      </li>
	  <li class="user user-menu">
		<a href="#" class="dropdown-toggle" data-toggle="dropdown">
		  <img src="<?php echo $BaseUrl;?>/themes/img/user.jpg" class="user-image" alt="User Image" style="background:white">	  
		  <span class="hidden-xs"><?php echo ucwords($_SESSION["userapp"]).' - '.ucwords($_SESSION['role']); ?> </span>
		</a>
		<ul class="dropdown-menu">
		  <!-- User image -->
		  <li class="user-header">
			<img src="<?php echo $BaseUrl;?>/themes/img/user.jpg" class="img-circle" alt="User Image">

			<p>
			  <?php echo ucwords($_SESSION["userapp"]); ?>
			  <small>Admin Aplikasi SIMIN PGK</small>
			</p>
		  </li>
		  <!-- Menu Footer-->
		  <li class="user-footer">
			<div class="pull-left">
			  <a href="password-admin.php" class="btn btn-danger btn-flat">Ganti Password</a>
			</div>
			<div class="pull-right">
			  <a href="logout.php" class="btn btn-danger btn-flat" onclick="return confirm('Apakah anda yakin ingin keluar dari aplikasi ini ?');">Logout</a>
			</div>
		  </li>
		</ul>
	  </li>
	</ul>
  </div>
  
</nav>
</header>

<!-- =============================================== -->
  <aside class="main-sidebar">
    <section class="sidebar">
      <div class="user-panel">
        <div class="pull-left image">
          <img src="<?php echo $BaseUrl;?>/themes/img/user.jpg" class="img-circle" alt="User Image" style="background:white">
        </div>
        <div class="pull-left info">
			<p><?php echo $_SESSION['fullname'] ?></p>
			<?php echo $_SESSION['role'] ?>
        </div>
      </div>
        <ul class="sidebar-menu" data-widget="tree">
            <li class="header">MAIN NAVIGATION</li>
            <?php

                if($modul == 'HOME'){
                    echo '<li class="active"><a href="'.$BaseUrl.'/home.php"><i class="fa fa-home"></i> <span>HOME</span></a></li>';
                }
                else{
                    echo '<li><a href="'.$BaseUrl.'/home.php"><i class="fa fa-home"></i> <span>HOME</span></a></li>';
                }

                $query_navi = mysqli_query($con, "SELECT * FROM tbl_menu WHERE parent_id = '0' ORDER BY urutan ASC");
                while ($data_navi = mysqli_fetch_array($query_navi)) {

                    $query_permission = mysqli_query($con, "SELECT * FROM tbl_permission WHERE id_menu = '$data_navi[id_menu]' AND id_user = '$_SESSION[users]' ORDER BY id_menu ASC");
                    while ($data_permission = mysqli_fetch_array($query_permission)) {
                
                        $query_subnavi = mysqli_query($con, "SELECT * FROM tbl_menu WHERE parent_id = '$data_permission[id_menu]' ORDER BY urutan ASC");

                        if(mysqli_num_rows($query_subnavi) == 0) {

                            if($modul == $data_navi['permalink']){
                                echo '<li class="active"><a href="'.$BaseUrl.'/'.$data_navi['link'].'.php"><i class="'.$data_navi['icon'].'"></i> <span>'.$data_navi['nama_menu'].'</span></a></li>';
                            }
                            else{
                                echo '<li><a href="'.$BaseUrl.'/'.$data_navi['link'].'.php"><i class="'.$data_navi['icon'].'"></i> <span>'.$data_navi['nama_menu'].'</span></a></li>';
                            }

                        } else {

                            if($data_navi['permalink'] == 'DATA-MASTER'){
                                if($modul == 'REGION' || $modul == 'CABANG' || $modul == 'CUSTOMER' || $modul == 'BARANG' || $modul == 'TIPE' || $modul == 'UKURAN' || $modul == 'WARNA' || $modul == 'SALES' || $modul == 'LIST-POINT'){
                                        echo '<li class="treeview active">';
                                } else {
                                    echo '<li class="treeview">';
                                }
                            } else if($data_navi['permalink'] == 'REALISASI' || $data_navi['permalink'] == 'MASTER-REALISASI-ADMIN') {
                              if($modul == 'PO' || $modul == 'MASTER-REALISASI-ADMIN'){
                                      echo '<li class="treeview active">';
                              } else {
                                  echo '<li class="treeview">';
                              }
                            } else if($data_navi['permalink'] == 'REPORT') {
                                if($modul == 'REKAP-AREA' || $modul == 'REKAP-TARGET' || $modul == 'OUTPLANT' || $modul == 'LISTBLK' || $modul == 'REKAP-MASTER-BLK' || $modul == 'REKAP-POINT' || $modul == 'OUTSTANDING-ALL-CUSTOMER' || $modul == 'REKAP-TARGET-REGION' || $modul == 'PO-PER-CUSTOMER' || $modul == 'REKAP-MASTER-BLK-PER-DAERAH' || $modul == 'SWITCH-PO-REAL-ADMIN'){
                                        echo '<li class="treeview active">';
                                } else {
                                    echo '<li class="treeview">';
                                }
                            } else if($data_navi['permalink'] == 'PENGATURAN') {
                                if($modul == 'MENU'){
                                        echo '<li class="treeview active">';
                                } else {
                                    echo '<li class="treeview">';
                                }
                            } else if($data_navi['permalink'] == 'TARGET') {
                              if($modul == 'TARGET' || $modul == 'TARGET-BLK'){
                                      echo '<li class="treeview active">';
                              } else {
                                  echo '<li class="treeview">';
                              }
                            } else {
                                echo '<li class="treeview">';
                            }

                            echo '<a href="#">
                            <i class="'.$data_navi['icon'].'"></i>
                            <span>'.$data_navi['nama_menu'].'</span>
                            <span class="pull-right-container">
                                <i class="fa fa-angle-left pull-right"></i>
                            </span>
                            </a>
                            <ul class="treeview-menu">';
                                while ($data_subnavi = mysqli_fetch_array($query_subnavi)) {
                                    $query_subpermission = mysqli_query($con, "SELECT * FROM tbl_permission WHERE id_menu = '$data_subnavi[id_menu]' AND id_user = '$_SESSION[users]' ORDER BY id_menu ASC");
                                    while ($data_subpermission = mysqli_fetch_array($query_subpermission)) {

                                        if($modul == $data_subnavi['permalink']){
                                            echo '<li class="active"><a href="'.$BaseUrl.'/'.$data_subnavi['link'].'.php"><i class="'.$data_subnavi['icon'].'"></i> <span>'.$data_subnavi['nama_menu'].'</span></a></li>';
                                        }

                                        else{
                                            echo '<li><a href="'.$BaseUrl.'/'.$data_subnavi['link'].'.php"><i class="'.$data_subnavi['icon'].'"></i> <span>'.$data_subnavi['nama_menu'].'</span></a></li>';
                                        }
                                    }
                                }
                            echo '</ul>
                        </li>';

                        }
                    }
                }

                if($modul == 'LOGOUT'){
                  echo '<li class="active"><a href="'.$BaseUrl.'/logout.php"><i class="fa fa-power-off"></i> <span>KELUAR APLIKASI</span></a></li>';
                }
                else{
                    echo '<li><a href="'.$BaseUrl.'/logout.php"><i class="fa fa-power-off"></i> <span>KELUAR APLIKASI</span></a></li>';
                }
            ?>
        </ul>
    </section>
    <!-- /.sidebar -->
</aside>
<!-- =============================================== -->