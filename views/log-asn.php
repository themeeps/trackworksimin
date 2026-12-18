<?php
if (!defined('website')) {include("index.php");die();}
?>

<div class="content-wrapper">
    <section class="content-header">
        <h1>History Kirim ASN<small><?php echo $subtitle; ?></small></h1>
        <ol class="breadcrumb">
            <li><a href="#"><i class="fa fa-history"></i> ASN</a></li>
            <li class="active">History</li>
        </ol>
    </section>

    <section class="content">
        <div class="row">
            <div class="col-md-12">
                <!-- Filter Pencarian -->
                <!--<div class="box box-success">-->
                <!--    <div class="box-header with-border">-->
                <!--        <h3 class="box-title"><i class="fa fa-filter"></i> Filter Pencarian</h3>-->
                <!--        <div class="box-tools pull-right">-->
                <!--            <button type="button" class="btn btn-box-tool" data-widget="collapse">-->
                <!--                <i class="fa fa-minus"></i>-->
                <!--            </button>-->
                <!--        </div>-->
                <!--    </div>-->
                <!--    <div class="box-body">-->
                <!--        <div class="row">-->
                <!--            <div class="col-md-4">-->
                <!--                <div class="form-group">-->
                <!--                    <label>No Surat Jalan / User</label>-->
                <!--                    <input type="text" id="keyword1" class="form-control" placeholder="Cari No SJ atau User..." onkeyup="this.value = this.value.toUpperCase()" autocomplete="off">-->
                <!--                </div>-->
                <!--            </div>-->
                <!--            <div class="col-md-3">-->
                <!--                <div class="form-group">-->
                <!--                    <label>Status</label>-->
                <!--                    <select name="status" class="form-control select2" id="keyword2">-->
                <!--                        <option value="">-- Semua Status --</option>-->
                <!--                        <option value="success">Berhasil</option>-->
                <!--                        <option value="failed">Gagal</option>-->
                <!--                    </select>-->
                <!--                </div>-->
                <!--            </div>-->
                <!--            <div class="col-md-3">-->
                <!--                <div class="form-group">-->
                <!--                    <label>Tanggal Kirim</label>-->
                <!--                    <input type="date" id="keyword3" class="form-control">-->
                <!--                </div>-->
                <!--            </div>-->
                <!--            <div class="col-md-2">-->
                <!--                <div class="form-group">-->
                <!--                    <label>&nbsp;</label>-->
                <!--                    <button id="btn-search" class="btn btn-primary btn-block" type="button">-->
                <!--                        <i class="fa fa-search"></i> CARI-->
                <!--                    </button>-->
                <!--                </div>-->
                <!--            </div>-->
                <!--        </div>-->
                <!--    </div>-->
                <!--</div>-->

                <!-- Tabel Data -->
                <div class="box box-success">
                    <div class="box-header with-border">
                        <h3 class="box-title"><i class="fa fa-list"></i> Daftar Pengiriman ASN</h3>
                        <div class="box-tools pull-right">
                            <button type="button" id="btn-export-excel" class="btn btn-success btn-sm" style="margin-right: 5px;">
                                <i class="fa fa-file-excel-o"></i> Export Excel
                            </button>
                            <button type="button" class="btn btn-box-tool" data-widget="collapse">
                                <i class="fa fa-minus"></i>
                            </button>
                            <button type="button" class="btn btn-box-tool" data-widget="remove">
                                <i class="fa fa-times"></i>
                            </button>
                        </div>
                    </div>
                    <div class="box-body">
                        <div class="table-responsive">
                            <div id="view">
                                <?php include "view_asn_history.php"; ?>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="callout callout-info">
                    <p><i class="fa fa-info-circle"></i> Data teratas adalah data pengiriman terakhir, diurutkan berdasarkan waktu kirim terbaru.</p>
                </div>
            </div>
        </div>
    </section>
</div>

<!-- Modal Detail -->
<div class="modal fade" id="modalDetail" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
                <h4 class="modal-title"><i class="fa fa-info-circle"></i> Detail Pengiriman ASN</h4>
            </div>
            <div class="modal-body" id="modalContent">
                <div class="text-center"><i class="fa fa-spinner fa-spin"></i> Loading...</div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
<script type="text/javascript">
$(document).ready(function() { 
    
    // Inisialisasi DataTables untuk data utama
    var table = $('#tabel-asn-history').DataTable( {
        "bAutoWidth": true,
        "ordering": true,
        "searching": true,
        "processing": true,
        "serverSide": true,
        'serverMethod': 'post',
        "ajax": {
            'url': '<?php echo $BaseUrl; ?>/asn_history_data.php',
            'type': 'POST',
            'dataSrc': 'aaData'
        },
        "columns": [ 
            { 
                "data": "no", 
                "width": '5%', 
                "className": 'center',
                "orderable": false
            },
            { 
                "data": "no_sj", 
                "width": '15%', 
                "className": 'left',
                "orderable": true
            },
            { 
                "data": "tanggal_kirim", 
                "width": '10%', 
                "className": 'center',
                "orderable": true
            },
            { 
                "data": "user", 
                "width": '15%', 
                "className": 'left',
                "orderable": false
            },
            { 
                "data": "waktu_kirim", 
                "width": '15%', 
                "className": 'center',
                "orderable": true
            },
            { 
                "data": "status", 
                "width": '10%', 
                "className": 'center',
                "orderable": false
            },
            { 
                "data": "warnings", 
                "width": '15%', 
                "className": 'left',
                "orderable": false
            },
            // {
            //     "data": "id", 
            //     "width": '15%', 
            //     "className": 'center',
            //     "orderable": false,
            //     "render": function(data, type, row) {
            //         return "<button class='btn btn-sm btn-flat bg-blue detail_btn' data-id='"+data+"'><i class='fa fa-eye'></i> Detail</button>";
            //     } 
            // }
        ],
        "order": [[ 3, "desc" ]],
        "iDisplayLength": 10,
        "language": {
            "processing": "<i class='fa fa-spinner fa-spin'></i> Loading...",
            "emptyTable": "Belum ada data pengiriman ASN"
        }
    });

    // Event klik tombol Export Excel
    $('#btn-export-excel').on('click', function() {
        var dtSearch = $.fn.DataTable.isDataTable('#tabel-asn-history') ? table.search() : '';
        var keyword1 = $('#keyword1').length ? $('#keyword1').val() : '';
        var keyword2 = $('#keyword2').length ? $('#keyword2').val() : '';
        var keyword3 = $('#keyword3').length ? $('#keyword3').val() : '';

        var params = $.param({
            search: dtSearch,
            keyword1: keyword1,
            keyword2: keyword2,
            keyword3: keyword3
        });

        window.location.href = '<?php echo $BaseUrl; ?>/export_asn_excel.php?' + params;
    });

    // Event klik tombol detail untuk DataTables
    $('#tabel-asn-history tbody').on('click', '.detail_btn', function() {
        var id = $(this).data('id');
        
        $.ajax({
            type: "POST",
            url: "<?php echo $BaseUrl; ?>/asn_history_detail.php",
            data: {
                "id": id
            },
            success: function(data) {
                $('#modalContent').html(data);
                $('#modalDetail').modal('show');
            },
            error: function(xhr, ajaxOptions, thrownError) {
                alert('Error: ' + xhr.responseText);
            }
        });
    });

    // Tombol Search
    $("#btn-search").click(function() {
        var btn = $(this);
        btn.html('<i class="fa fa-spinner fa-spin"></i> PENCARIAN...').attr("disabled", "disabled");
        
        var keyword1 = $("#keyword1").val();
        var keyword2 = $("#keyword2").val();
        var keyword3 = $("#keyword3").val();
        
        $.ajax({
            url: '<?php echo $BaseUrl; ?>/search_asn_history.php',
            type: 'POST',
            data: {
                keyword1: keyword1,
                keyword2: keyword2,
                keyword3: keyword3
            },
            dataType: "json",
            success: function(response) {
                btn.html('<i class="fa fa-search"></i> CARI').removeAttr("disabled");
                
                if (response.hasil) {
                    $("#view").html(response.hasil);
                    
                    // Re-initialize DataTable untuk hasil pencarian
                    if ($('#table_id').length > 0) {
                        $('#table_id').DataTable({
                            order: [],
                            columnDefs: [{orderable: false, targets: 'no-sort'}],
                            bSort: false,
                            "scrollX": false,
                            "autoWidth": true,
                            "searching": false,
                            "lengthChange": false,
                            "language": {
                                "emptyTable": "Tidak ada data"
                            }
                        });
                    }
                    
                    // Re-attach event untuk tombol detail pada hasil pencarian
                    $(".detail_btn_search").off('click').on('click', function(e) {
                        e.preventDefault();
                        var id = $(this).data('id');
                        
                        $.ajax({
                            type: "POST",
                            url: "<?php echo $BaseUrl; ?>/asn_history_detail.php",
                            data: {
                                "id": id
                            },
                            success: function(data) {
                                $('#modalContent').html(data);
                                $('#modalDetail').modal('show');
                            },
                            error: function(xhr, ajaxOptions, thrownError) {
                                alert('Error: ' + xhr.responseText);
                            }
                        });
                    });
                }
            },
            error: function (xhr, ajaxOptions, thrownError) {
                btn.html('<i class="fa fa-search"></i> CARI').removeAttr("disabled");
                alert('Error: ' + xhr.responseText);
            }
        });
    });

    // Enter key untuk search
    $('#keyword1, #keyword2, #keyword3').keypress(function(e) {
        if (e.which == 13) {
            e.preventDefault();
            $('#btn-search').click();
        }
    });

});
</script>

<style>
    .label-success {
        background: #28a745;
        padding: 5px 10px;
        border-radius: 4px;
        color: white;
        font-size: 11px;
        font-weight: normal;
        display: inline-block;
    }
    .label-danger {
        background: #dc3545;
        padding: 5px 10px;
        border-radius: 4px;
        color: white;
        font-size: 11px;
        font-weight: normal;
        display: inline-block;
    }
    .label-warning {
        background: #ffc107;
        padding: 5px 10px;
        border-radius: 4px;
        color: #856404;
        font-size: 11px;
        font-weight: normal;
        display: inline-block;
    }
    .pre-wrap-custom {
        white-space: pre-wrap;
        word-wrap: break-word;
        max-height: 300px;
        overflow-y: auto;
        background: #f5f5f5;
        padding: 10px;
        border-radius: 4px;
        border: 1px solid #ddd;
        font-size: 12px;
    }
    .table-responsive {
        overflow-x: auto;
    }
    #table_id {
        width: 100% !important;
    }
    .detail_btn, .detail_btn_search {
        white-space: nowrap;
    }
</style>