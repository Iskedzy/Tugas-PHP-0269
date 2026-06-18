<!DOCTYPE html>
<html>
<head>
    <title>Kalkulator Nilai</title>
    <style>
        body{
            font-family: Arial;
        }
        .container{
            width: 400px;
            margin: auto;
            border: 1px solid black;
            padding: 20px;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Kalkulator Nilai Mahasiswa</h2>

    <form method="post">

        Nilai Tugas<br>
        <input type="number" name="tugas" required><br><br>

        Nilai UTS<br>
        <input type="number" name="uts" required><br><br>

        Nilai UAS<br>
        <input type="number" name="uas" required><br><br>

        <input type="submit" value="Hitung">

    </form>

<?php

if(isset($_POST['tugas'])){

    $tugas = $_POST['tugas'];
    $uts = $_POST['uts'];
    $uas = $_POST['uas'];

    // Menghitung nilai akhir
    $nilai_akhir = ($tugas * 0.30) + ($uts * 0.30) + ($uas * 0.40);

    // Menentukan grade
    if($nilai_akhir >= 85){
        $grade = "A";
    }
    elseif($nilai_akhir >= 75){
        $grade = "B";
    }
    elseif($nilai_akhir >= 65){
        $grade = "C";
    }
    elseif($nilai_akhir >= 50){
        $grade = "D";
    }
    else{
        $grade = "E";
    }

    // Status kelulusan
    if($nilai_akhir >= 60){
        $status = "LULUS";
    }
    else{
        $status = "TIDAK LULUS";
    }

    echo "<hr>";
    echo "<h3>Hasil Perhitungan</h3>";
    echo "Nilai Akhir : ".number_format($nilai_akhir,2)."<br>";
    echo "Grade : ".$grade."<br>";
    echo "Status : ".$status;
}

?>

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

    <button onclick="window.location.href='daftarProduk.php'"
            style="padding:10px 20px; background-color:#FF9800; color:white; border:none; border-radius:5px; cursor:pointer;">
        Daftar Produk
    </button>
</div>

</body>
</html>