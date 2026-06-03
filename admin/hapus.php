<?php
session_start();
include '../koneksi.php';

if (!isset($_SESSION['id'])) {
    header("Location: login.php");
    exit;
}

if (isset($_GET['id']) && isset($_GET['kategori'])) {
    $id = mysqli_real_escape_string($conn, $_GET['id']);
    $kategori = $_GET['kategori'];

    if ($kategori == 'pendaftar') {
        $query = mysqli_query($conn, "DELETE FROM pendaftar WHERE id = '$id'");
        if ($query) {
            echo "<script>alert('Data pendaftar berhasil dihapus!'); window.location='data_pendaftar.php';</script>";
        } else {
            echo "Gagal menghapus pendaftar: " . mysqli_error($conn);
        }

    } elseif ($kategori == 'admin') {
        $query = mysqli_query($conn, "DELETE FROM user WHERE id = '$id'");
        if ($query) {
            echo "<script>alert('Akun admin berhasil dihapus!'); window.location='manajemen_admin.php';</script>";
        } else {
            echo "Gagal menghapus admin: " . mysqli_error($conn);
        }
    } else {
        echo "<script>alert('Kategori tidak valid!'); window.location='choose.php';</script>";
    }

} else {
    header("Location: choose.php");
    exit;
}
?>