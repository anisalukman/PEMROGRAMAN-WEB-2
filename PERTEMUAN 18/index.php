
<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

$a = 5;

// Contoh IF ELSE yang benar
if ($a > 0) {
    $status = "A lebih besar dari 0";
} elseif ($a < 0) {
    $status = "A lebih kecil dari 0";
} else {
    $status = "A sama dengan 0";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Praktik Error Handling</title>
    <style>
        body {
            font-family: Arial;
            background: #f2f2f2;
            margin: 30px;
        }

        .container {
            background: white;
            padding: 25px;
            border-radius: 10px;
            max-width: 700px;
            margin: auto;
        }

        h2 {
            color: #333;
        }

        a {
            display: block;
            padding: 12px;
            margin: 10px 0;
            background: #007bff;
            color: white;
            text-decoration: none;
            border-radius: 5px;
        }

        a:hover {
            background: #0056b3;
        }
    </style>
</head>
<body>

<div class="container">

    <h2>Praktik Error Handling PHP</h2>
    <p>Pertemuan 18 - Pemrograman Web 2</p>

    <hr>

    <h3>1. IF ELSE</h3>
    <p>Nilai A = <?php echo $a; ?></p>
    <p>Status: <?php echo $status; ?></p>

    <hr>

    <h3>2. Undefined Function</h3>
    <a href="proses.php">Praktik Function</a>

    <h3>3. Undefined Variable dan Index</h3>
    <a href="proses.php">Praktik Variable dan Index</a>

    <h3>4. Upload File</h3>
    <a href="upload.php">Praktik Upload File</a>

    <hr>

    <p>Praktik Error Handling - PHP</p>

</div>

</body>
</html>
