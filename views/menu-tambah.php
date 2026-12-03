<?php
if (!defined('website')) {include("index.php");die();}

if(!empty($menu)) {
    if($menu == 'true')
    {
        echo '
        <script>
            swal({
                text: "Data menu berhasil ditambahkan !!",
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
                text: "Data menu gagal ditambahkan!!",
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
                        <input type="text" name="nama_menu" class="form-control" required>
                    </div>
                </div>
                <div class="box-body">
                    <div class="form-group">
                        <label>Permalink</label>
                        <input type="text" name="permalink" class="form-control" required>
                    </div>
                </div>
                <div class="box-body">
                    <div class="form-group">
                        <label>Link</label>
                        <input type="text" name="link" class="form-control" required>
                    </div>
                </div>
                <div class="box-body">
                    <div class="form-group">
                        <label>Icon</label>
                        <input type="text" name="icon" class="form-control" required>
                    </div>
                </div>
                <div class="box-body">
                    <div class="form-group">
                        <label>Parent Menu</label>
                        <select name="parent_id" class="form-control select2" required>
                            <?php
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
                        <input type="text" name="urutan" class="form-control" required>
                    </div>
                </div>
                <div class="box-footer">
                    <button type="submit" name="simpan" class="btn btn-lg btn-danger"><i class="fa fa-edit"></i> Simpan</button>
                </div>
            </form>
        </div>
        <div class="callout callout-info">
            <p>Isilah data dengan benar, sesuai dengan petunjuk administrator maupun manajemen perusahaan.</p>
        </div>
    </section>
</div>
