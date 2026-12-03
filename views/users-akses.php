<?php
if (!defined('website')) {include("index.php");die();}
$kode = mysqli_real_escape_string($con,$_GET["akses"]);
$data = $database -> detailUsers($con,$kode);

if(!empty($akses)) {
    if($akses == 'true')
    {
        echo '
        <script>
            swal({
                text: "Data akses berhasil ditambahkan !!",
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
                text: "Data akses gagal ditambahkan!!",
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
        <h1>Input Hak Akses <small><?php echo $subtitle; ?></small></h1>
        <ol class="breadcrumb">
            <li><a href="#"><i class="fa fa-book"></i> Users</a></li>
            <li class="active">Input</li>
        </ol>
    </section>

    <section class="content">
        <p><a href="users.php" class="btn btn-lg btn-block btn-flat btn-warning"><i class="fa fa-backward"></i> Kembali</a></p>
        <div class="box box-success">       
            <form role="form" action="" method="POST">  
                <div class="box-body">  
                    <div class="row">
                        <div class="col-md-6">
                            <table class="table table-striped">
                                <tr>
                                    <td style="width:150px;"><b>Nama </b></td>
                                    <td> <b>: <?php echo $data["fullname"]; ?></b></td>
                                </tr>
                            </table>
                        </div>
                        <div class="col-md-6">
                            <table class="table table-striped">
                                <tr>
                                    <td style="width:150px;"><b>Role </b></td>
                                    <td> <b>: <?php echo $_SESSION["role"]; ?></b></td>
                                </tr>
                            </table>
                        </div>
                    </div>
                </div>
                <div class="box-body">
                    <!-- checkbox -->
                    <?php
                        $query_navi = mysqli_query($con, "SELECT * FROM tbl_menu WHERE parent_id = '0' ORDER BY urutan ASC");
                        while ($data_navi = mysqli_fetch_array($query_navi)) {

                            $query_permission = mysqli_query($con, "SELECT * FROM tbl_permission WHERE id_menu = '$data_navi[id_menu]' AND id_user = '$kode' ORDER BY id_menu ASC");

                            if (mysqli_num_rows($query_permission) > 0) {
                                echo '
                                <div class="form-group col-md-12" style="background: #ddd;">
                                    <div class="checkbox">
                                        <label><input name="menu[]" type="checkbox" value="'.$data_navi['id_menu'].'" id="checkAll'.$data_navi['id_menu'].'" checked> <b>'.$data_navi['nama_menu'].'</b></label>
                                    </div>
                                </div>';

                            } else {
                                echo '
                                <div class="form-group col-md-12" style="background: #ddd;">
                                    <div class="checkbox">
                                        <label><input name="menu[]" type="checkbox" value="'.$data_navi['id_menu'].'" id="checkAll'.$data_navi['id_menu'].'"> <b>'.$data_navi['nama_menu'].'</b></label>
                                    </div>
                                </div>';
                            }

                            echo '<br>'; 

                            $query_subnavi = mysqli_query($con, "SELECT * FROM tbl_menu WHERE parent_id = '$data_navi[id_menu]' ORDER BY urutan ASC");
                            while ($data_subnavi = mysqli_fetch_array($query_subnavi)) {
                                $query_subpermission = mysqli_query($con, "SELECT * FROM tbl_permission WHERE id_menu = '$data_subnavi[id_menu]' AND id_user = '$kode' ORDER BY id_menu ASC");
                                
                                if (mysqli_num_rows($query_subpermission) > 0) {
                                    echo '
                                    <div style="margin-left:20px">
                                        <div class="form-group col-md-3">
                                            <div class="checkbox">
                                                <label><input name="menu[]" type="checkbox" value="'.$data_subnavi['id_menu'].'" class="checkItem'.$data_navi['id_menu'].'" checked> '.$data_subnavi['nama_menu'].'</label>
                                            </div>
                                        </div>
                                    </div>';
                                } else {
                                    echo '
                                    <div style="margin-left:20px">
                                        <div class="form-group col-md-3">
                                            <div class="checkbox">
                                                <label><input name="menu[]" type="checkbox" value="'.$data_subnavi['id_menu'].'" class="checkItem'.$data_navi['id_menu'].'"> '.$data_subnavi['nama_menu'].'</label>
                                            </div>
                                        </div>
                                    </div>';
                                }
                            }
                            
                            ?>
                            <script type="text/javascript">
                                $("#checkAll<?php echo $data_navi['id_menu']; ?>").click(function() {
                                    $(":checkbox.checkItem<?php echo $data_navi['id_menu']; ?>").not(this).prop('checked', this.checked);
                                });
                            </script>
                    <?php
                        }
                    ?>

                    <script type="text/javascript">
                        $("#checkAll99").click(function() {
                            $(":checkbox.checkItemPlant").not(this).prop('checked', this.checked);
                        });
                    </script>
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
