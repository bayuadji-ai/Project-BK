<?php
include '../config/db.php';

$id = $_POST['id'];
$judul = $_POST['judul'];
$kategori = $_POST['kategori'];
$isi = $_POST['isi'];

$current = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM materi WHERE id=$id"));

$pdf = $current['file_pdf'];

if (!empty($_FILES['pdf']['name'])) {

    $ext = strtolower(pathinfo($_FILES['pdf']['name'], PATHINFO_EXTENSION));

    if ($ext !== 'pdf') {
        die("File harus PDF");
    }

    $pdf = time() . '_' . $_FILES['pdf']['name'];

    move_uploaded_file(
        $_FILES['pdf']['tmp_name'],
        "../uploads/materi/" . $pdf
    );
}

mysqli_query($conn, "
    UPDATE materi SET
    judul='$judul',
    kategori='$kategori',
    isi='$isi',
    file_pdf='$pdf'
    WHERE id=$id
");

header("Location: ../bk/materi/index.php?success=Materi berhasil diupdate");
exit;

header("Location: ../bk/materi/index.php");
exit;
?>