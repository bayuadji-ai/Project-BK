<?php include '../auth/guard.php'; ?>

<!DOCTYPE html>
<html>
<head>
    <title>Bantuan</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container py-4">

<div class="container py-4">

    <!-- TOMBOL KEMBALI -->
    <div class="mb-3">
        <a href="dashboard_siswa.php" class="btn btn-secondary btn-sm">
            ← Kembali ke Dashboard
        </a>
    </div>

    <!-- HEADER -->
    <div class="card shadow-sm border-0 mb-4 text-center">
        <div class="card-body">
            <h3 class="fw-bold">🆘 Bantuan</h3>
            <p class="text-muted mb-0">
                Gak usah bingung. Ini panduan buat pake semua fitur di sistem ini.
            </p>
        </div>
    </div>

    <!-- FAQ -->
    <div class="accordion" id="faq">

        <!-- CURHAT -->
        <div class="accordion-item">
            <h2 class="accordion-header">
                <button class="accordion-button" data-bs-toggle="collapse" data-bs-target="#faq1">
                    💬 Gimana cara curhat?
                </button>
            </h2>
            <div id="faq1" class="accordion-collapse collapse show">
                <div class="accordion-body text-muted">
                    Masuk ke menu Curhat Antonim → tulis isi curhat → kirim.  
                    Identitas kamu gak akan ditampilkan.
                </div>
            </div>
        </div>

        <!-- MATERI -->
        <div class="accordion-item">
            <h2 class="accordion-header">
                <button class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#faq2">
                    📚 Cara akses materi?
                </button>
            </h2>
            <div id="faq2" class="accordion-collapse collapse">
                <div class="accordion-body text-muted">
                    Masuk ke Sumber Belajar → pilih materi → klik untuk lihat detail atau download PDF.
                </div>
            </div>
        </div>

        <!-- KONSELOR -->
        <div class="accordion-item">
            <h2 class="accordion-header">
                <button class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#faq3">
                    👨‍⚕️ Hubungi konselor gimana?
                </button>
            </h2>
            <div id="faq3" class="accordion-collapse collapse">
                <div class="accordion-body text-muted">
                    Masuk ke Layanan Konseling → klik tombol WhatsApp → langsung chat konselor.
                </div>
            </div>
        </div>

        <!-- MASALAH -->
        <div class="accordion-item">
            <h2 class="accordion-header">
                <button class="accordion-button collapsed" data-bs-toggle="collapse" data-bs-target="#faq4">
                    ⚠️ Kalau ada bug / error?
                </button>
            </h2>
            <div id="faq4" class="accordion-collapse collapse">
                <div class="accordion-body text-muted">
                    Coba refresh dulu. Kalau masih error, hubungi admin atau BK.
                </div>
            </div>
        </div>

    </div>

    <!-- CONTACT -->
    <div class="card shadow-sm mt-4 border-0 text-center">
        <div class="card-body">
            <h5 class="fw-semibold">Masih bingung?</h5>
            <p class="text-muted">
                Hubungi langsung pihak BK untuk bantuan lebih lanjut.
            </p>
            <a href="../public/layanan_konseling.php" class="btn btn-primary">
                Hubungi Sekarang
            </a>
        </div>
    </div>

</div>

</body>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</html>