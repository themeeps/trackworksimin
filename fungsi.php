<?php
function rupiah($nilai) {
    $nilai = round($nilai); // Membulatkan angka ke bilangan bulat terdekat
    return number_format($nilai, 0, '.', ',');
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

function namaBulan($bulan) {
    $namaBulan = [
        1 => 'Januari',
        2 => 'Februari',
        3 => 'Maret',
        4 => 'April',
        5 => 'Mei',
        6 => 'Juni',
        7 => 'Juli',
        8 => 'Agustus',
        9 => 'September',
        10 => 'Oktober',
        11 => 'November',
        12 => 'Desember'
    ];
    
    // Mengembalikan nama bulan berdasarkan angka yang diberikan
    return isset($namaBulan[$bulan]) ? $namaBulan[$bulan] : 'Bulan tidak valid';
}

function bulanKeAngka($namaBulanAngka) {
    $bulan = [
        'Januari' => 1,
        'Februari' => 2,
        'Maret' => 3,
        'April' => 4,
        'Mei' => 5,
        'Juni' => 6,
        'Juli' => 7,
        'Agustus' => 8,
        'September' => 9,
        'Oktober' => 10,
        'November' => 11,
        'Desember' => 12
    ];

    // Mengembalikan angka bulan jika nama bulan valid, jika tidak mengembalikan null
    return isset($bulan[$namaBulanAngka]) ? $bulan[$namaBulanAngka] : null;
}

?>