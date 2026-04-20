<?php
session_start();
include 'koneksi.php';

// 1. CEK SESSION
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("location: login.php");
    exit;
}

if (!isset($_GET['id'])) {
    die("Error: ID tidak ditemukan!");
}

$id = $_GET['id'];

$get_data = mysqli_query($conn, "SELECT * FROM tempat_wisata WHERE id_wisata = $id");
if (!$get_data) { die("Query Error: " . mysqli_error($conn)); }
$d = mysqli_fetch_array($get_data);

if (isset($_POST['update'])) {
    $nama      = mysqli_real_escape_string($conn, $_POST['nama']);
    $lokasi    = mysqli_real_escape_string($conn, $_POST['lokasi']);
    $deskripsi = mysqli_real_escape_string($conn, $_POST['deskripsi']);
    $udara     = mysqli_real_escape_string($conn, $_POST['udara']);
    $darat     = mysqli_real_escape_string($conn, $_POST['darat']);
    $laut      = mysqli_real_escape_string($conn, $_POST['laut']);

    $query = "UPDATE tempat_wisata SET 
                nama_tempat = '$nama', 
                lokasi      = '$lokasi', 
                deskripsi   = '$deskripsi',
                akses_udara = '$udara',
                akses_darat = '$darat',
                akses_laut  = '$laut' 
              WHERE id_wisata = $id";

    if (mysqli_query($conn, $query)) {
        header("location: admin_dashboard.php?pesan=update_berhasil");
        exit;
    } else {
        die("Gagal Update: " . mysqli_error($conn));
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Destinasi | AVIDA Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #f8fafc; padding: 50px 0; }
        .card-edit { border: none; border-radius: 30px; box-shadow: 0 20px 40px rgba(0,0,0,0.05); padding: 40px; background: white; }
        .form-control { border-radius: 12px; padding: 12px; border: 1px solid #e2e8f0; }
    </style>
</head>
<body>

<div class="container" style="max-width: 800px;">
    <div class="mb-4">
        <a href="admin_dashboard.php" class="text-decoration-none fw-bold">← Batal & Kembali</a>
    </div>

    <div class="card-edit">
        <h2 class="fw-bold mb-4">Edit Destinasi</h2>
        <form action="" method="POST">
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="fw-bold small mb-2">Nama Tempat</label>
                    <input type="text" name="nama" class="form-control" value="<?= $d['nama_tempat'] ?>" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="fw-bold small mb-2">Lokasi / Provinsi</label>
                    <input type="text" name="lokasi" class="form-control" value="<?= $d['lokasi'] ?>" required>
                </div>
            </div>

            <div class="mb-3">
                <label class="fw-bold small mb-2">Deskripsi</label>
                <textarea name="deskripsi" class="form-control" rows="5" required="<?= $d['deskripsi'] ?>"><?= $d['deskripsi'] ?></textarea>
            </div>

            <h5 class="fw-bold mt-4 mb-3">Edit Estimasi Akses</h5>
            <div class="mb-3">
                <label class="small fw-bold">✈️ Udara</label>
                <input type="text" name="udara" class="form-control" value="<?= $d['akses_udara'] ?>">
            </div>
            <div class="mb-3">
                <label class="small fw-bold">🚗 Darat</label>
                <input type="text" name="darat" class="form-control" value="<?= $d['akses_darat'] ?>">
            </div>
            <div class="mb-3">
                <label class="small fw-bold">🚢 Laut</label>
                <input type="text" name="laut" class="form-control" value="<?= $d['akses_laut'] ?>">
            </div>

            <button type="submit" name="update" class="btn btn-primary w-100 rounded-pill py-3 fw-bold mt-3 shadow">Simpan Perubahan</button>
        </form>
    </div>
</div>

</body>
</html>