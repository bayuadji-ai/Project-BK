<?php
include '../config/db.php';

$id = $_POST['id'];
$jawaban = $_POST['jawaban'];
$status = $_POST['status'];

$stmt = $conn->prepare("
UPDATE curhat 
SET jawaban=?, status=? 
WHERE id=?
");

$stmt->bind_param("ssi", $jawaban, $status, $id);
$stmt->execute();

header("Location: ../bk/curhat/index.php");
exit;
?>