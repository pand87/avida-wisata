<?php
session_start(); include 'koneksi.php';

if (isset($_POST['kirim_review'])) {
    $id_user = $_SESSION['id_user'];
    $id_wisata = $_POST['id_wisata'];
    $rating = $_POST['rating'];
    $komentar = mysqli_real_escape_string($conn, $_POST['komentar']);

    $sql = "CALL TambahReview($id_user, $id_wisata, $rating, '$komentar')";
    
    if (mysqli_query($conn, $sql)) {
        header("location: detail.php?id=$id_wisata&status=berhasil");
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>