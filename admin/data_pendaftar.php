<?php
session_start();
include '../koneksi.php';

if (!isset($_SESSION['id'])) {
    header("Location: login.php");
    exit;
}

$cari_nama = "";
$filter_kelas = "";
$filter_jk = "";
$filter_jurusan = "";

if (isset($_GET['cari_nama'])) { $cari_nama = $_GET['cari_nama']; }
if (isset($_GET['filter_kelas'])) { $filter_kelas = $_GET['filter_kelas']; }
if (isset($_GET['filter_jk'])) { $filter_jk = $_GET['filter_jk']; }
if (isset($_GET['filter_jurusan'])) { $filter_jurusan = $_GET['filter_jurusan']; }


if ($cari_nama != "") {
    $sql = "SELECT * FROM pendaftar WHERE nama_lengkap LIKE '%$cari_nama%' ORDER BY id DESC";
} else if ($filter_kelas != "") {
    $sql = "SELECT * FROM pendaftar WHERE kelas = '$filter_kelas' ORDER BY id DESC";
} else if ($filter_jk != "") {
    $sql = "SELECT * FROM pendaftar WHERE jenis_kelamin = '$filter_jk' ORDER BY id DESC";
} else if ($filter_jurusan != "") {
    $sql = "SELECT * FROM pendaftar WHERE jurusan_pilihan = '$filter_jurusan' ORDER BY id DESC";
} else {
    $sql = "SELECT * FROM pendaftar ORDER BY id DESC";
}

$query = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Pendaftar</title>
    <link rel="stylesheet" href="../cssA/data_pendaftar.css">
</head>
<body>

    <div class="admin-container">
        
        <div class="sidebar">
            <h3>Admin Panel</h3>
            <p>Welcome, <strong><?php echo $_SESSION['user']; ?></strong></p>
            <hr>
            
            <div class="menu-link">
                <a href="choose.php">📊 Dashboard</a>
            </div>
            <div class="menu-link active-menu">
                <a href="data_pendaftar.php">👥 Data Pendaftar</a>
            </div>
            <div class="menu-link">
                <a href="manajemen_admin.php">⚙️ Admin Management</a>
            </div>
            
            <hr class="bottom-hr">
            <div class="menu-link logout-box">
                <a href="../logout.php" onclick="return confirm('Yakin ingin logout?')">❌ Logout</a>
            </div>
        </div>

        <div class="main-content">
            <h2>Data Calon Peserta Didik Baru</h2>
            <hr>

            <form action="" method="GET" class="filter-form">
                <div class="filter-group">
                    <label>Cari Nama:</label>
                    <input type="text" name="cari_nama" placeholder="Ketik nama siswa..." value="<?php echo $cari_nama; ?>">
                </div>
                
                <div class="filter-group">
                    <label>Kelas:</label>
                    <select name="filter_kelas">
                        <option value="">-- Semua Kelas --</option>
                        <option value="10" <?php if($filter_kelas == '10') echo 'selected'; ?>>10</option>
                        <option value="11" <?php if($filter_kelas == '11') echo 'selected'; ?>>11</option>
                        <option value="12" <?php if($filter_kelas == '12') echo 'selected'; ?>>12</option>
                    </select>
                </div>

                <div class="filter-group">
                    <label>Jenis Kelamin:</label>
                    <select name="filter_jk">
                        <option value="">-- Semua JK --</option>
                        <option value="Laki-laki" <?php if($filter_jk == 'Laki-laki') echo 'selected'; ?>>Laki-laki</option>
                        <option value="Perempuan" <?php if($filter_jk == 'Perempuan') echo 'selected'; ?>>Perempuan</option>
                    </select>
                </div>

                <div class="filter-group">
                    <label>Jurusan:</label>
                    <select name="filter_jurusan">
                        <option value="">-- Semua Jurusan --</option>
                        <option value="RPL" <?php if($filter_jurusan == 'RPL') echo 'selected'; ?>>RPL</option>
                        <option value="TB" <?php if($filter_jurusan == 'TB') echo 'selected'; ?>>TB</option>
                        <option value="TSM" <?php if($filter_jurusan == 'TSM') echo 'selected'; ?>>TSM</option>
                    </select>
                </div>

                <div class="filter-buttons">
                    <button type="submit" class="btn-search">Cari 🔍</button>
                    <a href="data_pendaftar.php" class="btn-reset">Reset</a>
                </div>
            </form>

            <div class="table-responsive">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>No. Pendaftaran</th>
                            <th>Nama Lengkap</th>
                            <th>Jenis Kelamin</th>
                            <th>Asal Sekolah</th>
                            <th>Kelas</th>
                            <th>Jurusan</th>
                            <th>No. Telepon</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $no = 1;
                        if (mysqli_num_rows($query) > 0) {
                            while ($row = mysqli_fetch_assoc($query)) {
                        ?>
                        <tr>
                            <td class="text-center"><?php echo $no++; ?></td>
                            <td><?php echo $row['no_pendaftaran']; ?></td>
                            <td class="text-bold"><?php echo $row['nama_lengkap']; ?></td>
                            <td><?php echo $row['jenis_kelamin']; ?></td>
                            <td><?php echo $row['asal_sekolah']; ?></td>
                            <td class="text-center"><?php echo $row['kelas']; ?></td>
                            <td class="text-center"><span class="badge-jurusan"><?php echo $row['jurusan_pilihan']; ?></span></td>
                            <td><?php echo $row['no_telepon']; ?></td>
                            <td class="text-center actions-cell">
                                <a href="selesai.php?id=<?php echo $row['id']; ?>" class="btn-edit">Edit</a>
                                <a href="hapus.php?id=<?php echo $row['id']; ?>&kategori=pendaftar" class="btn-delete" onclick="return confirm('Yakin ingin menghapus data siswa ini?')">Hapus</a>
                            </td>
                        </tr>
                        <?php 
                            }
                        } else {
                            echo "<tr><td colspan='9' class='text-center no-data'>Data pendaftar tidak ditemukan.</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>

        </div>
    </div>

</body>
</html>