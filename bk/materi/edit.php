<?php
include '../../config/db.php';
include '../../auth/guard.php';

$id = $_GET['id'];
$data = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM materi WHERE id=$id"));
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Materi</title>
        <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container py-4">

    <h3>Edit Materi</h3>

    <form action="../../process/update_materi.php" method="POST" enctype="multipart/form-data">

        <input type="hidden" name="id" value="<?= $data['id']; ?>">

        <div class="mb-2">
            <label>Judul</label>
            <input type="text" name="judul" class="form-control" value="<?= $data['judul']; ?>">
        </div>

        <div class="mb-2">
            <label>Kategori</label>
            <input type="text" name="kategori" class="form-control" value="<?= $data['kategori']; ?>">
        </div>

        <div class="mb-2">
            <label>Isi</label>
            <textarea name="isi" class="form-control"><?= $data['isi']; ?></textarea>
        </div>

        <div class="mb-2">
    <label>File PDF Saat Ini</label><br>

    <?php if (!empty($data['file_pdf'])) { ?>
        <a href="../../uploads/materi/<?= $data['file_pdf']; ?>" 
           target="_blank" 
           class="btn btn-sm btn-danger mb-2">
            📄 Lihat PDF
        </a>
    <?php } else { ?>
        <p class="text-muted">Belum ada file PDF</p>
    <?php } ?>
</div>

<div class="mb-2">
    <label>Ganti PDF (opsional)</label>
    <input type="file" name="pdf" class="form-control" accept="application/pdf">
</div>

        <button class="btn btn-success">Update</button>

        <a href="index.php" class="btn btn-secondary">Kembali</a>

    </form>

</div>

</body>
</html>