
<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);

// Memanggil file function.php
include "function.php";

// Praktik Undefined Function
$hasil = jumlah(9, 10);

// Praktik Undefined Variable
$nama = "Mahasiswa";
$nilai = 85;

// Praktik Undefined Index
$test = $_GET['test'] ?? 0;

?>

<!DOCTYPE html>
<html>
<head>
    <title>Praktik Proses PHP</title>
</head>
<body>

<h2>Praktik Error Handling PHP</h2>

<h3>1. Function</h3>
<p>Hasil penjumlahan 9 + 10 =
    <?php echo $hasil; ?>
</p>

<p>Hasil pengurangan 20 - 5 =
    <?php echo kurang(20, 5); ?>
</p>

<p>Hasil perkalian 5 x 4 =
    <?php echo kali(5, 4); ?>
</p>

<hr>

<h3>2. Undefined Variable</h3>
<p>Nama: <?php echo $nama; ?></p>
<p>Nilai: <?php echo $nilai; ?></p>

<hr>

<h3>3. Undefined Index</h3>
<p>Nilai parameter test: <?php echo $test; ?></p>

<form method="GET">
    <label>Masukkan nilai test:</label>
    <input type="number" name="test">
    <button type="submit">Kirim</button>
</form>

<br>

<a href="index.php">Kembali ke Menu</a>

</body>
</html>
