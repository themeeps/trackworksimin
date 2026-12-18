<?php
include "config.php";

$filename = "History_Kirim_ASN_" . date('Ymd_His') . ".xls";

header("Content-Type: application/vnd.ms-excel; charset=utf-8");
header("Content-Disposition: attachment; filename=\"$filename\"");
header("Pragma: no-cache");
header("Expires: 0");

// Ambil parameter filter/pencarian dari URL
$search   = isset($_GET['search']) ? trim($_GET['search']) : '';
$keyword1 = isset($_GET['keyword1']) ? trim($_GET['keyword1']) : '';
$keyword2 = isset($_GET['keyword2']) ? trim($_GET['keyword2']) : '';
$keyword3 = isset($_GET['keyword3']) ? trim($_GET['keyword3']) : '';

$fltr = "";

// Filter dari kotak Search bawaan DataTables
if ($search !== '') {
    $s = '%' . mysqli_real_escape_string($con, $search) . '%';
    $fltr .= " AND (no_sj LIKE '$s' OR fullname LIKE '$s' OR username LIKE '$s' OR status LIKE '$s' OR warnings LIKE '$s')";
}

// Filter dari form pencarian atas (jika suatu saat diaktifkan)
if ($keyword1 !== '') {
    $p1 = '%' . mysqli_real_escape_string($con, $keyword1) . '%';
    $fltr .= " AND (no_sj LIKE '$p1' OR fullname LIKE '$p1' OR username LIKE '$p1')";
}
if ($keyword2 !== '') {
    $p2 = mysqli_real_escape_string($con, $keyword2);
    $fltr .= " AND status = '$p2'";
}
if ($keyword3 !== '') {
    $p3 = mysqli_real_escape_string($con, $keyword3);
    $fltr .= " AND DATE(tanggal_kirim) = '$p3'";
}

$query = mysqli_query($con, "SELECT * FROM tbl_asn_log WHERE 1=1 $fltr ORDER BY waktu_kirim DESC");
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
</head>
<body>
    <table border="1">
        <thead>
            <tr style="background-color: #28a745; color: #ffffff; font-weight: bold;">
                <th>No</th>
                <th>No SJ</th>
                <th>Tanggal SJ</th>
                <th>Nama User</th>
                <th>Username</th>
                <th>Waktu Kirim</th>
                <th>Status</th>
                <th>Warnings</th>
            </tr>
        </thead>
        <tbody>
            <?php
            if ($query && mysqli_num_rows($query) > 0) {
                $no = 1;
                while ($data = mysqli_fetch_assoc($query)) {
                    $status_text = ($data['status'] == 'success') ? 'Berhasil' : 'Gagal';

                    // Parse JSON warnings
                    $warnings_text = '-';
                    if (!empty($data['warnings']) && $data['warnings'] != '[]' && $data['warnings'] != '""') {
                        $warnings = json_decode($data['warnings'], true);
                        if (is_array($warnings) && !empty($warnings)) {
                            $warnings_text = implode('; ', $warnings);
                        } else {
                            $warnings_text = $data['warnings'];
                        }
                    }
            ?>
            <tr>
                <td style="text-align: center;"><?= $no++; ?></td>
                <td style="mso-number-format:'\@';"><?= htmlspecialchars($data['no_sj']); ?></td>
                <td style="text-align: center;"><?= date('d/m/Y', strtotime($data['tanggal_kirim'])); ?></td>
                <td><?= htmlspecialchars($data['fullname']); ?></td>
                <td><?= htmlspecialchars($data['username']); ?></td>
                <td style="text-align: center;"><?= date('d/m/Y H:i:s', strtotime($data['waktu_kirim'])); ?></td>
                <td style="text-align: center;"><?= $status_text; ?></td>
                <td><?= htmlspecialchars($warnings_text); ?></td>
            </tr>
            <?php
                }
            } else {
                echo '<tr><td colspan="8" style="text-align: center;">Tidak ada data</td></tr>';
            }
            ?>
        </tbody>
    </table>
</body>
</html>