<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("location: login.php");
    exit;
}

if (isset($_POST['simpan'])) {
    $nama      = mysqli_real_escape_string($conn, $_POST['nama_tempat']);
    $lokasi    = mysqli_real_escape_string($conn, $_POST['lokasi']);
    $deskripsi = mysqli_real_escape_string($conn, $_POST['deskripsi']);
    $udara     = mysqli_real_escape_string($conn, $_POST['udara']);
    $darat     = mysqli_real_escape_string($conn, $_POST['darat']);
    $laut      = mysqli_real_escape_string($conn, $_POST['laut']);
    
    $gambar = "https://images.unsplash.com/photo-1501785888041-af3ef285b470";

    $query = "INSERT INTO tempat_wisata (nama_tempat, lokasi, deskripsi, gambar, akses_udara, akses_darat, akses_laut) 
              VALUES ('$nama', '$lokasi', '$deskripsi', '$gambar', '$udara', '$darat', '$laut')";

    if (mysqli_query($conn, $query)) {
        echo "<script>
                alert('Destinasi AVIDA Berhasil Ditambah!'); 
                window.location='admin_dashboard.php';
              </script>";
        exit;
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <title>Tambah Wisata | AVIDA Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #f8fafc; padding: 50px 0; }
        .card-add { border: none; border-radius: 30px; box-shadow: 0 20px 40px rgba(0,0,0,0.05); padding: 40px; background: white; }
        .form-control { border-radius: 12px; padding: 12px; border: 1px solid #e2e8f0; }
        .btn-save { background: #0ea5e9; border: none; border-radius: 12px; padding: 15px; font-weight: bold; color: white; }
    </style>
</head>
<body>

<div class="container" style="max-width: 800px;">
    <div class="mb-4">
        <a href="admin_dashboard.php" class="text-decoration-none fw-bold">← Kembali ke Panel Admin</a>
    </div>

    <div class="card-add">
        <h2 class="fw-bold mb-4">Tambah Wisata Baru</h2>
        <form action="" method="POST">
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="fw-bold small mb-2">Nama Tempat</label>
                    <input type="text" name="nama_tempat" class="form-control" placeholder="Contoh: Raja Ampat" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="fw-bold small mb-2">Lokasi / Provinsi</label>
                    <input type="text" name="lokasi" class="form-control" placeholder="Contoh: Papua" required>
                </div>
            </div>

            <div class="mb-3">
                <label class="fw-bold small mb-2">Deskripsi</label>
                <textarea name="deskripsi" class="form-control" rows="4" required></textarea>
            </div>

            <hr class="my-4">
            <h5 class="fw-bold mb-3">Estimasi Akses Transportasi</h5>
            
            <div class="mb-3">
                <label class="fw-bold small mb-2">✈️ Akses Udara</label>
                <input type="text" name="udara" class="form-control" placeholder="Contoh: Bandara Domine Eduard Osok (2 Jam)">
            </div>
            <div class="mb-3">
                <label class="fw-bold small mb-2">🚗 Akses Darat</label>
                <input type="text" name="darat" class="form-control" placeholder="Contoh: Sewa mobil lokal">
            </div>
            <div class="mb-3">
                <label class="fw-bold small mb-2">🚢 Akses Laut</label>
                <input type="text" name="laut" class="form-control" placeholder="Contoh: Kapal Pelni / Speedboat">
            </div>

            <button type="submit" name="simpan" class="btn btn-save w-100 shadow mt-3">Simpan Destinasi</button>
        </form>
    </div>
</div>

</body>
</html>