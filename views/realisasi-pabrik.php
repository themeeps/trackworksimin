<?php
if (!defined('website')) {include("index.php");die();}
?>

<div class="content-wrapper">
    <section class="content-header">
        <h1>Data Realisasi Pabrik<small><?php echo $subtitle; ?></small></h1>
        <ol class="breadcrumb">
            <li><a href="#"><i class="fa fa-truck"></i> Realisasi</a></li>
            <li class="active">Daftar</li>
        </ol>
    </section>

    <section class="content">
        <div class="row">
            <div class="col-md-12">
                <!-- Tombol Tambah Data -->
                <div class="row">
                    <div class="col-md-12">
                        <p>
                            <a href="realisasi-pabrik&tambahdata=true&token=<?php echo $token; ?>.php" class="btn btn-lg btn-flat btn-warning">
                                <i class="fa fa-plus"></i> Tambah Data
                            </a>
                        </p>
                    </div>
                </div>

                <!-- Tabel Data -->
                <div class="box box-success">
                    <div class="box-header with-border">
                        <h3 class="box-title"><i class="fa fa-list"></i> Daftar Realisasi Pabrik</h3>
                        <div class="box-tools pull-right">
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
                                <?php include "view_realisasi_pabrik.php"; ?>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="callout callout-info">
                    <p><i class="fa fa-info-circle"></i> Klik tombol <strong>Detail</strong> untuk melihat sub realisasi.</p>
                </div>
            </div>
        </div>
    </section>
</div>

<!-- Modal Detail Sub Realisasi -->
<div class="modal fade" id="modalSubRealisasi" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
                <h4 class="modal-title"><i class="fa fa-list-alt"></i> Detail Sub Realisasi</h4>
            </div>
            <div class="modal-body" id="modalSubContent">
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
    var table = $('#tabel-realisasi').DataTable( {
        "bAutoWidth": true,
        "ordering": true,
        "searching": true,
        "processing": true,
        "serverSide": true,
        'serverMethod': 'post',
        "ajax": {
            'url': '<?php echo $BaseUrl; ?>/realisasi_pabrik_data.php',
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
                "data": "nmr_sj", 
                "width": '12%', 
                "className": 'left',
                "orderable": true
            },
            { 
                "data": "tanggal", 
                "width": '10%', 
                "className": 'center',
                "orderable": true
            },
            { 
                "data": "tujuan", 
                "width": '15%', 
                "className": 'left',
                "orderable": true
            },
            { 
                "data": "ekspedisi", 
                "width": '10%', 
                "className": 'left',
                "orderable": true
            },
            { 
                "data": "username", 
                "width": '8%', 
                "className": 'center',
                "orderable": false
            },
            { 
                "data": "tipe_kendaraan", 
                "width": '8%', 
                "className": 'center',
                "orderable": false
            },
            { 
                "data": "plant", 
                "width": '6%', 
                "className": 'center',
                "orderable": false
            },
            {
                "data": "id_realisasi_aksi", 
                "width": '26%', 
                "className": 'center',
                "orderable": false,
                "render": function(data, type, row) {
                    var btn = '';
                    btn += "<center><button class='btn btn-sm btn-flat bg-blue sub_detail_btn' data-id='"+data+"' data-toggle='tooltip' title='Detail Sub Realisasi'><i class='fa fa-eye'></i> Detail</button> ";
                    btn += "<a href='realisasi-pabrik&edit="+data+"&token=<?php echo $token; ?>.php' class='btn btn-sm btn-flat bg-green' data-toggle='tooltip' title='Edit'><i class='fa fa-edit'></i> Edit</a> ";
                    btn += "<input type='hidden' class='hapus_id_value' value='"+data+"'>";
                    btn += "<button id='"+data+"' class='hapus_btn_ajax btn btn-sm btn-flat bg-red' data-toggle='tooltip' title='Hapus'><i class='fa fa-trash'></i> Hapus</button></center>";
                    return btn;
                } 
            }
        ],
        "order": [[ 2, "desc" ]],
        "iDisplayLength": 100,
        "language": {
            "processing": "<i class='fa fa-spinner fa-spin'></i> Loading...",
            "emptyTable": "Belum ada data realisasi",
            "search": "Cari No SJ / Daerah:"
        }
    });

    // Event klik tombol detail sub realisasi (DataTables)
    $('#tabel-realisasi tbody').on('click', '.sub_detail_btn', function() {
        var id = $(this).data('id');
        
        $('#modalSubContent').html('<div class="text-center"><i class="fa fa-spinner fa-spin"></i> Loading...</div>');
        $('#modalSubRealisasi').modal('show');
        
        $.ajax({
            type: "POST",
            url: "<?php echo $BaseUrl; ?>/realisasi_sub_detail.php",
            data: {
                "id_realisasi": id
            },
            success: function(data) {
                $('#modalSubContent').html(data);
            },
            error: function(xhr, ajaxOptions, thrownError) {
                $('#modalSubContent').html('<div class="alert alert-danger"><i class="fa fa-exclamation-triangle"></i> Error: ' + xhr.responseText + '</div>');
            }
        });
    });

    // ========== PERBAIKAN EVENT KLIK TOMBOL HAPUS (TANPA PASSWORD) ==========
    $('#tabel-realisasi tbody').on('click', '.hapus_btn_ajax', function() {
        var hapusid = $(this).closest("tr").find('.hapus_id_value').val();
        
        swal({
            title: "Apakah Anda yakin menghapus data ini ?",
            text: "Setelah dihapus, Data tidak bisa dipulihkan kembali !",
            icon: "warning",
            buttons: ["Batal", "Ya, Hapus!"],
            dangerMode: true,
        }).then((willDelete) => {
            if (willDelete) {
                $.ajax({
                    type: "POST",
                    url: "<?php echo $BaseUrl; ?>/hapus.php?real-pabrik=true",
                    data: {
                        "hapus_id": hapusid
                    },
                    dataType: 'text',
                    success: function(data) {
                        if(data === 'sukses'){
                            swal("Berhasil!", "Data realisasi berhasil dihapus", "success")
                            .then(() => {
                                location.reload();
                            });
                        } else if (data === 'gagal') {
                            swal("Gagal!", "Data gagal dihapus", "error");
                        } else {
                            swal("Error!", "Terjadi kesalahan: " + data, "error");
                        }
                    },
                    error: function(xhr, status, error) {
                        swal("Error!", "Terjadi kesalahan pada server: " + error, "error");
                    }
                });
            }
        });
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
    .label-primary {
        background: #007bff;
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
    .label-default {
        background: #6c757d;
        padding: 5px 10px;
        border-radius: 4px;
        color: white;
        font-size: 11px;
        font-weight: normal;
        display: inline-block;
    }
    .table-responsive {
        overflow-x: auto;
    }
    .dataTables_filter {
        margin-bottom: 10px;
    }
    .dataTables_filter label {
        font-weight: normal;
        font-size: 14px;
    }
    .dataTables_filter input {
        border: 1px solid #d2d6de;
        border-radius: 4px;
        padding: 6px 12px;
        margin-left: 5px;
        width: 300px;
    }
    .dataTables_filter input:focus {
        border-color: #3c8dbc;
        outline: none;
        box-shadow: 0 0 5px rgba(60, 141, 188, 0.3);
    }
    .btn-tooltip {
        margin: 2px;
    }
    .modal-lg {
        width: 90%;
        max-width: 1200px;
    }
    .modal-body {
        max-height: 80vh;
        overflow-y: auto;
    }
</style>