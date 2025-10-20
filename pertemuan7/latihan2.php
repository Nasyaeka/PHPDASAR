<?php  
// $_GET
$mahasiswa = [
	["nama" => "sandhika galih",
	 "nrp" => "043009899",
	 "email" => "sandhikagalih@yahoo.com",
	 "jurusan" => "Teknik Informatika",
	 "gambar" => "sandhika.png"],
	["nama" => "doddy ferdiansyah",
	 "nrp" => "063009899", "email" => "doddy@yahoo.com", 
	 "jurusan" => "Teknik Industri", 
	 "gambar" => "doddy.jpg"]
];
?>

<!DOCTYPE html>
<html>
<head>
	<title>GET</title>
</head>
<body>
	<h1>Daftar Mahasiswa</h1>
	<?php foreach ( $mahasiswa as $mhs ) : ?>
		<ul>
			<li>
				<a href="latihan3.php?nama=<?php echo $mhs["nama"]; ?>&nrp=<?php echo $mhs["nrp"]; ?>&email=<?php echo $mhs["email"]; ?>&jurusan=<?php echo $mhs["jurusan"]; ?>&gambar=<?php echo $mhs["gambar"]; ?>"><?php echo $mhs["nama"]; ?>
			</li>
		</ul>
	<?php endforeach; ?>

</body>
</html>