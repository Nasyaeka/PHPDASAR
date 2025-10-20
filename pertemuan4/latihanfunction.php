<?php  
function salam($nama) {
	return "Selamat Datang, $nama!";
}

?>
<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Latihan function</title>
</head>
<body>
	<h1><?php echo salam("Nasya"); ?></h1>

</body>
</html>