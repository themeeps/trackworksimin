<?php
if (!defined('website')) {include("index.php");die();}
?>

<div class="content-wrapper">
    <section class="content-header">
        <h1>Data Customer <small><?php echo $subtitle; ?></small></h1>
        <ol class="breadcrumb">
            <li><a href="#"><i class="fa fa-book"></i> Customer</a></li>
            <li class="active">Daftar</li>
        </ol>
    </section>

    <section class="content">
        <p><a href="customer&tambahdata=true&token=<?php echo $token; ?>.php" class="btn btn-lg btn-block btn-flat btn-warning"><i class="fa fa-plus"></i> Tambah Data</a></p>
        <div class="box box-success">
            <div class="box-body">
                <div class="table-nowrap">
                    <div class="overflow-auto">
                        <table id="datassp" class="table table-bordered table-striped table-responsive nowrap">
                            <thead>
                                <tr> 
                                    <th>Nomor Customer</th>
                                    <th>Nama Customer</th>
                                    <th>Cabang</th>
                                    <th>Edit</th>
                                    <th>Delete</th>
                                </tr>
                            </thead>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="callout callout-info">
            <p>Data teratas adalah data customer terakhir, jadi data diurutkan berdasarkan data customer yang terakhir mengisi.</p>
        </div>
    </section>
</div>


<!-- jQuery 3 -->
<script src="<?php echo $BaseUrl; ?>/themes/bower_components/jquery/dist/jquery.min.js"></script>

<!-- DataTables -->
<script src="<?php echo $BaseUrl; ?>/themes/bower_components/datatables.net/js/jquery.dataTables.min.js"></script>
<script src="<?php echo $BaseUrl; ?>/themes/bower_components/datatables.net-bs/js/dataTables.bootstrap.min.js"></script>

<script>

    $(document).ready(function() {
    // Setup - add a text input to each footer cell     

    var table = $('#datassp').DataTable({ 
        order: [],
        columnDefs: [{orderable: false, targets: 'no-sort'}],
        bSort: false,
        "scrollX": false,
        "autoWidth"   : true,
        "processing": true,
        "serverSide": true,
        "searching": true,
        "ajax": "<?php echo $BaseUrl; ?>/ajaxCustomer.php",
        "columnDefs": [{
            "targets": -2,
            "data": null,
            "defaultContent": "<center><button class='btn btn-primary btn-sm tblEdit'><i class='fa fa-edit'></i> Edit</button></center>"
         },{
            "targets": -1,
            "data": null,
            "defaultContent": "<center><button class='btn btn-danger btn-sm tblHapus'><i class='fa fa-trash'></i> Hapus</button></center>"
         }]
    });

    // $('#datassp tbody').on( 'click', '.tblHapus', function () {
    //     var data = table.row( $(this).parents('tr') ).data();
    //     var ask = window.confirm('Apakah Anda yakin menghapus data ini ?');
    //     if (ask) {
    //         window.location.href = "customer&hapus="+ data[3]+".php";
    //     }
    // });
    
    $('#datassp tbody').on( 'click', '.tblHapus', function () {
        var data = table.row( $(this).parents('tr') ).data();
        var id = data[3];
        
        swal({
            title: "Apakah Anda yakin menghapus data ini ?",
            text: "Setelah dihapus, Data tidak bisa dipulihkan kembali !",
            icon: "warning",
            buttons: true,
            dangerMode: true,
        }).then((ask) => {
            if (ask) {
                $.ajax({
                    url: 'hapusCustomer.php',
                    type: 'POST',
                    data: { id_customer: id },
                    success: function (res) {
                        if (res == 'OK') {
                            swal("Data berhasil dihapus", {
                                icon : "success",
                            }).then((result) => {
                                location.reload();
                            });
                        } else {
                            swal("Gagal menghapus data!", {
                                icon : "error",
                            }).then((result) => {
                                location.reload();
                            });
                        }
                    },
                    error: function () {
                        alert('Terjadi kesalahan koneksi.');
                    }
                });
            } 
        });
    });

    $('#datassp tbody').on( 'click', '.tblEdit', function () {
        var data = table.row( $(this).parents('tr') ).data();
        window.location.href = "customer&edit="+ data[4]+"&token=<?php echo $token ?>.php";
    });
});
</script>