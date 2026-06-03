<?php
include 'koneksi.php';

if (!isset($_GET['id'])) {
    die("ID Pendaftar tidak ditemukan.");
}
$id = $_GET['id'];

$result = mysqli_query($conn, "SELECT * FROM pendaftar WHERE id = '$id'");
$data = mysqli_fetch_assoc($result);

if (!$data) {
    die("Data pendaftar tidak ditemukan di database.");
}

if (isset($_POST['update'])) {
    $no = mysqli_real_escape_string($conn, $_POST['no_pendaftaran']);
    $nama = mysqli_real_escape_string($conn, $_POST['nama_lengkap']);
    $jenis = mysqli_real_escape_string($conn, $_POST['jenis_kelamin']);
    $asal = mysqli_real_escape_string($conn, $_POST['asal_sekolah']);
    $jurusan = mysqli_real_escape_string($conn, $_POST['jurusan_pilihan']);
    $kelas = mysqli_real_escape_string($conn, $_POST['kelas']); 
    $telepon = mysqli_real_escape_string($conn, $_POST['no_telepon']);

    $update_query = mysqli_query($conn, "UPDATE pendaftar SET 
        no_pendaftaran = '$no',
        nama_lengkap = '$nama',
        jenis_kelamin = '$jenis',
        asal_sekolah = '$asal',
        jurusan_pilihan = '$jurusan',
        kelas = '$kelas', 
        no_telepon = '$telepon'
        WHERE id = '$id'");

    if ($update_query) {
        echo "<script>alert('Data berhasil diperbarui!'); window.location='trimakasih.php';</script>";
    } else {
        echo "Gagal memperbarui data: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tinjau Data Pendaftaran</title>
    <link rel="stylesheet" href="css/formulir.css">
</head>
<body>

    <div class="container">
        <h2>Tinjau & Edit Data Pendaftaran</h2>
        <p>Silakan periksa kembali data Anda. Jika ada kesalahan cetak/typo, silakan ubah lalu klik <strong>Update Data</strong>.</p>
        <hr>

        <div class="form-box">
            <form action="" method="POST" class="edit-form">
                
                <div class="form-group">
                    <label>Nomor Pendaftaran:</label>
                    <input type="text" name="no_pendaftaran" value="<?php echo $data['no_pendaftaran']; ?>" required>
                </div>

                <div class="form-group">
                    <label>Nama Lengkap:</label>
                    <input type="text" name="nama_lengkap" value="<?php echo $data['nama_lengkap']; ?>" required>
                </div>

                <div class="form-group">
                    <label>Jenis Kelamin:</label>
                    <div class="radio-group">
                        <label class="radio-option">
                            <input type="radio" id="laki" name="jenis_kelamin" value="Laki-laki" <?php echo ($data['jenis_kelamin'] == 'Laki-laki') ? 'checked' : ''; ?> required>
                            Laki-laki
                        </label>
                        <label class="radio-option">
                            <input type="radio" id="perempuan" name="jenis_kelamin" value="Perempuan" <?php echo ($data['jenis_kelamin'] == 'Perempuan') ? 'checked' : ''; ?> required>
                            Perempuan
                        </label>
                    </div>
                </div>

                <div class="form-group">
                    <label>Asal Sekolah:</label>
                    <input type="text" name="asal_sekolah" value="<?php echo $data['asal_sekolah']; ?>" required>
                </div>

                <div class="form-group">
                    <label>Jurusan Pilihan:</label>
                    <select name="jurusan_pilihan" required>
                        <option value="RPL" <?php echo ($data['jurusan_pilihan'] == 'RPL') ? 'selected' : ''; ?>>RPL (Rekayasa Perangkat Lunak)</option>
                        <option value="TB" <?php echo ($data['jurusan_pilihan'] == 'TB') ? 'selected' : ''; ?>>TB (Tata Busana)</option>
                        <option value="TSM" <?php echo ($data['jurusan_pilihan'] == 'TSM') ? 'selected' : ''; ?>>TSM (Teknik Sepeda Motor)</option>
                    </select>
                </div>

                <div class="form-group">
                    <label>Kelas Pilihan:</label>
                    <select name="kelas" required>
                        <option value="10" <?php echo ($data['kelas'] == '10') ? 'selected' : ''; ?>>10</option>
                        <option value="11" <?php echo ($data['kelas'] == '11') ? 'selected' : ''; ?>>11</option>
                        <option value="12" <?php echo ($data['kelas'] == '12') ? 'selected' : ''; ?>>12</option>
                    </select>
                </div>

                <div class="form-group">
                    <label>Nomor Telepon / WhatsApp:</label>
                    <input type="tel" name="no_telepon" value="<?php echo $data['no_telepon']; ?>" required>
                </div>

                <div class="btn-group">
                    <button type="submit" name="update" class="btn-primary">Update Data</button>
                    <a href="trimakasih.php" class="btn-link">
                        <button type="button" class="btn-secondary">Data Sudah Benar</button>
                    </a>
                </div>

            </form>
        </div>
    </div>

</body>
</html>