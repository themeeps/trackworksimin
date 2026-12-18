<?php
if (!defined('website')) {include("index.php");die();}
$tujuan = isset($_POST['tujuan']) ? $_POST['tujuan'] : ''; 
$daerah = isset($_POST['daerah']) ? $_POST['daerah'] : ''; 
$kwalitas = isset($_POST['kwalitas']) ? $_POST['kwalitas'] : ''; 
$bulanFilter = isset($_POST['bulan']) ? (int)$_POST['bulan'] : date('n'); 
$tahunFilter = isset($_POST['tahun']) ? (int)$_POST['tahun'] : date('Y');

// ===== Query Total PO =====
$sqlPO = "SELECT 
    tpd.ukuran,
    SUM(tpd.jml_po) AS total_po
FROM tbl_po_transaksi_detail tpd
JOIN tbl_po_transaksi tp ON tpd.id_po_transaksi = tp.id_po_transaksi
JOIN tbl_po_detail pd ON pd.id_po_detail = tpd.id_po_detail
WHERE pd.bln_poid = '{$bulanFilter}'
  AND pd.thn_po = '{$tahunFilter}'";
if ($tujuan != '') {
    $sqlPO .= " AND pd.tujuan = '$tujuan'";
}
if ($daerah != '') {
    $sqlPO .= " AND pd.daerah = '$daerah'";
}
if ($kwalitas != '') {
    $sqlPO .= " AND tp.kwalitas = '$kwalitas'";
}
$sqlPO .= " GROUP BY tpd.ukuran ASC";

$resultPO = mysqli_query($con, $sqlPO);
$labels= [];
$data = [];
while ($row = mysqli_fetch_assoc($resultPO)) {
    $labels[] = $row['ukuran'];
    $data[]   = (int)$row['total_po'];
}

if ($kwalitas == 'Exp') {
    $tot_real = "SUM(tr.exp) AS total_real";
} else if ($kwalitas == 'Eco') {
    $tot_real = "SUM(tr.eco) AS total_real";
} else {
    $tot_real = "(SUM(tr.exp) + SUM(tr.eco)) AS total_real";
}


$sqlReal = "SELECT tr.ukuran, {$tot_real} FROM
tbl_po_detail pd
JOIN tbl_po_realisasi tr ON pd.id_po_detail = tr.id_po_detail
WHERE pd.bln_poid = '{$bulanFilter}'
  AND pd.thn_po = '{$tahunFilter}'";
if ($tujuan != '') {
    $sqlReal .= " AND pd.tujuan = '$tujuan'";
}
if ($daerah != '') {
    $sqlReal .= " AND pd.daerah = '$daerah'";
}

$sqlReal .= " GROUP BY tr.ukuran ASC";

$resultReal = mysqli_query($con, $sqlReal);
$labels_real = [];
$data_real = [];
while ($row = mysqli_fetch_assoc($resultReal)) {
    $labels_real[] = $row['ukuran'];
    $data_real[]   = (int)$row['total_real'];
}

// Ambil Top 10 Customer berdasarkan jml_po untuk tujuan BLK
$topCustomerQuery = "SELECT d.nama_customer,SUM(td.exp) AS total_exp,SUM(eco) AS total_eco, (SUM(td.exp) + SUM(td.eco)) AS total_po
    FROM tbl_po_detail d
    JOIN tbl_po_realisasi td ON d.id_po_detail = td.id_po_detail
    WHERE d.tujuan = 'BLK' AND d.thn_po = '".date('Y')."'
    GROUP BY d.nama_customer
    ORDER BY total_po DESC
    LIMIT 10
";
$topCustomerResult = mysqli_query($con, $topCustomerQuery);
$topCustomers = [];
while ($row = mysqli_fetch_assoc($topCustomerResult)) {
    $topCustomers[] = $row;
}
?>
<style>
.chart-container {
    width: 100%;
    overflow-x: auto;
}
.chart-box {
    min-width: 800px; /* supaya ada scroll kalau label banyak */
    height: 350px; /* fix tinggi chart */
}
/* Style mirip Select2 */
.custom-select-wrapper {
    position: relative;
    display: inline-block;
    width: 100%;
}
.custom-select-wrapper2 {
    position: relative;
    display: inline-block;
    width: 100%;
}
.custom-select-search {
    width: 100%;
    padding: 5.5px;
    border: 1px solid #ccc;
}
.custom-select-list {
    position: absolute;
    top: 100%;
    left: 0;
    right: 0;
    max-height: 200px;
    overflow-y: auto;
    border: 1px solid #ccc;
    border-top: none;
    background: white;
    z-index: 999;
    display: none;
}
.custom-select-list div {
    padding: 8px;
    cursor: pointer;
}
.custom-select-list div:hover {
    background-color: #f0f0f0;
}
</style>

<div class="content-wrapper">
<section class="content-header">
  <h1>
    Dashboard
    <small>Grafik PO per Ukuran</small>
  </h1>
  <ol class="breadcrumb">
    <li><a href="#"><i class="fa fa-dashboard"></i> Dashboard</a></li>
    <li class="active">Welcome</li>
  </ol>
</section>

<section class="content">
    <div class="box">
        <div class="box-header with-border">
            <h3 class="box-title"><i class="fa fa-bar-chart"></i> Motif Belum ada Realisasi</h3>
        </div>
        <div class="box-body">
            <div style="overflow-y: auto; max-height: 500px; overflow-x: auto;">
                <table class="table table-hover table-bordered" style="margin-bottom: 0;">
                    <thead class="bg-info" style="position: sticky; top: 0; z-index: 1;">
                        <tr>
                            <th style="width: 50px; text-align:center;">#</th>
                            <th>Motif</th>
                            <th>Warna</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                            $no = 1;
                            $queryMotifReal = mysqli_query($con, "SELECT a.nmr_seri, c.nama_warna 
                                FROM tbl_barang a 
                                LEFT JOIN tbl_warna c ON a.id_warna = c.id_warna 
                                LEFT JOIN tb_subrealisasi b ON a.nmr_seri = b.nmr_seri 
                                WHERE a.is_valid = 'valid' 
                                AND YEAR(a.created_at) >= 2026 
                                AND b.nmr_seri IS NULL ORDER BY a.nmr_seri ASC");
                            while($rowMotif = mysqli_fetch_assoc($queryMotifReal)) {
                        ?>
                        <tr>
                            <td style="width: 50px; text-align:center;"><?php echo $no++; ?></td>
                            <td><?php echo $rowMotif['nmr_seri']; ?></td>
                            <td><?php echo $rowMotif['nama_warna']; ?></td>
                        </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Total Realisasi -->
    <div class="box">
        <div class="box-header with-border">
        <h3 class="box-title"><i class="fa fa-bar-chart"></i> Sales Growth Realisasi <?php echo $tahunFilter; ?></h3>
        </div>
        <div class="box-body">
            <form id="filterForm" method="POST" style="margin-bottom:20px;">
                <div class="row">
                    <!-- Daerah -->
                    <div class="col-md-2">
                        <div class="custom-select-wrapper2">
                            <input type="text" id="searchDaerah2" class="custom-select-search" placeholder="Semua daerah..." autocomplete="off">
                            <div id="listDaerah2" class="custom-select-list">
                                <div data-value="">Semua Daerah</div>
                                <?php
                                    $cabang = $database->tampilCabang($con);
                                    foreach($cabang as $cbg) {
                                        echo "<div data-value='{$cbg['kode_cabang']}'>".ucwords($cbg['nama_cabang'])."</div>";
                                    }
                                ?>
                            </div>
                        </div>
                        <input type="hidden" name="daerah" id="hiddenDaerah2">
                    </div>
                    <!-- Tujuan -->
                    <div class="col-md-2">
                        <select name="tujuan" class="form-control">
                            <option value="">Semua Tujuan</option>
                            <option value="BLK" <?= (isset($_POST['tujuan']) && $_POST['tujuan'] == 'BLK') ? 'selected' : '' ?>>BLK</option>
                            <option value="Gudang" <?= (isset($_POST['tujuan']) && $_POST['tujuan'] == 'Gudang') ? 'selected' : '' ?>>Gudang</option>
                        </select>
                    </div>
                    <!-- Kwalitas -->
                    <div class="col-md-2">
                        <select name="kwalitas" class="form-control">
                            <option value="">Semua Kwalitas</option>
                            <option value="Exp" <?= (isset($_POST['kwalitas']) && $_POST['kwalitas'] == 'Exp') ? 'selected' : '' ?>>Exp</option>
                            <option value="Eco" <?= (isset($_POST['kwalitas']) && $_POST['kwalitas'] == 'Eco') ? 'selected' : '' ?>>Eco</option>
                        </select>
                    </div>
                    <!-- Bulan -->
                    <div class="col-md-2">
                        <select name="bulan" class="form-control">
                        <?php
                        $namaBulan = [
                            1=>'Januari',2=>'Februari',3=>'Maret',4=>'April',5=>'Mei',6=>'Juni',
                            7=>'Juli',8=>'Agustus',9=>'September',10=>'Oktober',11=>'November',12=>'Desember'
                        ];
                        foreach ($namaBulan as $num => $nama) {
                            $selected = ($num == $bulanFilter) ? 'selected' : '';
                            echo "<option value='$num' $selected>$nama</option>";
                        }
                        ?>
                        </select>
                    </div>
                    <!-- Tahun -->
                    <div class="col-md-2">
                        <select name="tahun" class="form-control">
                        <?php
                        for ($y = date('Y')-5; $y <= date('Y'); $y++) {
                            $selected = ($y == $tahunFilter) ? 'selected' : '';
                            echo "<option value='$y' $selected>$y</option>";
                        }
                        ?>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <button type="submit" class="btn btn-primary">Tampilkan</button>
                    </div>
                </div>
            </form>

            <!-- Grafik -->
            <div class="chart-container">
                <canvas id="barChartReal" class="chart-box"></canvas>
            </div>
        </div>
    </div>

    <div class="box">
        <div class="box-header with-border">
        <h3 class="box-title"><i class="fa fa-bar-chart"></i> Sales Growth PO <?php echo $tahunFilter; ?></h3>
        </div>
        <div class="box-body">
            <!-- Grafik -->
            <div class="chart-container">
                <canvas id="barChart" class="chart-box"></canvas>
            </div>
        </div>
    </div>

<div class="box mt-4">
    <div class="box-header with-border bg-primary">
        <h3 class="box-title" style="color:#fff !important"><i class="fa fa-trophy"></i> Top 10 Customer (Tujuan = BLK) <?php echo date('Y') ?></h3>
    </div>
    <div class="box-body table-responsive">
        <table class="table table-hover table-bordered">
            <thead class="bg-info">
                <tr>
                    <th style="width: 50px; text-align:center;">#</th>
                    <th>Nama Customer</th>
                    <th>Exp</th>
                    <th>Eco</th>
                    <th style="text-align:right;">Total Realisasi</th>
                    <th style="width: 150px;">Progress</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                if (count($topCustomers) > 0):
                    $maxPO = $topCustomers[0]['total_po']; // untuk progress bar
                    $rank = 1;
                    foreach ($topCustomers as $customer):
                        // guard pembagian nol (PHP 8: DivisionByZeroError bila $maxPO = 0/null)
                        $progress = ($maxPO > 0) ? ($customer['total_po'] / $maxPO) * 100 : 0;
                ?>
                    <tr>
                        <td style="text-align:center; font-weight:bold;"><?= $rank++ ?></td>
                        <td><?= htmlspecialchars($customer['nama_customer']) ?></td>
                        <td style="text-align:right;"><?= rupiah($customer['total_exp']) ?></td>
                        <td style="text-align:right;"><?= rupiah($customer['total_eco']) ?></td>
                        <td style="text-align:right;"><?= rupiah($customer['total_po']) ?></td>
                        <td>
                            <div class="progress progress-sm">
                                <div class="progress-bar 
                                    <?= $progress >= 75 ? 'progress-bar-green' : ($progress >= 50 ? 'progress-bar-aqua' : 'progress-bar-yellow') ?>"
                                    style="width: <?= $progress ?>%">
                                </div>
                            </div>
                        </td>
                    </tr>
                <?php 
                    endforeach;
                else: ?>
                    <tr><td colspan="4" class="text-center">Tidak ada data</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

</section>
</div>

<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
let chartInstance;

// fungsi buat warna acak
function getRandomColors(count) {
    const colors = [];
    for (let i = 0; i < count; i++) {
        const r = Math.floor(Math.random() * 255);
        const g = Math.floor(Math.random() * 255);
        const b = Math.floor(Math.random() * 255);
        colors.push(`rgba(${r}, ${g}, ${b}, 0.7)`);
    }
    return colors;
}

// fungsi render chart
function renderChart(labels, dataValues) {
    const ctx = document.getElementById('barChart').getContext('2d');
    
    if (chartInstance) {
        chartInstance.destroy(); // hapus chart lama
    }

    chartInstance = new Chart(ctx, {
        type: 'bar',
        data: {
            labels: labels,
            datasets: [{
                label: 'Total PO',
                data: dataValues,
                backgroundColor: getRandomColors(labels.length),
                borderColor: 'rgba(0,0,0,0.8)',
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: { y: { beginAtZero: true } },
            plugins: {
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            let value = context.parsed.y ?? context.parsed; 
                            if (typeof value === 'number') {
                                return value.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
                            }
                            return value;
                        }
                    }
                },
                datalabels: {
                    formatter: function(value) {
                        if (typeof value === 'number') {
                            return value.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
                        }
                        return value;
                    }
                }
            },
            scales: {
                y: {
                    ticks: {
                        callback: function(value) {
                            return value.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
                        }
                    }
                }
            }
        }
    });
}

// saat pertama kali load halaman
renderChart(<?php echo json_encode($labels); ?>, <?php echo json_encode($data); ?>);

// handle submit form pakai AJAX untuk realisasi
$('#filterForm').on('submit', function(e) {
    e.preventDefault(); // mencegah reload halaman

    const formData = $(this).serialize();

    // 1. Update Chart PO
    $.ajax({
        url: '<?php echo $BaseUrl; ?>/models/get_chart_po.php',
        type: 'POST',
        data: formData,
        dataType: 'json',
        success: function(response) {
            renderChart(response.labels, response.data);
        },
        error: function(xhr, status, error) {
            console.error("AJAX Error PO: " + error);
        }
    });

    // 2. Update Chart Realisasi
    $.ajax({
        url: '<?php echo $BaseUrl; ?>/models/get_chart_real.php',
        type: 'POST',
        data: formData,
        dataType: 'json',
        success: function(response) {
            renderChartReal(response.labels_real, response.data_real);
        },
        error: function(xhr, status, error) {
            console.error("AJAX Error Realisasi: " + error);
        }
    });
});
</script>

<script>
let chartInstance_real;

// fungsi render chart untuk realisasi
function renderChartReal(labels, dataValues) {
    const ctx = document.getElementById('barChartReal').getContext('2d');
    
    if (chartInstance_real) {
        chartInstance_real.destroy(); // hapus chart lama
    }

    chartInstance_real = new Chart(ctx, {
        type: 'bar',
        data: {
            labels: labels,
            datasets: [{
                label: 'Total Realisasi',
                data: dataValues,
                backgroundColor: getRandomColors(labels.length),
                borderColor: 'rgba(0,0,0,0.8)',
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: { y: { beginAtZero: true } },
            plugins: {
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            let value = context.parsed.y ?? context.parsed; 
                            if (typeof value === 'number') {
                                return value.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
                            }
                            return value;
                        }
                    }
                },
                datalabels: {
                    formatter: function(value) {
                        if (typeof value === 'number') {
                            return value.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
                        }
                        return value;
                    }
                }
            },
            scales: {
                y: {
                    ticks: {
                        callback: function(value) {
                            return value.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
                        }
                    }
                }
            }
        }
    });
}

// saat pertama kali load halaman
renderChartReal(<?php echo json_encode($labels_real); ?>, <?php echo json_encode($data_real); ?>);

</script>

<script>
    document.addEventListener("DOMContentLoaded", function(){
        let searchBox = document.getElementById("searchDaerah");
        let listBox = document.getElementById("listDaerah");
        let hiddenInput = document.getElementById("hiddenDaerah");
    
        // Tampilkan/hilangkan list
        searchBox.addEventListener("focus", function(){
            listBox.style.display = "block";
        });
    
        // Filter pencarian
        searchBox.addEventListener("keyup", function(){
            let filter = this.value.toLowerCase();
            let items = listBox.getElementsByTagName("div");
            for (let i = 0; i < items.length; i++) {
                let txtValue = items[i].textContent || items[i].innerText;
                items[i].style.display = txtValue.toLowerCase().indexOf(filter) > -1 ? "" : "none";
            }
        });
    
        // Pilih item
        listBox.addEventListener("click", function(e){
            if(e.target && e.target.tagName === "DIV") {
                searchBox.value = e.target.innerText;
                hiddenInput.value = e.target.getAttribute("data-value");
                listBox.style.display = "none";
            }
        });
    
        // Klik di luar untuk tutup
        document.addEventListener("click", function(e){
            if (!e.target.closest(".custom-select-wrapper")) {
                listBox.style.display = "none";
            }
        });
    });
</script>

<script>
    document.addEventListener("DOMContentLoaded", function(){
        let searchBox = document.getElementById("searchDaerah2");
        let listBox = document.getElementById("listDaerah2");
        let hiddenInput = document.getElementById("hiddenDaerah2");
    
        // Tampilkan/hilangkan list
        searchBox.addEventListener("focus", function(){
            listBox.style.display = "block";
        });
    
        // Filter pencarian
        searchBox.addEventListener("keyup", function(){
            let filter = this.value.toLowerCase();
            let items = listBox.getElementsByTagName("div");
            for (let i = 0; i < items.length; i++) {
                let txtValue = items[i].textContent || items[i].innerText;
                items[i].style.display = txtValue.toLowerCase().indexOf(filter) > -1 ? "" : "none";
            }
        });
    
        // Pilih item
        listBox.addEventListener("click", function(e){
            if(e.target && e.target.tagName === "DIV") {
                searchBox.value = e.target.innerText;
                hiddenInput.value = e.target.getAttribute("data-value");
                listBox.style.display = "none";
            }
        });
    
        // Klik di luar untuk tutup
        document.addEventListener("click", function(e){
            if (!e.target.closest(".custom-select-wrapper2")) {
                listBox.style.display = "none";
            }
        });
    });
</script>

