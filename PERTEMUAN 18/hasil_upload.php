
<?php

$folder = "uploads/";

?>

<!DOCTYPE html>
<html>
<head>
    <title>Hasil Upload</title>
</head>
<body>

<h2>Daftar File Upload</h2>

<?php

$files = glob($folder . "*");

if (empty($files)) {

    echo "Belum ada file yang diupload.";

} else {

    foreach ($files as $file) {

        if (is_file($file)) {
            echo htmlspecialchars(basename($file));
            echo "<br>";
        }

    }

}

?>

<br>
<a href="upload.php">Upload Lagi</a>
<br><br>
<a href="index.php">Kembali ke Menu</a>

</body>
</html>
