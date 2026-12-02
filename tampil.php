<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
<h1>DAFTAR MAHASISWA</h1>
<table border="1">
    <tr><th>Foto</th><th>Mahasiswa</th></tr>
<?php
require_once("connect.php");
$mhs = $con->query("SELECT * FROM mhs");
while($br = $mhs->fetch_assoc()){
    extract($br); //<-- $nim, $nama, $foto
    echo "<tr><td><img src=$foto width='100px'></td><td>Nim : $nim <br> Nama : $nama</td></tr>";
}
?>
</table>
<a href="cetak_mhs.php">Cetak Daftar Mahasiswa</a>
<form action="cetak_mhs.php" method="post">
    <button type="submit">Cetak Daftar Mahasiswa</button>
</form>
</body>
</html>