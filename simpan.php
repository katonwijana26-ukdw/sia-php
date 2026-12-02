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
$password_hash = $_POST['password'] ?? '';
$hobby = implode(", ", $hobi); //<-- dari array ke sebuah string
$password_hashed = password_hash($password_hash, PASSWORD_DEFAULT); //<-- dienkripsi
$stmt = $con->prepare("INSERT INTO mahasiswa (nim, nama, prodi, hobi, password_hash) VALUES (?, ?, ?, ?, ?)"); 
$stmt->bind_param("sssss", $nim, $nama, $prodi, $hobby,$password_hashed); 
$stmt->execute();
