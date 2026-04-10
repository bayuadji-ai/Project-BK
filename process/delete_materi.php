<?php
include '../config/db.php';

$id = $_GET['id'];

$stmt = $conn->prepare("DELETE FROM materi WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();

header("Location: ../bk/materi/index.php");
exit;
?>