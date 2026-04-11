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

header("Location: ../bk/konselor/index.php");