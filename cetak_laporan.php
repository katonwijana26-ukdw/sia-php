<?php
require_once("connect.php"); //<-- objek koneksi
$tabel = $con->query("SELECT * FROM mahasiswa");
$html = '<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
        <table border="1" width="100%">
            <caption>DAFTAR MAHASISWA</caption>
            <thead>
                <tr>
                    <th>Nim</th>
                    <th>Nama Mahasiswa</th>
                    <th>Program Studi</th>
                    <th>Hobi</th>
                </tr>
            </thead>
            <tbody>';

while ($brs = $tabel->fetch_assoc()) { //<-- ambil 1 baris simpan ke array asosiatif
    //$nim = $brs["nim"];
    //$nama = $brs["nama"];
    //$prodi = $brs["prodi"];
    //$created_at = $brs["created_at"];
    extract($brs);
    $html = $html . "<tr><td>$nim</td><td>$nama</td><td>$prodi</td><td>$hobi</td></tr>";
}

$html .= '</tbody> </table> </body> </html>';

//echo $html;  <-- yang akan kita krim ke DomPdf
//1. Supaya bisa menggunakan DomPdf
require_once "vendor/autoload.php";

//2. Impoort
use Dompdf\Dompdf; 
use Dompdf\Options; 

// 3. Konfigurasi dan Inisialisasi Dompdf 
$options = new Options(); 
$options->set('defaultFont', 'Helvetica'); 

$dompdf = new Dompdf($options); 
$dompdf->loadHtml($html); 

// 5. Mengatur ukuran kertas A4 dan orientasi Portrait 
$dompdf->setPaper('A4', 'landscape'); 

// 6. Render HTML menjadi PDF 
$dompdf->render(); 
// 7. Kirim output PDF ke browser (Attachment => false untuk pratinjau di browser, true untuk langsung unduh) 
$dompdf->stream("Laporan_Mahasiswa_SIUKDW.pdf", ["Attachment" => false]); 
exit(); 