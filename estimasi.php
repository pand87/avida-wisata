<?php
session_start(); include 'koneksi.php';
$prov = $_GET['prov'] ?? '';
$q = mysqli_query($conn, "SELECT * FROM tempat_wisata WHERE lokasi LIKE '%$prov%'");
?>
<!DOCTYPE html>
<html>
<head>
    <title>AVIDA - Estimasi Akses</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .icon-box { background: #e0f2fe; padding: 15px; border-radius: 15px; display: inline-block; margin-right: 10px; }
    </style>
</head>
<body class="bg-light">
<div class="container py-5">
    <a href="index.php" class="btn btn-secondary mb-4">← Kembali</a>
    <h2 class="fw-bold mb-5">Estimasi Akses di <?= $prov ?: 'Indonesia' ?></h2>
    
    <div class="row">
        <?php while($row = mysqli_fetch_assoc($q)): ?>
        <div class="col-md-6 mb-4">
            <div class="card border-0 shadow-sm p-4" style="border-radius: 25px;">
                <h4 class="fw-bold mb-4"><?= $row['nama_tempat'] ?></h4>
                <div class="d-flex align-items-center mb-3">
                    <div class="icon-box">✈️</div>
                    <div><strong>Udara:</strong> <?= $row['akses_udara'] ?></div>
                </div>
                <div class="d-flex align-items-center mb-3">
                    <div class="icon-box">🚗</div>
                    <div><strong>Mobil:</strong> <?= $row['akses_darat'] ?></div>
                </div>
                <div class="d-flex align-items-center">
                    <div class="icon-box">🚢</div>
                    <div><strong>Kapal:</strong> <?= $row['akses_laut'] ?></div>
                </div>
            </div>
        </div>
        <?php endwhile; ?>
    </div>
</div>
</body>
</html>