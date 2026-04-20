<?php
session_start(); include 'koneksi.php';
if ($_SESSION['role'] != 'admin') header("location: index.php");

if (isset($_GET['hapus'])) {
    $id_rev = $_GET['hapus'];
    mysqli_query($conn, "DELETE FROM reviews WHERE id_review = $id_rev");
    header("location: admin_reviews.php?pesan=terhapus");
}

$reviews = mysqli_query($conn, "SELECT * FROM view_ulasan_lengkap ORDER BY tanggal DESC");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Kelola Review | AVIDA Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f1f5f9; display: flex; font-family: 'Plus Jakarta Sans', sans-serif; }
        .sidebar { width: 260px; background: #0f172a; height: 100vh; color: white; padding: 30px 20px; position: fixed; }
        .main-content { margin-left: 260px; width: 100%; padding: 40px; }
        .table-pro { background: white; border-radius: 20px; overflow: hidden; box-shadow: 0 4px 6px rgba(0,0,0,0.05); }
        .nav-admin { list-style: none; padding: 0; margin-top: 50px; }
        .nav-admin li { padding: 15px; border-radius: 10px; margin-bottom: 5px; cursor: pointer; }
        .nav-admin li:hover { background: #1e293b; }
    </style>
</head>
<body>

<div class="sidebar">
    <h3 class="fw-bold mb-4">AVIDA<span class="text-info"> ADMIN</span></h3>
    <ul class="nav-admin text-white">
        <li onclick="window.location='admin_dashboard.php'">Dashboard</li>
        <li onclick="window.location='admin_tambah.php'">+ Tambah Wisata</li>
        <li class="bg-primary">Kelola Review</li>
        <li class="mt-5" onclick="window.location='logout.php'">Keluar</li>
    </ul>
</div>

<div class="main-content">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold">Manajemen Ulasan User</h2>
    </div>

    <?php if(isset($_GET['pesan'])): ?>
        <div class="alert alert-success border-0 shadow-sm rounded-pill">Ulasan berhasil dihapus secara permanen.</div>
    <?php endif; ?>

    <div class="table-responsive table-pro">
        <table class="table table-hover m-0">
            <thead class="table-dark">
                <tr>
                    <th>User</th><th>Tempat Wisata</th><th>Rating</th><th>Komentar</th><th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php while($row = mysqli_fetch_assoc($reviews)): ?>
                <tr>
                    <td><strong>@<?= $row['username'] ?></strong></td>
                    <td><?= $row['nama_tempat'] ?></td>
                    <td><span class="text-warning">★</span> <?= $row['rating'] ?>/5</td>
                    <td class="text-muted small"><?= $row['komentar'] ?></td>
                    <td>
                        <a href="admin_reviews.php?hapus=<?= $row['id_review'] ?>" 
                           class="btn btn-sm btn-outline-danger rounded-pill px-3" 
                           onclick="return confirm('Hapus ulasan ini?')">Hapus</a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>
</body>
</html>