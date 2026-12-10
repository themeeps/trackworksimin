<?php if (!defined('website')) { include("index.php"); die(); }
      $isSA = (isset($_SESSION['role']) && $_SESSION['role'] === 'SA'); // SA: read-only, lihat semua user
?>
<style>
.label-purple { background-color: #8e44ad !important; color: #fff; }
</style>

<div class="content-wrapper">
    <section class="content-header">
        <h1>Status Produksi <small>Atur status produksi massal per kombinasi</small></h1>
        <ol class="breadcrumb">
            <li><a href="#"><i class="fa fa-cube"></i> Realisasi</a></li>
            <li class="active">Status Produksi</li>
        </ol>
    </section>

    <section class="content">
        <?php if ($isSA): ?>
        <div class="callout callout-warning">
            <p><i class="fa fa-eye"></i> Anda login sebagai <b>SA</b>. Mode ini <b>hanya melihat</b> data status produksi
            <b>seluruh user</b> dan tidak dapat mengubah status.</p>
        </div>
        <?php else: ?>
        <div class="callout callout-info">
            <p><i class="fa fa-info-circle"></i> <b>Centang</b> kombinasi yang ingin diubah, pilih status di atas tabel, lalu klik <b>Terapkan</b>.
            Status diterapkan ke semua baris PO pada kombinasi tercentang untuk periode (Bulan &amp; Tahun) terpilih.</p>
        </div>
        <?php endif; ?>

        <!-- Filter -->
        <div class="box box-success">
            <div class="box-header with-border"><h3 class="box-title"><i class="fa fa-filter"></i> Pilih Periode &amp; Filter</h3></div>
            <form id="form-filter" onsubmit="return false;">
                <div class="box-body">
                    <div class="row">
                        <div class="col-md-1">
                            <label>Bulan <span class="text-red">*</span></label>
                            <select name="bulan_filter" id="bulan_filter" class="form-control" required>
                                <option value="">-- Pilih Bulan --</option>
                                <?php
                                    $bulanList = ['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];
                                    $blnNow = (int)date('n');
                                    foreach($bulanList as $i=>$nm){ $sel = (($i+1)==$blnNow)?'selected':''; echo "<option $sel value='$nm'>$nm</option>"; }
                                ?>
                            </select>
                        </div>
                        <div class="col-md-1">
                            <label>Tahun <span class="text-red">*</span></label>
                            <select name="tahun_filter" id="tahun_filter" class="form-control" required>
                                <?php $y=date('Y'); for($i=$y;$i>=2022;$i--) echo "<option value='$i'>$i</option>"; ?>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label>Regional / Group Customer</label>
                            <select id="region_filter" class="form-control select2" multiple data-placeholder="Semua Regional">
                                <?php
                                    $rq = mysqli_query($con, "SELECT kode_region, nama_region FROM tbl_region ORDER BY nama_region ASC");
                                    while($rg = mysqli_fetch_assoc($rq)) echo '<option value="'.htmlspecialchars($rg['kode_region']).'">'.htmlspecialchars($rg['nama_region']).'</option>';
                                ?>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label>Daerah</label>
                            <select id="daerah_filter" class="form-control select2" multiple data-placeholder="Semua Daerah">
                                <?php
                                    $cq = mysqli_query($con, "SELECT kode_cabang, nama_cabang FROM tbl_cabang ORDER BY nama_cabang ASC");
                                    while($cb = mysqli_fetch_assoc($cq)) echo '<option value="'.htmlspecialchars($cb['kode_cabang']).'">'.htmlspecialchars($cb['kode_cabang']).' - '.ucwords($cb['nama_cabang']).'</option>';
                                ?>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label>Customer</label>
                            <select id="customer_filter" class="form-control select2" multiple data-placeholder="Semua Customer">
                                <option value="0">GUDANG</option>
                                <?php
                                    $cuq = mysqli_query($con, "SELECT id_customer, nama_customer FROM tbl_customer ORDER BY nama_customer ASC");
                                    while($cu = mysqli_fetch_assoc($cuq)) echo '<option value="'.(int)$cu['id_customer'].'">'.htmlspecialchars($cu['nama_customer']).'</option>';
                                ?>
                            </select>
                        </div>
                    </div>
                    <div class="row" style="margin-top:10px">
                        <div class="col-md-2">
                            <label>Plant</label>
                            <select id="plant_filter" class="form-control select2" multiple data-placeholder="Semua Plant">
                                <?php
                                    $plants = $database->tampilPlant($con);
                                    foreach($plants as $pl) echo '<option value="'.htmlspecialchars($pl['nama_plant']).'">'.ucwords($pl['nama_plant']).'</option>';
                                ?>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label>Motif</label>
                            <select id="motif_filter" class="form-control select2" multiple data-placeholder="Semua Motif">
                                <?php
                                    $mq = mysqli_query($con, "SELECT DISTINCT motif FROM tbl_po_transaksi WHERE motif<>'' ORDER BY motif ASC");
                                    while($mo = mysqli_fetch_assoc($mq)) echo '<option value="'.htmlspecialchars($mo['motif']).'">'.htmlspecialchars($mo['motif']).'</option>';
                                ?>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label>Warna</label>
                            <select id="warna_filter" class="form-control select2" multiple data-placeholder="Semua Warna">
                                <?php
                                    $wq = mysqli_query($con, "SELECT DISTINCT warna FROM tbl_po_transaksi WHERE warna<>'' ORDER BY warna ASC");
                                    while($wa = mysqli_fetch_assoc($wq)) echo '<option value="'.htmlspecialchars($wa['warna']).'">'.htmlspecialchars($wa['warna']).'</option>';
                                ?>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label>Status</label>
                            <select name="status_filter" id="status_filter" class="form-control">
                                <option value="">Semua Status</option>
                                <option value="Ready">Ready</option>
                                <option value="Tidak Produksi">Tidak Produksi</option>
                                <option value="Tidak ada Stok">Tidak ada Stok</option>
                                <option value="Rencana Produksi">Rencana Produksi</option>
                                <option value="Lewat Jadwal Produksi">Lewat Jadwal Produksi</option>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label>&nbsp;</label><br>
                            <button type="button" id="btn-filter" class="btn btn-primary"><i class="fa fa-search"></i> Tampilkan</button>
                            <button type="button" id="btn-reset" class="btn btn-default"><i class="fa fa-refresh"></i> Reset</button>
                        </div>
                    </div>
                </div>
            </form>
        </div>

        <!-- Tabel -->
        <div class="box box-info">
            <div class="box-header with-border">
                <?php if ($isSA): ?>
                <h3 class="box-title"><i class="fa fa-eye"></i> Data Status Produksi (semua user) &mdash; mode lihat saja</h3>
                <?php else: ?>
                <div class="row">
                    <div class="col-md-12">
                        <div class="form-inline">
                            <span class="label label-primary" style="font-size:13px;padding:6px 10px">Terpilih: <span id="sel-count">0</span></span>
                            &nbsp; Ubah status tercentang:
                            <select id="bulk-status" class="form-control input-sm" style="width:180px">
                                <option value="">- pilih status -</option>
                                <option value="Ready">Ready</option>
                                <option value="Tidak Produksi">Tidak Produksi</option>
                                <option value="Tidak ada Stok">Tidak ada Stok</option>
                                <option value="Rencana Produksi">Rencana Produksi</option>
                                <option value="Lewat Jadwal Produksi">Lewat Jadwal Produksi</option>
                            </select>
                            <button type="button" id="bulk-apply" class="btn btn-sm btn-success"><i class="fa fa-check"></i> Terapkan</button>
                            <button type="button" id="bulk-clear" class="btn btn-sm btn-default"><i class="fa fa-eraser"></i> Bersihkan Pilihan</button>
                        </div>
                    </div>
                </div>
                <?php endif; ?>
            </div>
            <div class="box-body" style="overflow-x:auto;">
                <table id="tabel-status-produksi" class="table table-bordered table-striped" style="width:100%">
                    <thead>
                        <tr>
                            <?php if (!$isSA): ?><th style="width:30px" class="text-center"><input type="checkbox" id="check-all" title="Pilih semua di halaman ini"></th><?php endif; ?>
                            <th>No</th>
                            <th>Plant</th>
                            <th>Motif</th>
                            <th>Kwalitas</th>
                            <th>Warna</th>
                            <th>Regional</th>
                            <th>Daerah</th>
                            <th>Customer</th>
                            <?php if ($isSA): ?><th>User</th><?php endif; ?>
                            <th>Baris PO</th>
                            <th>Status Sekarang</th>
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
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
function badgeStatus(s){
    var map = {'Ready':'label-success','Tidak Produksi':'label-warning','Tidak ada Stok':'label-danger','Rencana Produksi':'label-info','Lewat Jadwal Produksi':'label-purple','Campuran':'label-default'};
    return '<span class="label '+(map[s]||'label-default')+'">'+ (s||'-') +'</span>';
}
$(document).ready(function(){
    var base = '<?php echo $BaseUrl; ?>';
    var isSA = <?php echo $isSA ? 'true' : 'false'; ?>; // SA: read-only, lihat semua user
    var selected = {}; // signature -> row data (dipertahankan lintas halaman)

    function rowSig(r){ return [r.plant,r.motif,r.kwalitas,r.warna,r.daerah,r.id_customer].join('|'); }
    function updateCount(){ $('#sel-count').text(Object.keys(selected).length); }

    // Loading modal (SweetAlert2) saat ambil data
    function showLoading(msg){
        Swal.fire({
            title: msg || 'Memuat data...',
            allowOutsideClick: false, allowEscapeKey: false,
            didOpen: function(){ Swal.showLoading(); }
        });
    }

    var table = $('#tabel-status-produksi').DataTable({
        "processing": false, "serverSide": true, "ordering": false,
        "ajax": {
            "url": base + "/status_produksi_data.php", "type": "POST",
            "data": function(d){
                d.bulan_filter    = $('#bulan_filter').val();
                d.tahun_filter    = $('#tahun_filter').val();
                d.region_filter   = $('#region_filter').val()   || [];
                d.daerah_filter   = $('#daerah_filter').val()   || [];
                d.customer_filter = $('#customer_filter').val() || [];
                d.plant_filter    = $('#plant_filter').val()    || [];
                d.motif_filter    = $('#motif_filter').val()    || [];
                d.warna_filter    = $('#warna_filter').val()    || [];
                d.status_filter   = $('#status_filter').val();
                return d;
            }
        },
        "columns": (function(){
            var cols = [];
            if(!isSA){
                cols.push({ "data":null, "orderable":false, "className":"text-center", "render": function(row){
                    var c = selected[rowSig(row)] ? 'checked' : '';
                    return '<input type="checkbox" class="row-check" '+c+'>';
                }});
            }
            cols.push({ "data":"no" });
            cols.push({ "data":"plant" });
            cols.push({ "data":"motif" });
            cols.push({ "data":"kwalitas" });
            cols.push({ "data":"warna" });
            cols.push({ "data":"regional" });
            cols.push({ "data":"daerah" });
            cols.push({ "data":"nama_customer" });
            if(isSA){ cols.push({ "data":"user_created" }); }
            cols.push({ "data":"jml", "className":"text-center" });
            cols.push({ "data":"status_sekarang", "render": function(d){ return badgeStatus(d); } });
            return cols;
        })(),
        "pageLength": 25,
        "drawCallback": function(){
            // sinkronkan header check-all utk halaman ini
            var boxes = $('#tabel-status-produksi tbody .row-check');
            $('#check-all').prop('checked', boxes.length>0 && boxes.filter(':checked').length===boxes.length);
            updateCount();
        },
        "language": {
            "search":"Cari:", "lengthMenu":"Tampilkan _MENU_ data", "zeroRecords":"Tidak ada data (pilih Bulan & Tahun lalu klik Tampilkan)",
            "info":"Halaman _PAGE_ dari _PAGES_", "infoEmpty":"Tidak ada data", "infoFiltered":"(difilter dari _MAX_ total)",
            "processing":"Memuat...", "paginate":{"first":"Pertama","last":"Terakhir","next":"Next","previous":"Prev"}
        }
    });

    // Tampilkan loading tiap kali data diambil (load awal, filter, pindah halaman)
    table.on('preXhr.dt', function(){ showLoading('Memuat data...'); });
    table.on('xhr.dt',    function(){ Swal.close(); });

    $('#btn-filter').on('click', function(){
        if(!$('#bulan_filter').val() || !$('#tahun_filter').val()){
            Swal.fire({icon:'warning', title:'Lengkapi filter', text:'Pilih Bulan dan Tahun dulu.'});
            return;
        }
        table.ajax.reload();
    });

    $('#btn-reset').on('click', function(){
        $('#region_filter,#daerah_filter,#customer_filter,#plant_filter,#motif_filter,#warna_filter').val(null).trigger('change');
        $('#status_filter').val('').trigger('change');
        table.ajax.reload();
    });

    // centang per baris
    $('#tabel-status-produksi tbody').on('change', '.row-check', function(){
        var row = table.row($(this).closest('tr')).data();
        var sig = rowSig(row);
        if(this.checked){ selected[sig] = row; } else { delete selected[sig]; }
        var boxes = $('#tabel-status-produksi tbody .row-check');
        $('#check-all').prop('checked', boxes.length>0 && boxes.filter(':checked').length===boxes.length);
        updateCount();
    });

    // pilih semua (halaman ini)
    $('#check-all').on('change', function(){
        var on = this.checked;
        $('#tabel-status-produksi tbody .row-check').each(function(){
            var row = table.row($(this).closest('tr')).data();
            var sig = rowSig(row);
            this.checked = on;
            if(on){ selected[sig] = row; } else { delete selected[sig]; }
        });
        updateCount();
    });

    $('#bulk-clear').on('click', function(){
        selected = {};
        $('#tabel-status-produksi tbody .row-check, #check-all').prop('checked', false);
        updateCount();
    });

    // terapkan massal ke baris tercentang
    $('#bulk-apply').on('click', function(){
        var items = Object.keys(selected).map(function(k){ return selected[k]; });
        if(items.length === 0){ Swal.fire({icon:'info', title:'Belum ada pilihan', text:'Centang minimal satu baris dulu.'}); return; }
        var st = $('#bulk-status').val();
        if(!st){ Swal.fire({icon:'info', title:'Status kosong', text:'Pilih status dulu.'}); return; }

        Swal.fire({
            title: 'Terapkan perubahan?',
            html: 'Ubah status <b>'+items.length+'</b> kombinasi menjadi "<b>'+st+'</b>"<br>periode <b>'+$('#bulan_filter').val()+' '+$('#tahun_filter').val()+'</b>?',
            icon: 'question',
            showCancelButton: true, confirmButtonText: 'Ya, terapkan', cancelButtonText: 'Batal',
            confirmButtonColor: '#00a65a', reverseButtons: true
        }).then(function(c){
            if(!c.isConfirmed) return;

            var payload = items.map(function(r){ return {plant:r.plant,motif:r.motif,kwalitas:r.kwalitas,warna:r.warna,daerah:r.daerah,id_customer:r.id_customer}; });
            showLoading('Memproses perubahan...');
            $.post(base + '/update_status_produksi_batch.php', {
                status_barang: st, bulan: $('#bulan_filter').val(), tahun: $('#tahun_filter').val(),
                items: JSON.stringify(payload)
            }, null, 'json').done(function(res){
                if(res.success){
                    Swal.fire({
                        icon:'success', title:'Berhasil',
                        html:'<b>'+res.kombinasi_ok+'</b> kombinasi, <b>'+res.affected+'</b> baris PO diubah.'
                    }).then(function(){
                        selected = {};
                        table.ajax.reload(null,false);
                    });
                } else {
                    Swal.fire({icon:'error', title:'Gagal', text: res.message || 'Terjadi kesalahan.'});
                }
            }).fail(function(){
                Swal.fire({icon:'error', title:'Kesalahan koneksi', text:'Tidak dapat terhubung ke server.'});
            });
        });
    });
});
</script>
