<?php
function rupiah($nilai, $pecahan = 0) {
    return number_format($nilai, $pecahan, ',', '.');
}

function random($panjang) {
   $karakter = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ1234567890';
   $string = '';
   for($i = 0; $i < $panjang; $i++) {
   $pos = rand(0, strlen($karakter)-1);
   $string .= $karakter[$pos];
   }
   return $string;
}

function buatkode($nomor_terakhir, $kunci, $jumlah_karakter = 5)
{
    $nomor_baru = intval(substr($nomor_terakhir, strlen($kunci))) + 1;
    $nomor_baru_plus_nol = str_pad($nomor_baru, $jumlah_karakter, "0", STR_PAD_LEFT);
    $kode = $kunci . $nomor_baru_plus_nol;
    return $kode;
}

function getNamaBulan($bulan) {
    // Array yang berisi nama-nama bulan dalam bahasa Indonesia
    $bulanIndo = [
        1 => "Januari",
        2 => "Februari",
        3 => "Maret",
        4 => "April",
        5 => "Mei",
        6 => "Juni",
        7 => "Juli",
        8 => "Agustus",
        9 => "September",
        10 => "Oktober",
        11 => "November",
        12 => "Desember"
    ];
    
    // Cek apakah angka bulan valid (1-12)
    if ($bulan >= 1 && $bulan <= 12) {
        return $bulanIndo[$bulan]; // Mengembalikan nama bulan berdasarkan angka
    } else {
        return "Bulan tidak valid"; // Jika bulan tidak valid
    }
}

?>