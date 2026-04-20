<?php
session_start(); include 'koneksi.php';
$id = $_GET['id'];
$q = mysqli_query($conn, "SELECT * FROM tempat_wisata WHERE id_wisata = $id");
$d = mysqli_fetch_assoc($q);
?>
<!DOCTYPE html>
<html>
<head>
    <title><?= $d['nama_tempat'] ?> | TravelVibe</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .hero-detail { height: 450px; background: url('<?= $d['gambar'] ?>'); background-size: cover; background-position: center; border-radius: 30px; margin-top: 20px; }
        .map-container { border-radius: 20px; overflow: hidden; box-shadow: 0 10px 30px rgba(0,0,0,0.1); }
    </style>
</head>
<body class="bg-light">
<div class="container mb-5">
    <div class="hero-detail shadow-lg"></div>
    <div class="row mt-4">
        <div class="col-md-8">
            <div class="card border-0 p-4 shadow-sm mb-4" style="border-radius: 20px;">
                <h1 class="fw-bold"><?= $d['nama_tempat'] ?></h1>
                <p class="text-primary fw-bold"><?= $d['lokasi'] ?></p>
                <hr>
                <p class="text-muted" style="line-height: 1.8;"><?= $d['deskripsi'] ?></p>
            </div>
        </div>
        <div class="col-md-4">
            <h5 class="fw-bold mb-3">Lokasi (Maps)</h5>
            <div class="map-container mb-4">
                <iframe width="100%" height="250" frameborder="0" style="border:0" 
                    src="https://www.google.com/maps?q=<?= urlencode($d['nama_tempat'] . ' ' . $d['lokasi']) ?>&output=embed">
                </iframe>
            </div>
            <a href="index.php" class="btn btn-outline-secondary w-100 rounded-pill">Kembali</a>
        </div>
    </div>
</div>
</body>
</html>

<div class="card border-0 p-4 shadow-sm mt-4" style="border-radius: 20px;">
    <h5 class="fw-bold mb-4">Berikan Ulasan</h5>
    <form action="proses_review.php" method="POST">
        <input type="hidden" name="id_wisata" value="<?= $id ?>">
        <div class="mb-3">
            <label class="small fw-bold">Rating</label>
            <select name="rating" class="form-select rounded-pill">
                <option value="5">⭐⭐⭐⭐⭐ (Sangat Bagus)</option>
                <option value="4">⭐⭐⭐⭐ (Bagus)</option>
                <option value="3">⭐⭐⭐ (Cukup)</option>
                <option value="2">⭐⭐ (Biasa)</option>
                <option value="1">⭐ (Buruk)</option>
            </select>
        </div>
        <div class="mb-3">
            <textarea name="komentar" class="form-control" rows="3" placeholder="Tulis pengalamanmu di sini..." style="border-radius: 15px;"></textarea>
        </div>
        <button type="submit" name="kirim_review" class="btn btn-primary w-100 rounded-pill fw-bold">Kirim Review</button>
    </form>
</div>

<div class="mt-5">
    <h5 class="fw-bold mb-3">Ulasan Wisatawan</h5>
    <?php
    $rev_q = mysqli_query($conn, "SELECT * FROM view_ulasan_lengkap WHERE nama_tempat = '".$d['nama_tempat']."'");
    while($rv = mysqli_fetch_assoc($rev_q)):
    ?>
    <div class="bg-white p-3 rounded-4 shadow-sm mb-3 border border-light">
        <div class="d-flex justify-content-between">
            <strong><?= $rv['username'] ?></strong>
            <span class="text-warning">★ <?= $rv['rating'] ?></span>
        </div>
        <p class="text-muted small m-0 mt-2">"<?= $rv['komentar'] ?>"</p>
    </div>
    <?php endwhile; ?>
</div>