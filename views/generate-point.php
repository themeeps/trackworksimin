<?php
if (!defined('website')) {include("index.php");die();}
?>

<div class="content-wrapper">
	<section class="content-header">
  		<h1>Generate Point <small><?php echo $subtitle; ?></small></h1>
		<ol class="breadcrumb">
			<li><a href="#"><i class="fa fa-book"></i> Barang</a></li>
			<li class="active">Generate Point</li>
  		</ol>
	</section>

	<section class="content">
		<div class="box box-success">		
            <form role="form" id="generate-point-form" action="" method="POST" enctype="multipart/form-data">
				<div class="box-body">
                    <div class="form-group">
                        <label>Bulan</label>
                        <select name="bln" class="form-control select2" style="width:100%" required>
                            <option value="">-- Pilih Bulan --</option>
                            <option value="1">Januari</option>
                            <option value="2">Februari</option>
                            <option value="3">Maret</option>
                            <option value="4">April</option>
                            <option value="5">Mei</option>
                            <option value="6">Juni</option>
                            <option value="7">Juli</option>
                            <option value="8">Agustus</option>
                            <option value="9">September</option>
                            <option value="10">Oktober</option>
                            <option value="11">November</option>
                            <option value="12">Desember</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Tahun</label>
                        <input type="text" name="thn" class="form-control datepickerthn" placeholder="Tahun" autocomplete="off">
                    </div>
				</div>
				<div class="box-footer">
                    <button type="submit" name="generate-point" class="btn btn-md btn-danger"><i class="fa fa-refresh"></i> Generate</button>
				</div>
			</form>
        </div>
    </section>
</div>


<!-- Overlay and Loader -->
<div id="overlay" style="display: none;">
    <div id="loader">
        <img src="https://i.gifer.com/ZZ5H.gif" alt="Loading..." /> <!-- You can use any loader image -->
        <p>Please wait...</p>
    </div>
</div>


<script>
    $(document).ready(function() {
        // Initialize select2 for months
        $(".select2").select2();

        // Handle form submission
        $('#generate-point-form').submit(function(e) {
            e.preventDefault(); // Prevent the default form submission

            // Validate year input (ensure it's a valid year)
            var year = $('#thn').val();
            if (year < 1900 || year > 2100) {
                swal("Error", "Please enter a valid year between 1900 and 2100.", "error");
                return;
            }

            // Show the overlay and loader (if any)
            $('#overlay').fadeIn();

            // Perform AJAX request
            $.ajax({
                url: '<?php echo $BaseUrl; ?>/models/point-simpan.php', // The form action URL
                type: 'POST',
                data: new FormData(this),
                processData: false,
                contentType: false,
                success: function(response) {
                    // Parse JSON response from server
                    var data = JSON.parse(response);

                    // Hide the loader after the process is complete
                    $('#overlay').fadeOut();

                    // Check if the response indicates success
                    if (data.success) {
                        swal({
                            title: "Berhasil",
                            text: data.message,
                            icon: "success",
                            buttons: ["Tutup", "Ok"],
                            dangerMode: false
                        }).then((result) => {
                            if (result) {
                                // Perform any action on button click, e.g., navigate, update UI
                                location.reload();
                            }
                        });
                    } else {
                        // Handle error response from server
                        swal({
                            title: "Gagal",
                            text: data.message || "Terjadi kesalahan saat menghitung point.",
                            icon: "error",
                            buttons: true,
                            dangerMode: true
                        });
                    }
                },
                error: function(xhr, status, error) {
                    // Hide the loader if there's an error
                    $('#overlay').fadeOut();
                    
                    // Show an error message
                    swal({
                        title: "Error",
                        text: "Terjadi kesalahan saat menghitung point: " + error,
                        icon: "error",
                        buttons: true,
                        dangerMode: true
                    });
                }
            });
        });
    });
</script>

