<?php
include "config.php";

// Langsung tampilkan DataTables tanpa filter
echo '
    <table id="tabel-realisasi" class="table table-condensed table-striped table-bordered nowrap">
        <thead>
            <tr>
                <th>No</th>
                <th>No SJ</th>
                <th>Tanggal SJ</th>
                <th>Daerah</th>
                <th>Ekspedisi</th>
                <th>User</th>
                <th>Tipe</th>
                <th>Plant</th>
                <th>Aksi</th>
            </tr>
        </thead>
    </table>
';
?>