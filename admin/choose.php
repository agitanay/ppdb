<?php
session_start();
include '../koneksi.php';

if (!isset($_SESSION['id'])) {
    header("Location: login.php");
    exit;
}

$query_total = mysqli_query($conn, "SELECT COUNT(*) as total FROM pendaftar");
$data_total = mysqli_fetch_assoc($query_total);
$total_pendaftar = $data_total['total'];

$query_k10 = mysqli_query($conn, "SELECT COUNT(*) as total FROM pendaftar WHERE kelas = '10'");
$data_k10 = mysqli_fetch_assoc($query_k10);
$total_k10 = $data_k10['total'];

$query_k11 = mysqli_query($conn, "SELECT COUNT(*) as total FROM pendaftar WHERE kelas = '11'");
$data_k11 = mysqli_fetch_assoc($query_k11);
$total_k11 = $data_k11['total'];

$query_k12 = mysqli_query($conn, "SELECT COUNT(*) as total FROM pendaftar WHERE kelas = '12'");
$data_k12 = mysqli_fetch_assoc($query_k12);
$total_k12 = $data_k12['total'];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel</title>
    <link rel="stylesheet" href="../cssA/choose.css">
</head>
<body>

    <div class="admin-container">
        
        <div class="sidebar">
            <h3>Admin Panel</h3>
            <p>Welcome, <strong><?php echo $_SESSION['user']; ?></strong></p>
            <hr>
            
            <div class="menu-link">📊 <a href="choose.php">Dashboard</a></div>
            <div class="menu-link">👥 <a href="data_pendaftar.php">Data Pendaftar</a></div>
            <div class="menu-link">⚙️ <a href="manajemen_admin.php">Admin Management</a></div>
            
            <hr class="bottom-hr">
            <div class="menu-link logout-box">❌ <a href="../logout.php" onclick="return confirm('Yakin ingin logout?')">Logout</a></div>
        </div>

        <div class="main-content">
            <h1>Dashboard</h1>
            <p class="desc">Pilih menu di sebelah kiri untuk mengelola data registrasi PPDB.</p>
            <hr>

            <div class="cards-grid">
                
                <a href="data_pendaftar.php" class="card">
                    <h3>TOTAL</h3>
                    <div class="card-number"><?php echo $total_pendaftar; ?></div>
                    <p>Semua Siswa</p>
                </a>

                <a href="data_pendaftar.php?filter_kelas=10" class="card">
                    <h3>KELAS 10</h3>
                    <div class="card-number"><?php echo $total_k10; ?></div>
                    <p>Calon Siswa</p>
                </a>

                <a href="data_pendaftar.php?filter_kelas=11" class="card">
                    <h3>KELAS 11</h3>
                    <div class="card-number"><?php echo $total_k11; ?></div>
                    <p>Calon Siswa</p>
                </a>

                <a href="data_pendaftar.php?filter_kelas=12" class="card">
                    <h3>KELAS 12</h3>
                    <div class="card-number"><?php echo $total_k12; ?></div>
                    <p>Calon Siswa</p>
                </a>
                
            </div>

            <div class="info-box">
                <h3>Informasi Cepat</h3>
                <ul>
                    <li>Gunakan menu <strong>Data Pendaftar</strong> di samping untuk melihat daftar siswa, mengedit typo, atau menghapus data.</li>
                    <li>Gunakan menu <strong>Admin Management</strong> untuk menambah atau melihat akun panitia yang berhak.</li>
                </ul>
            </div>
        </div>

    </div>

</body>
</html>