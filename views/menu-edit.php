<?php
if (!defined('website')) {include("index.php");die();}
$kode = mysqli_real_escape_string($con,$_GET["edit"]);
$data = $database -> detailMenu($con,$kode);

if(!empty($menu)) {
    if($menu == 'true')
    {
        echo '
        <script>
            swal({
                text: "Data menu berhasil diubah !!",
                icon: "success",
                type: "success"
            });
        </script>
        ';
    }
    else    
    {
        echo '
        <script>
            swal({
                text: "Data menu gagal diubah !!",
                icon: "error",
                type: "error"
            });
        </script>
        ';
    }
}

?>

<div class="content-wrapper">
    <section class="content-header">
        <h1>Input Menu <small><?php echo $subtitle; ?></small></h1>
        <ol class="breadcrumb">
            <li><a href="#"><i class="fa fa-book"></i> Menu</a></li>
            <li class="active">Input</li>
        </ol>
    </section>

    <section class="content">
        <p><a href="menu.php" class="btn btn-lg btn-block btn-flat btn-warning"><i class="fa fa-backward"></i> Kembali</a></p>
        <div class="box box-success">       
            <form role="form" action="" method="POST">  
                <div class="box-body">
                    <div class="form-group">
                        <label>Nama Menu</label>
                        <input type="text" name="nama_menu" class="form-control" value="<?php echo $data['nama_menu']; ?>" required>
                    </div>
                </div>
                <div class="box-body">
                    <div class="form-group">
                        <label>Permalink</label>
                        <input type="text" name="permalink" class="form-control" value="<?php echo $data['permalink']; ?>" required>
                    </div>
                </div>
                <div class="box-body">
                    <div class="form-group">
                        <label>Link</label>
                        <input type="text" name="link" class="form-control" value="<?php echo $data['link']; ?>" required>
                    </div>
                </div>
                <div class="box-body">
                    <div class="form-group">
                        <label>Icon</label>
                        <input type="text" name="icon" class="form-control" value="<?php echo $data['icon']; ?>" required>
                    </div>
                </div>
                <div class="box-body">
                    <div class="form-group">
                        <label>Parent Menu</label>
                        <select name="parent_id" class="form-control select2" required>
                            <?php
                                $query_menu = mysqli_query($con, "SELECT * FROM tbl_menu WHERE id_menu = '$data[parent_id]'");
                                $data_menu  = mysqli_fetch_array($query_menu);

                                echo '<option value="'.$data_menu["id_menu"].'"> '.$data_menu['nama_menu'].'</option>';
                                echo '<option value="0">Pilih Parent</option>'; 
                                $qPer = $database -> tampilMenuParent($con);
                                foreach($qPer as $per)
                                {
                                    echo '<option value="'.$per["id_menu"].'"> '.$per['nama_menu'].'</option>';
                                }
                            ?>
                        </select>
                    </div>
                </div>
                <div class="box-body">
                    <div class="form-group">
                        <label>Urutan</label>
                        <input type="text" name="urutan" class="form-control" value="<?php echo $data['urutan']; ?>" required>
                    </div>
                </div>
                <div class="box-footer">
                    <button type="submit" name="ganti" class="btn btn-lg btn-danger"><i class="fa fa-edit"></i> Edit</button>
                </div>
            </form>
        </div>
        <div class="callout callout-info">
            <p>Isilah data dengan benar, sesuai dengan petunjuk administrator maupun manajemen perusahaan.</p>
        </div>
    </section>
</div>
