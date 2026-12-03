# Dokumentasi Proyek SIMIN PGK

SIMIN PGK (*Aplikasi Manajemen Data SIMIN PGK*) adalah aplikasi web internal
untuk mengelola **periode/forecast, PO customer, realisasi pengiriman dari
plant, target, outstanding, dan point paket** produk keramik PGK. Aplikasi
juga punya portal terpisah untuk **user toko** (customer) di folder `panel/`.

Dokumen ini disusun dari pembacaan kode dan database pada 13 November 2026.

---

## 1. Teknologi

| Komponen | Detail |
|---|---|
| Bahasa | PHP prosedural + sedikit class (tanpa framework, tanpa Composer) |
| PHP | Hosting tidak diketahui pasti; lokal berjalan di **PHP 7.4** (XAMPP). Kode belum siap PHP 8 sepenuhnya |
| Database | **MariaDB** (hosting 10.11, lokal 10.4 di XAMPP). Query memakai sintaks khusus MariaDB/MySQL lama, misalnya `GROUP BY ... ASC`, jadi **tidak jalan di MySQL 8** |
| Akses DB | `mysqli` (prosedural) di hampir semua file; PDO hanya di `ssp.php`, `barang_ssp_class.php`, `po_ssp_class.php` |
| Web server | Apache + `mod_rewrite` (lihat `.htaccess`) |
| UI | AdminLTE (Bootstrap 3, jQuery) di `themes/`, DataTables (`datatable/`), SweetAlert (`sweetalert/`) |
| Excel | `Classes/PHPExcel` (ekspor), `vendor/SpreadsheetReader` + `php-excel-reader` (impor) |
| PDF | `fpdf/`, `tcpdf_min/`, `html2pdf.php` |
| Layanan luar | Fonnte (WhatsApp gateway), API katalog `primagrahakeramindo.com` |

---

## 2. Menjalankan di lokal (XAMPP)

1. Jalankan **Apache** dan **MySQL** dari XAMPP Control Panel.
2. Proyek berada di `C:\xampp\htdocs\simin`.
3. Database lokal: `siminpgk` (user `root`, tanpa password), diimpor dari
   dump `u1737890_siminpgk.sql`.
4. Buka **http://localhost/simin/login.php**.

Pengaturan koneksi ada di tiga tempat (harus diubah bersamaan):

| File | Dipakai oleh |
|---|---|
| `config.php` | Aplikasi utama, endpoint AJAX, API (`$con`, `$db`, `$sql_details`, `$BaseUrl`, `$token`) |
| `models/get_chart_data.php` | Data grafik dashboard (koneksi sendiri) |
| `panel/dbcontroller.php` | Class `DBController` di portal toko |

Perbedaan pengaturan lokal vs hosting dicatat di `PERUBAHAN-LOKAL.md`.

> **Perhatian saat lokal:** endpoint `api/post_data_p*.php`,
> `api/cron_summary.php`, dan `models/gateway_kiriman_send.php` mengirim pesan
> WhatsApp **sungguhan** lewat Fonnte ke grup produksi. Jangan memanggilnya saat
> uji coba lokal kecuali memang disengaja.

---

## 3. Struktur folder

```
simin/
├── index.php              Front controller aplikasi admin
├── config.php             Koneksi DB, token, BaseUrl, judul aplikasi
├── fungsi.php             Helper: rupiah(), random(), namaBulan(), bulanKeAngka()
├── terbilang.php          Konversi angka → kata (untuk cetak)
├── .htaccess              Rewrite xxx.php → index.php?modul=xxx
├── controllers/
│   ├── main.php           Router: memilih view berdasarkan $_GET['modul']
│   └── session.php        Cek login + timeout sesi 30 menit
├── models/
│   ├── main.php           class database: login, CRUD master, PO, forecast, point
│   ├── export-*.php       Ekspor laporan ke Excel
│   ├── get_*.php          Endpoint AJAX (dropdown daerah/customer, data grafik)
│   └── ...                Proses AJAX lain (tarik realisasi, switch PO, paket)
├── views/                 ±120 halaman (header, navigation, footer, isi modul)
├── *_data.php             Endpoint DataTables server-side (JSON)
├── view_*.php             Potongan tampilan yang dimuat via AJAX
├── search_*.php           Form filter yang dimuat via AJAX
├── modal-*.php            Isi modal (popup) yang dimuat via AJAX
├── api/                   API untuk sistem lain (plant, PGK admin, cron WA)
├── panel/                 Portal user toko (aplikasi terpisah, MVC sendiri)
├── map/                   Modul peta (tidak terhubung ke DB utama)
├── uploads/               File Excel hasil impor (banner/, paket/, point/, target/)
├── Classes/ vendor/ fpdf/ tcpdf_min/ themes/ datatable/ sweetalert/   Library
└── u1737890_siminpgk.sql  Dump database (jangan diunggah ke hosting/htdocs publik)
```

Banyak file cadangan memakai akhiran `-bck`, `_bck`, `_old`, `-v1`, `~`. File
tersebut tidak dipanggil oleh router tetapi tetap bisa diakses lewat URL.

---

## 4. Alur request (aplikasi admin)

```
Browser: /simin/rekap-area.php
   │  .htaccess: file tidak ada → index.php?modul=rekap-area
   ▼
index.php
   ├─ config.php       (koneksi DB, session_start)
   ├─ fungsi.php
   ├─ models/main.php  (class database, class message)
   └─ controllers/main.php
         $modul = strtoupper($_GET['modul'])  → "REKAP-AREA"
         include controllers/session.php     (wajib login)
         include views/header.php, navigation.php, <isi>.php, footer.php
```

- Halaman bisa punya sub-aksi lewat query string: `?tambahdata=true&token=…`,
  `?edit=<id>&token=…`, `?detail=<id>&token=…`, `?import=true&token=…`,
  `?akses=<id>&token=…`. `token` adalah nilai tetap `$token` dari `config.php`.
- Modul yang tidak dikenal menampilkan `views/index.php`
  ("Maaf halaman yang anda cari tidak ditemukan"). Halaman ini juga muncul
  bila **koneksi database gagal**, karena `$modul` jadi kosong.
- Tabel di halaman diisi lewat AJAX ke file `*_data.php` di root (format
  DataTables: `draw`, `start`, `length`, `order`, `search` via POST).

---

## 5. Login, role, dan hak akses

**Login admin** (`models/main.php` → `database::login`):
- Tabel `tbl_users`, password disimpan sebagai **MD5**.
- Hanya user `status = 'Aktif'` dan `role != 'CSA'`.
- Session yang diisi: `userapp` (username), `users`/`userId` (id_user),
  `role`, `fullname`, `user_pass`.
- Setiap login dicatat ke tabel `log`.
- Timeout sesi 30 menit (`controllers/session.php`).

**Role yang ada di data:**

| Role | Keterangan (dari pemakaian di kode/data) |
|---|---|
| `SA` | Super admin |
| `USER` | Admin daerah; data PO/realisasi difilter per `user_created` |
| `MKT` | Marketing |
| `ANALYST` | Analis/laporan |
| `Plant 1` … `Plant 5` | User plant |
| `CSA` | Tidak bisa login ke aplikasi admin |

**Menu & hak akses:** sidebar (`views/navigation.php`) dibangun dari
`tbl_menu` (menu bertingkat lewat `parent_id`) dan hanya menampilkan menu yang
ada di `tbl_permission` untuk `id_user` tersebut. Hak akses diatur di
**Users → Akses**. Catatan: router tidak mengecek `tbl_permission`, jadi URL
modul tetap bisa dibuka langsung oleh user yang sudah login.

---

## 6. Daftar modul (menu)

| Menu | URL (`<link>.php`) | Modul router | Fungsi |
|---|---|---|---|
| HOME | `home.php` | `HOME` | Dashboard + grafik |
| USERS | `users.php` | `USERS` | Kelola user admin, password, hak akses menu & plant |
| USER TOKO | `user-toko.php` | `USER-TOKO` | Akun login portal toko (`tbl_users_toko`) |
| DATA MASTER → Sales, Plant, Region, Cabang, Customer, Ukuran, Tipe, Warna, Barang, List Motif Point, Banner | `sales.php`, `plant.php`, `region.php`, `cabang.php`, `customer.php`, `ukuran.php`, `tipe.php`, `warna.php`, `barang.php`, `list-point.php`, `banner.php` | sesuai nama | Master data. Barang & List Point bisa impor Excel |
| MASTER PERIODE | `forecast.php` | `FORECAST` | Membuat periode (bulan/tahun) per plant |
| TARGET → Gudang, BLK | `target.php`, `target-blk.php` | `TARGET`, `TARGET-BLK` | Impor target per cabang/customer dari Excel |
| REALISASI → Master Realisasi | `po.php` | `PO` | PO per customer dan transaksi barang |
| REALISASI → Master Realisasi Admin | `master-realisasi-admin.php` | `MASTER-REALISASI-ADMIN` | Versi admin (lintas user) |
| REALISASI → Realisasi Plant | `realisasi-pabrik.php` | `REALISASI-PABRIK` | Input/edit realisasi dari pabrik |
| REALISASI → Data Outstanding | `kelola-outstanding.php` | `KELOLA-OUTSTANDING` | Kelola/hapus outstanding |
| REALISASI → Cek Realisasi Plant | `cek-realisasi-plant.php` | `CEK-REALISASI-PLANT` | Cek data SJ plant |
| REALISASI REALTIME | `realisasi-plant.php` | `REALISASI-PLANT` | Data SJ yang dikirim plant via API |
| GENERATE POINT | `generate-point.php` | `GENERATE-POINT` | Hitung point dari realisasi |
| UPLOAD STOK PRODUKSI | `upload-stok.php` | `UPLOAD-STOK` | Impor stok produksi (`tbl_stok_produksi`) |
| UPLOAD REALISASI | `realisasi-all.php` | `REALISASI-ALL` | Impor realisasi bulanan dari Excel (`tbl_po_realisasi_all`) |
| REPORT → Rekap Per Area, Rekap Target, Outstanding Per Customer/Daerah/All, List BLK, Master BLK, Master BLK Per Daerah, Paket Point, Realisasi Plant, Realisasi All Plant, Rekap Target Region, PO Per Customer, Switch PO Admin | `rekap-area.php`, `rekap-target.php`, `outplant.php`, `outstanding-plant.php`, `outstanding-all-customer.php`, `listblk.php`, `rekap-master-blk.php`, `rekap-master-blk-per-daerah.php`, `rekap-point.php`, `report-realisasi-plants.php`, `report-realisasi-plant.php`, `rekap-target-region.php`, `po-per-customer.php`, `switch-po-real-admin.php` | sesuai nama | Laporan; sebagian besar bisa diekspor ke Excel (`models/export-*.php`) |
| MASTER PAKET | `master-paket.php` | `MASTER-PAKET` | Paket point per customer |
| WA GATEWAY → Gateway Kiriman Plant | `gateway-kiriman.php` | `GATEWAY-KIRIMAN` | Kirim ringkasan kiriman ke WhatsApp |
| LOG ASN | `log-asn.php` | `LOG-ASN` | Riwayat pengiriman ASN (`tbl_asn_log`) |
| PENGATURAN → Menu | `menu.php` | `MENU` | Kelola `tbl_menu` |
| (header) Ganti Password / Logout | `password-admin.php`, `logout.php` | `PASSWORD-ADMIN`, `LOGOUT` | |

Modul router lain tanpa menu: `POSTING-LIST`, `OUTSTANDING-PLANT`,
`LAPORAN-PO`, `LAPORAN-BPB`, `LAPORAN-RB`, `LAPORAN-SO`, `LAPORAN-SJ`,
`LAPORAN-INV`, `LAPORAN-FP`, `LAPORAN-NR`.

---

## 7. Alur bisnis utama

```
Master data (region → cabang → customer; tipe/ukuran/warna → barang)
        │
        ▼
1. MASTER PERIODE   tbl_forecast (+ tbl_forecast_detail)
   periode bulan/tahun per plant
        │
        ▼
2. PO per customer  tbl_po (header per periode & user)
                    tbl_po_detail (customer, daerah, tujuan GUDANG/BLK)
        │
        ▼
3. Transaksi barang tbl_po_transaksi        → motif, warna, ukuran, kwalitas
                                              (Exp/Eco), jml_forecast
                    tbl_po_transaksi_detail → jml_po per no_po
        │
        ▼
4. Realisasi        tbl_po_realisasi        → kiriman per SJ: exp, eco,
                                              total, total_meter, point
                    tbl_po_realisasi_all    → hasil upload Excel bulanan
                    tbl_p1..p5 (+ _detail)  → SJ real-time dari plant via API
        │
        ▼
5. Laporan          outstanding = jml_po − (realisasi exp + eco)
                    rekap per area/target/region, point paket
```

- **Tujuan** kiriman: `GUDANG` (cabang/daerah) atau `BLK` (langsung ke customer).
- **Kwalitas**: `Exp` (ekspor/kualitas 1) dan `Eco` (ekonomi).
- **Target** (`tbl_target`, `tbl_target_blk`) diimpor dari Excel per bulan dan
  dibandingkan dengan PO/realisasi di laporan Rekap Target.
- **Point**: `tbl_motif_point` menyimpan nilai point per motif/ukuran/bulan;
  realisasi menghitung `point`/`total_point`; paket point di `tbl_paket` dan
  `tbl_paket_master` ditampilkan ke user toko.

---

## 8. Database (`siminpgk`, 43 tabel)

### Master
| Tabel | Isi |
|---|---|
| `tbl_region` | Region (`kode_region`, `nama_region`) |
| `tbl_cabang` | Cabang/daerah, terhubung ke region (`kode_cabang`, `kode_region`) |
| `tbl_customer` | Customer per cabang (`nmr_customer`, `kode_cabang`) |
| `tbl_sales` | Sales |
| `tbl_plant` | Plant 1–5 dan sub-plant (5A, 5B, 5C, 4D) |
| `tbl_tipe`, `tbl_ukuran`, `tbl_warna` | Atribut barang; ukuran punya `meter` & `volume` untuk konversi m² |
| `tbl_barang` | Barang (`nmr_seri` + id tipe/ukuran/warna) |
| `tbl_motif_point` | Nilai point per motif per periode |
| `tbl_banner` | Banner portal toko |

### Pengguna & menu
| Tabel | Isi |
|---|---|
| `tbl_users` | User admin (password MD5, `role`, `status`) |
| `tbl_users_toko` | User portal toko, terhubung ke customer |
| `tbl_menu` | Menu sidebar (bertingkat via `parent_id`) |
| `tbl_permission` | Menu yang boleh dilihat tiap user |
| `log` | Log login |

### Transaksi
| Tabel | Isi |
|---|---|
| `tbl_forecast`, `tbl_forecast_detail` | Periode & barang yang direncanakan |
| `tbl_po`, `tbl_po_detail` | PO per periode per customer |
| `tbl_po_forecast` | (kosong saat ini) |
| `tbl_po_transaksi`, `tbl_po_transaksi_detail` | Barang per PO: forecast dan qty PO |
| `tbl_po_realisasi` | Realisasi kiriman per SJ (dipakai laporan outstanding) |
| `tbl_po_realisasi_all` | Realisasi hasil upload Excel bulanan |
| `tb_realisasi`, `tb_subrealisasi` | Realisasi versi lama/PGK admin (diakses `api/api_pgkadmin.php`) |
| `tbl_target`, `tbl_target_blk` | Target gudang per cabang & BLK per customer |
| `tbl_paket`, `tbl_paket_master` | Paket point |
| `tbl_stok_produksi` | Stok produksi hasil upload |

### Data plant (real-time)
| Tabel | Isi |
|---|---|
| `tbl_p1` … `tbl_p5` | Header surat jalan (SJ) per plant: customer, alamat, ekspedisi, tujuan |
| `tbl_p1_detail` … `tbl_p5_detail` | Detail barang per SJ, termasuk hasil parsing `real_kode`/`real_warna` |
| `tbl_asn_log` | Log pengiriman ASN |

---

## 9. API dan integrasi

| Endpoint | Metode | Fungsi | Autentikasi |
|---|---|---|---|
| `api/post_data_p1.php` … `p5.php` | POST JSON | Plant mengirim SJ (`no_surat_jalan`, `detil_barang[]`, dll). Data disimpan/diupdate ke `tbl_pX`/`tbl_pX_detail`, nama barang diparsing dengan katalog, lalu notifikasi WhatsApp dikirim | **Tidak ada** |
| `api/api_sjplant.php` | GET | Membaca data SJ plant | Bearer token (nilai tetap di file) |
| `api/api_pgkadmin.php?func=…` | GET/POST | CRUD `tb_subrealisasi` untuk aplikasi PGK Admin | **Tidak ada** |
| `api/cron_summary.php` | cron | Ringkasan kiriman harian per plant ke WhatsApp | — |
| `api/cek_summary.php` | GET | Cek ringkasan (tanpa kirim) | — |

Layanan luar:
- **Fonnte** (`api.fonnte.com/send`): kirim WhatsApp ke grup. API key ditulis
  langsung di `api/post_data_p*.php`, `api/cron_summary.php`, dan
  `models/gateway_kiriman_send.php`.
- **Katalog produk** (`primagrahakeramindo.com/api_all.php?func=get_katalog`):
  dipakai untuk parsing nama barang; di-cache 1 jam ke `katalog_cache.json`.

---

## 10. Portal toko (`panel/`)

Aplikasi terpisah untuk customer/toko, dengan front controller, `controllers.php`,
`models.php`, dan `views/` sendiri.

- Login memakai `tbl_users_toko` (password MD5, status Aktif), digabung dengan
  `tbl_customer` dan `tbl_cabang`.
- Halaman: home, paket point, PO (list, detail, transaksi, filter, verifikasi),
  profil, password, akun, suplier.
- Koneksi DB: `config.php` utama + `panel/dbcontroller.php`.

---

## 11. Catatan teknis dan risiko

Kompatibilitas:
- Butuh **MariaDB** atau MySQL tanpa `ONLY_FULL_GROUP_BY`. Di MySQL 8 sekitar
  40 file gagal karena `GROUP BY … ASC/DESC`.
- Belum siap PHP 8: beberapa pola lama (`$str{$i}`) sudah diperbaiki di
  `fungsi.php`, `panel/fungsi.php`, `terbilang.php`, tetapi mysqli di PHP 8.1+
  melempar exception saat query gagal, dan banyak kode tidak menanganinya.
- `config.php` memakai `error_reporting(0)`; error tidak tampil. Untuk debug,
  aktifkan sementara `error_reporting(E_ALL); ini_set('display_errors', 1);`.

Keamanan (perlu diperbaiki sebelum dianggap aman):
- **SQL injection**: banyak query menyisipkan `$_GET`/`$_POST` langsung,
  misalnya `customer_area_data.php` (`edit`, `userapp`, `search`).
- **`api/api_pgkadmin.php`** memanggil fungsi apa pun yang namanya dikirim di
  `?func=` selama fungsinya ada, termasuk fungsi bawaan PHP.
- **`api/post_data_p*.php`** tidak punya autentikasi; siapa pun bisa mengirim
  SJ palsu dan memicu WhatsApp.
- Password MD5 tanpa salt; `$token` adalah nilai tetap yang sama untuk semua user.
- Kredensial (DB, API key Fonnte, token API) ditulis langsung di kode.
- Endpoint DataTables `*_data.php` tidak mengecek login (tidak memanggil
  `controllers/session.php`), jadi datanya bisa diambil tanpa login.
- File cadangan (`*-bck.php`, `*_old.php`), `error_log` (±45 MB), dump `.sql`,
  dan `panel/panel.zip` ikut tersimpan di folder web.

Perawatan:
- Kode duplikat besar: `post_data_p1..p5.php` hampir identik; banyak versi
  laporan (`-v1`, `-old`, `-region`).
- `views/` dan file root berisi query SQL langsung; tidak ada lapisan model
  yang konsisten.

---

## 12. Alur bisnis lengkap (end-to-end)

Bagian 7 adalah ringkasan. Bagian ini menelusuri **seluruh perjalanan data**
dari master sampai laporan, lengkap dengan tabel, kolom, rumus, dan fungsi yang
menanganinya. Disusun dari pembacaan kode: `models/main.php`,
`controllers/main.php`, `api/post_data_p*.php`, `models/point.php`,
`models/tarik_realisasi*.php`, dan file laporan.

### 12.0 Peta ringkas

```
MASTER ─► PERIODE/FORECAST ─► PO (header+detail) ─► TRANSAKSI (barang per PO)
                                                          │
                                   ┌──────────────────────┴───────────────┐
                                   ▼                                       ▼
                        REALISASI MANUAL                         REALISASI REAL-TIME
                        (operator tarik SJ)                      (plant kirim via API)
                        tb_realisasi/tb_subrealisasi             tbl_p1..p5 (+_detail)
                                   │
                                   ▼
                        tbl_po_realisasi  ◄── sumber angka OUTSTANDING & POINT
                                   │
                                   ▼
                        LAPORAN (outstanding, rekap target, point, dll)
```

Dua istilah yang dipakai di seluruh sistem:
- **Tujuan**: `GUDANG` (kirim ke cabang/daerah) atau `BLK` (langsung ke customer).
- **Kwalitas**: `Exp`/`EXPORT` (kualitas 1) dan `Eco`/`EKONOMI` (ekonomi). Semua
  rumus memisahkan kedua angka ini (`exp` dan `eco`) dan menjumlahkannya saat
  menghitung realisasi.

Satuan: data disimpan dalam **dus**, lalu dikonversi ke **m²** dengan mengalikan
`volume` pada `tbl_ukuran` (lihat `generate_polist`: `outstanding_m2 =
outstanding_dus * volume`).

### 12.1 Tahap 0 — Master data

Harus ada lebih dulu karena semua transaksi merujuk ke sini:
- **Wilayah**: `tbl_region` → `tbl_cabang` (punya `kode_region`) →
  `tbl_customer` (punya `kode_cabang`). Hierarki ini dipakai untuk memfilter PO,
  realisasi, dan laporan per daerah/region.
- **Barang**: `tbl_tipe`, `tbl_ukuran` (punya `meter` & `volume` untuk konversi
  m²), `tbl_warna` → digabung menjadi `tbl_barang` (`nmr_seri` + id tipe/ukuran/
  warna).
- **Point**: `tbl_motif_point` menyimpan nilai `point` per `id_barang` per
  periode. Dipakai saat generate point.
- CRUD master ada di class `database` (`models/main.php`), dipanggil dari
  `controllers/main.php` lewat aksi `tambahdata`/`edit`.

### 12.2 Tahap 1 — Periode / Forecast

Modul **MASTER PERIODE** (`forecast.php`). Fungsi `simpan_forecast` /
`edit_forecast`.
- Membuat periode `bln_forecast` + `thn_forecast` per `plant`, disimpan di
  `tbl_forecast`; daftar barang yang direncanakan masuk ke
  `tbl_forecast_detail` (`id_barang`, `nama_barang`, `warna`, `ukuran`, `tipe`).
- Forecast inilah yang nanti "menyalin" dirinya menjadi baris transaksi PO
  (lihat 12.3), sehingga operator tidak perlu mengetik ulang daftar barang.

### 12.3 Tahap 2 — PO per customer dan transaksinya

Modul **REALISASI → Master Realisasi** (`po.php`). Ini bagian paling berlapis.

**a. Header & detail PO** — fungsi `edit_po` (`models/main.php:1457`):
1. Insert 1 baris ke `tbl_po` (`id_forecast`, `bln_po`, `thn_po`,
   `user_created`, `userId`).
2. Insert 1 baris ke `tbl_po_detail` per customer: menyimpan `id_customer`,
   `daerah`, `tujuan` (GUDANG/BLK), `status`. Untuk GUDANG, `nama_customer`
   diisi literal `'GUDANG'` dan `daerah` diisi dari input; untuk BLK diisi nama
   & cabang customer. Ada pengecekan agar kombinasi forecast+bulan+tahun+daerah+
   customer tidak dobel.
- Data per `user_created`, jadi role `USER` hanya melihat PO buatannya sendiri.

**b. Generate baris barang** — fungsi `generate_polist`
(`models/main.php:1515`). Dipanggil untuk mengisi `tbl_po_transaksi` (satu baris
per barang pada satu PO detail). Punya **dua sumber** yang digabung:

1. **Carry-over outstanding bulan sebelumnya** (kalau parameter
   `$ambil_po_sebelumnya == 'ya'`):
   - Hitung bulan sebelumnya (dengan penyesuaian tahun kalau Januari → Desember
     tahun lalu).
   - Jalankan query outstanding bulan lalu untuk customer tsb:
     ```
     outstanding = SUM(jml_po) − (realisasi_exp + realisasi_eco)
     ```
     dengan `realisasi_exp/eco` = `SUM(EXP)`/`SUM(ECO)` dari `tbl_po_realisasi`
     yang dicocokkan per id_po_detail + id_barang + motif + warna + ukuran +
     tipe.
   - Filter `HAVING outstanding > 0` (atau `>= 40` kalau `$filter_po == '>=40'`).
   - Tiap baris sisa itu di-insert ulang sebagai transaksi bulan ini:
     `tbl_po_transaksi` (header barang) + `tbl_po_transaksi_detail` dengan
     `jml_po = outstanding_dus`, `jml_po_meter = outstanding_dus * volume`, dan
     `keterangan = 'Otomatis dari Outstanding'`. **Inilah mekanisme sisa kirim
     bulan lalu otomatis menjadi PO bulan ini.**

2. **Dari forecast periode berjalan**: ambil `tbl_forecast` + `tbl_forecast_detail`
   milik user untuk bulan/tahun tsb, lalu insert ke `tbl_po_transaksi` **hanya
   jika barang itu belum ada** pada PO detail tersebut (cek `tbl_po_transaksi_detail`
   agar tidak dobel dengan hasil carry-over).

**c. Isi qty PO** — fungsi `simpan_transaksi` (`models/main.php:1839`):
- Operator mengisi `tgl_po`, `no_po`, `jml_forecast`, `jml_po` untuk tiap baris.
- Nilai di-`UPDATE` ke `tbl_po_transaksi` (titik ribuan dibuang dengan
  `str_replace(".", "")`, tanggal dibalik ke format `Y-m-d`).

> Ringkas tabel PO: `tbl_po` (periode) → `tbl_po_detail` (per customer/tujuan) →
> `tbl_po_transaksi` (per barang) → `tbl_po_transaksi_detail` (qty & harga per
> no_po).

### 12.4 Tahap 3 — Realisasi (dua jalur)

Realisasi = barang yang benar-benar dikirim. Ada **dua jalur** yang akhirnya
sama-sama bermuara ke angka realisasi.

**Jalur A — Real-time dari plant via API** (`api/post_data_p1.php` … `p5.php`):
- Plant mengirim JSON `no_surat_jalan` + `detil_barang[]` (POST, **tanpa auth**).
- Header SJ disimpan/di-update ke `tbl_pX`, detail ke `tbl_pX_detail`. Operasi
  idempoten: kalau `no_sj` sudah ada → mode UPDATE (bandingkan detail lama vs
  baru, insert/update/delete per kombinasi `kd_barang|quality|no_po`); kalau
  belum → mode INSERT.
- **Parsing nama barang** (`parsingBarang`): nama barang mentah dari plant
  dipecah menjadi `real_kode` (motif) dan `real_warna` memakai katalog produk
  dari `primagrahakeramindo.com` (di-cache 1 jam ke `katalog_cache.json`) plus
  peta kode warna (`DGY`→DARK GREY, dst).
- `quality == 'EKONOMI'` → masuk kolom `eco`; selain itu → `exp`.
- Setelah commit, kirim notifikasi **WhatsApp** via Fonnte ke grup produksi dan
  set `wa_notif_sent = 1`. (SJ baru = pesan "SURAT JALAN BARU"; perubahan header
  = pesan "UPDATE SURAT JALAN".)
- Data `tbl_pX` ini ditampilkan di modul **REALISASI REALTIME**
  (`realisasi-plant.php`) dan bisa dicari operator lewat `realisasi_pabrik_ajax.php`
  (fungsi `cariSJ` mencari `BJK-<no_sj>` di `tbl_p1..p5`).

**Jalur B — Realisasi manual / tarik SJ** (modul **Realisasi Plant**,
`realisasi-pabrik.php`; `models/tarik_realisasi_ajax.php` &
`tarik_realisasi_filter_ajax.php`):
- Operator menarik data SJ (`tb_realisasi` + `tb_subrealisasi`) berdasarkan
  rentang tanggal / plant / sub-plant / customer, lalu mencocokkannya ke PO.
- `tb_realisasi`/`tb_subrealisasi` adalah tabel realisasi "PGK admin" (juga
  diisi/diubah lewat `api/api_pgkadmin.php`). User role `Plant 1..5` otomatis
  terkunci hanya pada plant-nya (filter dari `$_SESSION['role']`).

**Muara: `tbl_po_realisasi`.** Apa pun jalurnya, angka kiriman yang sudah
dicocokkan ke sebuah `id_po_detail` + `id_barang` disimpan di `tbl_po_realisasi`
per SJ: `exp`, `eco`, `total`, `total_meter`, dan kolom point (`point`,
`total_point`, `status_point`). **Tabel inilah yang dibaca semua perhitungan
outstanding dan point.** Selain itu `tbl_po_realisasi_all` menampung realisasi
hasil **upload Excel bulanan** (modul UPLOAD REALISASI / `realisasi-all.php`).

### 12.5 Tahap 4 — Generate point

Modul **GENERATE POINT** (`generate-point.php`); inti di
`models/point-simpan.php` (disertai `models/point.php`).
- Operator mencentang (checked) / mengecualikan (exclude) item realisasi per
  `id_po_detail`.
- Prosesnya dalam satu transaksi: reset dulu semua baris
  (`point=0, total_point=0, status_point='unchecked'`), lalu untuk tiap item
  checked ambil nilai dari `tbl_motif_point` per `id_barang` dan update:
  ```
  total_point = total × point ,  status_point = 'checked'
  ```
  Item exclude di-set `status_point='exclude'` dengan point 0.
- Hasil point dipakai untuk **paket point** (`tbl_paket`, `tbl_paket_master`,
  modul MASTER PAKET) yang ditampilkan ke user toko.

### 12.6 Tahap 5 — Target

Modul **TARGET → Gudang / BLK** (`target.php`, `target-blk.php`). Diimpor dari
Excel di `controllers/main.php`:
- **Gudang** → `tbl_target` (kolom Excel: cabang, tujuan, ukuran, bulan, tahun,
  qty). Sebelum impor, baris bulan+tahun+user yang sama **dihapus** dulu.
- **BLK** → `tbl_target_blk` (tambah id_customer & nama_customer).
- Target ini jadi pembanding terhadap PO & realisasi di laporan Rekap Target.

### 12.7 Tahap 6 — Laporan (output)

Semua laporan membaca kombinasi `tbl_po_detail` + `tbl_po_transaksi(_detail)` +
`tbl_po_realisasi` (+ target), dengan **rumus inti yang sama**:

```
realisasi = SUM(exp) + SUM(eco)        (per barang/customer/periode)
outstanding = SUM(jml_po) − realisasi
pencapaian target = realisasi ÷ qty_target
```

Laporan utama (lihat tabel modul di Bagian 6):
- **Outstanding** per customer / daerah / all / per plant — sisa PO yang belum
  dikirim.
- **Rekap Per Area** dan **Rekap Target (Region)** — PO vs realisasi vs target,
  sering dipecah per ukuran.
- **List BLK / Master BLK / Master BLK per Daerah** — realisasi BLK.
- **Paket Point / Rekap Point** — hasil point dari 12.5.
- **Realisasi Plant / All Plant** — rekap data SJ dari jalur API.
- Sebagian besar bisa diekspor ke Excel lewat `models/export-*.php`.

### 12.8 Portal toko (sisi customer)

Aplikasi terpisah di `panel/` (lihat Bagian 10). Customer login dengan
`tbl_users_toko`, lalu melihat **paket point** miliknya, daftar/detail **PO**,
dan melakukan **verifikasi PO**. Datanya sama persis dengan yang dikelola admin
(satu database), hanya tampilannya difilter per customer.

### 12.9 Ringkasan siklus bulanan

1. Pastikan master & `tbl_motif_point` periode berjalan sudah terisi.
2. Buat **periode/forecast** per plant.
3. Buat **PO** per customer → `generate_polist` (opsional: tarik outstanding
   bulan lalu) → isi qty di `simpan_transaksi`.
4. Sepanjang bulan, **realisasi** masuk: otomatis via API plant (`tbl_pX`) dan/
   atau ditarik/di-upload operator → dicocokkan ke `tbl_po_realisasi`.
5. **Generate point** atas realisasi yang sah.
6. Impor **target**, lalu baca **laporan** outstanding / rekap / point.
7. Sisa (outstanding) bulan ini otomatis bisa ditarik jadi PO bulan berikutnya.

> Catatan akurasi angka: outstanding & point hanya benar bila setiap kiriman
> sudah masuk ke `tbl_po_realisasi` dengan `id_po_detail`, `id_barang`, `motif`,
> `warna`, `ukuran`, dan `tipe` yang **cocok persis** dengan baris
> `tbl_po_transaksi`. Ketidakcocokan salah satu kolom membuat kiriman tidak
> terhitung sebagai realisasi (outstanding tampak lebih besar dari seharusnya).
