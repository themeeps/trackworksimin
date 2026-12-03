<style>
/* Styling untuk Info Box Summary */
.info-box {
    border-radius: 8px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    border-left: 4px solid #109dd4ff;
}

.bg-gradient-info {
    background: linear-gradient(135deg, #17a2b8 0%, #138496 100%) !important;
    color: white;
}

.info-box-icon {
    width: 60px;
    height: 100%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 24px;
    background: rgba(255,255,255,0.2) !important;
}

.info-box-content {
    flex: 1;
}

.summary-items {
    display: flex;
    flex-direction: column;
    gap: 4px;
}

.summary-item {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 2px 0;
}

.summary-label {
    font-size: 12px;
    font-weight: 500;
    opacity: 0.9;
}

.summary-value {
    font-size: 13px;
    font-weight: 700;
    background: rgba(255,255,255,0.2);
    padding: 1px 6px;
    border-radius: 4px;
    min-width: 60px;
    text-align: center;
}

.progress {
    background: rgba(255,255,255,0.3);
    border-radius: 2px;
}

.progress-bar {
    background: rgba(255,255,255,0.7);
}

.summary-desc {
    display: block;
    margin-top: 3px;
    font-style: italic;
}

/* Animasi untuk update nilai */
.value-update {
    animation: highlight 0.6s ease;
}

@keyframes highlight {
    0% { background: rgba(255,255,255,0.2); }
    50% { background: rgba(255,255,255,0.5); }
    100% { background: rgba(255,255,255,0.2); }
}
</style>

<?php
include "config.php";

// Ambil parameter yang diperlukan
$kode = isset($_GET['edit']) ? $_GET['edit'] : '';
$user = isset($_GET['userapp']) ? $_GET['userapp'] : '';
$area = isset($_GET['area']) ? $_GET['area'] : '';
$tujuan = isset($_GET['tujuan']) ? $_GET['tujuan'] : '';
?>

<!-- Filter Section untuk DataTables -->
<div class="row" style="margin-bottom: 15px;">
    <div class="col-md-3">
        <label>Motif:</label>
        <select id="filterMotif" class="form-control select2">
            <option value="">Semua Motif</option>
            <?php
            // Query untuk mengambil daftar motif
            $queryMotif = mysqli_query($con, "SELECT DISTINCT motif FROM tbl_po_transaksi WHERE motif IS NOT NULL AND motif != '' ORDER BY motif");
            while($motif = mysqli_fetch_array($queryMotif)) {
                echo '<option value="'.$motif['motif'].'">'.$motif['motif'].'</option>';
            }
            ?>
        </select>
    </div>
    <!-- <div class="col-md-3">
        <label>Status:</label>
        <select id="filterStatus" class="form-control">
            <option value="">Semua Status</option>
            <option value="outstanding">Outstanding</option>
            <option value="completed">Completed</option>
            <option value="partial">Partial</option>
        </select>
    </div> -->
    <div class="col-md-3">
        <label>&nbsp;</label><br>
        <button id="btnResetFilter" class="btn btn-default">Reset Filter</button>
    </div>

    <div class="col-md-6">
        <div class="info-box bg-gradient-info">
            <span class="info-box-icon" style="display: flex; align-items: center; justify-content: center;">
                <i class="fa fa-filter"></i>
            </span>
            <div class="info-box-content" style="padding: 10px 10px 10px 0;">
                <span class="info-box-text" style="font-size: 14px; font-weight: 600; margin-bottom: 8px;">
                    SUMMARY FILTER
                </span>
                <div class="summary-items">
                    <div class="summary-item">
                        <span class="summary-label">PO:</span>
                        <span class="summary-value" id="total-po-filter">0</span>
                    </div>
                    <div class="summary-item">
                        <span class="summary-label">Realisasi:</span>
                        <span class="summary-value" id="total-realisasi-filter">0</span>
                    </div>
                    <div class="summary-item">
                        <span class="summary-label">Outstanding:</span>
                        <span class="summary-value" id="total-outstanding-filter">0</span>
                    </div>
                </div>
                <div class="progress" style="height: 3px; margin: 5px 0 0 0;">
                    <div class="progress-bar" style="width: 100%"></div>
                </div>
                <small class="summary-desc" id="filter-desc" style="font-size: 11px; opacity: 0.8;">
                    All Motifs & Status
                </small>
            </div>
        </div>
    </div>
</div>

<table id="tabel-po" class="table table-condensed table-striped table-bordered nowrap" style="width:100%">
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
    <tbody>
        <!-- Data akan diisi oleh DataTables -->
    </tbody>
    <tfoot>
        <tr style="background-color: #f8f9fa; font-weight: bold;">
            <td colspan="4" style="text-align: right;">Total:</td>
            <td id="total-forecast">0</td>
            <td id="total-po">0</td>
            <td id="total-realisasi">0</td>
            <td id="total-outstanding">0</td>
            <td colspan="2"></td>
        </tr>
    </tfoot>
</table>