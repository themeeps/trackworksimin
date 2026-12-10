-- =====================================================================
-- Deploy menu "Status Produksi" ke DB OPERASIONAL (hosting)
-- Jalankan di phpMyAdmin hosting > database siminpgk > tab SQL.
-- Idempoten: aman walau tidak sengaja dijalankan 2x (ada pengecekan).
-- Prasyarat kode (deploy file-nya juga):
--   - controllers/main.php  (ada case 'STATUS-PRODUKSI')
--   - views/status-produksi.php
--   - status_produksi_data.php      (BARU: daftar kombinasi)
--   - update_status_produksi.php    (BARU: update status massal)
-- =====================================================================

-- 0) Tambah nilai ENUM baru 'Lewat Jadwal Produksi' ke kolom status_barang.
--    WAJIB: tanpa ini, update ke status baru akan tersimpan jadi string kosong.
--    Menambah nilai di akhir ENUM = operasi cepat (tidak rebuild tabel).
ALTER TABLE tbl_po_transaksi
  MODIFY COLUMN status_barang
  ENUM('Ready','Tidak Produksi','Tidak ada Stok','Rencana Produksi','Lewat Jadwal Produksi') NOT NULL;

-- 1) Tambah baris menu di bawah REALISASI (parent dicari via permalink)
INSERT INTO tbl_menu (nama_menu, permalink, link, icon, parent_id, urutan)
SELECT 'Status Produksi', 'STATUS-PRODUKSI', 'status-produksi', 'fa fa-circle-o',
       m.id_menu, 5
FROM tbl_menu m
WHERE m.permalink = 'REALISASI'
  AND NOT EXISTS (SELECT 1 FROM tbl_menu x WHERE x.permalink = 'STATUS-PRODUKSI')
LIMIT 1;

SET @newid = (SELECT id_menu FROM tbl_menu WHERE permalink = 'STATUS-PRODUKSI' LIMIT 1);

-- 2) Beri akses ke semua user yang sudah bisa melihat sub-menu REALISASI
INSERT INTO tbl_permission (id_menu, id_user)
SELECT @newid, t.id_user
FROM (
    SELECT DISTINCT p.id_user
    FROM tbl_permission p
    JOIN tbl_menu c   ON p.id_menu = c.id_menu
    JOIN tbl_menu par ON c.parent_id = par.id_menu
    WHERE par.permalink = 'REALISASI'
) t
WHERE NOT EXISTS (
    SELECT 1 FROM tbl_permission e
    WHERE e.id_menu = @newid AND e.id_user = t.id_user
);

-- 3) (opsional) cek hasil
SELECT * FROM tbl_menu WHERE permalink = 'STATUS-PRODUKSI';
SELECT COUNT(*) AS user_diberi_akses FROM tbl_permission WHERE id_menu = @newid;
