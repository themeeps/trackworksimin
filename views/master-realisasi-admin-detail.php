<?php
if (!defined('website')) {include("index.php");die();}

$kode = mysqli_real_escape_string($con,$_GET["detail"]);
$data = $database -> detailForecast($con,$kode);

if(!empty($po)) {
    if($po == 'true')
    {
        echo '
        <script>
            swal({
                text: "Data Master PO berhasil ditambahkan !!",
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
                title: "Data PO gagal ditambahkan, Kemungkinan PO telah diinput",
                text: "Silahkan cek kembali di List Data",
                icon: "error",
                type: "error"
            });
        </script>
        ';
    }
}

if(!empty($cari)) {
    if($cari == 'false')
    {
        echo '
        <script>
            swal({
                text: "No SO tidak ditemukan !!",
                icon: "error",
                type: "error"
            }).then(function() {
                window.location = "po&cari=true&token='.$token.'.php";
            });
        </script>
        ';
    }
}

?>

<div class="content-wrapper">
	<section class="content-header">
  		<h1>Input Master Customer <small><?php echo $subtitle; ?></small></h1>
		<ol class="breadcrumb">
			<li><a href="#"><i class="fa fa-book"></i> Master Customer</a></li>
			<li class="active">Input</li>
  		</ol>
	</section>

	<section class="content">
        <div class="row">
            <div class="col-md-2">
                <input type="hidden" value="<?php echo $kode; ?>" id="kodeId" name="kodeId">
                <input type="hidden" value="<?php echo $data['user_created']; ?>" id="userapp" name="userapp">
                <p><a href="master-realisasi-admin&edit=<?php echo $data['id_forecast']; ?>&token=<?php echo $token; ?>.php" class="btn btn-lg btn-block btn-flat btn-warning"><i class="fa fa-backward"></i> Kembali</a></p>
            </div>
            <div class="col-md-2">
                <?php 
                    if($_SESSION["role"]== 'MKT' || $_SESSION['role'] == 'ANALYST') {
                        echo'<a href="#" class="btn btn-lg btn-block btn-flat btn-secondary" style="color:grey;border:1px solid grey;cursor:no-drop"><i class="fa fa-plus"></i> Tambah Customer</a>';
                    } else {
                        echo '<p><a href="#" class="btn btn-lg btn-block btn-flat btn-success" data-toggle="modal" data-target="#tambah-master"><i class="fa fa-plus"></i> Tambah Customer</a></p>';
                    }
                ?>
            </div>
            <div class="col-md-2">
                <p><a href="javascript:void(0);" 
                    class="btn btn-lg btn-block btn-flat btn-danger" 
                    id="downloadButton" 
                    onClick="confirmDownloadMaster()"><i class="fa fa-refresh"></i> Download Master PO</a></p>
            </div>
            <div class="col-md-3">
                <p><a href="javascript:void(0);" 
                    class="btn btn-lg btn-block btn-flat btn-secondary" 
                    id="downloadButton" 
                    onClick="confirmDownloadKwalitas()" style="background-color: #000;color: #fff;"><i class="fa fa-refresh"></i> Download Master PO Kwalitas</a></p>
            </div>
            <div class="col-md-3">
                <p>
                    <a href="javascript:void(0);" 
                    class="btn btn-lg btn-block btn-flat btn-primary" 
                    id="downloadButton" 
                    onClick="confirmDownload()">
                    <i class="fa fa-refresh"></i> Download Master PO Detail
                    </a>
                </p>
            </div>
        </div>
        
        <!-- Full-page overlay for loading spinner -->
        <div id="overlay" style="display: none;">
            <div id="loader">
                <i class="fa fa-spinner fa-spin"></i> Sabar ya SIMIN lagi proses download ...
            </div>
        </div>

        <!-- Hidden iframe to trigger the download -->
        <iframe id="downloadFrame" style="display: none;" src="" width="0" height="0"></iframe>

        <br>
        <div class="row">
            <div class="col-md-12">
                <div class="box">
                    <div class="box-body">
                        <p class="text-bold">Bulan : <?php echo $data['bln_forecast'].' '.$data['thn_forecast']; ?></p>
                        <p class="text-bold">User  : <?php echo ucwords($data['user_created']); ?></p>
                    </div>
                </div>
            </div>
        </div>

        <!-- VIEW -->
        <div class="box box-success">
            <div class="box-body">
                <div class="table-nowrap">
                    <div id="view">
                        <?php include "view_customer.php"; ?>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

<div class="modal fade" id="tambah-master">
	<div class="modal-dialog modal-lg">
		<div class="modal-content">
  			<div class="modal-header">
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
      			<span aria-hidden="true">&times;</span></button>
    			<h4 class="modal-title"><i class="fa fa-edit"></i> Tambah Gudang/Customer</h4>
  			</div>
			<div class="modal-body">
                <form role="form" action="" method="POST" enctype="multipart/form-data">	
                    <div class="box-body">
                        <div class="row">
                            <div class="col-md-6" style="margin-bottom:10px">
                                <label for="exampleInputEmail1">Tahun</label>
                                <input type="hidden" name="id_forecast" value="<?php echo $kode; ?>">
                                <input type="text" name="tahun" class='form-control' value="<?php echo $data['thn_forecast']; ?>" autocomplete="off" readonly>
                            </div>
                            <div class="col-md-6" style="margin-bottom:10px" >
                                <label for="exampleInputEmail1">Bulan</label>
                                <input type="text" name="bulan" class='form-control' value="<?php echo $data['bln_forecast']; ?>" autocomplete="off" readonly>
                            </div>
                            <div class="col-md-12" style="margin-bottom:10px" >
                                <label for="exampleInputEmail1">Daerah</label>
                                <select name="daerah" id="daerah" class="form-control select2" style="width:100%">
                                    <?php
                                    echo '<option value="">-- Pilih Daerah --</option>';
                                    $cabangs = $database->tampilCabang($con);
                                    foreach($cabangs as $cabang) {
                                        echo '<option value="'.$cabang['kode_cabang'].'">'.strtoupper($cabang['nama_cabang']).'</option>';
                                    }
                                    ?>
                                </select>
                            </div>
                            <div class="col-md-12" style="margin-bottom:10px" >
                                <label for="exampleInputEmail1">Tujuan</label>
                                <select name="tujuan" id="tujuan" class="form-control">
                                    <option value="BLK">BLK</option>
                                    <option value="GUDANG">GUDANG</option>
                                </select>
                            </div>
                            <div class="col-md-12" style="margin-bottom:10px" id="csa-section" style="display: none;">
                                <label for="exampleInputEmail1">CSA / NON CSA</label>
                                <select name="status" id="csa" class="form-control">
                                    <option value="csa">CSA</option>
                                    <option value="noncsa">NON CSA</option>
                                </select>
                            </div>

                            <div class="col-md-12" style="margin-bottom:10px" id="gudang">
                                <label for="exampleInputEmail1">Customer</label>
                                <select class="form-control select2" name="customer" id="toko" style="width:100%;padding:5px;">
                                    <option value=''>-- Pilih Customer --</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="box-footer">
                        <button type="submit" name="simpan" class="btn btn-md btn-danger"><i class="fa fa-edit"></i> Simpan</button>
                    </div>
                </form>
  			</div>
		</div>
		<!-- /.modal-content -->
	</div>
	<!-- /.modal-dialog -->
</div>
<!-- /.modal -->

<!-- Modal Pilih User untuk Download Master PO Detail -->
<div class="modal fade" id="modalDownloadUser">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
                <h4 class="modal-title"><i class="fa fa-download"></i> Download Master PO Detail</h4>
            </div>
            <form id="formDownloadUser" method="GET" action="<?php echo $BaseUrl; ?>/models/export-report-customer-detail.php" target="_blank">
                <div class="modal-body">
                    <input type="hidden" name="bln" value="<?php echo $data['bln_forecast']; ?>">
                    <input type="hidden" name="thn" value="<?php echo $data['thn_forecast']; ?>">
                    
                    <!-- ============ FILTER DAERAH ============ -->
                    <div class="form-group">
                        <label>Daerah / Cabang <span class="text-danger">*</span></label>
                        <select name="daerah[]" id="daerah_download" class="form-control select2-multiple" required multiple style="width:100%">
                            <?php
                                $cabangs = $database->tampilCabang($con);
                                foreach($cabangs as $cabang) {
                                    echo '<option value="'.$cabang['kode_cabang'].'">'.strtoupper($cabang['nama_cabang']).'</option>';
                                }
                            ?>
                        </select>
                        <small class="text-muted">Pilih satu atau lebih daerah (bisa multiple)</small>
                    </div>
                    
                    <div class="form-group">
                        <div class="checkbox">
                            <label>
                                <input type="checkbox" name="all_daerah" id="all_daerah" value="1"> 
                                <b>Download semua daerah</b> (abaikan pilihan di atas)
                            </label>
                        </div>
                    </div>
                    <!-- ============ END FILTER DAERAH ============ -->
                    
                    <div class="form-group">
                        <label>User Created <span class="text-danger">*</span></label>
                        <select name="user_created[]" id="user_created_download" class="form-control select2-multiple" required multiple style="width:100%">
                            <?php
                                $sql_user = mysqli_query($con,"SELECT * FROM tbl_users WHERE role = 'USER' ORDER BY username ASC");
                                while($data_user = mysqli_fetch_array($sql_user)) {
                                    echo '<option value="'.$data_user['username'].'">'.strtoupper($data_user['username']).'</option>';
                                }
                            ?>
                        </select>
                        <small class="text-muted">Pilih satu atau lebih user (bisa multiple)</small>
                    </div>
                    
                    <div class="form-group">
                        <div class="checkbox">
                            <label>
                                <input type="checkbox" name="all_user" id="all_user" value="1"> 
                                <b>Download semua user</b> (abaikan pilihan di atas)
                            </label>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-default" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary"><i class="fa fa-download"></i> Download</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit Transaksi Modal -->
<div class="modal fade" id="reportModal">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span></button>
                <h4 class="modal-title"><i class="fa fa-edit"></i> Detail Report Customer PO vs Realisasi</h4>
            </div>
            <div class="modal-body">
                <table class="table table-bordered table-striped" id="tableReport">
                    <thead>
                        <tr>
                            <th colspan="3" style="text-align: center;background-color: #995c10;color: white;" id="reportModalLabel"><span id="customerName"></span> - <span id="cabangName"></span></th>
                        </tr>
                        <tr>
                        <th style="background: #f3ee7c;">Ukuran</th>
                        <th style="background: #f3ee7c;">PO (Dus)</th>
                        <th style="background: #f3ee7c;">Realisasi (Dus)</th>
                        </tr>
                    </thead>
                    <tbody>
                        <!-- Data will be appended here via JS -->
                    </tbody>
                    <tfoot>
                        <tr>
                            <th style="text-align: right;">Total</th>
                            <th id="totalPO" style="background: #e2e2e2;"></th>
                            <th id="totalRealisasi" style="background: #e2e2e2;"></th>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>
</div>

<style>
/* Pastikan select2 multiple tampil dengan baik di modal */
#modalDownloadUser .select2-container--default .select2-selection--multiple {
    min-height: 38px;
    border: 1px solid #d2d6de;
    border-radius: 0;
}

#modalDownloadUser .select2-container--default .select2-selection--multiple .select2-selection__choice {
    background-color: #3c8dbc;
    border: 1px solid #367fa9;
    color: #fff;
    padding: 2px 8px;
    margin-top: 5px;
}

#modalDownloadUser .select2-container--default .select2-selection--multiple .select2-selection__choice__remove {
    color: #fff;
    margin-right: 5px;
}

/* Style untuk checkbox all user */
#modalDownloadUser .checkbox label {
    font-weight: normal;
    cursor: pointer;
}

#modalDownloadUser .checkbox input[type="checkbox"] {
    margin-right: 5px;
}

/* Sticky kolom Detail PO dan Edit/Hapus */
#view .dataTables_scrollBody {
    overflow-x: auto !important;
}

/* Kolom Detail PO - kolom ke-9 */
#tabel-po th:nth-child(9),
#tabel-po td:nth-child(9) {
    position: sticky !important;
    right: 180px;
    min-width: 120px;
    width: 120px;
    background: #fff;
    z-index: 2;
}

/* Kolom Edit/Hapus - kolom ke-10 */
#tabel-po th:nth-child(10),
#tabel-po td:nth-child(10) {
    position: sticky !important;
    right: 0;
    min-width: 180px;
    width: 180px;
    background: #fff;
    z-index: 3;
}

/* Header kolom sticky */
#tabel-po thead th:nth-child(9),
#tabel-po thead th:nth-child(10) {
    background: #f4f4f4;
    z-index: 5;
}

/* Garis pemisah */
#tabel-po th:nth-child(9),
#tabel-po td:nth-child(9) {
    box-shadow: -3px 0 5px rgba(0, 0, 0, 0.08);
}

/* ==========================================
   MOBILE: NON-STICKY ACTION COLUMNS
   Detail PO, View Report, dan Hapus
   ========================================== */

@media (max-width: 767px) {

    /* Kolom Detail PO */
    #tabel-po th:nth-child(9),
    #tabel-po td:nth-child(9) {
        position: static !important;
        right: auto !important;
        min-width: 120px !important;
        width: 120px !important;
        box-shadow: none !important;
        z-index: auto !important;
    }

    /* Kolom View Report dan Hapus */
    #tabel-po th:nth-child(10),
    #tabel-po td:nth-child(10) {
        position: static !important;
        right: auto !important;
        min-width: 180px !important;
        width: 180px !important;
        box-shadow: none !important;
        z-index: auto !important;
    }

    /* Header tabel */
    #tabel-po thead th:nth-child(9),
    #tabel-po thead th:nth-child(10) {
        position: static !important;
        z-index: auto !important;
    }
}
</style>

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
<script type="text/javascript">
    $(document).ready(function() { 
        
        const formatRupiah = (money) => {
            return new Intl.NumberFormat('id-ID',
                ('en-IN', { maximumSignificantDigits: 4 })
            ).format(money);
        }
        
        var kodeId    = $("#kodeId").val();
        var userapp    = $("#userapp").val();

        // initiate dataTables plugin
        $('#tabel-po').DataTable( {
            "bAutoWidth": true,
            "ordering": false,
            "searching": true,
            "processing":true,
            "serverSide": true,
            "scrollX": true,
            "scrollCollapse": true,
            'serverMethod': 'post',
            "ajax": {'url':'<?php echo $BaseUrl; ?>/customer_area_detail_data.php?edit='+kodeId+'&userapp='+userapp+'&area=<?php echo $_GET['area']; ?>&tujuan=<?php echo $_GET['tujuan']; ?>',},
            "columns": [ 
                { data: "no", "width": '3%', "className": 'left',"bSearchable": true },
                { data: "nama_customer", "width": '10%', "className": 'left' },
                { data: "daerah", "width": '10%', "className": 'left' },
                { data: "tujuan", "width": '10%', "className": 'left' },
                { data: "forecast", "width": '10%', "className": 'left' },
                { data: "po", "width": '10%', "className": 'left' },
                { data: "realisasi", "width": '10%', "className": 'left' },
                { 
                    data: "outstanding", "data": null, "orderable": true, "searchable": true, "width": '5%', "className": 'center',
                    "render": function(data, type, row) {
                        let angkaKoma = data['outstanding'];
                        let angkaBersih = angkaKoma.replace(/,/g, "");
                        let hasilAkhir = parseInt(angkaBersih); 
                        if(hasilAkhir > 0) {                            
                            var outstanding = "<b style='color:white;width:50px' class='btn btn-danger btn-xs'>"+data["outstanding"]+"</b>";
                        } else {
                            var outstanding = ""+data["outstanding"]+"";
                        }
                        return outstanding;
                    }
                },
                {
                  data: "id_po", "data": null, "orderable": true, "searchable": false, "width": '5%', "className": 'center',
                  "render": function(data, type, row) {
                    
                    var btn = "<a href=\"po&tambahpo="+data["id_po"]+"&cust="+data["id_po_detail"]+"&token=<?php echo $token; ?>.php\" data-toggle=\"tooltip\" data-placement=\"top\" title=\"Panggil\" class=\"btn btn-sm btn-flat bg-blue\"><i class=\"fa fa-plus\"></i> Detail PO</a>";
                    return btn;
                  } 
                },
                {
                  data: "id_po_detail", "data": null, "orderable": true, "searchable": false, "width": '5%', "className": 'center',
                  "render": function(data, type, row) {
                    if(data['role'] == 'ANALYST') {
                        var btn = "<a href=\"#\" class=\"btn btn btn-sm btn-flat bg-grey\" style=\"color:grey;border:1px solid grey;cursor:no-drop\"><i class=\"fa fa-trash\"></i> Hapus</a>";
                    } else {
                        var btn = "<a href='javascript:void(0);' class='btn btn-sm btn-flat bg-green view-report-btn' data-id='"+data["id_po_detail"]+"' data-customer='"+data["nama_customer"]+"' data-cabang='"+data["daerah"]+"'><i class='fa fa-eye'></i> View Report</a> &nbsp;<a href=\"<?php echo $BaseUrl; ?>/hapus.php?poids="+data["id_po"]+"&edit="+data["id_po_detail"]+"&token=<?php echo $token; ?>\" data-toggle=\"tooltip\" class=\"btn btn btn-sm btn-flat bg-red\" onClick=\"return confirm('Apakah Anda yakin menghapus Data ini ?')\"><i class=\"fa fa-trash-o\"></i> Hapus</a>";
                    }
                    return btn;
                  } 
                }
            ],
            "order": [[ 0, "asc" ]],
            "iDisplayLength": 25
        });

        $('#tabel-forecast tbody').on( 'click', 'button', function () {

            var hapusid = $(this).closest("tr").find('.hapus_id_value').val();

            swal({
                title: "Apakah Anda yakin menghapus data ini ?",
                text: "Setelah dihapus, Data tidak bisa dipulihkan kembali !",
                icon: "warning",
                buttons: true,
                dangerMode: true,
            }).then((willDelete) => {
                if (willDelete) {
                    swal({
                        text: "Masukkan Password Anda :",
                        content: { 
                            element: "input",
                            attributes: {
                              placeholder: "Kosongkan jika tidak ingin menghapus",
                            },
                        },
                        buttons: "OK"
                    }).then((value) => {
                        if (!value) throw null;
                        value = document.querySelector(".swal-content__input").value;
                        $.ajax({
                            type : "POST",
                            url : "<?php echo $BaseUrl; ?>/hapus.php?po=true",
                            data : {
                                "hapus_btn_set":1,
                                "hapus_id":hapusid,
                                "value_pass":value
                            },
                            success: function(data) {
                                if(data === 'sukses'){
                                    swal("Data berhasil dihapus", {
                                        icon : "success",
                                    }).then((result) => {
                                        location.reload();
                                    });
                                } else if (data === 'gagalpo') {
                                    swal("Data gagal dihapus, Anda harus menghapus BPB terlebih dahulu", {
                                        icon : "error",
                                    }).then((result) => {
                                        location.reload();
                                    });
                                } else {
                                    swal("Data gagal dihapus, password yang Anda masukkan salah", {
                                        icon : "error",
                                    }).then((result) => {
                                        location.reload();
                                    });
                                }
                            }

                        });
                    });
                }
            });
        });

        // Inisialisasi select2 multiple untuk modal download - USER
        $('#user_created_download').select2({
            placeholder: "-- Pilih User --",
            allowClear: true,
            dropdownParent: $('#modalDownloadUser'),
            width: '100%'
        });

        // Inisialisasi select2 multiple untuk modal download - DAERAH
        $('#daerah_download').select2({
            placeholder: "-- Pilih Daerah --",
            allowClear: true,
            dropdownParent: $('#modalDownloadUser'),
            width: '100%'
        });

    });
</script>

<script>
    $(document).ready(function(){
        $("#btn-search").click(function(){
            $(this).html("PENCARIAN...").attr("disabled", "disabled");
            
            $.ajax({
                url: '<?php echo $BaseUrl; ?>/search_po.php',
                type: 'POST',
                data: {
                    keyword1: $("#keyword1").val(),
                    keyword2: $("#keyword2").val(),
                    keyword3: $("#keyword3").val()
                    },
                dataType: "json",
                beforeSend: function(e) {
                    if(e && e.overrideMimeType) {
                        e.overrideMimeType("application/json;charset=UTF-8");
                    }
                },
                success: function(response){
                    $("#btn-search").html("CARI").removeAttr("disabled");
                    $("#view").html(response.hasil);
                },
                error: function (xhr, ajaxOptions, thrownError) {
                    alert(xhr.responseText);
                }
            });
        });
    });
</script>


<script>
    $(document).ready(function() {

        $("#daerah").change(function() {

            var tujuan = $("#tujuan").val();
            
            if(tujuan == "GUDANG") {
                $("#gudang").html('<label>Customer</label>\
                            <select id="satuan" name="customer" id="toko" class="form-control" required>\
                                <option value="0">GUDANG</option>\
                            </select>\
                        </div>');
            } else {

                $('#toko').after('<span class="loading"></span>');
                $('#toko').load('act_toko.php?daerah=' + $(this).val(),function(responseTxt,statusTxt,xhr)
                {
                if(statusTxt=="success")
                    $('.loading').remove();
                });
                return false;
                }
        });

        $("#tujuan").change(function() {
            
            if($(this).val() == "GUDANG") {
                $("#gudang").html('<label>Customer</label>\
                            <select name="customer" id="toko" class="form-control" required>\
                                <option value="0">GUDANG</option>\
                            </select>\
                        </div>');
            } else {

                var daerah = $("#daerah").val();
                $('#toko').after('<span class="loading"></span>');
                $('#toko').load('act_toko.php?daerah=' + daerah,function(responseTxt,statusTxt,xhr)
                {
                if(statusTxt=="success")
                    $('.loading').remove();
                });
                return false;
                }
        });
    });
</script>

<script>

    // Function to show the overlay (loader)
    function showLoader() {
        document.getElementById('overlay').style.display = 'block';
    }

    // Function to hide the overlay (loader)
    function hideLoader() {
        document.getElementById('overlay').style.display = 'none';
    }

    // Function to handle confirmation before download - MODIFIED
    function confirmDownload() {
        // Reset form
        $('#formDownloadUser')[0].reset();
        $('#user_created_download').val(null).trigger('change');
        $('#all_user').prop('checked', false);
        $('#user_created_download').prop('disabled', false).attr('required', 'required');
        
        // Reset filter daerah
        $('#daerah_download').val(null).trigger('change');
        $('#all_daerah').prop('checked', false);
        $('#daerah_download').prop('disabled', false).attr('required', 'required');
        
        // Show modal instead of confirm
        $('#modalDownloadUser').modal('show');
    }

    // Handle checkbox "Download semua user"
    $(document).on('change', '#all_user', function() {
        if($(this).is(':checked')) {
            $('#user_created_download').prop('disabled', true).removeAttr('required');
        } else {
            $('#user_created_download').prop('disabled', false).attr('required', 'required');
        }
    });

    // Handle checkbox "Download semua daerah"
    $(document).on('change', '#all_daerah', function() {
        if($(this).is(':checked')) {
            $('#daerah_download').prop('disabled', true).removeAttr('required');
        } else {
            $('#daerah_download').prop('disabled', false).attr('required', 'required');
        }
    });

    // Handle submit form download - pakai fetch + blob
    $(document).on('submit', '#formDownloadUser', function(e) {
        e.preventDefault();
        
        var form = $(this);
        var allUser = $('#all_user').is(':checked');
        var selectedUsers = $('#user_created_download').val();
        var allDaerah = $('#all_daerah').is(':checked');
        var selectedDaerah = $('#daerah_download').val();
        
        // Validasi daerah
        if(!allDaerah && (!selectedDaerah || selectedDaerah.length === 0)) {
            swal({
                title: "Peringatan",
                text: "Silakan pilih minimal satu daerah atau centang 'Download semua daerah'",
                icon: "warning"
            });
            return false;
        }
        
        // Validasi user
        if(!allUser && (!selectedUsers || selectedUsers.length === 0)) {
            swal({
                title: "Peringatan",
                text: "Silakan pilih minimal satu user atau centang 'Download semua user'",
                icon: "warning"
            });
            return false;
        }
        
        // Show loader
        showLoader();
        
        // Hide modal
        $('#modalDownloadUser').modal('hide');
        
        // Build URL dengan parameter user
        var baseUrl = form.attr('action');
        var params = form.serialize();
        
        // Jika all_user dicentang, tambahkan parameter
        if(allUser) {
            params += '&all_user=1';
        }
        
        // Jika all_daerah dicentang, tambahkan parameter
        if(allDaerah) {
            params += '&all_daerah=1';
        }
        
        var fullUrl = baseUrl + '?' + params;
        
        // Fetch file lalu trigger download - loader hilang bersamaan dengan file terdownload
        fetch(fullUrl)
            .then(response => {
                if(!response.ok) throw new Error('Network response was not ok');
                return response.blob();
            })
            .then(blob => {
                // Buat object URL
                const downloadUrl = window.URL.createObjectURL(blob);
                
                // Buat link dan trigger download
                const link = document.createElement('a');
                link.href = downloadUrl;
                link.download = 'Master PO Detail <?php echo $data['bln_forecast'].' '.$data['thn_forecast']; ?>.xlsx';
                document.body.appendChild(link);
                link.click();
                document.body.removeChild(link);
                
                // Bersihkan object URL
                setTimeout(function() {
                    window.URL.revokeObjectURL(downloadUrl);
                }, 100);
                
                // Hide loader TEPAT setelah file selesai di-fetch & download dimulai
                hideLoader();
            })
            .catch(error => {
                console.error('Download failed:', error);
                hideLoader();
                swal({
                    title: "Gagal Download",
                    text: "Terjadi kesalahan saat mengunduh file. Silakan coba lagi.",
                    icon: "error"
                });
            });
    });

    // Function to handle confirmation before download
    function confirmDownloadKwalitas() {
        var isConfirmed = window.confirm("Apakah Anda yakin Tarik Data Master PO Kwalitas ?");
        
        if (isConfirmed) {
            downloadFileKwalitas();
        } else {
            console.log("Download dibatalkan.");
        }
    }

    // Function to trigger the download and handle the overlay
    function downloadFileKwalitas() {
        showLoader();

        const url = '<?php echo $BaseUrl.'/models/export-report-customer-kwalitas.php?bln='.$data['bln_forecast'].'&thn='.$data['thn_forecast'].''; ?>';

        fetch(url)
            .then(response => response.blob())
            .then(blob => {
                const downloadUrl = window.URL.createObjectURL(blob);
                const link = document.createElement('a');
                link.href = downloadUrl;
                link.download = 'report_customer_kwalitas.csv';
                link.click();
                hideLoader();
            })
            .catch(error => {
                console.error('Download failed:', error);
                hideLoader();
            });
    }

    // Master PO
    function confirmDownloadMaster() {
        var isConfirmed = window.confirm("Apakah Anda yakin Tarik Data Master PO ?");
        
        if (isConfirmed) {
            downloadFileMaster();
        } else {
            console.log("Download dibatalkan.");
        }
    }

    // Function to trigger the download and handle the overlay
    function downloadFileMaster() {
        showLoader();

        const url = '<?php echo $BaseUrl.'/models/export-report-customer.php?bln='.$data['bln_forecast'].'&thn='.$data['thn_forecast'].''; ?>';

        fetch(url)
            .then(response => response.blob())
            .then(blob => {
                const downloadUrl = window.URL.createObjectURL(blob);
                const link = document.createElement('a');
                link.href = downloadUrl;
                link.download = 'report_customer_master_po.csv';
                link.click();
                hideLoader();
            })
            .catch(error => {
                console.error('Download failed:', error);
                hideLoader();
            });
    }

</script>

<script>
    $(document).ready(function() {
        // Awalnya sembunyikan form CSA / NON CSA
        $('#csa-section').hide();

        // Deteksi perubahan pada dropdown "Tujuan"
        $('#tujuan').change(function() {
            var tujuan = $(this).val();
            
            // Jika "GUDANG" dipilih, tampilkan dropdown CSA / NON CSA
            if (tujuan == "GUDANG") {
                $('#csa-section').show();
            } else {
                // Jika selain "GUDANG", sembunyikan dropdown CSA / NON CSA
                $('#csa-section').hide();
            }
        });
    });
</script>

<script>
    const formatRupiah = (money) => {
        return new Intl.NumberFormat('id-ID',
            ('en-IN', { maximumSignificantDigits: 8 })
        ).format(money);
    }
    
    $(document).on('click', '.view-report-btn', function() {
        var poDetailId = $(this).data('id');
        var customerName = $(this).data('customer');
        var cabangName = $(this).data('cabang');

        $('#customerName').text(customerName);
        $('#cabangName').text(cabangName);

        $.ajax({
            url: "<?php echo $BaseUrl; ?>/get_report_customer_detail.php",
            type: "POST",
            data: { id_po_detail: poDetailId },
            dataType: "json",
            success: function(response) {
                var tbody = '';
                var totalPo = 0;
                var totalRealisasi = 0;

                if(response.length > 0) {
                    response.forEach(function(row) {
                        const po = parseFloat(row.po_dus) || 0;
                        const realisasi = parseFloat(row.realisasi_dus) || 0;

                        totalPo += po;
                        totalRealisasi += realisasi;

                        tbody += `
                            <tr>
                                <td>${row.ukuran}</td>
                                <td>${formatRupiah(po)}</td>
                                <td>${formatRupiah(realisasi)}</td>
                            </tr>
                        `;
                    });
                } else {
                    tbody = "<tr><td colspan='3' class='text-center'>Tidak ada data.</td></tr>";
                }

                $('#tableReport tbody').html(tbody);
                $('#totalPO').text(formatRupiah(totalPo));
                $('#totalRealisasi').text(formatRupiah(totalRealisasi));

                $('#reportModal').modal('show');
            },
            error: function() {
                alert("Gagal mengambil data.");
            }
        });
    });
</script>