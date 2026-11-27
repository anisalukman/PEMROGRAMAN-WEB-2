
<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);

$pesan = "";

if (isset($_POST['upload'])) {

    if (isset($_FILES['file'])) {

        $file = $_FILES['file'];

        if ($file['error'] !== UPLOAD_ERR_OK) {

            $pesan = "Upload gagal. Kode error: " . $file['error'];

        } elseif ($file['size'] > 2 * 1024 * 1024) {

            $pesan = "File terlalu besar! Maksimal 2 MB.";

        } else {

            $folder = "uploads/";

            $namaFile = basename($file['name']);
            $tujuan = $folder . $namaFile;

            if (move_uploaded_file($file['tmp_name'], $tujuan)) {
                $pesan = "File berhasil diupload!";
            } else {
                $pesan = "Gagal menyimpan file.";
            }
        }
    }
}

?>

<!DOCTYPE html>
<html>
<head>
    <title>Upload File PHP</title>
</head>
<body>

<h2>Praktik Upload File</h2>

<form method="POST" enctype="multipart/form-data">

    <label>Pilih File:</label>
    <input type="file" name="file" required>

    <br><br>

    <button type="submit" name="upload">
        Upload File
    </button>

</form>

<br>

<?php
if ($pesan != "") {
    echo "<p>" . htmlspecialchars($pesan) . "</p>";
}
?>

<a href="hasil_upload.php">Lihat Hasil Upload</a>

<a href="index.php">Kembali ke Menu</a>

</body>
</html>
