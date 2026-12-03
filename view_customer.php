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
                        <th>Add/Edit</th>
                    </tr>
                </thead>
            <tbody>';

            $query = mysqli_query($con,"SELECT a.id_po_detail,a.id_po,a.id_forecast,a.id_customer,a.bln_po,a.thn_po,a.nama_customer,a.tujuan,a.user_created, a.nama_cabang,IFNULL(b.jmlForecast,'0') AS jmlForecast,IFNULL(b.jmlPo,'0') AS jmlPo,
IFNULL(b.tot+b.tots,'0') AS jml_real,
IFNULL(b.jmlPo-(b.tot+b.tots),'0') AS jml_out FROM (
SELECT a.id_po_detail,a.id_po,a.id_forecast,a.id_customer,a.bln_po,a.thn_po,a.nama_customer,a.tujuan,a.user_created, b.nama_cabang
FROM tbl_po_detail a, tbl_cabang b WHERE a.daerah = b.kode_cabang AND a.user_created='$user' AND a.bln_po = '$bln' AND a.thn_po = '$thn' 
AND a.id_forecast = '$kode'
) AS a LEFT JOIN (
SELECT a.id_po_detail,a.jmlForecast, b.jmlPo, c.tot, p.tots FROM (
SELECT SUM(jml_forecast) AS jmlForecast, id_po_detail FROM tbl_po_transaksi GROUP BY id_po_detail
) AS a LEFT JOIN (
SELECT SUM(jml_po) AS jmlPo, id_po_detail FROM tbl_po_transaksi_detail GROUP BY id_po_detail
) AS b ON a.id_po_detail = b.id_po_detail LEFT JOIN (
SELECT IFNULL(SUM(b.exp),'0') AS tots,a.id_po_detail, b.motif FROM tbl_po_transaksi a LEFT JOIN tbl_po_realisasi b ON a.motif = b.motif AND a.warna = b.warna 
AND a.kwalitas = 'Exp' AND a.plant = b.plant AND a.id_po_detail = b.id_po_detail GROUP BY a.id_po_detail
) AS p ON a.id_po_detail = p.id_po_detail LEFT JOIN (
SELECT IFNULL(SUM(b.eco),'0') AS tot,a.id_po_detail, b.motif FROM tbl_po_transaksi a LEFT JOIN tbl_po_realisasi b ON a.motif = b.motif AND a.warna = b.warna 
AND a.kwalitas = 'Eco' AND a.plant = b.plant AND a.id_po_detail = b.id_po_detail GROUP BY a.id_po_detail
) AS c ON a.id_po_detail = c.id_po_detail) AS b ON a.id_po_detail = b.id_po_detail GROUP BY a.id_po_detail");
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
                        <a href="po&edit='.$data['id_forecast'].'&token='.$token.'.php" data-toggle="tooltip" data-placement="top" class="btn btn-sm btn-flat bg-blue"><i class="fa fa-edit"></i> Master PO</a>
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
          
            <table id="tabel-po" class="table table-condensed table-striped table-bordered nowrap">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Customer</th>
                        <th>Daerah</th>
                        <th>Tujuan</th>
                        <th>Forecast</th>
                        <th>PO</th>
                        <th>Realisasi</th>
                        <th>Outstanding</th>
                        <th>Add</th>
                        <th>Edit / Del</th>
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