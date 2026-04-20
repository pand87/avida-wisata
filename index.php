<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] == 'admin') {
    header("location: login.php"); exit;
}

$search = isset($_GET['cari']) ? mysqli_real_escape_string($conn, $_GET['cari']) : '';
$provinsi = isset($_GET['prov']) ? mysqli_real_escape_string($conn, $_GET['prov']) : '';

$query_str = "SELECT * FROM tempat_wisata WHERE 1=1";
if ($search != '') {
    $query_str .= " AND (nama_tempat LIKE '%$search%' OR lokasi LIKE '%$search%')";
}
if ($provinsi != '') {
    $query_str .= " AND lokasi LIKE '%$provinsi%'";
}

$wisata = mysqli_query($conn, $query_str);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <title>AVIDA | Explore Indonesia</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background: #f8fafc; }
        .hero-section { 
            background: linear-gradient(135deg, #0ea5e9 0%, #0369a1 100%); 
            padding: 100px 0; color: white; border-radius: 0 0 60px 60px;
        }
        .search-container {
            background: white; border-radius: 30px; padding: 10px;
            box-shadow: 0 20px 25px -5px rgba(0,0,0,0.1); margin-top: -45px;
        }
        .filter-pill {
            padding: 8px 20px; border-radius: 50px; border: 1px solid #e2e8f0;
            background: white; color: #64748b; text-decoration: none; transition: 0.3s;
        }
        .filter-pill:hover, .filter-pill.active { background: #0ea5e9; color: white; border-color: #0ea5e9; }
        .card-custom { border: none; border-radius: 25px; transition: 0.4s; overflow: hidden; background: white; }
        .card-custom:hover { transform: translateY(-10px); box-shadow: 0 20px 40px rgba(0,0,0,0.05); }
        .transport-box { background: #f0f9ff; border-radius: 15px; padding: 12px; margin-top: 15px; font-size: 0.85rem; }
        .icon-blue { color: #0ea5e9; font-size: 1.1rem; }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg bg-white sticky-top py-3 shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-bold fs-3 text-primary" href="index.php">AVIDA<span class="text-info">.</span></a>
        <div class="d-flex align-items-center">
            <span class="me-3 fw-semibold">Halo, <?= $_SESSION['username'] ?>!</span>
            <a href="logout.php" class="btn btn-outline-danger btn-sm rounded-pill px-3">Keluar</a>
        </div>
    </div>
</nav>

<section class="hero-section text-center">
    <div class="container">
        <h1 class="display-3 fw-bold mb-3">Mau ke mana hari ini?</h1>
        <p class="opacity-75">Cari destinasi dan cek estimasi akses transportasi dengan mudah.</p>
    </div>
</section>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="search-container mb-5">
                <form action="" method="GET" class="d-flex">
                    <input type="text" name="cari" class="form-control border-0 px-4 shadow-none" placeholder="Cari nama tempat atau provinsi..." value="<?= $search ?>">
                    <button type="submit" class="btn btn-primary rounded-pill px-5 fw-bold">CARI</button>
                </form>
            </div>
            
            <div class="d-flex justify-content-center gap-2 mb-5">
                <a href="index.php" class="filter-pill <?= !$provinsi ? 'active' : '' ?>">Semua</a>
                <a href="?prov=Bali" class="filter-pill <?= $provinsi=='Bali' ? 'active' : '' ?>">Bali</a>
                <a href="?prov=Jawa" class="filter-pill <?= $provinsi=='Jawa' ? 'active' : '' ?>">Jawa</a>
                <a href="?prov=NTT" class="filter-pill <?= $provinsi=='NTT' ? 'active' : '' ?>">NTT</a>
                <a href="?prov=Papua" class="filter-pill <?= $provinsi=='Papua' ? 'active' : '' ?>">Papua</a>
            </div>
        </div>
    </div>

    <h4 class="fw-bold mb-4">
        <?= $search || $provinsi ? 'Hasil Pencarian' : 'Rekomendasi Untuk Anda' ?>
    </h4>

    <div class="row">
        <?php if(mysqli_num_rows($wisata) > 0): ?>
            <?php while($r = mysqli_fetch_assoc($wisata)): ?>
            <div class="col-md-4 mb-4">
                <div class="card card-custom h-100 shadow-sm">
                    <img src="<?= $r['gambar'] ?>" class="card-img-top" style="height: 220px; object-fit: cover;">
                    <div class="card-body p-4">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <h5 class="fw-bold m-0"><?= $r['nama_tempat'] ?></h5>
                            <span class="badge bg-info text-dark" style="font-size: 0.7rem;"><?= $r['lokasi'] ?></span>
                        </div>
                        <p class="text-muted small mb-3"><?= substr($r['deskripsi'], 0, 80) ?>...</p>
                        
                        <div class="transport-box">
                            <div class="mb-2"><i class="bi bi-airplane icon-blue me-2"></i> Udara: <strong><?= $r['akses_udara'] ?></strong></div>
                            <div class="mb-2"><i class="bi bi-car-front icon-blue me-2"></i> Darat: <strong><?= $r['akses_darat'] ?></strong></div>
                            <div><i class="bi bi-ship icon-blue me-2"></i> Laut: <strong><?= $r['akses_laut'] ?></strong></div>
                        </div>

                        <a href="detail.php?id=<?= $r['id_wisata'] ?>" class="btn btn-link p-0 mt-3 text-decoration-none fw-bold">Detail Lengkap →</a>
                    </div>
                </div>
            </div>
            <?php endwhile; ?>
        <?php else: ?>
            <div class="col-12 text-center py-5">
                <img src="https://illustrations.popsy.co/blue/cancel.svg" width="200" class="mb-3">
                <h5 class="text-muted">Maaf, destinasi tidak ditemukan.</h5>
            </div>
        <?php endif; ?>
    </div>
</div>

<footer class="bg-white py-5 mt-5 border-top">
    <div class="container text-center">
        <p class="text-muted m-0">© 2026 AVIDA Indonesia - Adiva, Pandu, Okta Team.</p>
    </div>
</footer>

</body>
</html>