<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>SelfSpaceWithBK</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <!-- Bootstrap -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- Google Font -->
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;500;700&display=swap" rel="stylesheet">

  <!-- icon -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">

<style>
  body {
  font-family: 'Poppins', sans-serif;
  background: linear-gradient(135deg, #e3f2fd, #f3e5f5);
}

.navbar {
  background: rgba(255,255,255,0.9);
  backdrop-filter: blur(10px);
  border-radius: 0 0 20px 20px;
}

.hero {
  padding: 100px 20px;
  text-align: center;
}

.hero h1 {
  font-weight: 700;
  color: #444;
}

.btn-custom {
  border-radius: 30px;
  padding: 12px 25px;
  font-weight: 500;
  transition: 0.3s;
  border: none;
}

.btn-curhat {
  background: linear-gradient(45deg, #90caf9, #64b5f6);
  color: white;
}

.btn-sedih {
  background: linear-gradient(45deg, #ce93d8, #ba68c8);
  color: white;
}

.btn-baca {
  background: linear-gradient(45deg, #a5d6a7, #81c784);
  color: white;
}

.btn-custom:hover {
  transform: scale(1.05);
}

.afirmasi-box {
  background: linear-gradient(45deg, #fff3e0, #ffe0b2);
  border-radius: 20px;
  padding: 20px;
  margin-top: 30px;
  box-shadow: 0 8px 20px rgba(0,0,0,0.05);
}

.card {
  border: none;
  border-radius: 20px;
  background: white;
  box-shadow: 0 8px 20px rgba(0,0,0,0.05);
  transition: 0.3s;
}

.card:hover {
  transform: translateY(-5px);
}

footer {
  background: #ffffff;
  border-top: 1px solid #eee;
}
</style>

</head>
<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm sticky-top">
  <div class="container">
    <a class="navbar-brand fw-bold" href="#">SelfSpaceWithBK</a>

    <!-- HAMBURGER -->
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
      <span class="navbar-toggler-icon"></span>
    </button>

    <!-- MENU -->
    <div class="collapse navbar-collapse" id="navMenu">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-link" href="../auth/login.php">Login</a></li>
        <li class="nav-item"><a class="nav-link" href="../auth/register.php">Register</a></li>
        <li class="nav-item"><a class="nav-link" href="TentangKami.php">Tentang Kami</a></li>
        <li class="nav-item"><a class="nav-link" href="bantuan.php">Bantuan</a></li>
      </ul>
    </div>
  </div>
</nav>

<!-- HERO -->
<section class="hero">
  <div class="container">
    <h1>
      Ruang pribadimu. <br>
      Bercerita tanpa takut, didengar tanpa dihakimi.
    </h1>

    <p class="text-muted mt-3">
      Tempat aman untuk pelajar berbagi dan belajar.
    </p>

    <div class="mt-4">
  <a href="curhat.php" class="btn btn-custom btn-curhat me-2">
    <i class="bi bi-chat-heart-fill"></i> Mulai Curhat
  </a>

  <a href="belajar.php" class="btn btn-custom btn-sedih me-2">
    <i class="bi bi-emoji-frown-fill"></i> Aku Lagi Sedih
  </a>

  <a href="belajar.php" class="btn btn-custom btn-baca">
    <i class="bi bi-book-fill"></i> Cuma Mau Baca
  </a>
</div>

    <div class="afirmasi-box">
      <p id="afirmasi-text" class="fw-semibold mb-0"></p>
    </div>
  </div>
</section>

<!-- ARTIKEL -->
<section class="container mb-5">
  <h4 class="mb-4">Artikel Terbaru</h4>

  <div class="row g-4">
    <div class="col-md-4">
      <div class="card p-4">
        <h6 class="fw-bold"><i class="bi bi-activity"></i> Manajemen Stress</h6>
      <p class="text-muted">Cara mengelola tekanan dengan sehat.</p>
      </div>
    </div>

    <div class="col-md-4">
      <div class="card p-4">
<h6 class="fw-bold"><i class="bi bi-lightbulb"></i> Belajar Efektif</h6>
        <p class="text-muted">Tips fokus dan produktif.</p>
      </div>
    </div>

    <div class="col-md-4">
      <div class="card p-4">
<h6 class="fw-bold"><i class="bi bi-heart-pulse"></i> Kesehatan Mental</h6>
        <p class="text-muted">Menjaga pikiran tetap stabil.</p>
      </div>
    </div>
  </div>
</section>

<!-- TESTIMONI -->
<section class="container mb-5">
  <h4 class="mb-4">Cerita Mereka</h4>

  <div class="card p-3 mb-3">
    “Aku ngerasa lebih lega setelah curhat di sini.”
  </div>

  <div class="card p-3">
    “Nggak takut dihakimi, jadi berani cerita.”
  </div>
</section>

<!-- FOOTER -->
<footer class="bg-white text-center p-3">
  <a href="#" class="me-2">Privasi</a>
  <a href="#" class="me-2">Darurat</a>
  <a href="#">FAQ</a>
</footer>

<!-- SCRIPT -->
<script>
  const afirmasi = [
    "Kamu hebat sudah sampai di sini.",
    "Hari ini mungkin berat, tapi kamu kuat.",
    "Tidak apa-apa merasa lelah.",
    "Kamu tidak sendirian.",
    "Pelan-pelan juga tidak apa-apa."
  ];

  const random = Math.floor(Math.random() * afirmasi.length);
  document.getElementById("afirmasi-text").innerText = afirmasi[random];
</script>
</body>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</html>