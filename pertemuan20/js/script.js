$(document).ready(function() {
	// event ketika keyword ditulis
	$('#keyword').on('keyup', function () {
		// cara memunculkan icon loading
		$('.loading').show();
		// ajax menggunakan load
		// $('#container').load('ajax/mahasiswa.php?keyword=' + $('#keyword').val());

		// $_get()
		$.get('ajax/mahasiswa.php?keyword=' + $('#keyword').val(), function(data) {
			$('#container').html(data);
			$('.loading').hide();
		});
	});
});