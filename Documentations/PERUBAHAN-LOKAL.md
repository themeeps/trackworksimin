# Perubahan untuk Menjalankan SIMIN di Lokal (Laragon)

Tanggal: 12 November 2026

Perubahan ini dibuat agar aplikasi SIMIN bisa dijalankan di komputer lokal
memakai Laragon. **Jangan upload file-file di bawah ini ke hosting**, karena
isinya sekarang berisi pengaturan lokal, bukan pengaturan server.

## Database

| | Hosting (asli) | Lokal (sekarang) |
|---|---|---|
| Server | MariaDB 10.11 | MySQL 8.0.30 (Laragon) |
| Host | `localhost` | `localhost:3306` |
| Nama database | `u1737890_siminpgk` | `siminpgk` |
| User | `u1737890_simin` | `root` |
| Password | *(password hosting)* | *(kosong)* |

Database lokal `siminpgk` dibuat dari file dump `u1737890_siminpgk.sql`
(43 tabel).

## File yang diubah

### 1. `config.php`

Pengaturan koneksi database (`$dbname`, `$dbuser`, `$dbpass`) dan array
`$sql_details`:

```diff
- $dbname = 'u1737890_siminpgk';
- $dbuser = 'u1737890_simin';
- $dbpass = '<password hosting>';
+ $dbname = 'siminpgk';
+ $dbuser = 'root';
+ $dbpass = '';

  $sql_details = array(
-     'user' => 'u1737890_simin',
-     'pass' => '<password hosting>',
-     'db'   => 'u1737890_siminpgk',
+     'user' => 'root',
+     'pass' => '',
+     'db'   => 'siminpgk',
      'host' => 'localhost'
  );
```

Alamat dasar aplikasi (`$BaseUrl`):

```diff
- $BaseUrl = $http.'://pgkreport.com/simin';
+ $BaseUrl = $http.'://localhost/simin';
```

### 2. `models/get_chart_data.php`

Pengaturan koneksi database untuk data grafik:

```diff
- $dbname = 'u1737890_siminpgk';
- $dbuser = 'u1737890_simin';
- $dbpass = '<password hosting>';
+ $dbname = 'siminpgk';
+ $dbuser = 'root';
+ $dbpass = '';
```

### 3. `panel/dbcontroller.php`

Properti koneksi di class `DBController`:

```diff
- private $user = "u1737890_simin";
- private $password = "<password hosting>";
- private $database = "u1737890_siminpgk";
+ private $user = "root";
+ private $password = "";
+ private $database = "siminpgk";
```

## Mengembalikan ke pengaturan hosting

Sebelum upload ke server, kembalikan nilai `$dbname`, `$dbuser`, `$dbpass`,
`$sql_details`, dan `$BaseUrl` di ketiga file di atas ke nilai hosting
(kolom "Hosting (asli)" di tabel Database).

## Cara menjalankan

1. Buka Laragon, klik **Start All** (Apache dan MySQL).
2. Buka **http://localhost/simin** di browser.
