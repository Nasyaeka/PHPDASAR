<?php  
// Array Associative
// definisinya sama seperti array numerik, kecuali
// key nya adalah string yang kita buat sendiri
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
	<title>Daftar Mahasiswa</title>
</head>
<body>
	<h1>Daftar Mahasiswa</h1>

    <?php foreach( $mahasiswa as $mhs ) : ?>
	<ul>
		<li>
			<img src="img/<?php echo $mhs["gambar"]; ?>">
		</li>
		<li>Nama : <?php echo $mhs["nama"]; ?></li>
		<li>NRP : <?php echo $mhs["nrp"]; ?></li>
		<li>Email : <?php echo $mhs["jurusan"]; ?></li>
		<li>Jurusan : <?php echo $mhs["email"]; ?></li>		
	</ul>
    <?php endforeach; ?>

</body>
</html>