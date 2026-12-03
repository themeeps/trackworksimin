<?php
if (!defined('website')) {include("index.php");die();}
?>

<div class="content-wrapper">
    <section class="content-header">
        <h1>Data List Motif Point <small><?php echo $subtitle; ?></small></h1>
        <ol class="breadcrumb">
            <li><a href="#"><i class="fa fa-book"></i> list Motif Point</a></li>
            <li class="active">Daftar</li>
        </ol>
    </section>

    <section class="content">
        <div class="row">
            <div class="col-md-6">
                <p><a href="list-point&tambahdata=true&token=<?php echo $token; ?>.php" class="btn btn-lg btn-block btn-flat btn-warning"><i class="fa fa-plus"></i> Tambah Data</a></p>
            </div>
            <div class="col-md-6">
                <p><a href="list-point&import=true&token=<?php echo $token; ?>.php" class="btn btn-lg btn-block btn-flat btn-success"><i class="fa fa-upload"></i> Import Data</a></p>
            </div>
        </div>
        <div class="box box-success">
            <div class="box-body">
                <div class="table-nowrap">
                    <div class="overflow-auto">
                        <table id="example3" class="table table-condensed table-striped table-responsive table-bordered">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Nama Motif</th>
                                    <th>Warna</th>
                                    <th>Ukuran</th>
                                    <th>Tipe</th>
                                    <th>Point</th>
                                    <th>Bulan</th>
                                    <th>Tahun</th>
                                    <th>Status</th>
                                    <th>Edit</th>
                                    <th>Delete</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $no = 1;
                                $query = $database->tampilListPoint($con);
                                foreach ($query as $data) {
                                    echo '<tr>';
                                    echo '<td>' . $no . '</td>';
                                    echo '<td>' . $data["motif"] . '</td>';
                                    echo '<td>' . $data["warna"] . '</td>';
                                    echo '<td>' . $data["ukuran"] . '</td>';
                                    echo '<td>' . $data["tipe"] . '</td>';
                                    echo '<td>' . $data["point"] . '</td>';
                                    echo '<td>' . namaBulan($data["bln"]) . '</td>';
                                    echo '<td>' . $data["thn"] . '</td>';
                                    echo '<td>' . $data["status"] . '</td>';
                                    echo '
                                    <td style="width:50px;">
                                        <a href="list-point&edit=' . $data["id_motif_point"] . '&token=' . $token . '.php" class="btn btn-sm btn-flat bg-green"><i class="fa fa-edit"></i> Edit</a>
                                    </td>
                                    <td style="width:50px;">
                                        <input type="hidden" class="hapus_id_value" value="' . $data['id_motif_point'] . '">
                                        <a href="javascript:void(0)" class="hapus_btn_ajax btn btn-sm btn-flat bg-red"><i class="fa fa-trash"></i> Hapus</a>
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
            <p>Data teratas adalah data list-motif terakhir, jadi data diurutkan berdasarkan data list-motif yang terakhir mengisi.</p>
        </div>
    </section>
</div>

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
<script>
    $(document).ready(function() {
        $(".hapus_btn_ajax").click(function(e) {
            e.preventDefault();

            var hapusid = $(this).closest("tr").find('.hapus_id_value').val();

            swal({
                title: "Apakah Anda yakin menghapus data ini ?",
                text: "Setelah dihapus, Data tidak bisa dipulihkan kembali !",
                icon: "warning",
                buttons: true,
                dangerMode: true,
            }).then((willDelete) => {
                if (willDelete) {
                    $.ajax({
                        type: "POST",
                        url: "<?php echo $BaseUrl; ?>/hapus.php?list-motif=true",
                        dataType: "text",
                        data: {
                            "hapus_btn_set": 1,
                            "hapus_id": hapusid,
                        },
                        success: function(response) {
                            var res = $.trim(response);
                            if (res === "sukses") {
                                swal("Data berhasil dihapus", {
                                    icon: "success",
                                }).then((result) => {
                                    location.reload();
                                });
                            } else {
                                swal("Gagal menghapus data!\nResponse: " + res, {
                                    icon: "error",
                                });
                            }
                        },
                        error: function(xhr, status, err) {
                            swal("Error: " + err + " (Status: " + xhr.status + ")", {
                                icon: "error",
                            });
                        }
                    });
                }
            });
        });
    });
</script>