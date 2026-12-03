$(document).ready(function(){

	$('#modal-hapus-admin').on('show.bs.modal', function (event) {
		var div = $(event.relatedTarget) // Tombol dimana modal di tampilkan

		// Untuk mengambil nilai dari data-id="" yang telah kita tempatkan pada link hapus
		var id = div.data('id')
		var modal = $(this)

		// Mengisi atribut href pada tombol ya yang kita berikan id hapus-true pada modal .
		modal.find('#hapus-true-data').attr("href","admin&hapus="+id+".php");
	});
        

	$('#modal-hapus-users').on('show.bs.modal', function (event) {
		var div = $(event.relatedTarget) // Tombol dimana modal di tampilkan

		// Untuk mengambil nilai dari data-id="" yang telah kita tempatkan pada link hapus
		var id = div.data('id')
		var modal = $(this)

		// Mengisi atribut href pada tombol ya yang kita berikan id hapus-true pada modal .
		modal.find('#hapus-true-data').attr("href","users&hapus="+id+".php");
	});

	$('#modal-hapus-kategori').on('show.bs.modal', function (event) {
		var div = $(event.relatedTarget) // Tombol dimana modal di tampilkan

		// Untuk mengambil nilai dari data-id="" yang telah kita tempatkan pada link hapus
		var id = div.data('id')
		var modal = $(this)

		// Mengisi atribut href pada tombol ya yang kita berikan id hapus-true pada modal .
		modal.find('#hapus-true-data').attr("href","kategori&hapus="+id+".php");
	});

	$('#modal-hapus-proyek').on('show.bs.modal', function (event) {
		var div = $(event.relatedTarget) // Tombol dimana modal di tampilkan

		// Untuk mengambil nilai dari data-id="" yang telah kita tempatkan pada link hapus
		var id = div.data('id')
		var modal = $(this)

		// Mengisi atribut href pada tombol ya yang kita berikan id hapus-true pada modal .
		modal.find('#hapus-true-data').attr("href","proyek&hapus="+id+".php");
	});

	$('#modal-hapus-level').on('show.bs.modal', function (event) {
		var div = $(event.relatedTarget) // Tombol dimana modal di tampilkan

		// Untuk mengambil nilai dari data-id="" yang telah kita tempatkan pada link hapus
		var id = div.data('id')
		var modal = $(this)

		// Mengisi atribut href pada tombol ya yang kita berikan id hapus-true pada modal .
		modal.find('#hapus-true-data').attr("href","level&hapus="+id+".php");
	});

	$('#modal-hapus-dokumen').on('show.bs.modal', function (event) {
		var div = $(event.relatedTarget) // Tombol dimana modal di tampilkan

		// Untuk mengambil nilai dari data-id="" yang telah kita tempatkan pada link hapus
		var id = div.data('id')
		var modal = $(this)

		// Mengisi atribut href pada tombol ya yang kita berikan id hapus-true pada modal .
		modal.find('#hapus-true-data').attr("href","dokumen&hapus="+id+".php");
	});
});
