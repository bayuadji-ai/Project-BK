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
    <title>Manajemen Materi</title>
        <meta name="viewport" content="width=device-width, initial-scale=1.0">


    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container py-4">

    <!-- HEADER -->
    <div class="d-flex justify-content-between align-items-center mb-3">

        <h3 class="m-0">📚 Manajemen Sumber Belajar</h3>

        <div>
            <a href="../../public/dashboard_bk.php" class="btn btn-secondary">
            ← Kembali
            </a>

            <a href="tambah.php" class="btn btn-success btn-sm">
                + Tambah Materi
            </a>
        </div>

    </div>

    <?php if (isset($_GET['success'])): ?>
    <div class="alert alert-success">
        <?= $_GET['success']; ?>
    </div>
<?php endif; ?>

    <!-- CARD WRAPPER -->
    <div class="card shadow-sm">
    <div class="card-body table-responsive">

        <table class="table table-hover align-middle">

            <thead class="table-dark text-center">
                <tr>
                    <th>No</th>
                    <th>Judul</th>
                    <th>Kategori</th>
                    <th class="d-none d-md-table-cell">Isi</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>

            <?php
            $no = 1;
            $query = mysqli_query($conn, "SELECT * FROM materi ORDER BY id DESC");

            while ($row = mysqli_fetch_assoc($query)) {
            ?>

                <tr>
                    <td class="text-center"><?= $no++; ?></td>

                    <td>
                        <b><?= $row['judul']; ?></b>
                    </td>

                    <td>
                        <span class="badge bg-secondary">
                            <?= $row['kategori']; ?>
                        </span>
                    </td>

                    <!-- ISI DIHILANGIN DI HP -->
                    <td class="d-none d-md-table-cell">
                        <?= substr($row['isi'], 0, 80); ?>...
                    </td>

                    <td>
                        <div class="d-flex flex-column flex-md-row gap-1">

                            <a href="edit.php?id=<?= $row['id']; ?>" 
                               class="btn btn-warning btn-sm w-100">
                                Edit
                            </a>

                            <a href="../../process/delete_materi.php?id=<?= $row['id']; ?>" 
                               class="btn btn-danger btn-sm w-100"
                               onclick="return confirm('Yakin mau hapus materi ini?')">
                                Hapus
                            </a>

                        </div>
                    </td>

                </tr>

            <?php } ?>

            </tbody>

        </table>

    </div>
</div>

</div>

</body>
</html>