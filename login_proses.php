<?php
session_start();
include 'koneksi.php';

if (isset($_POST['login'])) {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);

    $query = "SELECT * FROM users WHERE username = '$username' AND password = '$password'";
    $result = mysqli_query($conn, $query);

    if (mysqli_num_rows($result) > 0) {
        $data = mysqli_fetch_assoc($result);
        $_SESSION['id_user']  = $data['id_user'];
        $_SESSION['username'] = $data['username'];
        $_SESSION['role']     = $data['role'];

        if ($data['role'] == 'admin') {
            header("location: admin_dashboard.php"); // Arahkan ke Dashboard Admin
        } else {
            header("location: index.php"); // Arahkan ke Beranda User
        }
    } else {
        echo "<script>alert('Akses Ditolak! Username/Password salah.'); window.location='login.php';</script>";
    }
}
?>