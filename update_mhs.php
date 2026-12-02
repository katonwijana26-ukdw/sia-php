<?php
require_once("connect.php");
if (!isset($_POST['tombol'])) { 
    header("Location:form_insert.html"); 
    exit(); 
}

//extract($_POST); //<-- $nim, $nama, $prodi, $hobi (array), $passowrd_hash
$nim = trim($_POST['nim'] ?? ''); 
$nama = trim($_POST['nama'] ?? ''); 
$prodi = $_POST['prodi'] ?? ''; 
$hobi = $_POST['hobi'] ?? []; 
$hobi = implode(", ", $hobi); //<-- dari array ke sebuah string
$stmt = $con->prepare("UPDATE mahasiswa SET nama=?, prodi=?, hobi=? WHERE nim=?"); 
$stmt->bind_param("ssss", $nama, $prodi, $hobi, $nim); 
if ($stmt) { 
    $stmt->bind_param("ssss", $nama, $prodi, $hobi, $nim); 
    if ($stmt->execute()) { 
        $pesan_sukses = "Data mahasiswa dengan NIM " . htmlspecialchars($nim) . " berhasil diperbarui!"; 
    } else { 
        $pesan_error = "Gagal memperbarui data: " . $stmt->error; 
    } 
    $stmt->close(); 
} else { 
    $pesan_error = "Gagal menyiapkan query SQL: " . $koneksi->error; 
} $con->close(); 
?> 
<!DOCTYPE html> 
<html lang="id"> 
    <head> 
        <meta charset="UTF-8"> 
        <title>Status Pembaruan Data</title> 
    </head> 
    <body> 
        <h2>Status Pembaruan Data (UPDATE)</h2> 
        <?php 
        if (isset($pesan_sukses)): ?> <p style="color: green; font-weight: bold;"><?= $pesan_sukses; ?></p> 
        <?php else: ?> <p style="color: red; font-weight: bold;"><?= $pesan_error; ?></p> <?php endif; ?> 
            <p><a href="daftar_mhs.php">Kembali ke Daftar Mahasiswa</a></p> 
    </body> 
</html>