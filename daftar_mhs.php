<?php
require_once("connect.php"); //<-- objek koneksi
$tabel = $con->query("SELECT * FROM mahasiswa");
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">

    <!-- 1. CSS DataTables (di dalam <head>) -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
    <!-- 2. Dependency jQuery & DataTables JS (sebelum </body>) -->
    <script src="https://code.jquery.com/jquery-3.7.0.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>

</head>

<body>
    <div class="container-fluid p-5">
        <table id="tabelMahasiswa" class="stripe hover row-border">
            <caption>DAFTAR MAHASISWA</caption>
            <thead>
                <tr>
                    <th>Nim</th>
                    <th>Nama Mahasiswa</th>
                    <th>Program Studi</th>
                    <th>Hobi</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php
                while ($brs = $tabel->fetch_assoc()) { //<-- ambil 1 baris simpan ke array asosiatif
                    //$nim = $brs["nim"];
                    //$nama = $brs["nama"];
                    //$prodi = $brs["prodi"];
                    //$created_at = $brs["created_at"];
                    extract($brs);
                    echo "<tr><td>$nim</td><td>$nama</td><td>$prodi</td><td>$hobi</td><td>
            <a class=\"btn btn-primary w-25\" href=\"form_edit.php?nim=$nim\">Edit</a>  
            <a class=\"btn btn-danger w-25\" href=\"delete_mhs.php?nim=$nim\">Hapus</a>
            </td></tr>\n";
                }
                ?>
            </tbody>
        </table>
        <div class="d-flex gap-2 mt-3 mt-md-0"> <!-- Dapat diakses oleh Admin maupun Mahasiswa --> 
            <a href="cetak_laporan.php" target="_blank" class="btn btn-outline-danger fw-bold"> Cetak Laporan PDF </a>
            <a href="form_insert.html" class="btn btn-success fw-bold"> + Tambah Mahasiswa Baru</a>
            
        </div>
    </div>
    <script>
        $(document).ready(function () { $('#tabelMahasiswa').DataTable(); });
    </script>
</body>

</html>