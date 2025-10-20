<?php  
// Array
// variabel yang dapat memiliki banyak nilai
// menulis array
$hari = ["senin", "selasa", "rabu"];
$bulan = ["Januari", "Februari", "Maret"];
// // menampilkan array
// var_dump($hari);
// echo "<br>";
// print_r($bulan);

// menambahkan elemen baru pada array
var_dump($hari);
$hari[] = "Kamis";
$hari[] = "Jumat";
echo "<br>";
var_dump($hari);
?>