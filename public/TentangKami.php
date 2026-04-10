<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Tentang Kami</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <!-- Bootstrap -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- Icons -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">

  <!-- Font -->
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;500;700&display=swap" rel="stylesheet">

  <style>
    body {
      font-family: 'Poppins', sans-serif;
      background: linear-gradient(135deg, #e3f2fd, #f3e5f5);
    }

    .section {
      padding: 70px 20px;
    }

    .card {
  border: none;
  border-radius: 20px;
  background: white;
  box-shadow: 0 10px 25px rgba(0,0,0,0.08);
  transition: 0.3s;
}

.card:hover {
  transform: translateY(-8px) scale(1.02);
}

    .cta-box {
  background: linear-gradient(135deg, #64b5f6, #ba68c8);
  color: white;
  border-radius: 25px;
  padding: 50px;
  box-shadow: 0 10px 30px rgba(0,0,0,0.1);
}

    .bg-blob {
  position: absolute;
  width: 300px;
  height: 300px;
  background: #cde7ff;
  border-radius: 50%;
  filter: blur(80px);
  z-index: -1;
}

.bg-blob2 {
  position: absolute;
  width: 300px;
  height: 300px;
  background: #e6d6ff;
  border-radius: 50%;
  filter: blur(80px);
  z-index: -1;
}

  </style>
</head>
<body>

<div class="bg-blob" style="top:50px; left:-100px;"></div>
<div class="bg-blob2" style="top:200px; right:-100px;"></div>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm">
  <div class="container">
    <a class="navbar-brand fw-bold" href="index.php">SelfSpaceWithBK</a>
  </div>
</nav>

<!-- HERO / PEMBUKA -->
<section class="section text-center">
  <div class="container">
    <h2 class="fw-bold">
      Pernah ngerasa punya banyak hal di kepala,  
      tapi nggak tau harus cerita ke siapa?
    </h2>

    <p class="mt-3 text-muted">
      Takut dihakimi, takut dianggap lebay, atau bahkan takut nggak dimengerti?
    </p>
  </div>
</section>

<!-- SOLUSI -->
<section class="section bg-white">
  <div class="container text-center">
    <h3 class="mb-3">SelfSpaceWithBK Hadir untuk Kamu</h3>

    <p class="text-muted">
      SelfSpaceWithBK adalah ruang aman untuk kamu yang butuh didengar.  
      Di sini, kamu bisa bercerita tanpa tekanan dan tanpa takut dihakimi.
    </p>
  </div>
</section>

<!-- FITUR / MANFAAT -->
<section class="section">
  <div class="container">
    <h3 class="text-center mb-5">Apa yang Bisa Kamu Lakukan?</h3>

    <div class="row g-4">

      <div class="col-md-3">
        <div class="card p-4 text-center">
          <i class="bi bi-chat-heart-fill fs-2 text-primary"></i>
          <p class="mt-3">Curhat anonim tanpa takut identitas diketahui</p>
        </div>
      </div>

      <div class="col-md-3">
        <div class="card p-4 text-center">
          <i class="bi bi-book-fill fs-2 text-success"></i>
          <p class="mt-3">Baca sumber belajar untuk memahami perasaanmu</p>
        </div>
      </div>

      <div class="col-md-3">
        <div class="card p-4 text-center">
          <i class="bi bi-people-fill fs-2 text-danger"></i>
          <p class="mt-3">Dapatkan dukungan dari konselor (coming soon)</p>
        </div>
      </div>

      <div class="col-md-3">
        <div class="card p-4 text-center">
          <i class="bi bi-journal-text fs-2 text-warning"></i>
          <p class="mt-3">Simpan catatan pribadi untuk refleksi diri</p>
        </div>
      </div>

    </div>
  </div>
</section>

<!-- TRUST -->
<section class="section bg-white">
  <div class="container text-center">
    <h3 class="mb-3">Privasi Kamu Penting</h3>

    <p class="text-muted">
      Kami memahami bahwa setiap cerita itu berharga.  
      Semua curhat bersifat anonim, dan kami berkomitmen menjaga keamanan data kamu.
    </p>
  </div>
</section>

<!-- CTA -->
<section class="section">
  <div class="container text-center">
    <div class="cta-box">
      <h3>Kamu nggak harus menghadapi semuanya sendirian.</h3>
      <p class="mt-3">Mulai langkah kecil hari ini.</p>

      <div class="mt-4">
        <a href="login.php" class="btn btn-light me-2">Login</a>
        <a href="register.php" class="btn btn-dark">Register</a>
      </div>
    </div>
  </div>
</section>

</body>
</html>