<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("location: login.php");
    exit;
}

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    $query = "DELETE FROM tempat_wisata WHERE id_wisata = $id";

    if (mysqli_query($conn, $query)) {
        // Balikkan ke dashboard admin, bukan ke index user
        header("location: admin_dashboard.php?pesan=hapus_berhasil");
        exit;
    } else {
        echo "Gagal menghapus: " . mysqli_error($conn);
    }
}
?>