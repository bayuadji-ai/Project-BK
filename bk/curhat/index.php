<?php
include '../../config/db.php';
include '../../auth/guard.php';

if ($_SESSION['role'] !== 'bk') {
    header("Location: ../../public/curhat.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manajemen Curhat</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>

<body class="bg-light">

<div class="container py-5">

    <h2 class="mb-4">Manajemen Curhat Anonim</h2>

    <a href="../../public/dashboard_bk.php" class="btn btn-secondary btn-sm mb-3">
    ← Kembali
</a>

    <?php
    $query = mysqli_query($conn, "SELECT * FROM curhat ORDER BY id DESC");

    while ($row = mysqli_fetch_assoc($query)) {
    ?>

    <div class="card p-3 mb-3">

        <span class="badge 
        <?php 
            if ($row['status'] == 'baru') echo 'bg-danger';
            elseif ($row['status'] == 'diproses') echo 'bg-warning';
            else echo 'bg-success';
        ?>
        ">
            <?= $row['status']; ?>
        </span>

        <p class="mt-2">
            <?= substr($row['isi'], 0, 150); ?>...
        </p>

        <a href="detail.php?id=<?= $row['id']; ?>" class="btn btn-primary btn-sm">
            Buka
        </a>

        <a href="../../process/delete_curhat.php?id=<?= $row['id']; ?>" 
   class="btn btn-danger btn-sm"
   onclick="return confirm('Yakin mau hapus curhat ini?')">
   Hapus
</a>

    </div>

    <?php } ?>

</div>

</body>
</html>