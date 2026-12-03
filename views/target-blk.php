<!-- CONTENT -->
<div class="content-wrapper">
    <section class="content-header">
        <h1>Data Target BLK<small><?php echo $subtitle; ?></small></h1>
        <ol class="breadcrumb">
            <li><a href="#"><i class="fa fa-book"></i> Target BLK</a></li>
            <li class="active">Daftar</li>
        </ol>
    </section>

    <section class="content">
        <div class="row">
            <div class="col-md-12">
                <p><a href="target-blk&import=true&token=<?php echo $token; ?>.php" class="btn btn-lg btn-block btn-flat btn-success"><i class="fa fa-upload"></i> Import Data</a></p>
            </div>
        </div>

        <!-- VIEW -->
        <div class="box box-success">
            <div class="box-body">
                <div class="table-nowrap">
                    <div class="overflow-auto">
                        <table
                            id="target-table"
                            class="table table-bordered table-striped"
                            style="width: 100%"
                        >
                            <thead>
                                <tr>
                                    <th style="text-align: center">NO.</th>
                                    <th style="text-align: left">BULAN</th>
                                    <th style="text-align: left">TAHUN</th>
                                    <th style="text-align: center">PERINTAH</th>
                                </tr>
                            </thead>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="callout callout-info">
            <p>Data teratas adalah data barang terakhir, jadi data diurutkan berdasarkan data barang yang terakhir mengisi.</p>
        </div>
    </section>
</div>

<script src="<?php echo $BaseUrl; ?>/server/assets/plugin/jquery/js/jquery.min.js"></script>

<script>

    $(document).ready(function() {
        var table = $('#target-table').DataTable({
            "ordering": true,
            "searching": true,
            "processing": true,
            "serverSide": true,
            "serverMethod": "post",
            "ajax": {'url':'<?php echo $BaseUrl; ?>/target_blk_data.php'},
            "columns": [
                { data: "no", "className": "text-center" },
                { data: "bulan" },
                { data: "tahun" },
                {
                    data: "id", 
                    "render": function (data, type, row) {
                        var btn = "<center><a href=\"target-blk&detail="+data+"&thn="+row["tahun"]+"&bln="+row["bulan_num"]+"&token="+row["token"]+".php\" class=\"btn-xs btn-warning\"><i class=\"fa fa-folder-open\"></i> Open</a></center>";
                        return btn;
                    }
                }
            ],
            "order": [[ 1, "asc" ]],
            "iDisplayLength": 15
        });

        // Event listener for delete button
        $('#target-table').on('click', '.deleteBtn', function(e) {
            e.preventDefault();
            var id = $(this).data('id');

            // Konfirmasi sebelum penghapusan
            Swal.fire({
                title: 'Apakah Anda yakin?',
                text: "Data akan dihapus secara permanen!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Ya, hapus!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    // Request Ajax untuk menghapus data
                    $.ajax({
                        url: '<?php echo $BaseUrl; ?>/delete-target-blk.php',
                        type: 'POST',
                        data: {id: id},
                        success: function(response) {
                            var data = JSON.parse(response);
                            if (data.success) {
                                // Berhasil hapus, reload DataTable
                                Swal.fire({
                                    position: "top-end",
                                    icon: "success",
                                    title: "Data berhasil dihapus",
                                    showConfirmButton: false,
                                    timer: 1500
                                });
                                table.ajax.reload();
                            } else {
                                Swal.fire({
                                    position: "top-end",
                                    icon: "error",
                                    title: "Data gagal dihapus",
                                    showConfirmButton: false,
                                    timer: 1500
                                });
                            }
                        }
                    });
                }
            });
        });

    });
</script>