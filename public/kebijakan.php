<?php include '../auth/guard.php'; ?>

<!DOCTYPE html>
<html>
<head>
    <title>Kebijakan & Keamanan</title>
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

    <div class="card shadow-sm border-0 mb-4">
        <div class="card-body text-center">
            <h3 class="fw-bold">🔐 Kebijakan & Keamanan</h3>
            <p class="text-muted mb-0">
                Privasi dan keamanan kamu adalah prioritas utama di platform ini.
            </p>
        </div>
    </div>

    <!-- PRIVASI -->
    <div class="card shadow-sm mb-3">
        <div class="card-body">
            <h5 class="fw-semibold">🛡️ Privasi Pengguna</h5>
            <p class="text-muted mb-0">
                Semua curhat bersifat anonim. Sistem tidak menampilkan identitas siswa ke publik maupun ke pengguna lain.
            </p>
        </div>
    </div>

    <!-- KEAMANAN DATA -->
    <div class="card shadow-sm mb-3">
        <div class="card-body">
            <h5 class="fw-semibold">🔒 Keamanan Data</h5>
            <p class="text-muted mb-0">
                Data disimpan secara aman dan hanya dapat diakses oleh pihak berwenang (BK).
            </p>
        </div>
    </div>

    <!-- ETIKA -->
    <div class="card shadow-sm mb-3">
        <div class="card-body">
            <h5 class="fw-semibold">⚖️ Etika Penggunaan</h5>
            <p class="text-muted mb-0">
                Dilarang menyalahgunakan fitur untuk spam, ujaran kebencian, atau konten tidak pantas.
            </p>
        </div>
    </div>

    <!-- KONSELING -->
    <div class="card shadow-sm mb-3">
        <div class="card-body">
            <h5 class="fw-semibold">💬 Layanan Konseling</h5>
            <p class="text-muted mb-0">
                Konselor siap membantu secara profesional. Gunakan layanan ini dengan bijak dan jujur.
            </p>
        </div>
    </div>

    <!-- FOOT NOTE -->
    <div class="text-center mt-4 text-muted small">
        Dengan menggunakan platform ini, kamu dianggap setuju dengan kebijakan yang berlaku.
    </div>

</div>

</body>
</html>