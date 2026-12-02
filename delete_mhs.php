<?php
require_once("connect.php");
$nim = trim($_GET['nim'] ?? ''); 
$stmt = $con->prepare("DELETE FROM mahasiswa WHERE nim=?"); 
$stmt->bind_param("s",$nim); 
if ($stmt) { 
    $stmt->bind_param("s", $nim); 
    if ($stmt->execute()) { 
        $pesan_sukses = "Data mahasiswa dengan NIM " . htmlspecialchars($nim) . " berhasil dihapus!"; 
    } else { 
        $pesan_error = "Gagal menghapus data: " . $stmt->error; 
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
        <title>Status PenghapusanData</title> 
    </head> 
    <body> 
        <h2>Status Penghapusan Data (DELETE)</h2> 
        <?php 
        if (isset($pesan_sukses)): ?> <p style="color: green; font-weight: bold;"><?= $pesan_sukses; ?></p> 
        <?php else: ?> <p style="color: red; font-weight: bold;"><?= $pesan_error; ?></p> <?php endif; ?> 
            <p><a href="daftar_mhs.php">Kembali ke Daftar Mahasiswa</a></p> 
    </body> 
</html>