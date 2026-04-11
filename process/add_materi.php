<?php
include '../config/db.php';

$judul = $_POST['judul'];
$kategori = $_POST['kategori'];
$isi = $_POST['isi'];

$pdf = null;

$targetDir = __DIR__ . "/../uploads/materi/";

$pdf = null;

if (!empty($_FILES['pdf']['name'])) {

    $file = $_FILES['pdf'];

    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    $size = $file['size'];

    // VALIDASI EXTENSION
    if ($ext !== 'pdf') {
        header("Location: ../bk/materi/tambah.php?error=Format harus PDF");
        exit;
    }

    // VALIDASI SIZE (2MB)
    if ($size > 2 * 1024 * 1024) {
        header("Location: ../bk/materi/tambah.php?error=Ukuran max 2MB");
        exit;
    }

    // RENAME FILE (BIAR AMAN)
    $pdf = uniqid() . '.pdf';

    move_uploaded_file(
        $file['tmp_name'],
        "../uploads/materi/" . $pdf
    );
}

mysqli_query($conn, "
    INSERT INTO materi (judul, kategori, isi, file_pdf)
    VALUES ('$judul', '$kategori', '$isi', '$pdf')
");

header("Location: ../bk/materi/index.php?success=Materi berhasil ditambahkan");
exit;

header("Location: ../bk/materi/index.php");
exit;
?>