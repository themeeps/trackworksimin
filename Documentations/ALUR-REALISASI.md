# Alur Lengkap Tab REALISASI (sampai finish)

Dokumen ini menelusuri **tab/menu REALISASI** di aplikasi admin SIMIN PGK
langkah demi langkah, dari membuka menu sampai data selesai dipakai di laporan.
Disusun dari pembacaan kode: `controllers/main.php` (modul `PO`,
`MASTER-REALISASI-ADMIN`, `REALISASI-PABRIK`, `REALISASI-PLANT`,
`KELOLA-OUTSTANDING`, `CEK-REALISASI-PLANT`), `models/main.php`,
`views/po*.php`, `views/realisasi-*.php`, `api/post_data_p*.php`, dan endpoint
`*_data.php` / `*_ajax.php`.

Pelengkap Bagian 12 di [DOKUMENTASI.md](DOKUMENTASI.md); di sini fokusnya
**sisi tab Realisasi dari sudut pandang operator (UI → AJAX → DB)**.

> Catatan navigasi: semua link berbentuk `<modul>&<aksi>=<nilai>&token=<token>.php`
> karena `.htaccess` me-rewrite `*.php` ke `index.php?modul=*`. `token` adalah
> nilai tetap dari `config.php`. Setiap sub-aksi memanggil
> `controllers/session.php` (wajib login, timeout 30 menit).

---

## 1. Isi menu REALISASI

| Sub-menu | Link (`.php`) | Modul router | Peran |
|---|---|---|---|
| Master Realisasi | `po.php` | `PO` | **Alur utama**: buat PO per customer, isi qty, catat realisasi |
| Master Realisasi Admin | `master-realisasi-admin.php` | `MASTER-REALISASI-ADMIN` | Versi lintas-user (tanpa filter `user_created`) |
| Realisasi Plant | `realisasi-pabrik.php` | `REALISASI-PABRIK` | Tarik/olah data SJ dari `tb_realisasi`/`tb_subrealisasi` |
| Data Outstanding | `kelola-outstanding.php` | `KELOLA-OUTSTANDING` | Lihat/hapus sisa outstanding |
| Cek Realisasi Plant | `cek-realisasi-plant.php` | `CEK-REALISASI-PLANT` | Cek data SJ plant |
| Realisasi Realtime | `realisasi-plant.php` | `REALISASI-PLANT` | Data SJ real-time kiriman plant via API (`tbl_p1..p5`) |

Menu terkait di luar grup (hasil akhir realisasi): **Generate Point**
(`generate-point.php`), **Upload Realisasi** (`realisasi-all.php`), dan laporan
**Outstanding/Rekap**.

---

## 2. Alur utama — MASTER REALISASI (`po.php`)

Ini jantung tab Realisasi. Semua langkah berjalan di modul router `PO`
(`controllers/main.php:1951`).

### Langkah 1 — Buka daftar periode
- URL: `po.php`. View: `views/po.php`.
- Tabel diisi server-side via DataTables ke **`forecast_data.php`** (daftar
  periode/forecast). Kolom terakhir berisi tombol **"Realisasi"** yang menuju
  `po&edit=<id_forecast>&token=….php`.
- Filter di atas tabel (Bulan, Tahun, Admin) → tombol **CARI** memanggil
  **`search_po.php`** (POST `keyword1`=tahun, `keyword2`=bulan, `keyword3`=admin)
  dan mengganti isi `#view`.
- Role `USER` hanya bisa memilih dirinya di dropdown Admin; role lain bisa
  memilih semua user.
- Tombol **Download Realisasi All** membuka modal → `models/export-report.php`
  (ekspor Excel per bulan/tahun).

### Langkah 2 — Masuk ke satu periode (Input Master Customer)
- URL: `po&edit=<id_forecast>&token=….php`. View: `views/po-edit.php`
  (`detailForecast` dipakai untuk judul periode).
- Di sini operator **menambah customer** ke periode tsb. Form "Tambah Customer"
  mengirim POST `simpan` berisi `tahun`, `bulan`, `daerah`, `customer`,
  `tujuan` (GUDANG/BLK), `status`, `id_forecast`.
- Router memanggil **`edit_po()`** (`models/main.php:1457`):
  1. Insert 1 baris `tbl_po` (header periode: `id_forecast`, `bln_po`,
     `thn_po`, `user_created`, `userId`).
  2. Insert 1 baris `tbl_po_detail` untuk customer tsb (`id_customer`,
     `daerah`, `tujuan`, `status`). Ada cek anti-duplikat
     (forecast+bulan+tahun+daerah+customer).
- Role `MKT` dan `ANALYST` **tidak boleh** menambah customer (tombol dinonaktifkan).

### Langkah 3 — Generate baris barang PO
- Dari daftar customer, operator menjalankan **generate** (modal berisi pilihan
  "ambil PO bulan sebelumnya" dan filter). Form POST ke
  `po&polist=true&token=….php` berisi `id_po`, `id_po_detail`, `bln_po`,
  `thn_po`, `ambil_po_sebelumnya` (default `ya`), `filter_po` (default `>0`).
- Router memanggil **`generate_polist()`** (`models/main.php:1515`):
  - **(a) Carry-over outstanding bulan lalu** (bila `ambil_po_sebelumnya='ya'`):
    hitung sisa bulan sebelumnya
    `outstanding = SUM(jml_po) − (realisasi_exp + realisasi_eco)` dari
    `tbl_po_realisasi`, saring `HAVING outstanding > 0` (atau `>= 40`), lalu
    insert tiap sisa ke `tbl_po_transaksi` + `tbl_po_transaksi_detail` dengan
    `jml_po = outstanding_dus`, `jml_po_meter = outstanding × volume`, keterangan
    **"Otomatis dari Outstanding"**.
  - **(b) Dari forecast periode berjalan**: ambil `tbl_forecast_detail`, insert
    ke `tbl_po_transaksi` untuk barang yang **belum** ada di PO detail tsb.
  - Lalu redirect ke `po&tambahpo=<id_po>&cust=<id_po_detail>&token=….php`.

### Langkah 4 — Isi qty PO (transaksi barang)
- URL: `po&tambahpo=<id_po>&cust=<id_po_detail>&token=….php`.
  View: `views/po-transaksi.php`.
- Operator mengisi per baris barang: `tgl_po`, `no_po`, `jml_forecast`,
  `jml_po`. Submit POST `simpan` (array per baris: `kode[]`, `id_barang[]`, dll).
- Router memanggil **`simpan_transaksi()`** (`models/main.php:1839`): meng-`UPDATE`
  `tbl_po_transaksi` per `id_po_transaksi` (titik ribuan dibuang, tanggal
  dibalik ke `Y-m-d`). Hanya baris dengan forecast/po ≠ 0 yang diproses.

### Langkah 5 — Catat REALISASI (kiriman per Surat Jalan) ⟵ inti "realisasi"
- URL: `po&realisasi=<...>&kd=<id_po>&cust=<id_po_detail>&token=….php`.
  View: `views/po-realisasi.php` (`detailPoRealisasi` menampilkan transaksinya).
- Operator mengisi 1 kiriman: `tgl_realisasi`, `nmr_sj`, `ekspedisi`, **`exp`**,
  **`eco`**, `no_do`, `no_po`, `no_cont`, `shading`, `subplant`, `timbangan`,
  `kondisi`, keterangan (`ket_1..3`), dan `switching`. Submit POST
  `simpan-realisasi`.
- View meng-`INSERT` ke **`tbl_po_realisasi`** (`po-realisasi.php:37`):
  - `total = exp + eco` (titik ribuan dibuang, tanggal dibalik ke `Y-m-d`).
  - Terhubung ke `id_po`, `id_po_detail`, `id_po_transaksi` → inilah yang
    membuat kiriman terhitung sebagai realisasi untuk baris PO yang tepat.
  - Ada juga aksi `edit-realisasi` (POST) untuk mengubah kiriman yang sudah ada.
- **Hapus** baris realisasi/PO lewat `hapus.php` (dengan konfirmasi password;
  PO tidak bisa dihapus bila BPB-nya masih ada).

> Setelah Langkah 5, angka realisasi sudah masuk database. Outstanding baris itu
> otomatis berkurang: `outstanding = SUM(jml_po) − (SUM(exp)+SUM(eco))`.

### Langkah 6 — (opsional) Switching PO
- Kolom `switching`/`ket_switching` pada `tbl_po_realisasi` menandai kiriman
  yang dialihkan ke PO/daerah lain. Pengelolaan lintas-user ada di modul
  **Switch PO Admin** (`switch-po-real-admin.php`, `models/switch_po_real_admin.php`,
  dibantu `models/get_daerah_switch.php`).

### Langkah 7 — Finish: point & laporan
- **Generate Point** (`generate-point.php` → `models/point-simpan.php`):
  operator mencentang item realisasi yang sah; sistem reset lalu set
  `point` dari `tbl_motif_point` dan `total_point = total × point`,
  `status_point = 'checked'` (atau `'exclude'`). Dipakai paket point untuk toko.
- **Laporan** membaca `tbl_po_realisasi` (+ `tbl_po_transaksi`, target):
  Outstanding per customer/daerah/all/plant, Rekap Area, Rekap Target(/Region),
  List/Master BLK, Rekap Point. Ekspor via `models/export-*.php`.

---

## 3. MASTER REALISASI ADMIN (`master-realisasi-admin.php`)

Modul `MASTER-REALISASI-ADMIN` (`controllers/main.php:2124`). Mekanismenya sama
dengan Master Realisasi, tetapi untuk **supervisor/admin lintas-user**:
- Aksi: `?po=`, `?edit=` (pakai `edit_po()` yang sama), `?detail=`.
- View: `master-realisasi-admin.php`, `-po.php`, `-edit.php`, `-detail.php`.
- Bedanya di penyaringan data: tidak dikunci ke `user_created` milik 1 operator,
  sehingga admin bisa melihat/menyusun PO & realisasi milik banyak user.
- Endpoint DataTables terkait: `po_transaksi_data.php`, `po_realisasi_all.php`,
  `forecast_data_master_admin.php`, `search_po_master_admin.php`.

---

## 4. REALISASI PLANT — tarik SJ (`realisasi-pabrik.php`)

Modul `REALISASI-PABRIK` (`controllers/main.php:251`). View:
`views/realisasi-pabrik.php` (+ `-tambah.php`, `-edit.php`).

- Daftar realisasi diisi DataTables ke **`realisasi_pabrik_data.php`**
  (`dataSrc: 'aaData'`), sumbernya `tb_realisasi`/`tb_subrealisasi`.
- **Tambah Data** (`realisasi-pabrik&tambahdata=true`): operator mencari SJ dan
  menariknya. Endpoint AJAX **`realisasi_pabrik_ajax.php`**:
  - `action=cari_sj` → `cariSJ()` mencari `BJK-<no_sj>` di `tbl_p1..p5` +
    detailnya; `quality=EKONOMI` → kolom `eco`, selain itu → `exp`.
  - `action=get_customer_by_cabang`, `get_customer_detail`, `cek_sj_exists`
    (cek apakah SJ sudah ada di `tb_realisasi`), `cari_barang`,
    `get_barang_list`/`get_warna_list` (Select2).
  - Filter tanggal/plant/sub-plant: `models/tarik_realisasi_ajax.php` &
    `tarik_realisasi_filter_ajax.php`.
- **Penguncian plant**: user role `Plant 1..5` otomatis difilter
  `AND plant = '<role>'` dari `$_SESSION['role']`, tidak bisa membuka plant lain
  lewat dropdown.
- Detail sub-realisasi tampil di modal (`realisasi_sub_detail.php`).

---

## 5. REALISASI REALTIME — kiriman dari plant via API (`realisasi-plant.php`)

Modul `REALISASI-PLANT`. Data **masuk otomatis** dari sistem plant, bukan
diketik operator.

- Endpoint: **`api/post_data_p1.php` … `p5.php`** (POST JSON, **tanpa auth**).
  Payload: `no_surat_jalan` + `detil_barang[]` (+ data header SJ).
- Proses:
  1. Header SJ → `tbl_pX`, detail → `tbl_pX_detail` (idempoten: update bila
     `no_sj` sudah ada, insert bila belum — dibandingkan per
     `kd_barang|quality|no_po`).
  2. **Parsing nama barang** (`parsingBarang`) → `real_kode` (motif) &
     `real_warna`, memakai katalog `primagrahakeramindo.com`
     (cache 1 jam `katalog_cache.json`) + peta kode warna.
  3. `quality=EKONOMI` → `eco`; selain itu → `exp`.
  4. Kirim **WhatsApp** (Fonnte) ke grup produksi; set `wa_notif_sent=1`.
- Data ini yang kemudian **ditarik** operator di Langkah 4/5 (Realisasi Plant)
  untuk dicocokkan ke PO.

---

## 6. DATA OUTSTANDING (`kelola-outstanding.php`)

Modul `KELOLA-OUTSTANDING`. View: `views/kelola-outstanding.php`.
- Menampilkan sisa outstanding (data dari **`models/kelola_outstanding_data.php`**).
- Hapus massal baris outstanding lewat **`models/hapus_outstanding_multiple.php`**.
- Berguna membersihkan sisa yang tidak akan dikirim sebelum carry-over bulan
  berikutnya (Langkah 3a).

---

## 7. CEK REALISASI PLANT (`cek-realisasi-plant.php`)

Modul `CEK-REALISASI-PLANT`. Halaman bantu untuk **memverifikasi** data SJ plant
(apakah sudah masuk/cocok) sebelum ditarik menjadi realisasi PO. Membaca data
plant (`tbl_pX`) / `tb_realisasi`.

---

## 8. Tabel yang disentuh tab Realisasi

| Tabel | Kapan diisi | Oleh |
|---|---|---|
| `tbl_po` | Langkah 2 (tambah customer) | `edit_po()` |
| `tbl_po_detail` | Langkah 2 (per customer, GUDANG/BLK) | `edit_po()` |
| `tbl_po_transaksi` | Langkah 3 (generate) | `generate_polist()` |
| `tbl_po_transaksi_detail` | Langkah 3 (carry-over) / isi qty | `generate_polist()` |
| `tbl_po_realisasi` | **Langkah 5 (catat kiriman)** | `views/po-realisasi.php` |
| `tbl_pX` / `tbl_pX_detail` | Realtime dari plant | `api/post_data_pX.php` |
| `tb_realisasi` / `tb_subrealisasi` | Realisasi Plant (tarik) & PGK Admin | ajax/api |
| `tbl_po_realisasi_all` | Upload Excel bulanan | `realisasi-all.php` |
| `tbl_motif_point` → kolom point di `tbl_po_realisasi` | Langkah 7 (generate point) | `models/point-simpan.php` |

---

## 9. Rumus kunci

```
total (per kiriman)      = exp + eco
realisasi (per barang)   = SUM(exp) + SUM(eco)
outstanding              = SUM(jml_po) − realisasi
outstanding (m²)         = outstanding (dus) × volume      (tbl_ukuran.volume)
total_point              = total × point                   (tbl_motif_point)
```

**Syarat angka benar:** kiriman di `tbl_po_realisasi` harus cocok persis dengan
baris `tbl_po_transaksi` pada `id_po_detail`, `id_barang`, `motif`, `warna`,
`ukuran`, `tipe`. Kalau salah satu tidak cocok, kiriman tidak terhitung sebagai
realisasi dan outstanding tampak lebih besar dari seharusnya.

---

## 10. Ringkas satu alur (happy path)

```
po.php
  └─(CARI periode / klik "Realisasi")─► po&edit=<id_forecast>
        └─(Tambah Customer: edit_po)──► tbl_po + tbl_po_detail
              └─(Generate: generate_polist)──► tbl_po_transaksi(+_detail)
                                                 (+ carry-over outstanding bln lalu)
                    └─(po&tambahpo: simpan_transaksi)──► isi jml_po
                          └─(po&realisasi: simpan-realisasi)──► tbl_po_realisasi (exp/eco)
                                └─(generate-point)──► point & total_point
                                      └─(laporan)──► outstanding / rekap / point
```

---

## 11. Catatan & risiko khusus tab Realisasi

- **`api/post_data_p*.php` tanpa autentikasi**: siapa pun bisa mengirim SJ palsu
  ke `tbl_pX` dan memicu WhatsApp. Perlu diberi token/secret.
- **Endpoint `*_data.php` tidak cek login** (`forecast_data.php`,
  `po_transaksi_data.php`, `realisasi_pabrik_data.php`, dll) — data realisasi
  bisa diambil tanpa sesi login.
- **SQL injection**: `po-realisasi.php` dan beberapa endpoint menyisipkan input
  POST langsung ke query (sudah pakai `mysqli_real_escape_string` di sebagian,
  tetapi tidak konsisten).
- **Konsistensi pencocokan** (lihat Bagian 9) adalah sumber paling umum selisih
  angka outstanding.
- Banyak file varian/cadangan di `views/` (`po-list-bck.php`, `po-transaksi~.php`,
  `po-edit-bck.php`, `master-realisasi-admin-*`) — pastikan mengedit file yang
  benar-benar dipanggil router (lihat modul `PO` di `controllers/main.php:1951`).
