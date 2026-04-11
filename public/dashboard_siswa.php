<?php include '../auth/guard.php'; 

if ($_SESSION['role'] !== 'siswa') {
    header("Location: ../auth/login.php");
    exit;
}

?>


<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Dashboard Siswa</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="shortcut icon" href="img/icon.jpeg" type="image/x-icon">

    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            overflow-x: hidden;
        }

        /* Topbar (Mobile Only) */
        .topbar {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 60px;
            background-color: #2196f3;
            color: white;
            display: flex;
            align-items: center;
            padding: 0 20px;
            z-index: 1001;
            justify-content: space-between;
        }

        .topbar h5 {
            margin: 0;
            font-size: 20px;
        }

        .hamburger-btn {
            font-size: 24px;
            cursor: pointer;
            background: none;
            border: none;
            color: white;
        }

        /* Layout wrapper */
        .main-wrapper {
            display: flex;
            flex-direction: column;
        }

        /* Sidebar */
        .sidebar {
            position: fixed;
            top: 0;
            left: -250px;
            width: 250px;
            height: 100%;
            background-color: #f4f4f4;
            padding: 30px 20px;
            border-right: 1px solid #ccc;
            transition: left 0.3s ease;
            z-index: 1000;
        }

        .sidebar.show {
            left: 0;
        }

        .sidebar a {
            display: block;
            text-decoration: none;
            color: #333;
            font-weight: bold;
            padding: 10px;
            margin-bottom: 10px;
            border-radius: 5px;
        }

        .sidebar a:hover {
            background-color: #ddd;
        }

        .sidebar a.red {
            color: darkred;
        }

        .sidebar a.red:hover {
            background-color: #f8d7da;
        }

        .sidebar a.active {
            background-color: #ddd;
        }

        .logo img {
            width: 180px;
            margin-bottom: 20px;
        }

        /* Main content */
        .main {
            margin-top: 60px;
            padding: 20px;
        }

        .welcome-box {
            background: linear-gradient(135deg, #e3f2fd, #f3e5f5);
            border-radius: 20px;
            padding: 30px;
            color: black;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
        }

        .welcome-box img {
            width: 100px;
        }

        .menu-grid {
            margin-top: 30px;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
        }

        .card-menu {
            background-color: white;
            border-left: 6px solid #2196f3;
            border-radius: 10px;
            padding: 20px;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.05);
        }

        .card-menu h3 {
            font-size: 18px;
            margin-bottom: 10px;
        }

        .card-menu p {
            font-size: 14px;
            color: #555;
        }

        .card-menu.pink {
            border-left-color: #e91e63;
        }

        .card-menu.green {
            border-left-color: #4caf50;
        }

        .card-menu.orange {
            border-left-color: #ff9800;
        }

        .card-menu.purple {
            border-left-color: #9c27b0;
        }

        .tools-belajar {
            background: url('../img/dashbor.jpeg') no-repeat center center;
            background-size: cover;
            padding: 40px 0;
            margin-bottom: 40px;
            margin-top: 20px;
        }

        .overlay-box {
            max-width: 800px;
            margin: auto;
            background-color: rgba(0, 0, 0, 0.6);
            padding: 30px;
            border-radius: 16px;
            color: white;
            text-align: center;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
        }

        .overlay-box h2 {
            font-size: 24px;
            margin-bottom: 10px;
        }

        .overlay-box ul {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .overlay-box li {
            margin: 10px 0;
            font-size: 16px;
        }

        .overlay-box a {
            color: #ffeb3b;
            text-decoration: none;
        }

        .overlay-box a:hover {
            text-decoration: underline;
        }

        .footer {
    background-color: #0d1b2a !important;
    color: #ffffff !important;
}

.footer * {
    color: #ffffff !important;
}

.footer a {
    color: #cbd5e1 !important;
    text-decoration: none;
}

.footer a:hover {
    color: #ffffff !important;
}

.footer p {
    color: #cbd5e1 !important;
}

.footer hr {
    border-color: rgba(255,255,255,0.3) !important;
}

        /* Desktop layout */
        @media (min-width: 768px) {
            .main-wrapper {
                flex-direction: row;
            }

            .sidebar {
                position: sticky;
                left: 0 !important;
                height: 100vh;
                z-index: 0;
            }

            .topbar {
                display: none;
            }

            .main {
                margin-top: 0;
                margin-left: 0;
                flex-grow: 1;
            }
        }
    </style>
</head>

<body>

    <!-- Topbar untuk Mobile -->
    <div class="topbar">
        <button class="hamburger-btn" onclick="toggleSidebar()">☰</button>
        <h5>Dashboard Siswa</h5>
    </div>

    <!-- Wrapper untuk Sidebar dan Konten -->
    <div class="main-wrapper">
        <!-- Sidebar -->
        <div class="sidebar" id="sidebar">
            <a href="dashboard_siswa.php" class="active"><i class="bi bi-house-door"></i> Home</a>
            <a href="../public/curhat.php"><i class="bi bi-book"></i> Curhat Antonim</a>
            <a href="../public/materi.php"><i class="bi bi-pencil"></i> Sumber Belajar</a>
            <a href="../public/layanan_konseling.php"><i class="bi bi-backpack4"></i> Layanan Konseling</a>
            <a href="../public/kebijakan.php"><i class="bi bi-journal-text"></i></i> Kebijakan & Keamanan</a>
            <a href="../auth/logout.php" class="red"><i class="bi bi-box-arrow-left"></i> Logout</a>
            <a href="../public/bantuan.php"><i class="bi bi-person-circle"></i></i> Bantuan</a>
        </div>

        <!-- Konten Utama -->
        <div class="main">
    <div class="welcome-box">
        <div>
            <h1>Halo, Selamat Datang <?= $_SESSION['username']; ?></h1>
            <p>Platform ini bantu lu buat belajar, curhat, dan dapet dukungan dari konselor. Jangan dipendem sendiri.</p>
        </div>
        <img src="https://cdn-icons-png.flaticon.com/512/201/201623.png" alt="Siswa" />
    </div>

    <section class="tools-belajar">
        <div class="overlay-box">
            <h2>🚀 Tools Pendukung</h2>
            <p>Gunakan tools ini biar belajar dan ngerjain tugas lebih efisien.</p>
            <ul>
                <li>🤖 <a href="https://chat.openai.com/" target="_blank">AI Bantu Tugas & Belajar</a></li>
                <li>🧮 <a href="https://www.desmos.com/scientific" target="_blank">Kalkulator Online</a></li>
                <li>📖 <a href="https://buku.kemdikbud.go.id/" target="_blank">Buku Gratis</a></li>
            </ul>
        </div>
    </section>

    <div class="menu-grid">
        <div class="card-menu pink">
            <h3>🧠 Curhat Antonim</h3>
            <p>Tulis masalah kamu secara anonim. Aman, gak ada yang tau identitas kamu.</p>
        </div>
        <div class="card-menu green">
            <h3>📚 Sumber Belajar</h3>
            <p>Akses materi pembelajaran yang udah disiapin BK.</p>
        </div>
        <div class="card-menu orange">
            <h3>💬 Layanan Konseling</h3>
            <p>Hubungi konselor langsung via WhatsApp kalau butuh bantuan serius.</p>
        </div>
        <div class="card-menu purple">
            <h3>🔐 Privasi Aman</h3>
            <p>Data dan curhat lu dijaga. Sistem ini dibuat untuk keamanan siswa.</p>
        </div>
    </div>

    <div class="mt-5 p-4 rounded" style="background-color: #e3f2fd;">
        <h4><i class="bi bi-chat-quote text-primary"></i> Insight Hari Ini</h4>
        <blockquote class="blockquote mt-3 mb-0">
            <p>"Masalah yang dipendam lama-lama jadi beban. Cerita itu bukan lemah, itu langkah pertama buat berubah."</p>
            <footer class="blockquote-footer">Self Reminder</footer>
        </blockquote>
    </div>

    <div class="mt-5">
        <h4><i class="bi bi-lightning-charge text-primary"></i> Tips Buat Kamu</h4>
        <div class="row mt-3">
            <div class="col-md-4 mb-3">
                <div class="card h-100 shadow-sm">
                    <div class="card-body">
                        <h5 class="card-title">Jangan Dipendem</h5>
                        <p class="card-text">Kalau lagi overthinking atau stress, langsung tulis di Curhat Antonim.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-3">
                <div class="card h-100 shadow-sm">
                    <div class="card-body">
                        <h5 class="card-title">Manfaatin Materi</h5>
                        <p class="card-text">Jangan cuma dibuka, tapi pahamin. Materi di sini dibuat buat bantu kamu.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-3">
                <div class="card h-100 shadow-sm">
                    <div class="card-body">
                        <h5 class="card-title">Kontak Konselor</h5>
                        <p class="card-text">Kalau masalah udah berat, langsung hubungi konselor. Jangan nunggu parah.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="mt-5">
        <h4><i class="bi bi-calendar-week text-success"></i> Aktivitas Disarankan</h4>
        <div class="row mt-3">
            <div class="col-md-6 mb-3">
                <div class="card shadow-sm border-start border-4 border-success">
                    <div class="card-body">
                        <h6 class="card-subtitle mb-1 text-muted">Hari Ini</h6>
                        <h5 class="card-title">Baca 1 Materi</h5>
                        <p class="card-text">Minimal buka dan pahami 1 materi dari Sumber Belajar.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-6 mb-3">
                <div class="card shadow-sm border-start border-4 border-warning">
                    <div class="card-body">
                        <h6 class="card-subtitle mb-1 text-muted">Minggu Ini</h6>
                        <h5 class="card-title">Evaluasi Diri</h5>
                        <p class="card-text">Kamu lagi baik-baik aja atau butuh bantuan? Jangan denial.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>
    </div>

    <footer class="footer mt-5">
  <div class="container py-4">
    
    <div class="row">

      <!-- BRAND -->
      <div class="col-12 col-md-4 mb-3">
        <h5 class="fw-bold">Sistem Konseling Siswa</h5>
        <p class="text-muted mb-0">
          Platform untuk curhat anonim, layanan konseling, dan sumber belajar siswa.
        </p>
      </div>

      <!-- MENU -->
      <div class="col-6 col-md-4 mb-3">
        <h6 class="fw-semibold">Menu</h6>
        <ul class="list-unstyled">
          <li><a class="footer-link">Dashboard</a></li>
          <li><a class="footer-link">Curhat</a></li>
          <li><a class="footer-link">Konseling</a></li>
          <li><a class="footer-link">Materi</a></li>
        </ul>
      </div>

      <!-- INFO -->
      <div class="col-6 col-md-4 mb-3">
        <h6 class="fw-semibold">Informasi</h6>
        <ul class="list-unstyled">
          <li><a href="" class="footer-link">Kebijakan</a></li>
          <li><a href="" class="footer-link">Bantuan</a></li>
        </ul>
      </div>

    </div>

    <hr>

    <!-- COPYRIGHT -->
    <div class="text-center text-muted small">
      © <?= date('Y'); ?> SelfSpaceWithBK. All rights reserved.
    </div>

  </div>
</footer>

    <!-- Script Sidebar -->
    <script>
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            sidebar.classList.toggle('show');
        }
    </script>

</body>

</html>