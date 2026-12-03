<?php

    include "config.php";
    
    // Cek apakah variabel $keyword tersedia
    // Artinya cek apakah user telah mengklik tombol search atau belum
    // variabel $keyword ini berasal dari file search.php,
    // dimana isinya adalah apa yang diinput oleh user pada textbox pencarian

    if(!empty($keyword1) || !empty($keyword2) || !empty($keyword3)){ 
        
      $param1 = '%'.$keyword1.'%';
      $param2 =  $keyword2;
      $param3 =  $keyword3;

      $fltr = "";
      if(!empty($param1)){ $fltr.=" AND thn_forecast LIKE '".$param1."'"; }
      if(!empty($param2)){ $fltr.=" AND bln_forecast = '".$param2."'"; }
      if(!empty($param3)){ $fltr.=" AND user_created = '".$param3."'"; }
      if($_SESSION['role'] == 'USER'){ $fltr.=" AND user_created='".$_SESSION['userapp']."'"; }

          echo '
            <link rel="stylesheet" href="'.$BaseUrl.'/themes/bower_components/datatables.net-bs/css/dataTables.bootstrap.min.css">
            <script src="'.$BaseUrl.'/themes/bower_components/datatables.net/js/jquery.dataTables.min.js"></script>
            <script src="'.$BaseUrl.'/themes/bower_components/datatables.net-bs/js/dataTables.bootstrap.min.js"></script>
            <table id="table_id" class="table table-condensed table-striped table-responsive table-bordered">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Bulan</th>
                        <th>Tahun</th>
                        <th>User</th>
                        <th>Created</th>
                        <th>Updated</th>
                        <th>Detail</th>
                        <th>Delete</th>
                    </tr>
                </thead>
            <tbody>';

            $query = mysqli_query($con,"SELECT * FROM tbl_forecast WHERE 1=1 $fltr GROUP BY bln_forecast, thn_forecast, user_created ASC");
            if(mysqli_num_rows($query) > 0) {
            $no = 1;
            while($data=mysqli_fetch_array($query))
            {
            
            echo '
            <tr>
                <td style="text-align:left;">'.$no++.'</td>
                <td style="text-align:left;">'.$data["bln_forecast"].'</td>
                <td style="text-align:left;">'.$data["thn_forecast"].'</td>
                <td style="text-align:left;">'.$data["user_created"].'</td>
                <td style="text-align:left;">'.$data["created_at"].'</td>
                <td style="text-align:left;">'.$data["updated_at"].'</td>';

                echo '
                    <td style="text-align:center;">
                        <a href="forecast&detail='.$data['id_forecast'].'&token='.$token.'.php" data-toggle="tooltip" data-placement="top" title="Panggil" class="btn btn-sm btn-flat bg-blue"><i class="fa fa-eye"></i> Detail</a>
                    </td>                    
                    <td style="text-align:center;">
                        <input type="hidden" class="hapus_id_value" value="'.$data['id_forecast'].'">
                        <button id="'.$data['id_forecast'].'" class="hapus_btn_ajax btn btn-sm btn-flat bg-red"><i class="fa fa-trash"></i> Hapus</button>
                    </td>';

                echo '
            </tr>';
            }
            } else {
            echo "<tr><td colspan='8'>Tidak ada hasil </td></tr>";
            }
          echo '
          </tbody>
        </table>';

    } else { 

        echo '
          
            <table id="tabel-forecast" class="table table-condensed table-striped table-bordered nowrap">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Bulan</th>
                        <th>Tahun</th>
                        <th>User</th>
                        <th>Created</th>
                        <th>Updated</th>
                        <th>Detail</th>
                        <th>Delete</th>
                    </tr>
                </thead>
            </table>
          ';
    }

    ?>

    <script>
        $(document).ready( function () {
            $('#table_id').DataTable({
              order: [],
              columnDefs: [{orderable: false, targets: 'no-sort'}],
              bSort: false,
              "scrollX": false,
              "autoWidth"   : true,
              "searching" : false,
              "lengthChange": false,
            });
        });
    </script>

    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
    <script>
        $(document).ready(function() {
            $(".hapus_btn_ajax").click(function(e) {

                e.preventDefault();
                // coninvoicele.log("Hello");

                var hapusid = $(this).closest("tr").find('.hapus_id_value').val();
                // coninvoicele.log(deleteid);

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
                                url : "<?php echo $BaseUrl; ?>/hapus.php?forecast=true",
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