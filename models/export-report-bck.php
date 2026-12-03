<?php

	include "../config.php";

	if(isset($_POST['generate'])) {

		$bulan    = $_POST['bln'];
		$tahun    = $_POST['thn'];
		$users    = $_SESSION['userapp'];

		$fltr = '';
		if($_SESSION['role'] == 'USER') {
			$fltr .="AND a.user_created = '".$users."'";
		}

		header("Content-type: application/vnd-ms-excel");
		header("Content-Disposition: attachment; filename=Data Realisasi Bulan - ".$bulan." ".$tahun.".xls");

		?>
	
		<center>
			<h3><b>Laporan Data Realisasi <?php echo $bulan.' '.$tahun; ?></b></h3>
		</center>
	
		<table border="1">
			<tr>
				<th>TANGGAL</th>
				<th>DAERAH</th>
				<th>GUDANG / TOKO</th>
				<th>CUSTOMER</th>
				<th>NO SJ</th>
				<th>PLANT</th>
				<th>TYPE</th>
				<th>WARNA</th>
				<th>EXP</th>
				<th>ECO</th>
				<th>TOTAL</th>
				<th>DO</th>
				<th>PO</th>
				<th>NO CONT</th>
				<th>EKSPEDISI / NO POL</th>
				<th>KETERANGAN 1</th>
				<th>KETERANGAN 2</th>
				<th>KETERANGAN 3</th>
				<th>SHADING</th>
				<th>A</th>
				<th>B</th>
				<th>C</th>
				<th>TIMBANGAN</th>
				<th>KONDISI</th>
				<th>CRETAED</th>
			</tr>

			<?php
				$sql_laporan = mysqli_query($con, "SELECT b.tgl_realisasi,c.nama_cabang,a.tujuan,a.nama_customer,b.nmr_sj,d.plant,d.motif,d.warna,b.exp,b.eco,b.total,b.no_do,b.no_po,b.no_cont,b.ekspedisi,b.ket_1,b.ket_2,b.ket_3,
				b.shading,b.timbangan,b.kondisi,a.user_created 
				FROM tbl_po_detail a, tbl_po_realisasi b, tbl_cabang c, tbl_po_transaksi d WHERE a.id_po_detail = b.id_po_detail 
				AND a.daerah = c.kode_cabang AND a.id_po_detail = d.id_po_detail AND b.id_po_transaksi = d.id_po_transaksi AND a.bln_po = '$bulan' AND a.thn_po = '$tahun' $fltr ORDER BY b.tgl_realisasi ASC");

				if(mysqli_num_rows($sql_laporan) > 0) {
					while($list = mysqli_fetch_array($sql_laporan)) {

						echo '
						<tr>
							<td>'.date('d',strtotime($list['tgl_realisasi'])).'</td>
							<td>'.strtoupper($list['nama_cabang']).'</td>
							<td>'.$list['tujuan'].'</td>
							<td width="200px">'.$list['nama_customer'].'</td>
							<td>'.$list['nmr_sj'].'</td>
							<td>'.$list['plant'].'</td>
							<td>'.$list['motif'].'</td>
							<td>'.$list['warna'].'</td>
							<td>'.$list['exp'].'</td>
							<td>'.$list['eco'].'</td>
							<td>'.$list['total'].'</td>
							<td>'.$list['no_do'].'</td>
							<td>'.$list['no_po'].'</td>
							<td>'.$list['no_cont'].'</td>
							<td>'.$list['ekspedisi'].'</td>
							<td>'.$list['ket_1'].'</td>
							<td>'.$list['ket_2'].'</td>
							<td>'.$list['ket_3'].'</td>
							<td>'.$list['shading'].'</td>
							<td>0</td>
							<td>0</td>
							<td>0</td>
							<td>'.$list['timbangan'].'</td>
							<td>'.$list['kondisi'].'</td>
							<td>'.strtoupper($list['user_created']).'</td>
						</tr>
						';
					}

				} else {

					echo '<script>alert();window.location.href="po.php"</script>';                
				}
			?>
		</table>
	<?php } ?>