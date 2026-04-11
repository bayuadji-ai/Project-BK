<?php
include '../../config/db.php';
include '../../auth/guard.php';

if ($_SESSION['role'] !== 'bk') {
    header("Location: ../../public/curhat.php");
    exit;
}

$id = $_GET['id'];

$query = mysqli_query($conn, "SELECT * FROM curhat WHERE id=$id");
$data = mysqli_fetch_assoc($query);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Detail Curhat</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container py-5">

    <h3>Detail Curhat</h3>

    <div class="card p-3 mb-3">
        <p><?= $data['isi']; ?></p>

        <span class="badge bg-secondary">
            <?= $data['status']; ?>
        </span>
    </div>

    <div class="card p-3">

        <form action="../../process/jawab.php" method="POST">

            <input type="hidden" name="id" value="<?= $data['id']; ?>">

            <textarea name="jawaban" class="form-control mb-2" placeholder="Tulis jawaban BK..."><?= $data['jawaban']; ?></textarea>

            <select name="status" class="form-select mb-2">
                <option value="baru" <?= $data['status']=="baru"?'selected':''; ?>>baru</option>
                <option value="diproses" <?= $data['status']=="diproses"?'selected':''; ?>>diproses</option>
                <option value="selesai" <?= $data['status']=="selesai"?'selected':''; ?>>selesai</option>
            </select>

            <button class="btn btn-success">Simpan</button>

        </form>

    </div>

</div>

</body>
</html>