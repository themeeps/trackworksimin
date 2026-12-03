<?php if (!defined('website')) { include("index.php"); die(); } ?>

<?php
// Hapus data berdasarkan bulan & tahun dari form hapus
if(isset($_POST['hapus-stok'])) {
    $bulan_hapus = mysqli_real_escape_string($con, $_POST['bulan_hapus']);
    $tahun_hapus = (int) mysqli_real_escape_string($con, $_POST['tahun_hapus']);
    
    // Konversi bulan teks ke angka
    $bulan_list = ['Januari'=>1, 'Februari'=>2, 'Maret'=>3, 'April'=>4, 'Mei'=>5, 'Juni'=>6, 'Juli'=>7, 'Agustus'=>8, 'September'=>9, 'Oktober'=>10, 'November'=>11, 'Desember'=>12];
    $bln_angka = isset($bulan_list[$bulan_hapus]) ? $bulan_list[$bulan_hapus] : 0;
    
    $del = mysqli_query($con, "DELETE FROM tbl_stok_produksi WHERE MONTH(tgl_awal) = '$bln_angka' AND YEAR(tgl_awal) = '$tahun_hapus' AND user_created = '".$_SESSION['userapp']."'");
    if($del) {
        echo '<script>alert("Data berhasil dihapus"); window.location="index.php?modul=UPLOAD-STOK";</script>';
    } else {
        echo '<script>alert("Gagal menghapus data");</script>';
    }
}
?>

<div class="content-wrapper">
    <section class="content-header">
        <h1>Upload Stok & Produksi <small><?php echo $subtitle; ?></small></h1>
        <ol class="breadcrumb">
            <li><a href="#"><i class="fa fa-database"></i> Inventori</a></li>
            <li class="active">Import Stok & Produksi</li>
        </ol>
    </section>

    <section class="content">
        <a href="index.php?modul=DASHBOARD" class="btn btn-lg btn-block btn-flat btn-warning">
            <i class="fa fa-backward"></i> Kembali ke Dashboard
        </a>
        <br>

        <!-- Form Import -->
        <div class="box box-success">
            <form role="form" action="" method="POST" enctype="multipart/form-data">
                <div class="box-body">
                    <div class="form-group">
                        <label>Bulan Data</label>
                        <select name="bulan" class="form-control select2" required>
                            <option value="">-- Pilih Bulan --</option>
                            <?php
                            $bulanList = [
                                1=>'Januari',2=>'Februari',3=>'Maret',4=>'April',5=>'Mei',6=>'Juni',
                                7=>'Juli',8=>'Agustus',9=>'September',10=>'Oktober',11=>'November',12=>'Desember'
                            ];
                            foreach($bulanList as $num => $nama) {
                                echo "<option value='$nama'>$nama</option>";
                            }
                            ?>
                        </select>
                        <p class="help-block">Data dengan bulan & tahun yang sama akan ditimpa (berdasarkan tgl_awal).</p>
                    </div>
                    <div class="form-group">
                        <label>Tahun</label>
                        <select name="tahun" class="form-control">
                            <?php 
                                $thn_skrg = date('Y');
                                for($i = $thn_skrg; $i >= 2022; $i--) {
                                    echo "<option value='$i'>$i</option>";
                                }
                            ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>File Excel (.xls, .xlsx)</label>
                        <input type="file" name="file" class="form-control" accept=".xls,.xlsx,application/vnd.ms-excel,application/vnd.openxmlformats-officedocument.spreadsheetml.sheet" required>
                        <p class="help-block"><strong>Format kolom (urutan):</strong> Plant | Ukuran | Motif | Warna | Kwalitas (Exp/Eco) | Ket (PROD/STOK) | Qty | Tgl Awal (YYYY-MM-DD) | Tgl Akhir (YYYY-MM-DD)</p>
                    </div>
                </div>
                <div class="box-footer">
                    <button type="submit" name="import" class="btn btn-primary"><i class="fa fa-upload"></i> Import</button>
                </div>
            </form>
        </div>

        <!-- Form Hapus per Bulan-Tahun -->
        <div class="box box-danger">
            <div class="box-header with-border">
                <h3 class="box-title">Hapus Data Stok & Produksi</h3>
            </div>
            <form action="" method="POST" id="form-hapus">
                <div class="box-body">
                    <div class="row">
                        <div class="col-md-3">
                            <select name="bulan_hapus" class="form-control" required>
                                <option value="">Pilih Bulan</option>
                                <?php foreach($bulanList as $num => $nama) echo "<option value='$nama'>$nama</option>"; ?>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <select name="tahun_hapus" class="form-control" required>
                                <option value="">Pilih Tahun</option>
                                <?php for($i = $thn_skrg; $i >= 2022; $i--) echo "<option value='$i'>$i</option>"; ?>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <button type="submit" name="hapus-stok" class="btn btn-danger" onclick="return confirm('Yakin hapus semua data untuk bulan & tahun terpilih?')">
                                <i class="fa fa-trash"></i> Hapus Data
                            </button>
                        </div>
                        <div class="col-md-4">
                            <a href="<?php echo $BaseUrl; ?>/template_excel_stok_produksi.xlsx" target="_blank" download class="btn btn-default">
                                <i class="fa fa-download"></i> Download Template Excel
                            </a>
                        </div>
                    </div>
                </div>
            </form>
        </div>
        
        <div class="box box-warning">
            <div class="box-header with-border">
                <h3 class="box-title">Filter Data Stok Produksi</h3>
            </div>
            <form action="" method="POST" id="form-filter" onsubmit="return false;">
                <div class="box-body">
                    <div class="row">
                        <div class="col-md-2">
                            <select name="plant_filter" id="plant_filter" class="form-control">
                                <option value="">Semua Plant</option>
                                <?php
                                    $plants = $database->tampilPlant($con);
                                    foreach($plants as $plant) {
                                        echo '<option value="'.htmlspecialchars($plant['nama_plant']).'">'.ucwords($plant['nama_plant']).'</option>';
                                    }
                                ?>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <select name="ukuran_filter" id="ukuran_filter" class="form-control select2">
                                <option value="">Semua Ukuran</option>
                                <?php
                                    // Ambil data ukuran unik dari database
                                    $ukuran_query = mysqli_query($con, "SELECT DISTINCT ukuran FROM tbl_stok_produksi ORDER BY ukuran ASC");
                                    while($ukuran = mysqli_fetch_assoc($ukuran_query)) {
                                        echo '<option value="'.htmlspecialchars($ukuran['ukuran']).'">'.$ukuran['ukuran'].'</option>';
                                    }
                                ?>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <select name="plant_ket" id="plant_ket" class="form-control">
                                <option value="">Semua Keterangan</option>
                                <?php
                                    $ket_list = ['PROD', 'STOK'];
                                    foreach($ket_list as $ket) {
                                        echo '<option value="'.$ket.'">'.$ket.'</option>';
                                    }
                                ?>
                            </select>
                        </div>
                        <div class="col-md-1">
                            <select name="bulan_filter" id="bulan_filter" class="form-control">
                                <option value="">Bulan</option>
                                <?php foreach($bulanList as $num => $nama) echo "<option value='$nama'>$nama</option>"; ?>
                            </select>
                        </div>
                        <div class="col-md-1">
                            <select name="tahun_filter" id="tahun_filter" class="form-control">
                                <option value="">Tahun</option>
                                <?php 
                                    $thn_skrg = date('Y');
                                    for($i = $thn_skrg; $i >= 2022; $i--) {
                                        echo "<option value='$i'>$i</option>";
                                    }
                                ?>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <button type="button" id="btn-filter" class="btn btn-primary">
                                <i class="fa fa-filter"></i> Filter
                            </button>
                            <button type="button" id="btn-reset" class="btn btn-default">
                                <i class="fa fa-refresh"></i> Reset
                            </button>
                        </div>
                        <div class="col-md-2">
                            <button type="button" id="btn-export" class="btn btn-success">
                                <i class="fa fa-file-excel-o"></i> Export Excel
                            </button>
                        </div>
                    </div>
                </div>
            </form>
        </div>

        <!-- Tabel Data Stok & Produksi -->
        <div class="box box-info">
            <div class="box-body" style="overflow-x: auto;">
                <table id="tabel-stok" class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Plant</th>
                            <th>Ukuran</th>
                            <th>Motif</th>
                            <th>Warna</th>
                            <th>Kwalitas</th>
                            <th>Keterangan</th>
                            <th>Qty</th>
                            <th>Bulan</th>
                            <th>Tahun</th>
                            <th>Periode (Tgl Awal - Tgl Akhir)</th>
                        </tr>
                    </thead>
                    <tbody></tbody>
                </table>
            </div>
        </div>
    </section>
</div>

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
<script src="https://cdn.datatables.net/1.10.24/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.10.24/js/dataTables.bootstrap.min.js"></script>

<script>
$(document).ready(function() {
    var table = $('#tabel-stok').DataTable({
        "processing": true,
        "serverSide": true,
        "ajax": {
            "url": "<?php echo $BaseUrl; ?>/stok_produksi_data.php",
            "type": "POST",
            "data": function(d) {
                d.plant_filter = $('#plant_filter').val();
                d.ukuran_filter = $('#ukuran_filter').val();
                d.bulan_filter = $('#bulan_filter').val();
                d.tahun_filter = $('#tahun_filter').val();
                d.plant_ket    = $('#plant_ket').val();
                return d;
            },
        },
        "columns": [
            { "data": "no" },
            { "data": "plant" },
            { "data": "ukuran" },
            { "data": "motif" },
            { "data": "warna" },
            { "data": "kwalitas" },
            { "data": "ket" },
            { "data": "qty" },
            { "data": "bulan" },
            { "data": "tahun" },
            { "data": "periode" }
        ],
        "order": [[0, 'asc']],
        "pageLength": 25,
        "language": {
            "search": "Cari Motif:",
            "lengthMenu": "Tampilkan _MENU_ data per halaman",
            "zeroRecords": "Data tidak ditemukan",
            "info": "Menampilkan halaman _PAGE_ dari _PAGES_",
            "infoEmpty": "Tidak ada data",
            "infoFiltered": "(difilter dari _MAX_ total data)",
            "paginate": {
                "first": "Pertama",
                "last": "Terakhir",
                "next": "Selanjutnya",
                "previous": "Sebelumnya"
            }
        }
    });
    
    $('#btn-filter').on('click', function() {
        table.ajax.reload();
    });

    $('#btn-reset').on('click', function() {
        $('#form-filter')[0].reset();
        table.ajax.reload();
    });
    
    $('#btn-export').on('click', function() {
        var params = $.param({
            plant_filter:  $('#plant_filter').val(),
            ukuran_filter: $('#ukuran_filter').val(),
            plant_ket:     $('#plant_ket').val(),
            bulan_filter:  $('#bulan_filter').val(),
            tahun_filter:  $('#tahun_filter').val()
        });
        window.open('<?php echo $BaseUrl; ?>/export_stok_produksi.php?' + params, '_blank');
    });
});
</script>