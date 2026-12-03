<?php
    $kode = mysqli_real_escape_string($con, $_GET['detail']);
    $thn  = mysqli_real_escape_string($con, $_GET['thn']);
    $bln  = mysqli_real_escape_string($con, $_GET['bln']);

?>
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
        <p><a href="target-blk.php" class="btn btn-lg btn-block btn-flat btn-warning"><i class="fa fa-backward"></i> Master Target BLK</a></p>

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
                                    <th style="text-align: left">CUSTOMER</th>
                                    <th style="text-align: left">BULAN</th>
                                    <th style="text-align: left">TAHUN</th>
                                    <th style="text-align: left">TOTAL TARGET</th>
                                    <th style="text-align: center">DETAIL</th>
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

<!-- Edit Transaksi Modal -->
<div class="modal fade" id="edit_modal">
    <div class="modal-dialog modal-md">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span></button>
                <h4 class="modal-title"><i class="fa fa-edit"></i> Detail Target Per Ukuran</h4>
            </div>
            <div class="modal-body">
                <form role="form" action="" method="POST" enctype="multipart/form-data">    
                    <div class="box-body">
                        <div class="hasil-data"></div>
                    </div>
                </form>
            </div>
        </div>
        <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
</div>
<!-- /.modal -->

<script src="<?php echo $BaseUrl; ?>/server/assets/plugin/jquery/js/jquery.min.js"></script>

<script>
    const formatRupiah = (money) => {
        return new Intl.NumberFormat('id-ID', { maximumSignificantDigits: 5 }).format(money);
    }

    $(document).ready(function() {

        const formatRupiah = (money) => {
            return new Intl.NumberFormat('id-ID',
                ('en-IN', { maximumSignificantDigits: 5 })
            ).format(money);
        }
        
        var table = $('#target-table').DataTable({
            "ordering": true,
            "searching": true,
            "processing": true,
            "serverSide": true,
            "serverMethod": "post",
            "ajax": {'url':'<?php echo $BaseUrl; ?>/target_blk_detail_data.php?thn='+<?php echo $thn; ?>+'&bln='+<?php echo $bln; ?>},
            "columns": [
                { data: "no", "className": "text-center" },
                { data: "nama_customer" },
                { data: "bulan" },
                { data: "tahun"},
                { data: "tot_target",
                    render: function(data, type, row) {
                        const formattedTarget = formatRupiah(data);
                        return `<span class='font-weight-bold text-danger'>${formattedTarget}</span>`;
                    }
                },
                {
                    data: "idCus",
                    render: function(data, type, row) {
                        return `<center><a href='#edit_modal' class='btn btn-success btn-xs' data-id='${data}' data-toggle='modal'><i class='fa fa-edit'></i> Lihat Detail Per Ukuran</a></center>`;
                    }
                }
            ],
            "order": [[ 1, "asc" ]],
            "iDisplayLength": 15
        });

        // Add event listener for opening and closing details
        $('#target-table tbody').on('click', 'td.details-control', function(){
            var tr = $(this).closest('tr');
            var row = table.row( tr );

            if(row.child.isShown()){
                // This row is already open - close it
                row.child.hide();
                tr.removeClass('shown');
            } else {
                // Open this row
                row.child(format(row.data())).show();
                tr.addClass('shown');
            }
        });

        // Handle click on "Expand All" button
        $('#btn-show-all-children').on('click', function(){
            // Enumerate all rows
            table.rows().every(function(){
                // If row has details collapsed
                if(!this.child.isShown()){
                    // Open this row
                    this.child(format(this.data())).show();
                    $(this.node()).addClass('shown');
                }
            });
        });

        // Handle click on "Collapse All" button
        $('#btn-hide-all-children').on('click', function(){
            // Enumerate all rows
            table.rows().every(function(){
                // If row has details expanded
                if(this.child.isShown()){
                    // Collapse row details
                    this.child.hide();
                    $(this.node()).removeClass('shown');
                }
            });
        });

        // Handle modal show event
        $('#edit_modal').on('show.bs.modal', function(e) {
            var idx = $(e.relatedTarget).data('id');
            var cabangName = $(e.relatedTarget).data('nama');

            // Menggunakan ajax untuk pengambilan data
            $.ajax({
                type: 'post',
                url: '<?php echo $BaseUrl ?>/modal-target-blk-per-ukuran.php?kode=<?php echo $kode.'&bln='.$bln.'&thn='.$thn; ?>',
                data: 'idx=' + idx,
                success: function(data) {
                    $('.hasil-data').html(data);
                    $('#cabangName').text(cabangName); // Menampilkan data ke dalam modal
                }
            });
        });
    });

</script>