<?php
include '../config/db.php';

$id = $_GET['id'];

// ambil data buat hapus file
$data = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM konselor WHERE id=$id"));

if ($data && $data['foto']) {
    unlink("../uploads/konselor/" . $data['foto']);
}

mysqli_query($conn, "DELETE FROM konselor WHERE id=$id");

header("Location: ../bk/konselor/index.php");
exit;