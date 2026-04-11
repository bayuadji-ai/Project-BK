<?php
include '../config/db.php';
include '../auth/guard.php';
?>

<!DOCTYPE html>
<html>
<head>
    <title>Curhat Anonim</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>

<body class="bg-light">

<div class="container py-5">

    <h2 class="mb-4">Curhat Anonim</h2>

    <a href="../public/dashboard_siswa.php" class="btn btn-secondary btn-sm mb-3">
    ← Kembali
</a>

    <!-- FORM CURHAT -->
    <div class="card p-3 mb-4">
        <form action="../process/curhat.php" method="POST">

            <textarea name="isi" class="form-control mb-2" placeholder="Tulis curhat..." required></textarea>

            <button type="submit" class="btn btn-success">Kirim</button>

        </form>
    </div>

    <!-- FEED CURHAT -->
    <h4>Feed Curhat</h4>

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

            <p class="mt-2 mb-1">
                <?= $row['isi']; ?>
            </p>

            <?php if (!empty($row['jawaban'])) { ?>
                <div class="alert alert-info mt-2">
                    <b>Jawaban BK:</b><br>
                    <?= $row['jawaban']; ?>
                </div>
            <?php } ?>

        </div>

    <?php } ?>

</div>

</body>
</html>