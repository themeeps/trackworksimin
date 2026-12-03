<?php
if (!defined('website')) {include("index.php");die();}
?>

<div class="content-wrapper">
    <section class="content-header">
        <h1>Data Master Realisasi<small><?php echo $subtitle; ?></small></h1>
        <ol class="breadcrumb">
            <li><a href="#"><i class="fa fa-book"></i> Master Realisasi</a></li>
            <li class="active">Daftar</li>
        </ol>
    </section>

    <section class="content">
        <table cellspacing="5" cellpadding="5" border="0">
            <tbody>
                <tr>
                    <td>
                        <select name="bulan" class="form-control select2" id="keyword2" style="width:150px">
                            <option value="">-- Pilih Bulan --</option>
                            <option value="Januari">Januari</option>
                            <option value="Februari">Februari</option>
                            <option value="Maret">Maret</option>
                            <option value="April">April</option>
                            <option value="Mei">Mei</option>
                            <option value="Juni">Juni</option>
                            <option value="Juli">Juli</option>
                            <option value="Agustus">Agustus</option>
                            <option value="September">September</option>
                            <option value="Oktober">Oktober</option>
                            <option value="November">November</option>
                            <option value="Desember">Desember</option>
                        </select>
                    </td>
                    <td>&nbsp;</td>
                    <td><input type="text" id="keyword1" class='form-control datepickerthn' placeholder="Tahun" autocomplete="off"></td>
                    <td>&nbsp;</td>
                    <td>
                        <select name="admin" class="form-control select2" id="keyword3" style="width:150px">
                            <option value="">-- Pilih Admin --</option>
                            <?php
                            $SQLUser = mysqli_query($con,"SELECT * FROM tbl_users ORDER BY fullname ASC");
                            if($_SESSION['role'] == 'USER') {
                                echo '<option value="'.$_SESSION['userapp'].'"> '.$_SESSION['fullname'].'</option>';
                            } else {
                                while($dUser = mysqli_fetch_array($SQLUser)){
                                    echo '<option value="'.$dUser['username'].'"> '.$dUser['fullname'].'</option>';
                                }
                            }
                            ?>
                        </select>
                    </td>
                    <td>&nbsp;</td>
                    <td><button id="btn-search" class="filter-button btn btn-primary" type="button"><i class="fa fa-search"></i> CARI</button></td>
                    <td>&nbsp;</td>
                    <td>&nbsp;</td>
                    <td><button class="btn btn-success" type="button" data-toggle="modal" data-target="#tambah-master"><i class="fa fa-file-excel-o"></i> Download Realisasi All</button></td>
                </tr>
            </tbody>
        </table>
        <br>

        <!-- VIEW -->
        <div class="box box-success">
            <div class="box-body">
                <div class="table-nowrap">
                    <div class="overflow-auto">
                        <div id="view">
                            <?php include "view_po.php"; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="callout callout-info">
            <p>Data teratas adalah data po terakhir, jadi data diurutkan berdasarkan data po yang terakhir mengisi.</p>
        </div>
    </section>
</div>


<div class="modal fade" id="tambah-master">
	<div class="modal-dialog modal-md">
		<div class="modal-content">
  			<div class="modal-header">
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
      			<span aria-hidden="true">&times;</span></button>
    			<h4 class="modal-title"><i class="fa fa-edit"></i> Download Realisasi All</h4>
  			</div>
			<div class="modal-body">
                <form role="form" action="<?php echo $BaseUrl.'/models/export-report.php'; ?>" method="POST" enctype="multipart/form-data">	
                    <div class="box-body">
                        <div class="row">
                            <div class="col-md-12" style="margin-bottom:10px" >
                                <label for="exampleInputEmail1">Bulan</label>
                                <select name="bln" class="form-control select2" style="width:100%" required>
                                    <option value="">-- Pilih Bulan --</option>
                                    <option value="Januari">Januari</option>
                                    <option value="Februari">Februari</option>
                                    <option value="Maret">Maret</option>
                                    <option value="April">April</option>
                                    <option value="Mei">Mei</option>
                                    <option value="Juni">Juni</option>
                                    <option value="Juli">Juli</option>
                                    <option value="Agustus">Agustus</option>
                                    <option value="September">September</option>
                                    <option value="Oktober">Oktober</option>
                                    <option value="November">November</option>
                                    <option value="Desember">Desember</option>
                                </select>
                            </div>

                            <div class="col-md-12" style="margin-bottom:10px" >
                                <label for="exampleInputEmail1">Tahun</label>
                                <input type="text" name="thn" class='form-control datepickerthn' placeholder="Tahun" autocomplete="off">
                            </div>
                        </div>
                    </div>
                    <div class="box-footer">
                        <button type="submit" name="generate" class="btn btn-md btn-danger"><i class="fa fa-refresh"></i> Tarik Data</button>
                    </div>
                </form>
  			</div>
		</div>
		<!-- /.modal-content -->
	</div>
	<!-- /.modal-dialog -->
</div>
<!-- /.modal -->

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
<script type="text/javascript">
    $(document).ready(function() { 
        
        // initiate dataTables plugin
        $('#tabel-po').DataTable( {
            "bAutoWidth": true,
            "ordering": false,
            "searching": false,
            "processing":true,
            "serverSide": true,
            'serverMethod': 'post',
            "ajax": {'url':'<?php echo $BaseUrl; ?>/forecast_data.php'},
            "columns": [ 
                { data: "no", "width": '3%', "className": 'left',"bSearchable": true },
                { data: "bln", "width": '10%', "className": 'left' },
                { data: "thn", "width": '10%', "className": 'left' },
                { data: "user", "width": '10%', "className": 'left' },
                { data: "dibuat", "width": '10%', "className": 'left' },
                { data: "diubah", "width": '10%', "className": 'left' },
                {
                  data: "id_forecast_detail", "data": null, "orderable": true, "searchable": false, "width": '5%', "className": 'center',
                  "render": function(data, type, row) {
                    
                    var btn = "<a href=\"po&edit="+data["id_forecast_edit"]+"&token=<?php echo $token; ?>.php\" data-toggle=\"tooltip\" data-placement=\"top\" title=\"Panggil\" class=\"btn btn-sm btn-flat bg-blue\"><i class=\"fa fa-edit\"></i> Realisasi</a>";
                    return btn;
                  } 
                }
            ],
            "order": [[ 2, "desc" ]],
            "iDisplayLength": 20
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
