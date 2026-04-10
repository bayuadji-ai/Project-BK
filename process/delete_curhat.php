<?php
include '../config/db.php';

$id = $_GET['id'];

$stmt = $conn->prepare("DELETE FROM curhat WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();

header("Location: ../bk/curhat/index.php");
exit;
?>