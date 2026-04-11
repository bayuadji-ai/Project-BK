<?php
include '../../config/db.php';
include '../../auth/guard.php';

if ($_SESSION['role'] !== 'bk') {
    header("Location: ../../public/dashboard_bk.php");
    exit;
}

$id = $_GET['id'];
$data = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM konselor WHERE id=$id"));
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Konselor</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container py-5">

    <!-- HEADER -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold">✏️ Edit Konselor</h3>

        <a href="index.php" class="btn btn-secondary btn-sm">
            ← Kembali
        </a>
    </div>

    <!-- CARD -->
    <div class="card shadow-sm border-0">
        <div class="card-body p-4">

            <form action="../../process/update_konselor.php" method="POST" enctype="multipart/form-data">

                <input type="hidden" name="id" value="<?= $data['id']; ?>">

                <!-- NAMA -->
                <div class="mb-3">
                    <label class="form-label fw-semibold">Nama Konselor</label>
                    <input type="text" name="nama" class="form-control" value="<?= $data['nama']; ?>" required>
                </div>

                <!-- JABATAN -->
                <div class="mb-3">
                    <label class="form-label fw-semibold">Jabatan</label>
                    <input type="text" name="jabatan" class="form-control" value="<?= $data['jabatan']; ?>">
                </div>

                <!-- WA -->
                <div class="mb-3">
                    <label class="form-label fw-semibold">Nomor WhatsApp</label>
                    <input type="text" name="no_wa" class="form-control" value="<?= $data['no_wa']; ?>" required>
                </div>

                <!-- FOTO LAMA -->
                <div class="mb-3">
                    <label class="form-label fw-semibold">Foto Saat Ini</label><br>

                    <?php if (!empty($data['foto'])) { ?>
                        <img src="../../uploads/konselor/<?= $data['foto']; ?>" 
                             width="120" 
                             class="mb-2 rounded">
                    <?php } else { ?>
                        <p class="text-muted">Belum ada foto</p>
                    <?php } ?>
                </div>

                <!-- GANTI FOTO -->
                <div class="mb-4">
                    <label class="form-label fw-semibold">Ganti Foto (opsional)</label>
                    <input type="file" name="foto" class="form-control" accept="image/*">
                </div>

                <!-- BUTTON -->
                <div class="d-flex justify-content-end gap-2">

                    <a href="index.php" class="btn btn-outline-secondary">
                        Batal
                    </a>

                    <button class="btn btn-primary px-4">
                        Update
                    </button>

                </div>

            </form>

        </div>
    </div>

</div>

</body>
</html>