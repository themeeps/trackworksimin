<?php
if (!defined('website')) {include("index.php");die();}

$kode = mysqli_real_escape_string($con,$_GET["edit"]);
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
  		<h1>Data Report Outstanding Per Plant Customer <small><?php echo $subtitle; ?></small></h1>
		<ol class="breadcrumb">
			<li><a href="#"><i class="fa fa-book"></i> Report Outstanding Per Plant Customer</a></li>
			<li class="active">Input</li>
  		</ol>
	</section>

	<section class="content">
        <div class="row">
            <div class="col-md-6">
                <input type="hidden" value="<?php echo $kode; ?>" id="kodeId" name="kodeId">
                <input type="hidden" value="<?php echo $data['user_created']; ?>" id="userapp" name="userapp">
                <p><a href="outplant.php" class="btn btn-lg btn-block btn-flat btn-warning"><i class="fa fa-backward"></i> Kembali</a></p>
            </div>
            <div class="col-md-6">
                <p>
                    <a href="javascript:void(0);" 
                    class="btn btn-lg btn-block btn-flat btn-success"
                    data-toggle="modal" data-target="#tambah-master">
                    <i class="fa fa-refresh"></i> Download
                    </a>
                </p>
            </div>
        </div>

        <!-- VIEW -->
        <div class="box box-success">
            <div class="box-body">
                <div class="table-nowrap">
                    <div class="overflow-auto">
                        <div id="view">
                            <?php include "view_customer_outstanding.php"; ?>
                        </div>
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
                <form id="downloadForm" role="form" method="POST" enctype="multipart/form-data">
                    <div class="box-body">
                        <div class="row">
                            <div class="col-md-6" style="margin-bottom:10px">
                                <label for="exampleInputEmail1">Tahun</label>
                                <input type="hidden" name="id_forecast" value="<?php echo $kode; ?>">
                                <input type="hidden" name="usr" value="<?php echo $data['user_created']; ?>">
                                <input type="text" name="thn" class='form-control' value="<?php echo $data['thn_forecast']; ?>" autocomplete="off" readonly>
                            </div>
                            <div class="col-md-6" style="margin-bottom:10px">
                                <label for="exampleInputEmail1">Bulan</label>
                                <input type="text" name="bln" class='form-control' value="<?php echo $data['bln_forecast']; ?>" autocomplete="off" readonly>
                            </div>
                            <div class="col-md-12" style="margin-bottom:10px">
                                <label for="exampleInputEmail1">Gudang / BLK</label>
                                <select name="customer[]" id="customer" class="form-control select2" multiple style="width:100%">
                                    <?php
                                    echo '<option value="">-- Pilih Gudang / BLK --</option>';
                                    $cabangs = $database->tampilBlkGudang($con,$data['user_created'],$data['bln_forecast'],$data['thn_forecast'],$data['id_forecast']);
                                    foreach($cabangs as $cabang) {
                                        echo '<option value="'.$cabang['id_po_detail'].'-'.$cabang['daerah'].'">'.strtoupper($cabang['nama_customer']).' - '.strtoupper($cabang['nama_cabang']).'</option>';
                                    }
                                    ?>
                                </select>
                            </div>
                            <div class="col-md-12" style="margin-bottom:10px">
                                <label for="exampleInputEmail1">Filter By</label>
                                <select id="outstandingFilter" name="outstandingFilter" class="form-control" style="width: 100%;">
                                    <option value="all">All</option>
                                    <option value="less0">&lt; 0</option>
                                    <option value="more0">&gt; 0</option>
                                    <option value="more40">&gt;= 40</option>
                                    <option value="less100">&lt; 100</option>
                                    <option value="more95">&gt; 95</option>
                                    <option value="more100">&gt; 100</option>
                                    <option value="equal0">= 0</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="box-footer">
                        <button type="button" onclick="submitForm()" class="btn btn-md btn-danger"><i class="fa fa-edit"></i> Simpan</button>
                    </div>
                </form>
  			</div>
		</div>
		<!-- /.modal-content -->
	</div>
	<!-- /.modal-dialog -->
</div>
<!-- /.modal -->

<!-- Full-page overlay for loading spinner -->
<div id="overlay" style="display: none;">
    <div id="loader">
        <i class="fa fa-spinner fa-spin"></i> Sabar ya SIMIN lagi proses download ...
    </div>
</div>

<!-- Hidden iframe to trigger the download -->
<iframe id="downloadFrame" style="display: none;" src="" width="0" height="0"></iframe>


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
            'serverMethod': 'post',
            "ajax": {'url':'<?php echo $BaseUrl; ?>/customer_data_outstanding.php?edit='+kodeId+'&userapp='+userapp+''},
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
                        if(data['outstanding'] > 0) 
                            var outstanding = "<b style='color:white;width:50px' class='btn btn-danger btn-xs'>"+data["outstanding"]+"</b>";
                        else 
                            var outstanding = ""+data["outstanding"]+"";
    
                            return outstanding;
                    }
                },
                {
                  data: "id_po", "data": null, "orderable": true, "searchable": false, "width": '5%', "className": 'center',
                  "render": function(data, type, row) {
                    
                    var btn = "<a href=\"outplant&tambahpo="+data["id_po"]+"&cust="+data["id_po_detail"]+"&token=<?php echo $token; ?>.php\" data-toggle=\"tooltip\" data-placement=\"top\" title=\"Panggil\" class=\"btn btn-sm btn-flat bg-blue\"><i class=\"fa fa-plus\"></i> Detail</a>";
                    return btn;
                  } 
                }
            ],
            "order": [[ 0, "asc" ]],
            "iDisplayLength": 25
        });

        $('#tabel-forecast tbody').on( 'click', 'button', function () {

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

    });
</script>

<script>
    $(document).ready(function(){
        $("#btn-search").click(function(){ // Ketika tombol simpan di klik
            // Ubah text tombol search menjadi SEARCHING... 
            // Dan tambahkan atribut disable pada tombol nya agar tidak bisa diklik lagi
            $(this).html("PENCARIAN...").attr("disabled", "disabled");
            
            $.ajax({
                url: '<?php echo $BaseUrl; ?>/search_po.php', // File tujuan
                type: 'POST', // Tentukan type nya POST atau GET
                data: {
                    keyword1: $("#keyword1").val(),
                    keyword2: $("#keyword2").val(),
                    keyword3: $("#keyword3").val()
                    }, // Set data yang akan dikirim
                dataType: "json",
                beforeSend: function(e) {
                    if(e && e.overrideMimeType) {
                        e.overrideMimeType("application/json;charset=UTF-8");
                    }
                },
                success: function(response){ // Ketika proses pengiriman berhasil
                    // Ubah kembali text button search menjadi SEARCH
                    // Dan hapus atribut disabled untuk meng-enable kembali button search nya
                    $("#btn-search").html("CARI").removeAttr("disabled");
                    
                    // Ganti isi dari div view dengan view yang diambil dari search.php
                    $("#view").html(response.hasil);
                },
                error: function (xhr, ajaxOptions, thrownError) { // Ketika terjadi error
                    alert(xhr.responseText); // munculkan alert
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
                $("#toko").html('<div class="col-md-12" style="margin-bottom:10px">\
                            <label>Satuan</label>\
                            <select id="satuan" name="satuan" class="form-control" required>\
                                <option value="GUDANG">GUDANG</option>\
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
                $("#toko").html('<div class="col-md-12" style="margin-bottom:10px">\
                            <label>Satuan</label>\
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

    // Function to handle confirmation before download
    function confirmDownload() {
        var isConfirmed = window.confirm("Apakah Anda yakin Download Report per Area ?");
        
        if (isConfirmed) {
            // Proceed with the download if confirmed
            submitForm();
        } else {
            console.log("Download dibatalkan.");
        }
    }

    // Function to submit the form and handle the download with loader
    function submitForm() {
        // Show the loader (overlay)
        showLoader();

        // Create a FormData object from the form
        var formData = new FormData(document.getElementById('downloadForm'));

        // Verify that 'daerah[]' is being sent as an array
        var customer = formData.getAll('customer[]');
        console.log('Daerah array:', customer);  // Log the daerah array for verification

        // URL to send the POST request to (action URL of the form)
        const url = '<?php echo $BaseUrl.'/models/export-outstanding.php'; ?>';

        // Fetch the file from the server using POST
        fetch(url, {
            method: 'POST',
            body: formData  // Send the form data to the server
        })
        .then(response => response.blob())  // Get the file as a Blob
        .then(blob => {
            // Create an object URL for the Blob
            const downloadUrl = window.URL.createObjectURL(blob);

            // Create a link element to trigger the download
            const link = document.createElement('a');
            link.href = downloadUrl;
            link.download = 'Outstanding Per Plant.xls';  // Set the file name

            // Programmatically click the link to start the download
            link.click();

            // Hide the loader (overlay) after the download has started
            hideLoader();
        })
        .catch(error => {
            console.error('Download failed:', error);
            hideLoader();  // Hide the loader in case of an error
        });
    }
</script>
