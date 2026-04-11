<?php
include '../config/db.php';

$nama = $_POST['nama'];
$jabatan = $_POST['jabatan'];
$no_wa = $_POST['no_wa'];

$foto = null;

if (!empty($_FILES['foto']['name'])) {

    $foto = time() . '_' . $_FILES['foto']['name'];

    move_uploaded_file(
        $_FILES['foto']['tmp_name'],
        "../uploads/konselor/" . $foto
    );
}

mysqli_query($conn, "
    INSERT INTO konselor (nama, jabatan, foto, no_wa)
    VALUES ('$nama', '$jabatan', '$foto', '$no_wa')
");

$allowed = ['jpg', 'jpeg', 'png'];
$ext = strtolower(pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION));

if (!in_array($ext, $allowed)) {
    header("Location: ../bk/konselor/tambah.php?error=Format harus JPG/PNG");
    exit;
}

if ($_FILES['foto']['size'] > 2 * 1024 * 1024) {
    header("Location: ../bk/konselor/tambah.php?error=Max 2MB");
    exit;
}

header("Location: ../bk/konselor/index.php");