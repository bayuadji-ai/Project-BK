<?php
include '../config/db.php';

$id = $_GET['id'];

$data = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM materi WHERE id=$id"));

if ($data['file_pdf']) {
    unlink("../uploads/materi/" . $data['file_pdf']);
}

mysqli_query($conn, "DELETE FROM materi WHERE id=$id");

header("Location: ../bk/materi/index.php");
exit;
?>