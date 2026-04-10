<?php
include '../config/db.php';

$isi = $_POST['isi'];
$isi = htmlspecialchars($isi);

mysqli_query($conn, "INSERT INTO curhat (isi) VALUES ('$isi')");

header("Location: ../public/curhat.php");
exit;
?>