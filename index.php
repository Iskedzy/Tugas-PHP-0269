<!DOCTYPE html>
<html>
<head>
    <title>Biodata Mahasiswa</title>
    <style>
        body{
            font-family: Arial;
        }
        .container{
            width: 500px;
            margin: auto;
            border: 1px solid black;
            padding: 20px;
        }
        h2{
            text-align: center;
        }
    </style>
</head>
<body>

<?php
// Variabel biodata
$nim = "24.61.0269";
$nama = "Aditya Putra Widaswara";
$kelas = "24 BCI 01";
$prodi = "S1 Informatika";
$alamat = "Yogyakarta";
$hobi = "Fotografi";
$cita_cita = "Software Engineer";
?>

<div class="container">
    <h2>BIODATA MAHASISWA</h2>
    <hr>

    <p><b>NIM :</b> <?php echo $nim; ?></p>
    <p><b>Nama :</b> <?php echo $nama; ?></p>
    <p><b>Kelas :</b> <?php echo $kelas; ?></p>
    <p><b>Program Studi :</b> <?php echo $prodi; ?></p>
    <p><b>Alamat :</b> <?php echo $alamat; ?></p>
    <p><b>Hobi :</b> <?php echo $hobi; ?></p>
    <p><b>Cita-cita :</b> <?php echo $cita_cita; ?></p>
</div>

<div style="margin-top: 20px; text-align: center;">
    <button onclick="window.location.href='kalkulator.php'"
            style="padding:10px 20px; margin-right:10px; background-color:#4CAF50; color:white; border:none; border-radius:5px; cursor:pointer;">
        Kalkulator Nilai
    </button>

    <button onclick="window.location.href='index.php'"
            style="padding:10px 20px; background-color:#2196F3; color:white; border:none; border-radius:5px; cursor:pointer;">
        Biodata Mahasiswa
    </button>
</div>

</body>
</html>