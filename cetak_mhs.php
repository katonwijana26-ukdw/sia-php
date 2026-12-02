<?php
$html = '<h1>DAFTAR MAHASISWA</h1>
<table border="1">
    <tr><th>Foto</th><th>Mahasiswa</th></tr>';

require_once("connect.php");
$mhs = $con->query("SELECT * FROM mhs");
while($br = $mhs->fetch_assoc()){
    extract($br); //<-- $nim, $nama, $foto
    $pathFoto = __DIR__ . '/foto/' . basename($foto); 
    $tipeMime = mime_content_type($pathFoto);
    $dataBiner = file_get_contents($pathFoto);
    $base64 = 'data:' . $tipeMime . ';base64,' . base64_encode($dataBiner); 
    $html .= "<tr><td><img src=$base64 width='100px'></td><td>Nim : $nim <br> Nama : $nama</td></td>
    </tr>";
}

$html .= '</table>';

//echo $html;  //<-- yang akan kita krim ke DomPdf
//1. Supaya bisa menggunakan DomPdf
require_once "vendor/autoload.php"; 

//2. Import
use Dompdf\Dompdf; 
use Dompdf\Options; 

// 3. Konfigurasi dan Inisialisasi Dompdf 
$options = new Options(); 
$options->set('defaultFont', 'Helvetica'); 

$dompdf = new Dompdf($options); 
$dompdf->loadHtml($html); 

// 5. Mengatur ukuran kertas A4 dan orientasi Portrait 
$dompdf->setPaper('A4', 'portrait'); 

// 6. Render HTML menjadi PDF 
$dompdf->render();

// 7. Kirim output PDF ke browser (Attachment => false untuk pratinjau di browser, true untuk langsung unduh) 
$dompdf->stream("Laporan_Mahasiswa.pdf", ["Attachment" => false]); 
exit(); 