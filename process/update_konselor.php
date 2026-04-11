<?php
include '../config/db.php';

$id = $_POST['id'];
$nama = $_POST['nama'];
$jabatan = $_POST['jabatan'];
$no_wa = $_POST['no_wa'];

// ambil data lama
$current = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM konselor WHERE id=$id"));

$foto = $current['foto'];

// kalau upload foto baru
if (isset($_FILES['foto']) && $_FILES['foto']['error'] === 0) {

    $ext = strtolower(pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION));
    $allowed = ['jpg','jpeg','png'];

    if (!in_array($ext, $allowed)) {
        die("Format harus jpg/png");
    }

    $foto = time() . '_' . $_FILES['foto']['name'];

    $target = __DIR__ . "/../uploads/konselor/";

    if (!move_uploaded_file($_FILES['foto']['tmp_name'], $target . $foto)) {
        die("Upload gagal");
    }

    // hapus foto lama (biar gak numpuk)
    if (!empty($current['foto'])) {
        unlink($target . $current['foto']);
    }
}

// update DB
mysqli_query($conn, "
    UPDATE konselor SET
    nama='$nama',
    jabatan='$jabatan',
    no_wa='$no_wa',
    foto='$foto'
    WHERE id=$id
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
exit;