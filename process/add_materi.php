<?php
include '../config/db.php';

$judul = $_POST['judul'];
$kategori = $_POST['kategori'];
$isi = $_POST['isi'];

$pdf = null;

$targetDir = __DIR__ . "/../uploads/materi/";

if (!empty($_FILES['pdf']['name'])) {

    $ext = strtolower(pathinfo($_FILES['pdf']['name'], PATHINFO_EXTENSION));

    if ($ext !== 'pdf') {
        die("File harus PDF");
    }

    $pdf = time() . '_' . $_FILES['pdf']['name'];

    if (!move_uploaded_file($_FILES['pdf']['tmp_name'], $targetDir . $pdf)) {
        die("Upload gagal");
    }
}

mysqli_query($conn, "
    INSERT INTO materi (judul, kategori, isi, file_pdf)
    VALUES ('$judul', '$kategori', '$isi', '$pdf')
");

header("Location: ../bk/materi/index.php");
exit;
?>