<?php
if (!defined('website')) {include("index.php");die();}
?>

<div class="content-wrapper">
    <section class="content-header">
        <h1>Data Ukuran <small><?php echo $subtitle; ?></small></h1>
        <ol class="breadcrumb">
            <li><a href="#"><i class="fa fa-book"></i> Ukuran</a></li>
            <li class="active">Daftar</li>
        </ol>
    </section>

    <section class="content">
        <p><a href="ukuran&tambahdata=true&token=<?php echo $token; ?>.php" class="btn btn-lg btn-block btn-flat btn-warning"><i class="fa fa-plus"></i> Tambah Data</a></p>
        <div class="box box-success">
            <div class="box-body">
                <div class="table-nowrap">
                    <div class="overflow-auto">
                        <table id="example3" class="table table-condensed table-striped table-responsive table-bordered">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Nama Ukuran</th>
                                    <th>Kategori</th>
                                    <th>Meter</th>
                                    <th>Volume</th>
                                    <th>Edit</th>
                                    <th>Delete</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $no=1;
                                $query = $database -> tampilUkuran($con);
                                foreach($query as $data)
                                {
                                    echo '<tr>';
                                    echo '<td>'.$no.'</td>';
                                    echo '<td>'.$data["nama_ukuran"].'</td>';
                                    echo '<td>'.$data["kategori"].'</td>';
                                    echo '<td>'.$data["meter"].'</td>';
                                    echo '<td>'.$data["volume"].'</td>';
                                    echo '
                                    <td style="width:50px;">
                                        <a href="ukuran&edit='.$data["id_ukuran"].'&token='.$token.'.php" class="btn btn-sm btn-flat bg-green"><i class="fa fa-edit"></i> Edit</a>
                                    </td>
                                    <td style="width:50px;">
                                        <input type="hidden" class="hapus_id_value" value="'.$data['id_ukuran'].'">
                                        <a href="javascript;void(0)" id="'.$data['id_ukuran'].'"class="hapus_btn_ajax btn btn btn-sm btn-flat bg-red"><i class="fa fa-trash"></i> Hapus</a>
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
            <p>Data teratas adalah data ukuran terakhir, jadi data diurutkan berdasarkan data ukuran yang terakhir mengisi.</p>
        </div>
    </section>
</div>

<script>
$(function() {
    $(".table-wrap").each(function() {
        var nmtTable = $(this);
        var nmtHeadRow = nmtTable.find("thead tr");
        nmtTable.find("tbody tr").each(function() {
            var curRow = $(this);
            for (var i = 0; i < curRow.find("td").length; i++) {
                var rowSelector = "td:eq(" + i + ")";
                var headSelector = "th:eq(" + i + ")";
                curRow.find(rowSelector).attr('data-title', nmtHeadRow.find(headSelector).text());
            }
        });
    });
});

</script>

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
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
                    
                    $.ajax({
                        type : "POST",
                        url : "<?php echo $BaseUrl; ?>/hapus.php?ukuran=true",
                        data : {
                            "hapus_btn_set":1,
                            "hapus_id":hapusid,
                        },
                        success: function(response) {
                            swal("Data berhasil dihapus", {
                                icon : "success",
                            }).then((result) => {
                                location.reload();
                            });
                        }

                    });
                }
            });
        });
    });
</script>