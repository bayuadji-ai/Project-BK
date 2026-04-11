<?php
include '../../config/db.php';
include '../../auth/guard.php';

if ($_SESSION['role'] !== 'bk') {
    header("Location: ../../public/dashboard_bk.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Konselor</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container py-3">

    <!-- HEADER -->
    <div class="mb-3">
        <h4>👨‍⚕️ Manajemen Konselor</h4>

        <div class="d-flex gap-2 mt-2">
            <a href="tambah.php" class="btn btn-success btn-sm">+ Tambah</a>
            <a href="../../public/dashboard_bk.php" class="btn btn-secondary btn-sm">← Dashboard</a>
        </div>
    </div>

    <!-- LIST (BUKAN TABLE LAGI) -->
    <div class="row">

    <?php
    $query = mysqli_query($conn, "SELECT * FROM konselor ORDER BY id DESC");

    while ($row = mysqli_fetch_assoc($query)) {
    ?>

        <div class="col-12 mb-3">

            <div class="card shadow-sm">
                <div class="card-body d-flex gap-3">

                    <!-- FOTO -->
                    <img src="../../uploads/konselor/<?= $row['foto']; ?>" 
                         style="width:70px; height:70px; object-fit:cover; border-radius:10px;">

                    <!-- INFO -->
                    <div class="flex-grow-1">

                        <h6 class="mb-1"><?= $row['nama']; ?></h6>

                        <small class="text-muted d-block">
                            <?= $row['jabatan']; ?>
                        </small>

                        <small class="text-muted d-block">
                            <?= $row['no_wa']; ?>
                        </small>

                        <!-- BUTTON -->
                        <div class="mt-2 d-flex gap-2">

                            <a href="edit.php?id=<?= $row['id']; ?>" 
                               class="btn btn-warning btn-sm w-100">
                                Edit
                            </a>

                            <a href="../../process/delete_konselor.php?id=<?= $row['id']; ?>" 
                               class="btn btn-danger btn-sm w-100"
                               onclick="return confirm('Yakin mau hapus?')">
                                Hapus
                            </a>

                        </div>

                    </div>

                </div>
            </div>

        </div>

    <?php } ?>

    </div>

</div>

</body>
</html>