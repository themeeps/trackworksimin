<?php
if (!defined('website')) {include("index.php");die();}
?>

<div class="content-wrapper">
    <section class="content-header">
        <h1>Data Users <small><?php echo $subtitle; ?></small></h1>
        <ol class="breadcrumb">
            <li><a href="#"><i class="fa fa-book"></i> Users</a></li>
            <li class="active">Daftar</li>
        </ol>
    </section>

    <section class="content">
        <p><a href="users&tambahdata=true&token=<?php echo $token; ?>.php" class="btn btn-lg btn-block btn-flat btn-warning"><i class="fa fa-plus"></i> Tambah Data</a></p>
        <div class="box box-success">
            <div class="box-body">
                <div class="table-nowrap">
                    <div class="overflow-auto">
                        <table id="example3" class="table table-condensed table-striped table-responsive table-bordered">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Nama Lengkap</th>
                                    <th>Email</th>
                                    <th>Usersname</th>
                                    <th>Role</th>
                                    <th>Edit</th>
                                    <th>Akses</th>
                                    <th>Delete</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $no=1;
                                $query = $database -> tampilUsers($con);
                                foreach($query as $data)
                                {
                                    echo '<tr>';
                                    echo '<td>'.$no.'</td>';
                                    echo '<td>'.$data["fullname"].'</td>';
                                    echo '<td>'.$data["email"].'</td>';
                                    echo '<td>'.$data["username"].'</td>';
                                    echo '<td>'.$data["role"].'</td>';
                                    echo '
                                    <td style="width:50px;">
                                        <a href="users&edit='.$data["id_user"].'&token='.$token.'.php" class="btn btn-sm btn-flat bg-green"><i class="fa fa-edit"></i> Edit</a>
                                    </td>
                                    <td style="width:50px;">
                                        <a href="users&akses='.$data["id_user"].'&token='.$token.'.php" class="btn btn-sm btn-flat bg-blue"><i class="fa fa-hand-pointer-o"></i> Atur Akses</a>
                                    </td>
                                    ';
                                    /*
                                    <td style="width:50px;">
                                        <input type="hidden" class="hapus_id_value" value="'.$data['id_user'].'">
                                        <a href="#" id="'.$data['id_user'].'"class="hapus_btn_ajax btn btn btn-sm btn-flat bg-red"><i class="fa fa-trash"></i> Hapus</a>
                                    </td>
                                    */
                                    echo '
                                    <td style="width:50px;">
                                        <input type="hidden" class="hapus_id_value" value="'.$data['id_user'].'">
                                        <button id="'.$data['id_user'].'"class="hapus_btn_ajax btn btn-sm btn-flat bg-red"><i class="fa fa-trash"></i> Hapus</button>
                                    </td>
                                    ';
                                    echo '</tr>';
                                    $no++;
                                }
                                ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="callout callout-info">
            <p>Data teratas adalah data users terakhir, jadi data diurutkan berdasarkan data users yang terakhir mengisi.</p>
        </div>
    </section>
</div>

<script>
    $(document).ready(function() {
        $(document).on('click', '.hapus_btn_ajax', function(e) {

            e.preventDefault();
            // console.log("Hello");

            var hapusid = $(this).closest("tr").find('.hapus_id_value').val();
            // console.log(deleteid);

            swal({
                title: "Apakah Anda yakin menghapus data ini ?",
                text: "Setelah dihapus, Data tidak bisa dipulihkan kembali !",
                icon: "warning",
                buttons: true,
                dangerMode: true,
            }).then((willDelete) => {
                if (willDelete) {
                    
/*---- START Pembaruan AJAX untuk Delete ----*/

                    $.ajax({
                        type : "POST",
                        url : "<?php echo $BaseUrl; ?>/hapus.php?users=true",
                        data : {
                            "hapus_btn_set":1,
                            "hapus_id":hapusid
                        },
                        success: function(data) {
                            if(data === 'sukses'){
                                swal("Data berhasil dihapus", {
                                    icon : "success",
                                }).then((result) => {
                                    location.reload();
                                });
                            } else {
                                swal("Data gagal dihapus", {
                                    icon : "error",
                                }).then((result) => {
                                    location.reload();
                                });
                            }
                        }

                    });
/*---- END Pembaruan untuk Delete ------ */
                }
            });
        });
    });
</script>