<?php
include '../config/db.php';
include '../auth/guard.php';

$id = $_GET['id'];

$query = mysqli_query($conn, "SELECT * FROM materi WHERE id=$id");
$data = mysqli_fetch_assoc($query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title><?= $data['judul']; ?></title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container py-4">

    <!-- BACK -->
    <a href="materi.php" class="btn btn-secondary btn-sm mb-3">
        ← Kembali
    </a>

    <!-- CARD DETAIL -->
    <div class="card shadow-sm">

        <div class="card-body">

            <h3><?= $data['judul']; ?></h3>

            <span class="badge bg-secondary mb-3">
                <?= $data['kategori']; ?>
            </span>

            <p style="white-space: pre-line;">
                <?= $data['isi']; ?>
            </p>

        </div>

    </div>

</div>

</body>
</html>