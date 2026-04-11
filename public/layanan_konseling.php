<?php
include '../config/db.php';
?>

<!DOCTYPE html>
<html>
<head>
    <title>Layanan Konseling</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>

<style>
    .konselor-img {
    height: 300px;        /* tinggi fix */
    object-fit: cover;    /* biar gak gepeng */
}

.card {
    border-radius: 15px;
    overflow: hidden;
}

.konselor-img {
    height: 320px;
    object-fit: cover;
}

.card-body {
    padding: 20px;
}
</style>

<body class="bg-light">

<div class="container py-4">

<h3 class="mb-4">Layanan Konseling</h3>

<a href="dashboard_siswa.php" class="btn btn-secondary btn-sm">
            ← Dashboard
        </a>

<div class="row">

<?php
$query = mysqli_query($conn, "SELECT * FROM konselor");

while ($row = mysqli_fetch_assoc($query)) {

    // format nomor WA (hapus 0 depan → jadi 62)
    $wa = preg_replace('/^0/', '62', $row['no_wa']);
?>

<br>

<div class="col-md-3 mb-4">

    <div class="card shadow-sm text-center">

        <img src="../uploads/konselor/<?= $row['foto']; ?>" 
     class="card-img-top konselor-img">

        <div class="card-body">

            <h5><?= $row['nama']; ?></h5>
            <p class="text-muted"><?= $row['jabatan']; ?></p>

            <a href="https://wa.me/<?= $wa ?>" target="_blank" 
               class="btn btn-success w-100">
                💬 Chat Sekarang
            </a>

        </div>

    </div>

</div>

<?php } ?>

</div>
</div>

</body>
</html>