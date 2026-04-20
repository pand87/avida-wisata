<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("location: login.php");
    exit;
}

$count_wisata = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM tempat_wisata"))[0];
$count_user   = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM users WHERE role='user'"))[0];
$count_review = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM reviews"))[0];

$wisata = mysqli_query($conn, "SELECT * FROM tempat_wisata ORDER BY id_wisata DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>AVIDA Admin | Management Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    
    <style>
        :root {
            --sidebar-bg: #0f172a;
            --main-bg: #f8fafc;
            --accent: #0ea5e9;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: var(--main-bg);
            margin: 0;
            display: flex;
        }

        /* Sidebar Styling */
        .sidebar {
            width: 280px;
            background: var(--sidebar-bg);
            min-height: 100vh;
            color: white;
            padding: 30px 20px;
            position: fixed;
            transition: all 0.3s;
        }

        .sidebar-brand {
            font-size: 24px;
            font-weight: 800;
            color: white;
            text-decoration: none;
            display: block;
            margin-bottom: 50px;
            text-align: center;
        }

        .nav-admin {
            list-style: none;
            padding: 0;
        }

        .nav-item {
            padding: 15px 20px;
            border-radius: 12px;
            margin-bottom: 8px;
            cursor: pointer;
            display: flex;
            align-items: center;
            color: #94a3b8;
            transition: 0.3s;
            text-decoration: none;
        }

        .nav-item i { margin-right: 15px; font-size: 1.2rem; }

        .nav-item:hover, .nav-item.active {
            background: rgba(14, 165, 233, 0.1);
            color: var(--accent);
        }

        .nav-item.active {
            background: var(--accent);
            color: white;
        }

        .main-content {
            margin-left: 280px;
            width: calc(100% - 280px);
            padding: 40px;
        }

        .stat-card {
            background: white;
            border: none;
            border-radius: 20px;
            padding: 25px;
            box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05);
            transition: 0.3s;
        }

        .stat-card:hover { transform: translateY(-5px); }

        .icon-shape {
            width: 48px;
            height: 48px;
            background: #f0f9ff;
            color: var(--accent);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            margin-bottom: 15px;
        }

        .table-container {
            background: white;
            border-radius: 24px;
            padding: 30px;
            box-shadow: 0 10px 15px -3px rgba(0,0,0,0.05);
            margin-top: 30px;
        }

        .table thead th {
            background-color: #f8fafc;
            border: none;
            color: #64748b;
            text-transform: uppercase;
            font-size: 0.75rem;
            letter-spacing: 1px;
            padding: 15px;
        }

        .btn-action {
            border-radius: 10px;
            padding: 6px 12px;
            font-size: 0.85rem;
            font-weight: 600;
        }

        .badge-transport {
            background: #e0f2fe;
            color: #0369a1;
            padding: 5px 12px;
            border-radius: 8px;
            font-size: 0.7rem;
        }
    </style>
</head>
<body>

<div class="sidebar shadow">
    <a href="#" class="sidebar-brand">AVIDA<span class="text-info">.</span></a>
    
    <div class="nav-admin">
        <a href="admin_dashboard.php" class="nav-item active">
            <i class="bi bi-grid-1x2-fill"></i> Dashboard
        </a>
        <a href="admin_tambah.php" class="nav-item">
            <i class="bi bi-plus-circle-fill"></i> Tambah Wisata
        </a>
        <a href="admin_reviews.php" class="nav-item">
            <i class="bi bi-chat-left-text-fill"></i> Kelola Review
        </a>
        <div class="border-top border-secondary my-4"></div>
        <a href="logout.php" class="nav-item text-danger">
            <i class="bi bi-box-arrow-right"></i> Keluar
        </a>
    </div>
</div>

<div class="main-content">
    <header class="d-flex justify-content-between align-items-center mb-5">
        <div>
            <h2 class="fw-bold m-0">Dashboard Overview</h2>
            <p class="text-muted">Selamat datang kembali, Super Admin.</p>
        </div>
        <div class="d-flex align-items-center">
            <div class="text-end me-3">
                <p class="m-0 fw-bold"><?= $_SESSION['username'] ?></p>
                <p class="m-0 text-muted small">Administrator</p>
            </div>
            <img src="https://ui-avatars.com/api/?name=Admin&background=0ea5e9&color=fff" class="rounded-circle" width="45">
        </div>
    </header>

    <div class="row">
        <div class="col-md-4">
            <div class="stat-card">
                <div class="icon-shape"><i class="bi bi-map"></i></div>
                <p class="text-muted fw-semibold mb-1">Total Destinasi</p>
                <h3 class="fw-bold m-0"><?= $count_wisata ?></h3>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stat-card">
                <div class="icon-shape" style="color: #10b981; background: #ecfdf5;"><i class="bi bi-people"></i></div>
                <p class="text-muted fw-semibold mb-1">Total Travelers</p>
                <h3 class="fw-bold m-0"><?= $count_user ?></h3>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stat-card">
                <div class="icon-shape" style="color: #f59e0b; background: #fffbeb;"><i class="bi bi-star"></i></div>
                <p class="text-muted fw-semibold mb-1">Total Reviews</p>
                <h3 class="fw-bold m-0"><?= $count_review ?></h3>
            </div>
        </div>
    </div>

    <div class="table-container">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4 class="fw-bold m-0">Daftar Destinasi Wisata</h4>
            <a href="admin_tambah.php" class="btn btn-primary btn-action shadow-sm">+ Wisata Baru</a>
        </div>
        
        <div class="table-responsive">
            <table class="table align-middle">
                <thead>
                    <tr>
                        <th>Wisata</th>
                        <th>Lokasi</th>
                        <th>Estimasi Akses</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($row = mysqli_fetch_assoc($wisata)): ?>
                    <tr>
                        <td>
                            <div class="d-flex align-items-center">
                                <img src="<?= $row['gambar'] ?>" class="rounded-3 me-3" width="50" height="50" style="object-fit: cover;">
                                <span class="fw-bold"><?= $row['nama_tempat'] ?></span>
                            </div>
                        </td>
                        <td class="text-muted small"><?= $row['lokasi'] ?></td>
                        <td>
                            <span class="badge-transport me-1">✈️ <?= $row['akses_udara'] ?></span>
                            <span class="badge-transport">🚗 <?= $row['akses_darat'] ?></span>
                        </td>
                        <td class="text-center">
                            <a href="admin_edit.php?id=<?= $row['id_wisata'] ?>" class="btn btn-warning btn-action text-white shadow-sm me-1">
                                <i class="bi bi-pencil-square"></i>
                            </a>
                            <a href="admin_hapus.php?id=<?= $row['id_wisata'] ?>" class="btn btn-danger btn-action shadow-sm" onclick="return confirm('Yakin ingin menghapus?')">
                                <i class="bi bi-trash"></i>
                            </a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>