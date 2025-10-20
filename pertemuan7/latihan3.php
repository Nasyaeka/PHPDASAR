<?php  
// cek apakah tidak ada data di $_GET
if ( !isset($_GET["nama"]) || 
	 !isset($_GET["nrp"]) ||
	 !isset($_GET["email"]) ||
	 !isset($_GET["jurusan"]) ||
	 !isset($_GET["gambar"]) ) {
	// redirect
	header("location: latihan1.php");
	exit;
}
?>
<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Detail Mahasiswa</title>
</head>
<body>

	<ul>
		<li><img src="img/<?php echo $_GET["gambar"]; ?>"></li>
		<li><?php echo $_GET["nama"]; ?></li>
		<li><?php echo $_GET["nrp"]; ?></li>
		<li><?php echo $_GET["email"]; ?></li>
		<li><?php echo $_GET["jurusan"]; ?></li>
	</ul>
<a href="latihan2.php">Kembali ke daftar mahasiswa</a>

</body>
</html>