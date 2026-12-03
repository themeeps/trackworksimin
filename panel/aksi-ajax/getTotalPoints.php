<?php
// Koneksi ke database
include "../../config.php";
include "../../fungsi.php";

// Cek koneksi
if ($db->connect_error) {
    die("Connection failed: " . $con->connect_error);
}

// Ambil bulan dan tahun saat ini
$currentMonth = date('m');
$currentYear = date('Y');

if(!empty($_SESSION['userAdmin'])){
    $fltradm = "AND a.user_created IN (".$_SESSION['userAdmin'].")";
    $fltradm2 = "AND b.user_created IN (".$_SESSION['userAdmin'].")";
    $fltradm3 = "AND user_created IN (".$_SESSION['userAdmin'].")";
}

if($_SESSION['cusId'] == '0') {
    if(!empty($_SESSION['custCode'])){

        // Query untuk total poin bulan ini
        $queryMonth = "SELECT a.total_point, b.total, a.total_point+b.total AS total_inc FROM(
        SELECT 
        a.id_customer,
        b.nama_cabang, 
        a.nama_customer,
        IFNULL(a.thn_po,0) AS thn_po,
        IFNULL(SUM(c.total_point),0) AS total_point
        FROM tbl_po_detail a 
        LEFT JOIN tbl_cabang b ON a.daerah = b.kode_cabang
        LEFT JOIN tbl_po_realisasi c ON a.id_po_detail = c.id_po_detail
        LEFT JOIN tbl_barang d ON c.id_barang = d.id_barang
        LEFT JOIN tbl_ukuran e ON d.id_ukuran = e.id_ukuran
        WHERE a.id_customer = '$_SESSION[cusId]' AND a.thn_po = '".$currentYear."' AND a.bln_poid = '".$currentMonth."' $fltradm AND a.daerah = '$_SESSION[cabangId]'
        ) AS a LEFT JOIN (
        SELECT IFNULL(SUM(b.total_point),0) AS total FROM tbl_po_detail a LEFT JOIN tbl_po_realisasi b ON a.id_po_detail = b.id_po_detail 
        WHERE a.id_customer IN (".$_SESSION['custCode'].") $fltradm AND a.thn_po = '".$currentYear."' AND a.bln_poid = '".$currentMonth."'
        ) AS b ON 1=1";
        $resultMonth = $db->query($queryMonth);
        $totalMonth = 0;
        if ($resultMonth->num_rows > 0) {
            $row = $resultMonth->fetch_assoc();
            $totalMonth = $row['total_inc'];
        }

        // Query untuk total poin tahun ini
        $queryYear = "SELECT a.total_point, b.total, a.total_point+b.total AS total_inc FROM(
        SELECT 
        a.id_customer,
        b.nama_cabang, 
        a.nama_customer,
        IFNULL(a.thn_po,0) AS thn_po,
        IFNULL(SUM(c.total_point),0) AS total_point
        FROM tbl_po_detail a 
        LEFT JOIN tbl_cabang b ON a.daerah = b.kode_cabang
        LEFT JOIN tbl_po_realisasi c ON a.id_po_detail = c.id_po_detail
        LEFT JOIN tbl_barang d ON c.id_barang = d.id_barang
        LEFT JOIN tbl_ukuran e ON d.id_ukuran = e.id_ukuran
        WHERE a.id_customer = '".$_SESSION['cusId']."' AND a.thn_po = '".$currentYear."' $fltradm AND a.daerah = '$_SESSION[cabangId]'
        ) AS a LEFT JOIN (
        SELECT IFNULL(SUM(b.total_point),0) AS total FROM tbl_po_detail a LEFT JOIN tbl_po_realisasi b ON a.id_po_detail = b.id_po_detail 
        WHERE a.id_customer IN (".$_SESSION['custCode'].") $fltradm AND a.thn_po = '".$currentYear."'
        ) AS b ON 1=1";
        $resultYear = $db->query($queryYear);
        $totalYear = 0;
        if ($resultYear->num_rows > 0) {
            $row = $resultYear->fetch_assoc();
            $totalYear = $row['total_inc'];
        }
    } else {

        // Query untuk total poin bulan ini
        $queryMonth = "SELECT a.total_point, b.total, a.total_point+b.total AS total_inc FROM(
        SELECT 
        a.id_customer,
        b.nama_cabang, 
        a.nama_customer,
        IFNULL(a.thn_po,0) AS thn_po,
        IFNULL(SUM(c.total_point),0) AS total_point
        FROM tbl_po_detail a 
        LEFT JOIN tbl_cabang b ON a.daerah = b.kode_cabang
        LEFT JOIN tbl_po_realisasi c ON a.id_po_detail = c.id_po_detail
        LEFT JOIN tbl_barang d ON c.id_barang = d.id_barang
        LEFT JOIN tbl_ukuran e ON d.id_ukuran = e.id_ukuran
        WHERE a.id_customer = '$_SESSION[cusId]' AND a.thn_po = '".$currentYear."' AND a.bln_poid = '".$currentMonth."' $fltradm AND a.daerah = '$_SESSION[cabangId]'
        ) AS a LEFT JOIN (
        SELECT IFNULL(SUM(b.total_point),0) AS total FROM tbl_po_detail a LEFT JOIN tbl_po_realisasi b ON a.id_po_detail = b.id_po_detail 
        WHERE a.id_customer IN (NULL) $fltradm AND a.thn_po = '".$currentYear."' AND a.bln_poid = '".$currentMonth."'
        ) AS b ON 1=1";
        $resultMonth = $db->query($queryMonth);
        $totalMonth = 0;
        if ($resultMonth->num_rows > 0) {
            $row = $resultMonth->fetch_assoc();
            $totalMonth = $row['total_inc'];
        }

        // Query untuk total poin tahun ini
        $queryYear = "SELECT a.total_point, b.total, a.total_point+b.total AS total_inc FROM(
        SELECT 
        a.id_customer,
        b.nama_cabang, 
        a.nama_customer,
        IFNULL(a.thn_po,0) AS thn_po,
        IFNULL(SUM(c.total_point),0) AS total_point
        FROM tbl_po_detail a 
        LEFT JOIN tbl_cabang b ON a.daerah = b.kode_cabang
        LEFT JOIN tbl_po_realisasi c ON a.id_po_detail = c.id_po_detail
        LEFT JOIN tbl_barang d ON c.id_barang = d.id_barang
        LEFT JOIN tbl_ukuran e ON d.id_ukuran = e.id_ukuran
        WHERE a.id_customer = '".$_SESSION['cusId']."' AND a.thn_po = '".$currentYear."' $fltradm AND a.daerah = '$_SESSION[cabangId]'
        ) AS a LEFT JOIN (
        SELECT IFNULL(SUM(b.total_point),0) AS total FROM tbl_po_detail a LEFT JOIN tbl_po_realisasi b ON a.id_po_detail = b.id_po_detail 
        WHERE a.id_customer IN (NULL) $fltradm AND a.thn_po = '".$currentYear."'
        ) AS b ON 1=1";
        $resultYear = $db->query($queryYear);
        $totalYear = 0;
        if ($resultYear->num_rows > 0) {
            $row = $resultYear->fetch_assoc();
            $totalYear = $row['total_inc'];
        }
    }
} 

// Else Ketika Kode Customer Bukan 0
else {
    if(!empty($_SESSION['custCode'])){

        // Query untuk total poin bulan ini
        $queryMonth = "SELECT a.total_point, b.total_inc FROM (WITH LatestPoDetail AS (
            SELECT 
                f.id_customer,
                b.nama_cabang, 
                f.nama_customer,
                IFNULL(a.bln_poid,0) AS bln_poid,
                IFNULL(c.total_point,0) AS total_point
            FROM tbl_customer f
            LEFT JOIN tbl_po_detail a ON a.id_customer = f.id_customer AND a.bln_poid = '".$currentMonth."' AND a.thn_po = '".$currentYear."' $fltradm
            LEFT JOIN tbl_cabang b ON f.kode_cabang = b.kode_cabang
            LEFT JOIN tbl_po_realisasi c ON a.id_po_detail = c.id_po_detail
            LEFT JOIN tbl_barang d ON c.id_barang = d.id_barang
            LEFT JOIN tbl_ukuran e ON d.id_ukuran = e.id_ukuran
            WHERE f.id_customer = '".$_SESSION['cusId']."'
        ),
        MaxPoid AS (
            SELECT 
            COALESCE(MAX(b.id_po_detail), 0) AS id_po_detail, 
            c.id_customer, 
            COALESCE(MAX(b.bln_poid), 0) AS max_bln_poid
        FROM 
            tbl_customer c
        LEFT JOIN 
            tbl_po_detail b ON c.id_customer = b.id_customer
            AND b.bln_poid = '".$currentMonth."'
            AND b.thn_po = '".$currentYear."'
            $fltradm2
        WHERE 
            c.id_customer = '".$_SESSION['cusId']."'
        GROUP BY 
            c.id_customer
        )
        SELECT 
            max_poid.id_po_detail,
            a.id_customer, 
            a.nama_cabang, 
            a.nama_customer, 
            'inc' AS cust_inc,
            COALESCE(SUM(CASE WHEN a.bln_poid = '".$currentMonth."' THEN a.total_point ELSE 0 END), 0) AS total_point
        FROM LatestPoDetail a
        JOIN MaxPoid max_poid ON a.id_customer = max_poid.id_customer
        GROUP BY a.id_customer, a.nama_customer, a.nama_cabang
        ORDER BY a.id_customer
        ) AS a LEFT JOIN (
        WITH LatestPoDetail AS (
            SELECT 
                a.id_customer,
                b.nama_cabang, 
                f.nama_customer,
                IFNULL(a.bln_poid,0) AS bln_poid,
                IFNULL(c.total_point,0) AS total_point
            FROM tbl_customer f
            LEFT JOIN tbl_po_detail a ON a.id_customer = f.id_customer AND a.bln_poid = '".$currentMonth."' AND a.thn_po = '".$currentYear."' $fltradm
            LEFT JOIN tbl_cabang b ON a.daerah = b.kode_cabang
            LEFT JOIN tbl_po_realisasi c ON a.id_po_detail = c.id_po_detail
            LEFT JOIN tbl_barang d ON c.id_barang = d.id_barang
            LEFT JOIN tbl_ukuran e ON d.id_ukuran = e.id_ukuran
            WHERE f.id_customer IN (".$_SESSION['custCode'].") 
        ),
        MaxPoid AS (
            SELECT 
                COALESCE(MAX(b.id_po_detail), 0) AS id_po_detail, 
                c.id_customer, 
                COALESCE(MAX(b.bln_poid), 0) AS max_bln_poid
            FROM 
                tbl_customer c
            LEFT JOIN 
                tbl_po_detail b ON c.id_customer = b.id_customer
                AND b.bln_poid = '".$currentMonth."'
                AND b.thn_po = '".$currentYear."'
                $fltradm2
            WHERE 
                c.id_customer IN (".$_SESSION['custCode'].")
            GROUP BY 
                c.id_customer
        )
        SELECT 
            max_poid.id_po_detail,
            a.id_customer, 
            a.nama_cabang, 
            a.nama_customer, 
            'inc' AS cust_inc,
            COALESCE(SUM(CASE WHEN a.bln_poid = '".$currentMonth."' THEN a.total_point ELSE 0 END), 0) AS total_inc
        FROM LatestPoDetail a
        JOIN MaxPoid max_poid ON a.id_customer = max_poid.id_customer
        GROUP BY cust_inc
        ORDER BY a.id_customer) AS b ON a.cust_inc = b.cust_inc";
        $resultMonth = $db->query($queryMonth);
        $totalMonth = 0;
        if ($resultMonth->num_rows > 0) {
            $row = $resultMonth->fetch_assoc();
            $totalMonth = $row['total_point']+$row['total_inc'];
        }

        // Query untuk total poin tahun ini
        $queryYear = "SELECT a.total_point, b.total_inc FROM (WITH LatestPoDetail AS (
            SELECT 
                f.id_customer,
                b.nama_cabang, 
                f.nama_customer,
                IFNULL(a.thn_po,0) AS thn_po,
                IFNULL(c.total_point,0) AS total_point
            FROM tbl_customer f
            LEFT JOIN tbl_po_detail a ON a.id_customer = f.id_customer AND a.thn_po = '".$currentYear."' $fltradm
            LEFT JOIN tbl_cabang b ON f.kode_cabang = b.kode_cabang
            LEFT JOIN tbl_po_realisasi c ON a.id_po_detail = c.id_po_detail
            LEFT JOIN tbl_barang d ON c.id_barang = d.id_barang
            LEFT JOIN tbl_ukuran e ON d.id_ukuran = e.id_ukuran
            WHERE f.id_customer = '".$_SESSION['cusId']."'
        ),
        MaxPoid AS (
            SELECT 
            COALESCE(MAX(b.id_po_detail), 0) AS id_po_detail, 
            c.id_customer, 
            COALESCE(MAX(b.bln_poid), 0) AS max_bln_poid
        FROM 
            tbl_customer c
        LEFT JOIN 
            tbl_po_detail b ON c.id_customer = b.id_customer
            AND b.thn_po = '".$currentYear."'
            $fltradm2
        WHERE 
            c.id_customer = '".$_SESSION['cusId']."'
        GROUP BY 
            c.id_customer
        )
        SELECT 
            max_poid.id_po_detail,
            a.id_customer, 
            a.nama_cabang, 
            a.nama_customer, 
            'inc' AS cust_inc,
            COALESCE(SUM(CASE WHEN a.thn_po = '".$currentYear."' THEN a.total_point ELSE 0 END), 0) AS total_point
        FROM LatestPoDetail a
        JOIN MaxPoid max_poid ON a.id_customer = max_poid.id_customer
        GROUP BY a.id_customer, a.nama_customer, a.nama_cabang
        ORDER BY a.id_customer
        ) AS a LEFT JOIN (
        WITH LatestPoDetail AS (
            SELECT 
                a.id_customer,
                b.nama_cabang, 
                f.nama_customer,
                IFNULL(a.thn_po,0) AS thn_po,
                IFNULL(c.total_point,0) AS total_point
            FROM tbl_customer f
            LEFT JOIN tbl_po_detail a ON a.id_customer = f.id_customer AND a.thn_po = '".$currentYear."' $fltradm
            LEFT JOIN tbl_cabang b ON a.daerah = b.kode_cabang
            LEFT JOIN tbl_po_realisasi c ON a.id_po_detail = c.id_po_detail
            LEFT JOIN tbl_barang d ON c.id_barang = d.id_barang
            LEFT JOIN tbl_ukuran e ON d.id_ukuran = e.id_ukuran
            WHERE f.id_customer IN (".$_SESSION['custCode'].") 
        ),
        MaxPoid AS (
            SELECT 
                COALESCE(MAX(b.id_po_detail), 0) AS id_po_detail, 
                c.id_customer, 
                COALESCE(MAX(b.bln_poid), 0) AS max_bln_poid
            FROM 
                tbl_customer c
            LEFT JOIN 
                tbl_po_detail b ON c.id_customer = b.id_customer
                AND b.thn_po = '".$currentYear."'
                $fltradm2
            WHERE 
                c.id_customer IN (".$_SESSION['custCode'].")
            GROUP BY 
                c.id_customer
        )
        SELECT 
            max_poid.id_po_detail,
            a.id_customer, 
            a.nama_cabang, 
            a.nama_customer, 
            'inc' AS cust_inc,
            COALESCE(SUM(CASE WHEN a.thn_po = '".$currentYear."' THEN a.total_point ELSE 0 END), 0) AS total_inc
        FROM LatestPoDetail a
        JOIN MaxPoid max_poid ON a.id_customer = max_poid.id_customer
        GROUP BY cust_inc
        ORDER BY a.id_customer) AS b ON a.cust_inc = b.cust_inc";
        $resultYear = $db->query($queryYear);
        $totalYear = 0;
        if ($resultYear->num_rows > 0) {
            $row = $resultYear->fetch_assoc();
            $totalYear = $row['total_point']+$row['total_inc'];
        }
    } else {
        // Query untuk total poin bulan ini
        $queryMonth = "WITH LatestPoDetail AS (
            SELECT 
                a.id_customer,
                b.nama_cabang, 
                f.nama_customer,
                a.bln_poid,
                c.total_point
            FROM tbl_po_detail a
            JOIN tbl_cabang b ON a.daerah = b.kode_cabang
            JOIN tbl_po_realisasi c ON a.id_po_detail = c.id_po_detail
            JOIN tbl_barang d ON c.id_barang = d.id_barang
            JOIN tbl_ukuran e ON d.id_ukuran = e.id_ukuran
            JOIN tbl_customer f ON a.id_customer = f.id_customer
            WHERE a.id_customer = '$_SESSION[cusId]'
            AND a.bln_poid = '".$currentMonth."'
            AND a.thn_po = '".$currentYear."'
            $fltradm
        ),
        MaxPoid AS (
            SELECT 
            MAX(id_po_detail) AS id_po_detail, 
                id_customer, 
                MAX(bln_poid) AS max_bln_poid
            FROM tbl_po_detail
            WHERE id_customer = '$_SESSION[cusId]'
            AND bln_poid = '".$currentMonth."'
            AND thn_po = '".$currentYear."'
            $fltradm3
            GROUP BY id_customer
        )
        SELECT 
            max_poid.id_po_detail,
            a.id_customer, 
            a.nama_cabang, 
            a.nama_customer, 
            COALESCE(SUM(CASE WHEN a.bln_poid = '".$currentMonth."' THEN a.total_point ELSE 0 END), 0) AS total_point
        FROM LatestPoDetail a
        JOIN MaxPoid max_poid ON a.id_customer = max_poid.id_customer
        GROUP BY a.id_customer, a.nama_customer, a.nama_cabang
        ORDER BY a.id_customer";
        $resultMonth = $db->query($queryMonth);
        $totalMonth = 0;
        if ($resultMonth->num_rows > 0) {
            $row = $resultMonth->fetch_assoc();
            $totalMonth = $row['total_point'];
        }

        // Query untuk total poin tahun ini
        $queryYear = "WITH LatestPoDetail AS (
            SELECT 
                a.id_customer,
                b.nama_cabang, 
                f.nama_customer,
                a.thn_po,
                c.total_point
            FROM tbl_po_detail a
            JOIN tbl_cabang b ON a.daerah = b.kode_cabang
            JOIN tbl_po_realisasi c ON a.id_po_detail = c.id_po_detail
            JOIN tbl_barang d ON c.id_barang = d.id_barang
            JOIN tbl_ukuran e ON d.id_ukuran = e.id_ukuran
            JOIN tbl_customer f ON a.id_customer = f.id_customer
            WHERE a.id_customer = '$_SESSION[cusId]'
            AND a.thn_po = '".$currentYear."'
            $fltradm
        ),
        MaxPoid AS (
            SELECT 
            MAX(id_po_detail) AS id_po_detail, 
                id_customer
            FROM tbl_po_detail
            WHERE id_customer = '$_SESSION[cusId]'
            AND thn_po = '".$currentYear."'
            $fltradm3
            GROUP BY id_customer
        )
        SELECT 
            max_poid.id_po_detail,
            a.id_customer, 
            a.nama_cabang, 
            a.nama_customer, 
            COALESCE(SUM(CASE WHEN a.thn_po = '".$currentYear."' THEN a.total_point ELSE 0 END), 0) AS total_point
        FROM LatestPoDetail a
        JOIN MaxPoid max_poid ON a.id_customer = max_poid.id_customer
        GROUP BY a.id_customer, a.nama_customer, a.nama_cabang
        ORDER BY a.id_customer";
        $resultYear = $db->query($queryYear);
        $totalYear = 0;
        if ($resultYear->num_rows > 0) {
            $row = $resultYear->fetch_assoc();
            $totalYear = $row['total_point'];
        }
    }
}
// Mengembalikan data dalam format JSON
echo json_encode([
    'totalMonth' => rupiah($totalMonth),
    'totalYear' => rupiah($totalYear)
]);

// Tutup koneksi
$con->close();
?>
