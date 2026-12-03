<?php
require_once "../config.php";

error_reporting(E_ALL);
ini_set('display_errors', 0);
header('Content-Type: application/json; charset=utf-8');

// Tabel yang user_created/userid-nya ikut diubah
$TABEL_TARGET = [
    'tbl_po_detail'           => ['kolom' => 'id_po_detail', 'sumber' => 'id_po_detail'],
    'tbl_po'                  => ['kolom' => 'id_po',        'sumber' => 'id_po'],
    'tbl_po_realisasi'        => ['kolom' => 'id_po_detail', 'sumber' => 'id_po_detail'],
    'tbl_po_transaksi'        => ['kolom' => 'id_po_detail', 'sumber' => 'id_po_detail'],
    'tbl_po_transaksi_detail' => ['kolom' => 'id_po_detail', 'sumber' => 'id_po_detail'],
];

// Bila Admin To belum punya forecast di bulan/tahun tersebut:
// 'pindah' = pindahkan forecast milik Admin From
// 'lewati' = biarkan id_forecast lama
// 'gagal'  = batalkan seluruh proses
$JIKA_FORECAST_TO_KOSONG = 'pindah';

function gagal($pesan, $kode = 400) {
    http_response_code($kode);
    echo json_encode(['status' => 'error', 'message' => $pesan], JSON_UNESCAPED_UNICODE);
    exit;
}

/*  1. Input  */
$bulan     = trim($_POST['bulan']     ?? '');
$tahun     = trim($_POST['tahun']     ?? '');
$tujuan    = trim($_POST['tujuan']    ?? 'all');
$user_from = trim($_POST['user_from'] ?? '');
$user_to   = trim($_POST['user_to']   ?? '');

$daerah = json_decode($_POST['daerah'] ?? '[]', true);
$daerah = is_array($daerah) ? array_values(array_filter(array_map('trim', $daerah), 'strlen')) : [];

if ($bulan === '' || $tahun === '')       gagal('Bulan dan tahun wajib dipilih.');
if ($user_from === '' || $user_to === '') gagal('Admin From dan Admin To wajib dipilih.');
if (!$daerah)                             gagal('Daerah wajib dipilih minimal satu.');
if (strcasecmp($user_from, $user_to) === 0) gagal('Admin From dan Admin To tidak boleh sama.');

/*  2. userid milik Admin To  */
$stmt = mysqli_prepare($con, "SELECT id_user FROM tbl_users WHERE username = ? LIMIT 1");
if (!$stmt) gagal('Query userid gagal: ' . mysqli_error($con), 500);

mysqli_stmt_bind_param($stmt, 's', $user_to);
mysqli_stmt_execute($stmt);
$admin = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
mysqli_stmt_close($stmt);

if (!$admin) gagal('Admin To "' . $user_to . '" tidak ditemukan di tbl_users.');
$userid_to = $admin['id_user'];

/*  3. Ambil ID dari tbl_po_detail milik ADMIN FROM  */
$where  = "bln_po = ? AND thn_po = ? AND user_created = ?";
$params = [$bulan, $tahun, $user_from];

if ($tujuan !== 'all' && $tujuan !== '') {
    $where   .= " AND tujuan = ?";
    $params[] = $tujuan;
}

$where .= " AND daerah IN (" . implode(',', array_fill(0, count($daerah), '?')) . ")";
$params = array_merge($params, $daerah);

$stmt = mysqli_prepare($con,
    "SELECT id_po_detail, id_po, id_forecast FROM tbl_po_detail WHERE $where");
if (!$stmt) gagal('Query pencarian PO gagal: ' . mysqli_error($con), 500);

mysqli_stmt_bind_param($stmt, str_repeat('s', count($params)), ...$params);
mysqli_stmt_execute($stmt);
$hasil = mysqli_stmt_get_result($stmt);

$ids = ['id_po_detail' => [], 'id_po' => [], 'id_forecast' => []];
while ($baris = mysqli_fetch_assoc($hasil)) {
    foreach ($ids as $kolom => $x) {
        if (!empty($baris[$kolom])) $ids[$kolom][] = (int) $baris[$kolom];
    }
}
mysqli_stmt_close($stmt);

foreach ($ids as $kolom => $x) {
    $ids[$kolom] = array_unique($ids[$kolom]);
}

if (!$ids['id_po_detail']) gagal('Tidak ada data PO yang cocok dengan filter tersebut.');

/*  3b. id_forecast milik ADMIN TO (bulan & tahun sama)  */
$stmt = mysqli_prepare($con,
    "SELECT id_forecast FROM tbl_forecast
     WHERE bln_forecast = ? AND thn_forecast = ? AND user_created = ?
     LIMIT 1");
if (!$stmt) gagal('Query forecast Admin To gagal: ' . mysqli_error($con), 500);

mysqli_stmt_bind_param($stmt, 'sss', $bulan, $tahun, $user_to);
mysqli_stmt_execute($stmt);
$rowF = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
mysqli_stmt_close($stmt);

$forecast_to = $rowF ? (int) $rowF['id_forecast'] : 0;

/*  4. Update dalam satu transaksi  */
mysqli_begin_transaction($con);

$ringkasan   = [];
$total_baris = 0;
$catatan     = [];

try {
    // 4a. Ganti kepemilikan di tabel-tabel utama
    foreach ($TABEL_TARGET as $tabel => $cfg) {

        $daftar_id = $ids[$cfg['sumber']];
        if (!$daftar_id) { $ringkasan[$tabel] = '0 baris'; continue; }

        $in  = implode(',', $daftar_id);
        $sql = "UPDATE `$tabel`
                SET user_created = ?, userid = ?, user_updated = ?, updated_at = NOW()
                WHERE {$cfg['kolom']} IN ($in) AND user_created = ?";

        $stmt = mysqli_prepare($con, $sql);
        if (!$stmt) throw new Exception("Gagal menyiapkan update $tabel: " . mysqli_error($con));

        mysqli_stmt_bind_param($stmt, 'ssss', $user_to, $userid_to, $user_to, $user_from);
        if (!mysqli_stmt_execute($stmt)) {
            throw new Exception("Gagal update $tabel: " . mysqli_stmt_error($stmt));
        }

        $jumlah = max(mysqli_stmt_affected_rows($stmt), 0);
        mysqli_stmt_close($stmt);

        $ringkasan[$tabel] = $jumlah . ' baris';
        $total_baris += $jumlah;
    }

    $in_detail = implode(',', $ids['id_po_detail']);

    if ($forecast_to > 0) {
        // 4b. Arahkan id_forecast di tbl_po_detail ke milik Admin To
        $stmt = mysqli_prepare($con,
            "UPDATE tbl_po_detail SET id_forecast = ? WHERE id_po_detail IN ($in_detail)");
        if (!$stmt) throw new Exception('Gagal menyiapkan repoint forecast: ' . mysqli_error($con));

        mysqli_stmt_bind_param($stmt, 'i', $forecast_to);
        if (!mysqli_stmt_execute($stmt)) {
            throw new Exception('Gagal repoint forecast: ' . mysqli_stmt_error($stmt));
        }
        $ringkasan['id_forecast diarahkan ulang'] = max(mysqli_stmt_affected_rows($stmt), 0) . ' baris';
        mysqli_stmt_close($stmt);

        // Tandai forecast Admin To sebagai baru diperbarui
        $stmt = mysqli_prepare($con,
            "UPDATE tbl_forecast SET user_updated = ?, updated_at = NOW() WHERE id_forecast = ?");
        mysqli_stmt_bind_param($stmt, 'si', $user_to, $forecast_to);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);

        $catatan[] = 'id_forecast diarahkan ke milik Admin To (id ' . $forecast_to . ').';

    } elseif ($JIKA_FORECAST_TO_KOSONG === 'gagal') {
        throw new Exception("Admin To belum punya forecast untuk $bulan $tahun.");

    } elseif ($JIKA_FORECAST_TO_KOSONG === 'pindah' && $ids['id_forecast']) {
        // Admin To belum punya forecast -> pindahkan milik Admin From
        $inF  = implode(',', $ids['id_forecast']);
        $stmt = mysqli_prepare($con,
            "UPDATE tbl_forecast
             SET user_created = ?, userid = ?, user_updated = ?, updated_at = NOW()
             WHERE id_forecast IN ($inF) AND user_created = ?");
        if (!$stmt) throw new Exception('Gagal menyiapkan pindah forecast: ' . mysqli_error($con));

        mysqli_stmt_bind_param($stmt, 'ssss', $user_to, $userid_to, $user_to, $user_from);
        if (!mysqli_stmt_execute($stmt)) {
            throw new Exception('Gagal pindah forecast: ' . mysqli_stmt_error($stmt));
        }
        $jumlah = max(mysqli_stmt_affected_rows($stmt), 0);
        mysqli_stmt_close($stmt);

        $ringkasan['tbl_forecast'] = $jumlah . ' baris';
        $total_baris += $jumlah;
        $catatan[] = 'Admin To belum punya forecast, forecast Admin From dipindahkan.';

    } else {
        $catatan[] = 'Admin To belum punya forecast, id_forecast dibiarkan apa adanya.';
    }

    mysqli_commit($con);

} catch (Exception $e) {
    mysqli_rollback($con);
    gagal($e->getMessage(), 500);
}

/*  5. Response  */
echo json_encode([
    'status'      => 'success',
    'message'     => 'Switch PO berhasil. Total ' . $total_baris . ' baris diperbarui.',
    'jumlah_po'   => count($ids['id_po']),
    'jumlah_item' => count($ids['id_po_detail']),
    'total_baris' => $total_baris,
    'detail'      => $ringkasan,
    'catatan'     => $catatan,
], JSON_UNESCAPED_UNICODE);