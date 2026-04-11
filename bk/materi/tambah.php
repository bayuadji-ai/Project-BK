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
    <title>Tambah Materi</title>
        <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container py-4">

    <!-- HEADER -->
    <div class="d-flex justify-content-between align-items-center mb-3">

        <h3 class="m-0">➕ Tambah Materi</h3>

        <a href="index.php" class="btn btn-secondary btn-sm">
            ← Kembali
        </a>

    </div>

    <?php if (isset($_GET['error'])): ?>
    <div class="alert alert-danger">
        <?= $_GET['error']; ?>
    </div>
<?php endif; ?>

    <!-- FORM CARD -->
    <div class="card shadow-sm">

        <div class="card-body">

            <form action="../../process/add_materi.php" method="POST" enctype="multipart/form-data">
                <!-- JUDUL -->
                <div class="mb-3">
                    <label class="form-label">Judul Materi</label>
                    <input type="text" name="judul" class="form-control" placeholder="Masukkan judul materi..." required>
                </div>

                <!-- KATEGORI -->
                <div class="mb-3">
                    <label class="form-label">Kategori</label>
                    <input type="text" name="kategori" class="form-control" placeholder="Contoh: Matematika / Pemrograman / dll">
                </div>

                <!-- ISI -->
                <div class="mb-3">
                    <label class="form-label">Isi Materi</label>
                    <textarea name="isi" rows="6" class="form-control" placeholder="Tulis isi materi di sini..." required></textarea>
                </div>

                <div class="mb-3">
                    <input type="file" name="pdf" accept="application/pdf">
                </div>

                <!-- BUTTON -->
                <div class="d-flex justify-content-end gap-2">

                    <a href="index.php" class="btn btn-secondary">
                        Batal
                    </a>

                    <button type="submit" class="btn btn-success">
                        Simpan Materi
                    </button>

                </div>

            </form>

        </div>

    </div>

</div>

</body>
</html>