<!DOCTYPE html>
<html>
<head>
    <title>Daftar Produk</title>

    <style>
        body{
            font-family: Arial;
        }

        table{
            border-collapse: collapse;
            width: 80%;
            margin: auto;
        }

        th{
            background-color: lightblue;
        }

        th,td{
            border: 1px solid black;
            padding: 10px;
            text-align: center;
        }

        h2{
            text-align: center;
        }
    </style>
</head>
<body>

<?php

// Function format rupiah
function rupiah($angka){
    return "Rp ".number_format($angka,0,",",".");
}

// Array multidimensional
$produk = [
    [
        "nama"=>"Laptop ASUS",
        "kategori"=>"Elektronik",
        "harga"=>8500000,
        "stok"=>10
    ],

    [
        "nama"=>"Mouse Logitech",
        "kategori"=>"Aksesoris",
        "harga"=>150000,
        "stok"=>25
    ],

    [
        "nama"=>"Keyboard Mechanical",
        "kategori"=>"Aksesoris",
        "harga"=>450000,
        "stok"=>15
    ],

    [
        "nama"=>"Flashdisk 64GB",
        "kategori"=>"Penyimpanan",
        "harga"=>120000,
        "stok"=>30
    ],

    [
        "nama"=>"Headset Gaming",
        "kategori"=>"Audio",
        "harga"=>350000,
        "stok"=>12
    ]
];

?>

<h2>DAFTAR PRODUK</h2>

<table>

<tr>
    <th>No</th>
    <th>Nama Produk</th>
    <th>Kategori</th>
    <th>Harga</th>
    <th>Stok</th>
</tr>

<?php
$no = 1;

foreach($produk as $p){
?>

<tr>
    <td><?php echo $no++; ?></td>
    <td><?php echo $p['nama']; ?></td>
    <td><?php echo $p['kategori']; ?></td>
    <td><?php echo rupiah($p['harga']); ?></td>
    <td><?php echo $p['stok']; ?></td>
</tr>

<?php
}
?>

</table>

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