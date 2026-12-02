<?php
function namaFungsi(){
    echo "Welcome to SI UKDW<br>";
}

function namaFungsi2($nama="Rahasia", $alamat="Klitren", $kota="Yogyakarta") {
    return "Welcome to SI UKDW  $nama $alamat $kota<br>";
}

// Contoh Pass-by-Reference (&) 
function tambahSks(&$totalSks, $sksMatkul) { 
    $totalSks += $sksMatkul; // Mengubah variabel asli $sksMahasiswa 
    return $totalSks;
} 
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
<?php
$sksMahasiswa = 12; 
echo "Hasil Fungsinya : " . tambahSks($sksMahasiswa, 3) ."<br>";
echo "Variabel \$sksMahasiswa :  $sksMahasiswa"; // Output: 12 (Nilai variabel luar berubah)
?>
</body>
</html>