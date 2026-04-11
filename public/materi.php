<?php
include '../config/db.php';
include '../auth/guard.php';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Sumber Belajar</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container py-4">

    <!-- HEADER -->
    <div class="d-flex justify-content-between align-items-center mb-3">

        <h3 class="m-0">📚 Sumber Belajar</h3>

        <a href="dashboard_siswa.php" class="btn btn-secondary btn-sm">
            ← Dashboard
        </a>

    </div>

    <?php
    $query = mysqli_query($conn, "SELECT * FROM materi ORDER BY id DESC");

    while ($row = mysqli_fetch_assoc($query)) {
    ?>

    <!-- CARD MATERI -->
    <div class="card shadow-sm mb-3">

        <div class="card-body">

            <!-- TITLE -->
            <h5 class="card-title">
    <a href="detail_materi.php?id=<?= $row['id']; ?>" class="text-decoration-none">
        <?= $row['judul']; ?>
    </a>
</h5>

            <!-- KATEGORI -->
            <span class="badge bg-secondary mb-2">
                <?= $row['kategori']; ?>
            </span>

            <!-- ISI -->
            <p class="card-text">
                <?= nl2br($row['isi']); ?>
            </p>

        </div>

        <?php if (!empty($row['file_pdf'])) { ?>

            <a href="../uploads/materi/<?= $row['file_pdf']; ?>" 
            target="_blank" 
            class="btn btn-sm btn-danger mt-2">

            📄 Lihat PDF
            </a>

<?php } ?>

    </div>

    <?php } ?>

</div>

</body>
</html>