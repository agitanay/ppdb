<?php
session_start();
include '../koneksi.php';

if (!isset($_SESSION['id'])) {
    header("Location: login.php");
    exit;
}

if (isset($_POST['tambah_admin'])) {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);
    $nama = mysqli_real_escape_string($conn, $_POST['nama']);

    $cek_user = mysqli_query($conn, "SELECT * FROM user WHERE username = '$username'");
    if (mysqli_num_rows($cek_user) > 0) {
        echo "<script>alert('Username sudah terdaftar! Gunakan username lain.');</script>";
    } else {
        $insert = mysqli_query($conn, "INSERT INTO user (username, password, nama) VALUES ('$username', '$password', '$nama')");
        if ($insert) {
            echo "<script>alert('Admin baru berhasil ditambahkan!'); window.location='manajemen_admin.php';</script>";
        } else {
            echo "Gagal menambah admin: " . mysqli_error($conn);
        }
    }
}

$query_admin = mysqli_query($conn, "SELECT * FROM user ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Admin</title>
    <link rel="stylesheet" href="../cssA/manajemen_admin.css">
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
            <div class="menu-link">
                <a href="data_pendaftar.php">👥 Data Pendaftar</a>
            </div>
            <div class="menu-link active-menu">
                <a href="manajemen_admin.php">⚙️ Admin Management</a>
            </div>
            
            <hr class="bottom-hr">
            <div class="menu-link logout-box">
                <a href="../logout.php" onclick="return confirm('Yakin ingin logout?')">❌ Logout</a>
            </div>
        </div>

        <div class="main-content">
            <h2>Manajemen Akun Admin</h2>
            <p class="desc">Kelola data pengguna yang memiliki hak akses untuk masuk ke sistem PPDB.</p>
            <hr>

            <div class="form-box">
                <h3>➕ Tambah Akun Admin Baru</h3>
                <form action="" method="POST" class="admin-form">
                    <div class="input-group">
                        <label>Nama Lengkap:</label>
                        <input type="text" name="nama" placeholder="Nama asli panitia..." required>
                    </div>
                    <div class="input-group">
                        <label>Username:</label>
                        <input type="text" name="username" placeholder="Untuk login..." required>
                    </div>
                    <div class="input-group">
                        <label>Password:</label>
                        <input type="password" name="password" placeholder="Password..." required>
                    </div>
                    <button type="submit" name="tambah_admin" class="btn-submit">Simpan Akun</button>
                </form>
            </div>

            <br>
            <h3>👥 Daftar Admin Aktif</h3>
            
            <div class="table-responsive">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th width="8%" class="text-center">No</th>
                            <th>Nama Lengkap</th>
                            <th>Username</th>
                            <th width="15%" class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $no = 1;
                        while ($row = mysqli_fetch_assoc($query_admin)) {
                        ?>
                        <tr>
                            <td class="text-center"><?php echo $no++; ?></td>
                            <td class="text-bold"><?php echo $row['nama']; ?></td>
                            <td><?php echo $row['username']; ?></td>
                            <td class="text-center">
                                <a href="hapus.php?id=<?php echo $row['id']; ?>&kategori=admin" class="btn-delete" onclick="return confirm('Yakin ingin menghapus akun admin ini?')">Hapus</a>
                            </td>
                        </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>

        </div>
    </div>

</body>
</html>