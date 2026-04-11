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
    <title>Tambah Konselor</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container py-5">

    <!-- HEADER -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold">➕ Tambah Konselor</h3>

        <a href="index.php" class="btn btn-secondary btn-sm">
            ← Kembali
        </a>
    </div>

    <!-- CARD FORM -->
    <div class="card shadow-sm border-0">

    header("Location: index.php?success=Konselor berhasil ditambahkan");
    
        <div class="card-body p-4">

            <form action="../../process/add_konselor.php" method="POST" enctype="multipart/form-data">

                <!-- NAMA -->
                <div class="mb-3">
                    <label class="form-label fw-semibold">Nama Konselor</label>
                    <input type="text" name="nama" class="form-control" placeholder="Contoh: Dra. Yuyum Rumiah" required>
                </div>

                <!-- JABATAN -->
                <div class="mb-3">
                    <label class="form-label fw-semibold">Deskripsi</label>
                    <input type="text" name="jabatan" class="form-control" placeholder="Halo Aku Sangat Terbuka Untuk Kalian">
                </div>

                <!-- NO WA -->
                <div class="mb-3">
                    <label class="form-label fw-semibold">Nomor WhatsApp</label>
                    <input type="text" name="no_wa" class="form-control" placeholder="Contoh: 08123456789" required>
                    <small class="text-muted">Gunakan format 08xxxx (otomatis jadi 62 saat digunakan)</small>
                </div>

                <!-- FOTO -->
                <div class="mb-4">
                    <label class="form-label fw-semibold">Foto Konselor</label>
                    <input type="file" name="foto" class="form-control" accept="image/*" required>
                </div>

                <!-- BUTTON -->
                <div class="d-flex justify-content-end gap-2">

                    <a href="index.php" class="btn btn-outline-secondary">
                        Batal
                    </a>

                    <button type="submit" class="btn btn-success px-4">
                        Simpan
                    </button>

                </div>

            </form>

        </div>
    </div>

</div>

</body>
</html>