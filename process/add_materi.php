<?php
include '../config/db.php';

$judul = $_POST['judul'];
$kategori = $_POST['kategori'];
$isi = $_POST['isi'];

$stmt = $conn->prepare("INSERT INTO materi (judul, kategori, isi) VALUES (?, ?, ?)");
$stmt->bind_param("sss", $judul, $kategori, $isi);
$stmt->execute();

header("Location: ../bk/materi/index.php");
exit;
?>