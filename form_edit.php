<?php
if (!isset($_GET['nim']) || empty($_GET['nim'])) { 
    die("Error: NIM tidak ditemukan!"); 
}
//require_once("connect.php");
require_once("helper.php");
$con = connect(); //<-- dari helper
$nim = $_GET["nim"];
$sql = "SELECT * FROM mahasiswa WHERE nim = ?"; 
$stmt = $con->prepare($sql); 
$stmt->bind_param("s", $nim); 
$stmt->execute(); 

$mhs = $stmt->get_result(); 
if ($mhs->num_rows === 0) { 
    die("Error: Data mahasiswa tidak ditemukan!"); 
}
$data = $mhs->fetch_assoc(); //<-- ambil 1 baris, disimpan ke array asosiatif
extract($data); //<-- dari array asosiatif ke variabel biasa (contoh $data["nim"] --> $nim, dst.)
$hobi = explode(", ",$hobi); //<-- dari sebuah string menjadi array
echo "Percobaan :<br>";
$semua_hobi = ["Membaca Buku", "Coding PHP", "Merancang Basis Data", "Ngobrol Dengan AI", "Belajar", "Membaca", "Menyanyi", "Kuliah Pemrograman Web"];

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=label, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <form action="update_mhs.php" method="POST">
        <p>
            <label for="nim">Nim</label>
            <input type="text" name="nim" id="nim" value="<?=$nim?>" readonly>
        </p>
        <p>
            <label for="nama">Nama</label>
            <input type="text" name="nama" id="nama" value="<?=$nama ?>" required>
        </p>
        <p>
            <label for="prodi">Prodi</label>
            <select name="prodi" id="prodi">
                <option value="Informatika" <?=($prodi=="Informatika") ? 'selected' : '' ?>>Informatika</option>
                <option value="Sistem Informasi" <?=($prodi=="Sistem Informasi") ? 'selected' : '' ?>>Sistem Informasi</option>
                <option value="Teologi" <?=($prodi=="Teologi") ? 'selected' : '' ?>>Teologi</option>
                <option value="Manajemen" <?=($prodi=="Manajemen") ? 'selected' : '' ?>>Manajemen</option>
                <option value="Kedokteran" <?=($prodi=="Kedokteran") ? 'selected' : '' ?>>Kedokteran</option>
                <option value="Desain Produk" <?=($prodi=="Desain Produk") ? 'selected' : '' ?>>Desain Produk</option>
            </select>
        </p>
        <fieldset>
            <legend>Hobbi :</legend>
            <?=checkbox("hbinya",$semua_hobi, $hobi)?>
        </fieldset>

        <button type="submit" name="tombol">Kirim</button>
    </form>
</body>

</html>